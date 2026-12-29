<?php
namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\{Advertising,User};
use App\Support\EstateSeo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EstatePanelController extends Controller
{
    public function redirectAdmin(Request $request)
    {
        abort_unless((int)$request->user()->is_admin===1,403);
        return redirect('/dashboard');
    }
    private function admin(Request $request)
    {
        $admin=$request->is('dashboard') || $request->is('dashboard/*');
        abort_if($admin && (int)$request->user()->is_admin!==1,403);
        return $admin;
    }
    private function ads($admin)
    {
        $query=Advertising::query();
        if(!$admin)$query->where('user_id',auth()->id());
        return $query;
    }
    private function render(Request $request,$view,array $data=[])
    {
        $admin=$this->admin($request);
        if($request->header('X-Inertia'))return \Inertia\Inertia::location($request->fullUrl());
        return view('estate.panel.'.$view,array_merge(['admin'=>$admin,'brand'=>EstateSeo::settings()['COMPANY_NAME']??'خانه‌نو','user'=>$request->user()],$data));
    }
    public function index(Request $request)
    {
        $admin=$this->admin($request);$base=$this->ads($admin);
        $stats=['all'=>(clone $base)->count(),'active'=>(clone $base)->where('status',1)->where('exp_date','>=',now())->count(),'pending'=>(clone $base)->where('status',0)->count(),'fourth'=>$admin?User::count():DB::table('ads_book_marks')->where('user_id',auth()->id())->count()];
        if ($admin) {
            $stats['requests'] = DB::table('property_requests')->selectRaw(
                'COUNT(*) as total, COUNT(*) - COUNT(contacted_at) as pending, COUNT(CASE WHEN created_at >= ? THEN 1 END) as weekly',
                [today()->subDays(6)]
            )->first();
        }
        $ads=(clone $base)->with(['category','province','type'])->latest()->limit(5)->get();
        $messages=DB::table('messages')->where('user_id',auth()->id())->latest()->limit(4)->get();
        $tickets=DB::table('tickets');if(!$admin)$tickets->where('user_id',auth()->id());
        $openTickets=$tickets->where('status','!=','deactive')->count();
        $today = today();
        $daily = (clone $base)->whereBetween('created_at', [$today->copy()->subDays(13), now()])
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total,
                SUM(CASE WHEN status = 1 AND exp_date >= ? THEN 1 ELSE 0 END) as live_count,
                SUM(CASE WHEN request_consultant = 1 THEN 1 ELSE 0 END) as requests', [now()])
            ->groupByRaw('DATE(created_at)')->get()->keyBy('day');
        $activity = [];
        for ($i = 13; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i)->toDateString();
            $activity[] = [
                'date' => $date,
                'count' => (int) ($daily[$date]->total ?? 0),
                'active' => (int) ($daily[$date]->live_count ?? 0),
                'requests' => (int) ($daily[$date]->requests ?? 0),
            ];
        }
        return $this->render($request,'overview',compact('stats','ads','messages','openTickets','activity')+['title'=>$admin?'نمای کلی مدیریت':'خانهٔ من']);
    }
    public function propertyRequests(Request $request)
    {
        abort_unless($this->admin($request), 403);
        $request->validate(['state'=>'nullable|in:pending,contacted']);
        $query = DB::table('property_requests as r')
            ->join('cities', 'cities.id', '=', 'r.city_id')
            ->join('categories', 'categories.id', '=', 'r.category_id')
            ->select('r.*','cities.title as city','categories.title as category');
        if ($request->state === 'pending') $query->whereNull('r.contacted_at');
        if ($request->state === 'contacted') $query->whereNotNull('r.contacted_at');
        return $this->render($request,'requests',[
            'title'=>'درخواست‌های ملک',
            'leads'=>$query->orderByDesc('r.id')->paginate(15)->withQueryString(),
        ]);
    }

    public function contacted(Request $request, $id)
    {
        abort_unless($this->admin($request), 403);
        $request->validate(['contacted'=>'required|boolean']);
        $query = DB::table('property_requests')->where('id',$id);
        abort_unless($query->exists(), 404);
        $query->update(['contacted_at'=>$request->boolean('contacted') ? now() : null,'updated_at'=>now()]);
        return back()->with('success','وضعیت پیگیری درخواست ثبت شد.');
    }

    public function label(Request $request, $id)
    {
        abort_unless($this->admin($request), 403);
        $data = $request->validate(['label'=>'required|in:is_vip,is_certified','enabled'=>'required|boolean']);
        $ad = Advertising::findOrFail($id);
        $ad->{$data['label']} = $request->boolean('enabled');
        $ad->save();
        return back()->with('success','برچسب آگهی به‌روزرسانی شد.');
    }

    public function listings(Request $request)
    {
        $admin=$this->admin($request);
        $request->validate(['q'=>'nullable|string|max:120','state'=>['nullable',Rule::in(['active','pending','expired','paused','featured','certified'])]]);
        $query=$this->ads($admin)->with(['category','province','type']);
        if($request->filled('q'))$query->where(function($q)use($request){$q->where('title','like','%'.$request->q.'%')->orWhere('description','like','%'.$request->q.'%');});
        if($request->state==='active')$query->where('status',1)->where('exp_date','>=',now());
        if($request->state==='pending')$query->where('status',0);
        if($request->state==='paused')$query->where('status',2);
        if($request->state==='featured')$query->where('is_vip',1);
        if($request->state==='certified')$query->where('is_certified',1);
        if($request->state==='expired')$query->where('exp_date','<',now());
        $ads=$query->latest()->paginate(12)->withQueryString();
        return $this->render($request,'listings',compact('ads')+['title'=>$admin?'مدیریت آگهی‌ها':'آگهی‌های من']);
    }
    public function edit(Request $request,$id)
    {
        $admin=$this->admin($request);
        $ad=$this->ads($admin)->with(['category','province'])->findOrFail($id);
        // Admin create and edit must use the same full AdsForm component.
        if($admin)return redirect()->route('dashboard.ads.edit-form',$id);
        return $this->render($request,'edit',compact('ad')+['title'=>'ویرایش آگهی']);
    }
    public function update(Request $request,$id)
    {
        $admin=$this->admin($request);$ad=$this->ads($admin)->findOrFail($id);
        foreach(['amount','area','rooms','floor'] as $field) if($request->filled($field)) $request->merge([$field=>convertNumbers((string)$request->input($field),false)]);
        $data=$request->validate(['title'=>'required|string|max:150','description'=>'required|string|max:5000','address'=>'required|string|max:255','amount'=>'nullable|integer|min:0|max:999999999999999','area'=>'nullable|numeric|min:1|max:10000000','rooms'=>'nullable|integer|min:0|max:100','floor'=>'nullable|integer|min:-10|max:200','agreement_amount'=>'nullable|boolean','show_info'=>'nullable|boolean']);
        $data['agreement_amount']=$request->boolean('agreement_amount');$data['show_info']=$request->boolean('show_info');
        if($data['agreement_amount'])$data['amount']=null;
        if (!$admin) {
            $data['status'] = (int)$ad->status === 2 ? 2 : 0;
            $ad->is_certified = false;
        }
        $data['meta']=\Illuminate\Support\Str::limit(strip_tags($data['description']),150,'');
        DB::transaction(function() use($ad,$data) {
            $ad->update($data);
            foreach(['area'=>['متراژ',' متر مربع'],'rooms'=>['اتاق خواب',' اتاق'],'floor'=>['طبقه','']] as $key=>$label) {
                $value=$data[$key]??null;
                $info=DB::table('advertisig_infos')->where('advertisig_id',$ad->id)->where('key',$key)->first();
                if($value===null || $value==='') { if($info) DB::table('advertisig_infos')->where('id',$info->id)->delete(); continue; }
                DB::table('advertisig_infos')->updateOrInsert(['advertisig_id'=>$ad->id,'key'=>$key],['name'=>$label[0],'value'=>$value.$label[1],'updated_at'=>now(),'created_at'=>$info->created_at??now()]);
            }
        });
        return back()->with('success',$admin || (int)$ad->status === 2 ? 'تغییرات آگهی ذخیره شد.' : 'تغییرات ذخیره شد؛ آگهی دوباره بررسی می‌شود.');
    }
    public function status(Request $request,$id)
    {
        abort_unless($this->admin($request),403);
        $data=$request->validate(['status'=>['required',Rule::in([0,1,2])]]);
        $ad=Advertising::findOrFail($id);
        if((int)$data['status']===1 && ($ad->extraData->payment_required??false))return back()->withErrors(['status'=>'هزینه این آگهی هنوز تعیین تکلیف نشده است؛ پیش از انتشار باید تسویه بررسی شود.']);
        if((int)$data['status']===1 && \Carbon\Carbon::parse($ad->exp_date)->isPast())return back()->withErrors(['status'=>'مهلت نمایش این آگهی به پایان رسیده است.']);
        $ad->update(['status'=>(int)$data['status']]);
        return back()->with('success','وضعیت آگهی به‌روزرسانی شد.');
    }
    public function saved(Request $request)
    {
        $ads=EstateController::published()->with(['category','province','type'])->whereHas('bookmarks',function($q){$q->where('user_id',auth()->id());})->latest()->paginate(9);
        return $this->render($request,'saved',compact('ads')+['title'=>'نشان‌شده‌های من']);
    }
    public function mobile(Request $request)
    {
        return $this->render($request,'mobile',['title'=>'تغییر شماره همراه']);
    }

    public function changeMobile(Request $request)
    {
        if ($request->filled('code')) {
            $pending = $request->session()->get('pending_mobile');
            if (!$pending || $pending['until'] < time() || $pending['user'] !== $request->user()->id) {
                $request->session()->forget('pending_mobile');
                return back()->withErrors(['code'=>'مهلت تأیید پایان یافته است. شماره را دوباره وارد کنید.']);
            }
            if (!\Hash::check((string)$request->validate(['code'=>'required|digits:6'])['code'],$pending['hash'])) {
                return back()->withErrors(['code'=>'کد واردشده معتبر نیست.']);
            }
            if (User::where('mobile',$pending['number'])->exists()) {
                $request->session()->forget('pending_mobile');
                return back()->withErrors(['mobile'=>'شماره قبلاً ثبت شده است.']);
            }
            $request->user()->forceFill(['mobile'=>$pending['number']])->save();
            $request->session()->forget('pending_mobile');
            return redirect()->route('user.profile.show')->with('success','شماره همراه تغییر کرد.');
        }
        $mobile = $request->validate(['mobile'=>['required','digits:11',new \App\Rules\CheckMobileNumberFormat(),'unique:users,mobile']])['mobile'];
        $code = (string)random_int(100000,999999);
        $request->user()->notify(new \App\Notifications\SMSNotification($mobile,'کد تأیید تغییر شماره همراه: '.$code));
        $request->session()->put('pending_mobile',['number'=>$mobile,'hash'=>\Hash::make($code),'user'=>$request->user()->id,'until'=>time()+180]);
        return redirect('/confirmphone');
    }

    public function profile(Request $request)
    {
        return $this->render($request,'profile',['title'=>'حساب کاربری']);
    }
    public function saveProfile(Request $request)
    {
        $data=$request->validate(['first_name'=>'required|string|max:100','last_name'=>'required|string|max:100','email'=>['nullable','email','max:191',Rule::unique('users','email')->ignore(auth()->id())]]);
        if(array_key_exists('email',$data) && $data['email']!==$request->user()->email)$data['email_verified_at']=null;
        $request->user()->forceFill($data)->save();
        return back()->with('success','اطلاعات حساب شما ذخیره شد.');
    }
    public function users(Request $request)
    {
        abort_unless($this->admin($request),403);$request->validate(['q'=>'nullable|string|max:100']);
        $query=User::query();
        if($request->filled('q'))$query->where(function($q)use($request){$q->where('first_name','like','%'.$request->q.'%')->orWhere('last_name','like','%'.$request->q.'%')->orWhere('mobile','like','%'.$request->q.'%');});
        return $this->render($request,'users',['title'=>'کاربران سامانه','users'=>$query->latest()->paginate(15)->withQueryString()]);
    }
    public function wallet(Request $request)
    {
        $transactions=DB::table('transactions')->where('user_id',auth()->id())->latest()->paginate(15);
        return $this->render($request,'wallet',compact('transactions')+['title'=>'تراکنش‌های من']);
    }
    public function tickets(Request $request)
    {
        $admin=$this->admin($request);$query=DB::table('tickets');if(!$admin)$query->where('user_id',auth()->id());
        return $this->render($request,'tickets',['title'=>'پشتیبانی و گفتگوها','tickets'=>$query->latest()->paginate(15)]);
    }
    public function ticket(Request $request,$id)
    {
        $admin=$this->admin($request);$query=DB::table('tickets')->where('id',$id);if(!$admin)$query->where('user_id',auth()->id());
        $ticket=$query->first();abort_unless($ticket,404);
        $messages=DB::table('ticket_messages')->where('ticket_id',$id)->orderBy('id')->get();
        return $this->render($request,'ticket',compact('ticket','messages')+['title'=>$ticket->subject]);
    }
    public function createTicket(Request $request)
    {
        $data=$request->validate(['subject'=>'required|string|min:3|max:150','message'=>'required|string|max:5000','department'=>['required',Rule::in(['management','sale','accounting'])],'priority'=>['required',Rule::in(['low','medium','much'])]]);
        $id=DB::transaction(function()use($data){$now=now();$id=DB::table('tickets')->insertGetId(['user_id'=>auth()->id(),'subject'=>$data['subject'],'department'=>$data['department'],'priority'=>$data['priority'],'status'=>'pending','created_at'=>$now,'updated_at'=>$now]);DB::table('ticket_messages')->insert(['ticket_id'=>$id,'user_id'=>auth()->id(),'message'=>$data['message'],'is_support'=>false,'created_at'=>$now,'updated_at'=>$now]);return $id;});
        return redirect('/user/tickets/'.$id)->with('success','درخواست پشتیبانی ثبت شد.');
    }
    public function reply(Request $request,$id)
    {
        $admin=$this->admin($request);$data=$request->validate(['message'=>'required|string|max:5000']);
        DB::transaction(function()use($request,$admin,$data,$id){$query=DB::table('tickets')->where('id',$id);if(!$admin)$query->where('user_id',auth()->id());$ticket=$query->lockForUpdate()->first();abort_unless($ticket,404);abort_if($ticket->status==='deactive',422,'این گفتگو بسته شده است.');DB::table('ticket_messages')->insert(['ticket_id'=>$id,'user_id'=>auth()->id(),'is_support'=>$admin,'message'=>$data['message'],'created_at'=>now(),'updated_at'=>now()]);DB::table('tickets')->where('id',$id)->update(['status'=>$admin?'admin_res':'user_res','is_read'=>false,'updated_at'=>now()]);});
        return back()->with('success','پیام شما ارسال شد.');
    }
}
