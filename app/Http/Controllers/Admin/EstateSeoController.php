<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Advertising,Setting};
use App\Support\EstateSeo;
use Illuminate\Http\Request;
class EstateSeoController extends Controller {
    private function authorizeAdmin() { abort_unless(auth()->user() && auth()->user()->is_admin==1,403); }
    public function edit(Request $request) {
        $this->authorizeAdmin();
        if($request->header('X-Inertia')) return \Inertia\Inertia::location($request->fullUrl());
        return view('estate.admin',['settings'=>EstateSeo::settings(),'ads'=>Advertising::latest()->paginate(20),'seo'=>array_merge(EstateSeo::make(),['title'=>'مدیریت سئو','noindex'=>true]),'admin'=>true,'brand'=>EstateSeo::settings()['COMPANY_NAME']??'خانه‌نو','user'=>$request->user(),'title'=>'مدیریت سئو']);
    }
    public function update(Request $request) {
        $this->authorizeAdmin();
        $values=$request->validate(['SEO_HOME_TITLE'=>'nullable|string|max:180','SEO_HOME_DESCRIPTION'=>'nullable|string|max:250','SEO_SOCIAL_IMAGE'=>'nullable|url|max:250']);
        foreach($values as $key=>$value) { if($value===null) Setting::where('key',$key)->delete(); else Setting::updateOrCreate(['key'=>$key],['value'=>$value]); }
        cache()->forget('configs');
        return back()->with('success','تنظیمات سئو ذخیره شد.');
    }
    public function listing(Request $request,$id) {
        $this->authorizeAdmin();
        $values=$request->validate(['seo_title'=>'nullable|string|max:180','seo_description'=>'nullable|string|max:500','seo_image'=>'nullable|url|max:500','seo_noindex'=>'nullable|boolean']);
        $ad=Advertising::findOrFail($id);
        $ad->forceFill(array_merge($values,['seo_noindex'=>$request->boolean('seo_noindex')]))->save();
        return back()->with('success','سئوی آگهی ذخیره شد.');
    }
}
