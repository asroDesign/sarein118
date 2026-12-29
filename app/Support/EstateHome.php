<?php
namespace App\Support;

class EstateHome
{
    const BLOCKS = [
        'hero'=>'معرفی سایت','featured'=>'آگهی‌های برجسته','search'=>'فرم جستجو','listings'=>'نتایج و نقشه',
        'request'=>'فرم درخواست ملک','guide'=>'راهنمای املاک','faq'=>'پرسش‌های متداول','cta'=>'دعوت به ثبت آگهی',
    ];
    const REQUIRED = ['search','listings','request'];

    public static function order($stored)
    {
        $valid = array_intersect(explode(',',(string)$stored),array_keys(self::BLOCKS));
        return array_values(array_unique(array_merge($valid,array_keys(self::BLOCKS))));
    }

    public static function visible($stored)
    {
        if ($stored === null) return array_keys(self::BLOCKS);
        return array_unique(array_merge(self::REQUIRED,array_intersect(explode(',',$stored),array_keys(self::BLOCKS))));
    }
}
