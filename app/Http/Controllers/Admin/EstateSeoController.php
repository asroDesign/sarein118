<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Advertising,Setting};
use App\Support\{EstateHome,EstateSeo};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Storage};
use Illuminate\Support\Str;
class EstateSeoController extends Controller {
    private function authorizeAdmin() { abort_unless(auth()->user() && auth()->user()->is_admin==1,403); }
    public function edit(Request $request) {
        $this->authorizeAdmin();
        if($request->header('X-Inertia')) return \Inertia\Inertia::location($request->fullUrl());
        return view('estate.admin',['settings'=>EstateSeo::settings(),'ads'=>Advertising::latest()->paginate(20),'seo'=>array_merge(EstateSeo::make(),['title'=>'مدیریت سئو','noindex'=>true]),'admin'=>true,'brand'=>EstateSeo::settings()['COMPANY_NAME']??'خانه‌نو','user'=>$request->user(),'title'=>'مدیریت سئو']);
    }
    public function update(Request $request) {
        $this->authorizeAdmin();
        $values=$request->validate(['ESTATE_PUBLIC_PHONE'=>'nullable|string|regex:/^09[0-9]{9}$/D','SEO_HOME_TITLE'=>'nullable|string|max:180','SEO_HOME_DESCRIPTION'=>'nullable|string|max:250','SEO_SOCIAL_IMAGE'=>'nullable|url|max:250']);
        if ($request->has('blocks')) {
            $allowed = \Illuminate\Validation\Rule::in(array_keys(EstateHome::BLOCKS));
            $layout = $request->validate(['blocks'=>'required|array','blocks.*'=>['distinct',$allowed],
                'visible'=>'nullable|array','visible.*'=>[$allowed]]);
            $values['ESTATE_BLOCKS'] = implode(',',$layout['blocks']);
            $values['ESTATE_VISIBLE'] = implode(',',array_unique(array_merge(EstateHome::REQUIRED,$layout['visible'] ?? [])));
        }
        foreach($values as $key=>$value) { if($value===null) Setting::where('key',$key)->delete(); else Setting::updateOrCreate(['key'=>$key],['value'=>$value]); }
        cache()->forget('configs');
        return back()->with('success','تنظیمات سئو ذخیره شد.');
    }
    public function listing(Request $request,$id) {
        $this->authorizeAdmin();
        $values=$request->validate(['seo_title'=>'nullable|string|max:180','seo_description'=>'nullable|string|max:500','seo_image'=>'nullable|url|max:500','seo_noindex'=>'nullable|boolean']);
        $media = $request->validate([
            'tour_url'=>['nullable','url','regex:/^https:\/\//i','max:500'],
            'video'=>'nullable|file|mimetypes:video/mp4|max:51200',
            'remove_video'=>'nullable|boolean',
        ]);
        $values['seo_noindex'] = $request->boolean('seo_noindex');
        if (array_key_exists('tour_url',$media)) $values['tour_url'] = $media['tour_url'];
        $path = null;
        if ($request->hasFile('video')) {
            $path = $request->file('video')->storeAs('listing-videos',Str::uuid().'.mp4','public');
            if (!$path) return back()->withErrors(['video'=>'ذخیره ویدئو انجام نشد.']);
            $values['video_path'] = $path;
        } elseif ($request->boolean('remove_video')) {
            $values['video_path'] = null;
        }
        try {
            $old = DB::transaction(function () use ($id,$values) {
                $ad = Advertising::lockForUpdate()->findOrFail($id);
                $old = $ad->video_path;
                $ad->forceFill($values)->save();
                return $old;
            });
        } catch (\Throwable $e) {
            if ($path) Storage::disk('public')->delete($path);
            throw $e;
        }
        if ($old && array_key_exists('video_path',$values)) Storage::disk('public')->delete($old);
        return back()->with('success','سئوی آگهی ذخیره شد.');
    }
}
