<?php
namespace App\Http\Controllers\Front;

use App\Models\{Advertising,City,Setting};
use App\Support\{EstateSearch,EstateSeo,EstateSms};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EstatePreferenceController extends EstatePanelController
{
    public function saveSearch(Request $request)
    {
        $data = $request->validate(EstateSearch::RULES+['name'=>'required|string|max:80']);
        $name = $data['name'];
        unset($data['name']);
        $filters = array_filter($data,function ($value) { return $value!==null && $value!==''; });
        if (!$filters) return back()->withErrors(['q'=>'حداقل یک فیلتر انتخاب کنید.']);
        if (DB::table('estate_searches')->where('user_id',auth()->id())->count()>=20) return back()->withErrors(['q'=>'حداکثر ۲۰ جستجو قابل ذخیره است.']);
        DB::table('estate_searches')->insert(['user_id'=>auth()->id(),'name'=>$name,'filters'=>json_encode($filters),'created_at'=>now(),'updated_at'=>now()]);
        return redirect('/user/saved')->with('success','جستجو و اعلان ملک جدید فعال شد.');
    }

    public function changeSearch(Request $request,$id)
    {
        $query=DB::table('estate_searches')->where('user_id',auth()->id())->where('id',$id);
        abort_unless($query->exists(),404);
        if ($request->isMethod('delete')) $query->delete();
        else $query->update($request->validate(['notify'=>'required|boolean'])+['updated_at'=>now()]);
        return back()->with('success','جستجو به‌روز شد.');
    }

    public function consent(Request $request)
    {
        $request->validate(['estate_sms'=>'required|boolean']);
        $request->user()->forceFill(['estate_sms'=>$request->boolean('estate_sms')])->save();
        return back()->with('success','تنظیمات پیامک ذخیره شد.');
    }

    public function area(Request $request,$city,$district=null)
    {
        $city=City::findOrFail($city);
        $q=Advertising::published()->where('city_id',$city->id);
        $districts=(clone $q)->whereNotNull('district')->where('district','!=','')->distinct()->pluck('district');
        if ($district!==null) $q->where('district',$district);
        $ads=$q->with(['type','category','province'])->latest()->paginate(12);
        abort_if($ads->isEmpty(),404);
        $seo=EstateSeo::make();
        $seo['schema']['@type']='CollectionPage';
        $seo['schema']['name']=$seo['title']='خرید، فروش، رهن و اجاره ماهانه ملک در '.trim($district.' '.$city->title);
        $seo['schema']['description']=$seo['description']='مشاهده قیمت، مشخصات و امکان بازدید از '.$ads->total().' آگهی فعال در '.trim($district.' '.$city->title);
        return view('estate.area',compact('city','districts','district','ads','seo'));
    }

    public function settings(Request $request)
    {
        abort_unless($this->admin($request),403);
        return $this->render($request,'preferences',['title'=>'تنظیمات سایت و پیامک','settings'=>EstateSeo::settings(),
            'templates'=>EstateSms::templates(),'paths'=>DB::table('estate_paths')->latest('updated_at')->paginate(30)]);
    }

    public function saveSettings(Request $request)
    {
        abort_unless($this->admin($request),403);
        $rules=['ESTATE_COLOR'=>'required|regex:/^#[A-Fa-f0-9]{6}$/D','ESTATE_FONT'=>'required|in:Estate,Tahoma,Arial',
            'ESTATE_FORMAT'=>'required|in:original,webp,avif','ESTATE_MARK'=>'required|boolean',
            'logo'=>'nullable|image|mimes:png,jpg,jpeg|max:1024|dimensions:max_width=1200,max_height=1200'];
        foreach (EstateSms::templates() as $key=>$label) {
            $rules['SMS_'.$key]='required|string|max:240';
            $rules['SEND_'.$key]='required|boolean';
        }
        $values=$request->validate($rules);
        unset($values['logo']);
        if ($request->hasFile('logo')) $values['ESTATE_LOGO']=$request->file('logo')->store('branding','public');
        elseif ($request->boolean('clear_logo')) Setting::where('key','ESTATE_LOGO')->delete();
        foreach ($values as $key=>$value) Setting::updateOrCreate(['key'=>$key],['value'=>$value]);
        cache()->forget('configs');
        return back()->with('success','تنظیمات ذخیره شد.');
    }

    public function redirectPath(Request $request)
    {
        abort_unless($this->admin($request),403);
        $rules=['required','string','max:180','regex:~^/[\pL\pN/_\-\.\x{200C}]*$~uD','not_regex:~//|\.\.|^/(?:user|dashboard|api|logout|login)(?:/|$)~i'];
        $data=$request->validate(['source'=>$rules,'target'=>array_merge($rules,['different:source'])]);
        $source=rtrim($data['source'],'/');
        $target=rtrim($data['target'],'/') ?: '/';
        if (!$source || $source===$target || DB::table('estate_paths')->where('source',$target)->whereNotNull('target')->exists()
            || DB::table('estate_paths')->where('target',$source)->exists()) return back()->withErrors(['source'=>'زنجیره یا حلقه تغییر مسیر مجاز نیست.']);
        DB::table('estate_paths')->updateOrInsert(['source'=>$source],['target'=>$target,'updated_at'=>now()]);
        return back()->with('success','تغییر مسیر برای نشانی یافت‌نشده ذخیره شد.');
    }

    public function removePath(Request $request,$id)
    {
        abort_unless($this->admin($request),403);
        DB::table('estate_paths')->where('id',$id)->delete();
        return back()->with('success','نشانی حذف شد.');
    }
}
