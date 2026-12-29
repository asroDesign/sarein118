<?php
namespace App\Support;

use Illuminate\Support\Facades\{DB,Http};

class EstateSms
{
    public static function templates()
    {
        return [
            'confirmation'=>['تأیید بازدید',config('estate.confirmation')],
            'reminder'=>['یادآوری بازدید',config('estate.reminder')],
            'follow'=>['پیگیری مشاور','موعد پیگیری پرونده :lead رسیده است.'],
            'expiry'=>['انقضای آگهی','کمتر از سه روز تا انقضای آگهی :listing باقی مانده است.'],
            'request'=>['ثبت درخواست','درخواست ملک شماره :lead ثبت شد.'],
            'match'=>['تطابق درخواست','ملک :listing با معیارهای پرونده :lead تطابق دارد.'],
            'search'=>['جستجوی ذخیره‌شده','آگهی :listing با جستجوی ذخیره‌شده شما مطابقت دارد.'],
            'reduced'=>['کاهش قیمت','قیمت ملک نشان‌شده :listing کاهش یافت.'],
            'created'=>['ثبت آگهی','آگهی :listing ثبت شد.'],
            'published'=>['انتشار آگهی','آگهی :listing منتشر شد.'],
            'suspended'=>['تعلیق آگهی','آگهی :listing تعلیق شد.'],
            'pending'=>['در انتظار بررسی','آگهی :listing در انتظار بررسی است.'],
            'cancelled'=>['لغو یا رد بازدید','قرار بازدید ملک :listing برای :time لغو شد.'],
        ];
    }

    public static function account($kind,$reference,$userId,array $params)
    {
        if (!config('estate.sms_key')) return;
        $mobile=DB::table('users')->where('id',$userId)->where('account_status','active')->where('estate_sms',1)->value('mobile');
        if ($mobile) self::send($kind,'account:'.$reference.':'.$userId,$mobile,$params);
    }

    public static function send($kind,$reference,$mobile,array $params)
    {
        if (!config('estate.sms_key') || !preg_match('/^09[0-9]{9}$/D',$mobile)) return;
        $settings=DB::table('settings')->whereIn('key',['SEND_'.$kind,'SMS_'.$kind])->pluck('value','key');
        $enabled=$settings['SEND_'.$kind] ?? in_array($kind,['confirmation','reminder']);
        if (!$enabled) return;
        $message=strtr($settings['SMS_'.$kind] ?? self::templates()[$kind][1],$params);
        // Claim before dispatch. Avoid duplicate SMS after an ambiguous network result.
        if (!DB::table('estate_deliveries')->insertOrIgnore(['reference'=>$reference,'status'=>'sending','created_at'=>now()])) return;
        $status='failed';
        try {
            $result=Http::asForm()->timeout(8)->post('https://api.kavenegar.com/v1/'.config('estate.sms_key').'/sms/send.json',
                array_filter(['sender'=>config('estate.sender'),'receptor'=>$mobile,'message'=>$message]));
            if ($result->successful() && (int)$result->json('return.status')===200) $status='accepted';
        } catch (\Throwable $e) {
            $status='unknown';
        }
        DB::table('estate_deliveries')->where('reference',$reference)->update(['status'=>$status]);
    }
}
