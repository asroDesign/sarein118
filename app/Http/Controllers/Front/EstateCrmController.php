<?php
namespace App\Http\Controllers\Front;

use App\Models\{Advertising,Property,User};
use App\Support\ListingMatch;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\{Rule,ValidationException};

class EstateCrmController extends EstatePanelController
{
    const STAGES = ['new'=>'جدید','contacted'=>'تماس گرفته شد','suggested'=>'معرفی ملک','visited'=>'بازدید','negotiating'=>'مذاکره','won'=>'معامله موفق','lost'=>'بسته شده'];
    const STATES = ['pending'=>'در انتظار تأیید','confirmed'=>'تأیید شده','rejected'=>'رد شده','cancelled'=>'لغو شده','done'=>'انجام شده'];

    private function advisors()
    {
        return User::whereIn('role',['admin','consultant'])->where('account_status','active')->get(['id','first_name','last_name']);
    }

    private function leads(Request $request)
    {
        $request->validate(['state'=>'nullable|in:pending,contacted,due','q'=>'nullable|string|max:100',
            'stage'=>['nullable',Rule::in(array_keys(self::STAGES))],'advisor'=>'nullable|integer']);
        $query = DB::table('property_requests as r')->join('cities','cities.id','=','r.city_id')
            ->join('categories','categories.id','=','r.category_id')->leftJoin('types','types.id','=','r.type_id')
            ->select('r.*','cities.title as city','categories.title as category','types.title as type');
        if ($request->state === 'pending') $query->whereNull('r.contacted_at');
        if ($request->state === 'contacted') $query->whereNotNull('r.contacted_at');
        if ($request->state === 'due') $query->where('r.follow_at','<=',now());
        if ($request->filled('stage')) $query->where('r.stage',$request->stage);
        if ($request->filled('advisor')) $query->where('r.advisor_id',$request->advisor);
        if ($request->filled('q')) $query->where(function ($q) use ($request) {
            $term = '%'.convertNumbers($request->q,false).'%';
            $q->where('r.name','like',$term)->orWhere('r.mobile','like',$term)->orWhere('cities.title','like',$term)->orWhere('r.requirements','like',$term);
        });
        return $query;
    }

    public function propertyRequests(Request $request)
    {
        abort_unless($this->admin($request),403);
        $query = $this->leads($request);
        $board = [];
        if ($request->boolean('board')) {
            foreach (self::STAGES as $stage=>$title) {
                $board[$stage] = (clone $query)->where('stage',$stage)->latest('r.id')->paginate(10,['*'],$stage)->withQueryString();
            }
        }
        return $this->render($request,'requests',[
            'title'=>'مشتریان و درخواست‌ها','stages'=>self::STAGES,'board'=>$board,'advisors'=>$this->advisors(),
            'leads'=>$board ? null : $query->latest('r.id')->paginate(15)->withQueryString(),
        ]);
    }

    public function lead(Request $request,$id)
    {
        abort_unless($this->admin($request),403);
        $lead = $this->leads($request)->where('r.id',$id)->first();
        abort_unless($lead,404);
        return $this->render($request,'lead',[
            'title'=>'پرونده مشتری','lead'=>$lead,'stages'=>self::STAGES,'advisors'=>$this->advisors(),
            'events'=>DB::table('lead_events')->leftJoin('users','users.id','=','author_id')->where('lead_id',$id)
                ->select('lead_events.*','users.first_name','users.last_name')->latest('lead_events.id')->paginate(20),
            'amenities'=>Property::whereIn('id',json_decode($lead->amenities ?? '[]',true))->pluck('title')->implode('، '),
            'matches'=>ListingMatch::suggestions($lead),
        ]);
    }

