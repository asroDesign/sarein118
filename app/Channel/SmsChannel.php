<?php
namespace App\Channel;
use App\Lib\SMS;
use Illuminate\Notifications\Notification;
class SmsChannel{
    public function send($notifiable, Notification $notification)
    {
        $data = $notification->toSms($notifiable);
        $mobile=$data['mobile_number'];
        $message=$data['message'];
        $is_flash=$data['is_flash'];
        $pattern_code=$data['pattern_code'];
        $sms=new SMS($mobile,$message,$pattern_code);
        if ($is_flash)
        {
            $sms->paternSMS();
        }else{
            $sms->sendSMS();
        }
    }
}
