<?php
namespace App\Support;

class EstateHome
{
    const BLOCKS = [
        'hero'=>'معرفی سایت','featured'=>'آگهی‌های برجسته','search'=>'فرم جستجو','listings'=>'نتایج و نقشه',
        'market'=>'قیمت پیشنهادی محله‌ها','request'=>'فرم درخواست ملک','guide'=>'راهنمای املاک','faq'=>'پرسش‌های متداول','cta'=>'دعوت به ثبت آگهی',
    ];
    const REQUIRED = ['search','listings','request'];

    public static function order($stored)
    {
        $valid = array_intersect(explode(',',(string)$stored),array_keys(self::BLOCKS));
        return array_values(array_unique(array_merge($valid,array_keys(self::BLOCKS))));
    }

    public static function districtPrices(array $filters)
    {
        $query=\App\Models\Advertising::saleOffers()->whereNotNull('district')->where('district','!=','')
            ->where('agreement_amount',0)->where('amount','>',0);
        foreach (['city','category','province'] as $key) {
            if (isset($filters[$key])) $query->where($key.'_id',$filters[$key]);
        }
        $rows=$query->with(['info','city','category'])->latest('updated_at')->limit(500)
            ->get(['id','city_id','category_id','amount','district']);
        $groups=[];
        foreach ($rows as $ad) {
            $area=ListingMatch::number($ad,'area');
            if ($area<=0 || !$ad->city || !$ad->category) continue;
            $key=$ad->city->title.' · '.$ad->district.' · '.$ad->category->title;
            $groups[$key][]=$ad->amount/$area;
        }
        $prices=[];
        foreach ($groups as $key=>$samples) {
            if (count($samples)<3) continue;
            $prices[$key]=['median'=>round(collect($samples)->median()),'count'=>count($samples)];
        }
        return collect($prices)->sortByDesc('count')->take(8);
    }

    public static function visible($stored)
    {
        if ($stored === null) return array_keys(self::BLOCKS);
        return array_unique(array_merge(self::REQUIRED,array_intersect(explode(',',$stored),array_keys(self::BLOCKS))));
    }
}