    public function contacted(Request $request,$id)
    {
        abort_unless($this->admin($request),403);
        $data = $request->validate([
            'contacted'=>'required_without:stage|boolean','stage'=>['required_without:contacted',Rule::in(array_keys(self::STAGES))],
            'advisor_id'=>['nullable','integer',Rule::in($this->advisors()->pluck('id')->all())],
            'follow_at'=>'nullable|date_format:Y-m-d\\TH:i','note'=>'nullable|string|max:2000',
            'commission'=>'nullable|integer|min:0|max:999999999999999',
        ]);
        DB::transaction(function () use ($data,$id,$request) {
            $query = DB::table('property_requests')->where('id',$id);
            $lead = $query->lockForUpdate()->first();
            abort_unless($lead,404);
            $stage = $data['stage'] ?? ($request->boolean('contacted') ? ($lead->stage === 'new'?'contacted':$lead->stage) : 'new');
            $update = ['stage'=>$stage,'updated_at'=>now()];
            if (isset($data['contacted'])) $update['contacted_at'] = $request->boolean('contacted') ? now() : null;
            elseif ($stage === 'contacted' && !$lead->contacted_at) $update['contacted_at'] = now();
            if (array_key_exists('advisor_id',$data)) $update['advisor_id'] = $data['advisor_id'];
            if (array_key_exists('follow_at',$data)) $update['follow_at'] = $data['follow_at'] ? Carbon::parse($data['follow_at']) : null;
            if (in_array($stage,['won','lost'])) $update['follow_at'] = null;
            if ($stage !== 'won') $update['commission'] = null;
            elseif (array_key_exists('commission',$data)) $update['commission'] = $data['commission'];
            $query->update($update);
            DB::table('lead_events')->insert(['lead_id'=>$id,'stage'=>$stage,'author_id'=>$request->user()->id,
                'note'=>$data['note'] ?? (isset($data['contacted']) ? ($data['contacted']?'ثبت تماس':'بازگشت به صف تماس') : null),'created_at'=>now()]);
        });
        return back()->with('success','پیگیری مشتری ثبت شد.');
    }

    public function export(Request $request)
    {
        abort_unless($this->admin($request),403);
        $query = $this->leads($request);
        return response()->streamDownload(function () use ($query) {
            $file = fopen('php://output','w');
            fwrite($file,"\xEF\xBB\xBF");
            fputcsv($file,['کد','نام','موبایل','شهر','ملک','نوع','حداقل بودجه','حداکثر بودجه','سقف ودیعه','سقف اجاره ماهانه','محله','توضیحات','مرحله','پیگیری','مشاور','کمیسیون']);
            $query->orderBy('r.id')->chunk(250,function ($rows) use ($file) {
                foreach ($rows as $r) {
                    $follow = $r->follow_at ? \Morilog\Jalali\Jalalian::fromCarbon(Carbon::parse($r->follow_at))->format('Y/m/d H:i') : '';
                    $cells = [$r->id,$r->name,$r->mobile,$r->city,$r->category,$r->type,$r->min_budget,$r->max_budget,$r->max_deposit,$r->max_rent,$r->district,$r->requirements,self::STAGES[$r->stage],$follow,$r->advisor_id,$r->commission];
                    fputcsv($file,array_map(function ($cell) {
                        return preg_match('/^\s*[=+@-]/u',(string)$cell) ? "'".$cell : $cell;
                    },$cells),',','"','');
                }
            });
            fclose($file);
        },'requests.csv',['Content-Type'=>'text/csv; charset=UTF-8','Cache-Control'=>'private, no-store']);
    }

