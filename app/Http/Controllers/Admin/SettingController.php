<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Intervention\Image\ImageManagerStatic as Image;

class SettingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user->is_admin==1) throw new UnauthorizedHttpException('', 'You do not have permission to access this section.');
        return Inertia::render('Dashboard/Settings/SettingsMain');
    }
    public function main_index()
    {
        $user = Auth::user();
        if (!$user->is_admin==1) throw new UnauthorizedHttpException('', 'You do not have permission to access this section.');
        return Inertia::render('Dashboard/Settings/SettingsMain');
    }

    public function update(Request $request)
    {
//        dd($request->all());
        $user = Auth::user();
        if (!$user->is_admin==1) {
            throw new UnauthorizedHttpException('', 'You do not have permission to access this section.');
        }

        $request->validate([
            'COMPANY_LOGO' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        if ($request->boolean('deleteLogo')) {
            $setting = Setting::where('key', 'COMPANY_LOGO')->first();
            if ($setting && \Illuminate\Support\Str::contains($setting->value, '/files/')) {
                Storage::disk('uploads')->delete(str_replace('/files/', '', parse_url($setting->value, PHP_URL_PATH)));
            }
            if ($setting) $setting->update(['value' => '']);
        }
        if ($request->hasFile('COMPANY_LOGO')) {
            $file =self::upload($request->file('COMPANY_LOGO'),'COMPANY_LOGO',$user->id,'settings/logo');
            if ($file) {
                Setting::updateOrCreate(['key'=>'COMPANY_LOGO'],['value' => url('files/' . $file)]);
                $source = Storage::disk('uploads')->path($file);
                $favoriteDirectory = public_path('images/fav');
                if (!is_dir($favoriteDirectory)) @mkdir($favoriteDirectory, 0755, true);
                foreach (['32x32','57x57','72x72','96x96','144x144','192x192','512x512'] as $size){
                    $e=explode('x',$size);
                    try {
                        Image::make($source)->fit((int)$e[0], (int)$e[1])->save($favoriteDirectory . '/' . $size.'.'.$request->file('COMPANY_LOGO')->getClientOriginalExtension());
                    } catch (\Throwable $exception) {
                        report($exception);
                    }
                }
            }
        }
        $future=array();
        if (array_key_exists('FUTURE',$request->all()) && is_array($request['FUTURE'])){
            foreach ($request['FUTURE']['name'] as $key=>$value)
            {
                $file=null;
                if ($request->hasFile('FUTURE.icon.'.$key)) {
                    $file =url('files') . '/' .self::upload($request->file('FUTURE.icon.'.$key),'FUTURE',$user->id,'settings/uploads');
                }
                $future['name'][$key]=$value;
                $future['value'][$key]=$value;
                $future['icon'][$key]=$file;
            }
            Setting::updateOrCreate(
                ['key'=>'FUTURE'],
                ['value' => json_encode($future), 'name'=>''
                ]
            );
        }
        foreach ($request->except(['COMPANY_LOGO'])  as $k=>$v)
        {
            if ($request->hasFile($k)) {
                $file=self::upload($request->file($k),$k,$user->id,'settings/uploads');
                 Setting::updateOrCreate(['key'=>$k],['value' => url('files') . '/' . $file]);
            }
        }
//        dd($request->all());
        foreach ($request->except(['deleteLogo', 'COMPANY_LOGO','ABOUT_IMAGE','FUTURE_IMAGE','_method','FUTURE']) as $item => $value) {
            $setting = Setting::where('key', $item)->get()->first();
            if (!is_null($setting) && $value)  $setting->update(['value' => $value]);
            if (is_null($setting) && $value)  Setting::create(['key'=>$item,'value'=>$value]);
        }

        cache()->forget('configs');
        return redirect()->route('dashboard.settings.list');
    }
    public function main_update(Request $request)
    {
//        dd($request->all());
        foreach ($request->except(['_method']) as $key=>$value)
        {
            if ($value['SECTION_TITLE']){
                $image=array();
                if (array_key_exists('option_pic',$request[$key])){
                    foreach ($request[$key]['option_pic'] as $ke2=>$v2){
                        if ($request->hasFile($key.'.option_pic.'.$ke2))
                        {
                            $image['option_pic'][$ke2]= url('files/'.$request->file($key.'.option_pic.'.$ke2)->store('uploads', 'public'));
                        }
                    }
                }
                $name=substr_replace('_',' ',$key);
                Setting::updateOrCreate(
                    ['key' => $key],
                    [
                        'name'  => $name,
                        'value' => json_encode(array_merge($value,$image)),
                    ]
                );
            }
        }
    }
}
