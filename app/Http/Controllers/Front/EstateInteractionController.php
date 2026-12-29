<?php
namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Advertising;
use App\Support\EstateSeo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EstateInteractionController extends Controller
{
    public function inquiry(Request $request, $id)
    {
        if (is_string($request->mobile)) $request->merge(['mobile'=>convertNumbers($request->mobile,false)]);
        $data = $request->validate([
            'name'=>'required|string|max:100','mobile'=>'required|string|regex:/^09[0-9]{9}$/D',
            'sms_consent'=>'nullable|boolean','intent'=>'required|in:visit,call','slot'=>'nullable|required_if:intent,visit|integer',
        ]);
        DB::transaction(function () use ($id,$data) {
            $ad = Advertising::published()->lockForUpdate()->findOrFail($id);
            abort_unless($ad->city_id && $ad->category_id, 422);
            $slot = null;
            if ($data['intent'] === 'visit') {
                $slot = DB::table('visit_slots')->where('available',true)->where('id',$data['slot'])->where('starts_at','>',now())
                    ->where('starts_at','<',$ad->exp_date)->lockForUpdate()->first();
                if (!$slot || DB::table('estate_visits')->where('active_slot',$slot->id)->lockForUpdate()->first()) {
                    throw ValidationException::withMessages(['slot'=>'این زمان دیگر آزاد نیست. زمان دیگری انتخاب کنید.']);
                }
            }
            $lead = DB::table('property_requests')->insertGetId([
                'listing_id'=>$ad->id,'name'=>$data['name'],'mobile'=>$data['mobile'],'advisor_id'=>$slot->advisor_id ?? null,
                'city_id'=>$ad->city_id,'category_id'=>$ad->category_id,'type_id'=>$ad->type_id,
                'requirements'=>($slot?'درخواست بازدید: ':'درخواست تماس: ').$ad->title,'created_at'=>now(),'updated_at'=>now(),
            ]);
            if ($slot) DB::table('estate_visits')->insert(['sms_consent'=>!empty($data['sms_consent']),'lead_id'=>$lead,'slot_id'=>$slot->id,'active_slot'=>$slot->id,'created_at'=>now(),'updated_at'=>now()]);
        });
        return redirect(route('advertisingShow',$id).'#inquiry')->with('inquiry','درخواست ثبت شد. برای هماهنگی نهایی با شما تماس می‌گیریم.');
    }

    public function report(Request $request,$id)
    {
        Advertising::published()->findOrFail($id);
        $data = $request->validate(['reason'=>'required|string|max:500']);
        DB::table('listing_reports')->insert($data+['listing_id'=>$id,'created_at'=>now()]);
        return redirect(route('advertisingShow',$id).'#inquiry')->with('inquiry','گزارش برای بررسی به مدیر ارسال شد.');
    }

    public function event(Request $request)
    {
        $data = $request->validate(['kind'=>'required|in:view,phone','listing_id'=>'nullable|required_if:kind,view|integer']);
        if (isset($data['listing_id'])) Advertising::published()->findOrFail($data['listing_id']);
        DB::table('estate_events')->insert($data+['created_at'=>now()]);
        return response()->noContent();
    }

    public function hints(Request $request)
    {
        $term = $request->validate(['q'=>'required|string|min:2|max:120'])['q'];
        return response()->json(Advertising::published()->where(function ($query) use ($term) {
            $query->where('title','like','%'.$term.'%')->orWhere('address','like','%'.$term.'%')->orWhere('district','like','%'.$term.'%');
        })->latest()->limit(8)->pluck('title'));
    }

    public function compare(Request $request)
    {
        $request->validate(['ids'=>'nullable|array|max:4','recent'=>'nullable|boolean','ids.*'=>'distinct|integer|min:1']);
        $ads = Advertising::published()->whereIn('id',$request->input('ids') ?? [])->with(['info','city','category','type'])->get();
        $ids = $request->input('ids') ?? [];
        $ads = $ads->sortBy(function ($ad) use ($ids) { return array_search($ad->id,$ids); })->values();
        $seo = EstateSeo::make();
        $seo['title'] = $request->boolean('recent') ? 'بازدیدهای اخیر' : 'مقایسه املاک';
        $seo['schema']['name'] = $seo['title'];
        $seo['noindex'] = true;
        return view('estate.compare',compact('ads','seo'));
    }

    public function tools()
    {
        $seo = EstateSeo::make();
        $seo['title'] = 'ماشین حساب املاک | '.$seo['brand'];
        $seo['schema']['name'] = $seo['title'];
        $seo['description'] = $seo['schema']['description'] = 'محاسبه اقساط وام، قیمت هر متر، هزینه ساخت و توان خرید ملک.';
        $seo['canonical'] = url('/property-tools');
        return view('estate.tools',compact('seo'));
    }
}