    public function visits(Request $request)
    {
        abort_unless($this->admin($request),403);
        $request->validate(['state'=>['nullable',Rule::in(array_keys(self::STATES))],'day'=>'nullable|date_format:Y-m-d']);
        $query = DB::table('estate_visits as v')->join('visit_slots as s','s.id','=','v.slot_id')
            ->join('property_requests as r','r.id','=','v.lead_id')->select('v.*','s.starts_at','s.advisor_id','r.name','r.mobile','r.listing_id');
        if ($request->filled('state')) $query->where('v.state',$request->state);
        if ($request->filled('day')) $query->whereDate('s.starts_at',$request->day);
        $free = DB::table('visit_slots')->where('available',true)->where('starts_at','>',now())->whereNotIn('id',DB::table('estate_visits')->whereNotNull('active_slot')->select('active_slot'));
        return $this->render($request,'visits',['title'=>'تقویم بازدیدها','advisors'=>$this->advisors()->keyBy('id'),
            'slots'=>$free->orderBy('starts_at')->limit(100)->get(),'states'=>self::STATES,
            'visits'=>$query->orderByRaw('CASE WHEN s.starts_at >= ? THEN 0 ELSE 1 END',[now()])->orderBy('s.starts_at')->paginate(20)->withQueryString()]);
    }

    public function slots(Request $request)
    {
        abort_unless($this->admin($request),403);
        $data = $request->validate(['advisor_id'=>['required','integer',Rule::in($this->advisors()->pluck('id')->all())],
            'day'=>'required|date_format:Y-m-d','start'=>'required|integer|between:0,23','end'=>'required|integer|gt:start|max:24']);
        $rows = [];
        for ($hour=$data['start']; $hour<$data['end']; $hour++) {
            $at = Carbon::parse($data['day'])->setTime($hour,0);
            if ($at->isFuture()) $rows[] = ['advisor_id'=>$data['advisor_id'],'starts_at'=>$at];
        }
        if (!$rows) return back()->withErrors(['day'=>'ساعت آینده را انتخاب کنید.']);
        $count = DB::table('visit_slots')->insertOrIgnore($rows);
        $count += DB::table('visit_slots')->where('advisor_id',$data['advisor_id'])->where('available',false)
            ->whereIn('starts_at',array_column($rows,'starts_at'))->update(['available'=>true]);
        return back()->with('success', $count.' زمان جدید ثبت شد.');
    }

    public function removeSlot(Request $request,$id)
    {
        abort_unless($this->admin($request),403);
        DB::transaction(function () use ($id) {
            $slot = DB::table('visit_slots')->where('id',$id)->lockForUpdate()->first();
            abort_unless($slot,404);
            if (DB::table('estate_visits')->where('active_slot',$id)->exists()) throw ValidationException::withMessages(['slot'=>'این ساعت رزرو شده است.']);
            DB::table('visit_slots')->where('id',$id)->update(['available'=>false]);
        });
        return back()->with('success','زمان از فهرست رزرو حذف شد.');
    }

    public function changeVisit(Request $request,$id)
    {
        abort_unless($this->admin($request),403);
        $data = $request->validate(['state'=>['required',Rule::in(array_keys(self::STATES))],'result'=>'nullable|string|max:1500','slot'=>'nullable|integer']);
        DB::transaction(function () use ($id,$data) {
            $query = DB::table('estate_visits')->where('id',$id);
            $visit = $query->lockForUpdate()->first();
            abort_unless($visit,404);
            $update = ['state'=>$data['state'],'result'=>$data['result'] ?? null,'updated_at'=>now()];
            if (in_array($data['state'],['rejected','cancelled'])) $update['active_slot'] = null;
            else {
                $target = $data['slot'] ?? $visit->slot_id;
                $slot = DB::table('visit_slots')->where('id',$target)->where('available',true)->lockForUpdate()->first();
                if (!$slot || ($target != $visit->slot_id && Carbon::parse($slot->starts_at)->isPast()) ||
                    DB::table('estate_visits')->where('active_slot',$target)->where('id','!=',$id)->lockForUpdate()->first()) {
                    throw ValidationException::withMessages(['slot'=>'بازه انتخاب‌شده آزاد نیست.']);
                }
                if ($data['state'] === 'confirmed') {
                    $listingId = DB::table('property_requests')->where('id',$visit->lead_id)->value('listing_id');
                    if (!Advertising::published()->where('exp_date','>',$slot->starts_at)->whereKey($listingId)->exists()) {
                        throw ValidationException::withMessages(['slot'=>'ملک در زمان انتخابی فعال نیست.']);
                    }
                    if (Carbon::parse($slot->starts_at)->isPast()) throw ValidationException::withMessages(['slot'=>'زمان بازدید گذشته است.']);
                }
                if ($data['state']==='done' && Carbon::parse($slot->starts_at)->isFuture()) throw ValidationException::withMessages(['state'=>'زمان بازدید هنوز نرسیده است.']);
                $update['slot_id'] = $update['active_slot'] = $target;
                DB::table('property_requests')->where('id',$visit->lead_id)->update(['advisor_id'=>$slot->advisor_id,'updated_at'=>now()]);
            }
            $query->update($update);
        },3);
        return back()->with('success','بازدید به‌روز شد.');
    }

