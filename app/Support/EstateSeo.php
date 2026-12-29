<?php
namespace App\Support;
use App\Models\Setting;
use Illuminate\Support\Str;
class EstateSeo {
    // Use a darker shade of the configured brand for text and white-on-brand
    // controls. Leave daisyUI opacity modifiers (e.g. bg-primary/10) intact.
    public static function actionColor($hex)
    {
        $rgb = array_map('hexdec',str_split(substr($hex,1),2));
        do {
            $linear = array_map(function ($value) {
                $v = $value / 255;
                return $v <= 0.04045 ? $v / 12.92 : (($v + 0.055) / 1.055) ** 2.4;
            },$rgb);
            $luminance = 0.2126*$linear[0] + 0.7152*$linear[1] + 0.0722*$linear[2];
            if ($luminance <= 0.13) return sprintf('#%02x%02x%02x', ...$rgb);
            $rgb = array_map(function ($value) { return (int)($value * 0.92); },$rgb);
        } while (true);
    }

    public static function settings() { return Setting::pluck('value','key')->all(); }
    public static function image($ad) {
        if (!$ad->image_url) return asset('estate/house.svg');
        if (Str::startsWith($ad->image_url, ['/estate/','https://','http://'])) return url($ad->image_url);
        return \App\Lib\FileHelper::url($ad,'full',false);
    }
    public static function make($ad=null) {
        $s=self::settings(); $brand=$s['COMPANY_NAME']??'خانه‌نو';
        $canonical=$ad ? route('advertisingShow',$ad->id) : request()->url();
        if (!$ad && ((int) request('page',1))>1) $canonical.='?page='.((int) request('page',1));
        $title=$ad ? ($ad->seo_title ?: $ad->title.' | '.$brand) : ($s['SEO_HOME_TITLE']??'خرید، فروش، رهن و اجاره ماهانه ملک | '.$brand);
        if (!$ad && ((int) request('page',1))>1) $title.=' | صفحه '.((int) request('page',1));
        $description=$ad ? ($ad->seo_description ?: Str::limit(trim(strip_tags($ad->description)),160,'')) : ($s['SEO_HOME_DESCRIPTION']??'خانه بعدی خود را پیدا کنید؛ آگهی‌های خرید، فروش، رهن و اجاره ماهانه آپارتمان، ویلا و زمین با اطلاعات کامل.');
        if (!$ad) {
            // Older installations may still use the original seeded page metadata.
            $title = str_replace('خرید، فروش و اجاره','خرید، فروش، رهن و اجاره ماهانه',$title);
            $description = str_replace('خرید، فروش و اجاره','خرید، فروش، رهن و اجاره ماهانه',$description);
        }
        $image=$ad ? ($ad->seo_image ?: self::image($ad)) : url($s['SEO_SOCIAL_IMAGE']??'/images/logo.png');
        if (Str::endsWith(strtolower(parse_url($image, PHP_URL_PATH) ?: ''), '.svg')) $image=asset('images/logo.png');
        $noindex=$ad ? $ad->seo_noindex : count(request()->except('page'))>0;
        $schema=['@context'=>'https://schema.org','@type'=>$ad?'RealEstateListing':'WebSite','name'=>$title,'description'=>$description,'url'=>$canonical,'inLanguage'=>'fa-IR'];
        if ($ad) { $schema['datePosted']=$ad->created_at->toIso8601String(); $schema['image']=$image; $schema['about']=['@type'=>'Place','name'=>$ad->title,'address'=>['@type'=>'PostalAddress','streetAddress'=>$ad->address,'addressCountry'=>'IR']]; }
        return compact('title','description','canonical','image','noindex','schema','brand');
    }
}