    public function insights(Request $request)
    {
        abort_unless($this->admin($request),403);
        $request->validate(['from'=>'nullable|date_format:Y-m-d','to'=>'nullable|date_format:Y-m-d']);
        $to = $request->filled('to') ? Carbon::parse($request->to)->startOfDay() : today();
        $from = $request->filled('from') ? Carbon::parse($request->from)->startOfDay() : $to->copy()->subDays(29);
        if ($from > $to || $from->diffInDays($to)>365) return redirect('/dashboard/insights')->withErrors(['from'=>'بازه باید بین ۱ و ۳۶۶ روز باشد.']);
        $range = [$from,$to->copy()->endOfDay()];
        $events = DB::table('estate_events')->whereBetween('created_at',$range)->selectRaw('DATE(created_at) as day, kind, COUNT(*) as total')->groupByRaw('DATE(created_at), kind')->get();
        $days = [];
        for ($day=$from->copy();$day<=$to;$day->addDay()) $days[$day->toDateString()] = ['view'=>0,'phone'=>0];
        foreach ($events as $event) $days[$event->day][$event->kind] = (int)$event->total;
        $hour = DB::connection()->getDriverName()==='sqlite' ? "strftime('%H',created_at)" : 'HOUR(created_at)';
        $slots = DB::table('estate_events')->where('kind','view')->whereBetween('created_at',$range)
            ->selectRaw("DATE(created_at) as day, $hour as bucket, COUNT(*) as total")->groupByRaw("DATE(created_at), $hour")->get();
        $heat = array_fill(0,7,array_fill(0,24,0));
        foreach ($slots as $slot) $heat[(Carbon::parse($slot->day)->dayOfWeek+1)%7][(int)$slot->bucket] += (int)$slot->total;
        $leads = DB::table('property_requests')->whereBetween('created_at',$range);
        $counts = (clone $leads)->selectRaw('stage,COUNT(*) as total')->groupBy('stage')->pluck('total','stage');
        $team = (clone $leads)->selectRaw("advisor_id, COUNT(*) as total, SUM(CASE WHEN stage='won' THEN 1 ELSE 0 END) as wins, SUM(commission) as fees")->groupBy('advisor_id')->get();
        $reports = DB::table('listing_reports')->whereNull('resolved_at')->latest('id')->paginate(15)->withQueryString();
        $categories = Advertising::published()->join('categories','categories.id','=','advertisings.category_id')
            ->selectRaw('categories.title, COUNT(*) as total')->groupBy('categories.title')->pluck('total','title');
        return $this->render($request,'insights',compact('days','heat','from','to','counts','team','reports','categories')+[
            'title'=>'تحلیل و گزارش‌ها','advisors'=>$this->advisors()->keyBy('id'),'stages'=>self::STAGES,
            'visits'=>DB::table('estate_visits')->whereBetween('created_at',$range)->count(),
        ]);
    }

    public function resolve(Request $request,$id)
    {
        abort_unless($this->admin($request),403);
        DB::table('listing_reports')->where('id',$id)->update(['resolved_at'=>now()]);
        return back()->with('success','گزارش بررسی شد.');
    }
}
