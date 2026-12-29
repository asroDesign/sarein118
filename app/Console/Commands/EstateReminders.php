<?php
namespace App\Console\Commands;

use App\Models\Advertising;
use App\Support\EstateAlerts;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\{DB,Http};
use Morilog\Jalali\Jalalian;

class EstateReminders extends Command
{
    protected $signature = 'estate:reminders';
    protected $description = 'Deliver due follow-ups, expiry and confirmed visit reminders';

    public function handle()
    {
        $admins = DB::table('users')->where('is_admin',1)->pluck('id');
        DB::table('property_requests')->where('follow_at','<=',now())->chunkById(200,function ($leads) use ($admins) {
            foreach ($leads as $lead) {
                $targets = $lead->advisor_id ? $admins->merge([$lead->advisor_id])->unique() : $admins;
                foreach ($targets as $userId) EstateAlerts::inbox('follow:'.$lead->id.':'.$lead->follow_at,$userId,
                    'موعد پیگیری مشتری','زمان پیگیری پرونده '.$lead->id.' رسیده است.');
            }
        });
        Advertising::published()->where('exp_date','<=',now()->addDays(3))->chunkById(200,function ($ads) {
            foreach ($ads as $ad) EstateAlerts::inbox('expiry:'.$ad->id.':'.$ad->exp_date,$ad->user_id,
                'پایان مهلت آگهی','کمتر از سه روز تا پایان نمایش آگهی شماره '.$ad->id.' باقی مانده است.');
        });
        $visits = DB::table('estate_visits as v')->join('visit_slots as s','s.id','=','v.active_slot')
            ->join('property_requests as r','r.id','=','v.lead_id')->join('advertisings as a','a.id','=','r.listing_id')
            ->whereNull('a.deleted_at')->where('a.status',1)->whereColumn('a.exp_date','>','s.starts_at')
            ->where('v.state','confirmed')->where('s.starts_at','>',now())
            ->select('v.id','v.sms_consent','s.advisor_id','s.starts_at','r.mobile','r.listing_id');
        foreach ($visits->cursor() as $v) {
            $near = Carbon::parse($v->starts_at)->lte(now()->addHour());
            $time = Jalalian::fromCarbon(Carbon::parse($v->starts_at))->format('j F ساعت H:i');
            if ($near) EstateAlerts::inbox('visit:'.$v->id.':'.$v->starts_at,$v->advisor_id,'یادآوری بازدید',
                'بازدید ملک '.$v->listing_id.' در '.$time);
            if (!$v->sms_consent || !config('estate.sms_key')) continue;
            $base = 'sms:'.$v->id.':'.$v->starts_at.':';
            $kind = $near && DB::table('estate_deliveries')->where('reference',$base.'confirmation')
                ->where('status','accepted')->where('created_at','<=',now()->subHour())->exists() ? 'reminder':'confirmation';
            $this->sms($base.$kind,$v->mobile,strtr(config('estate.'.$kind),[':listing'=>$v->listing_id,':time'=>$time]));
        }
        return 0;
    }

    private function sms($reference,$mobile,$message)
    {
        // Claim before delivery. Never retry ambiguous network results automatically.
        if (!DB::table('estate_deliveries')->insertOrIgnore(['reference'=>$reference,'status'=>'sending','created_at'=>now()])) return;
        $status = 'failed';
        try {
            $result = Http::asForm()->timeout(8)->post('https://api.kavenegar.com/v1/'.config('estate.sms_key').'/sms/send.json',
                array_filter(['sender'=>config('estate.sender'),'receptor'=>$mobile,'message'=>$message]));
            if ($result->successful() && (int)$result->json('return.status')===200) $status = 'accepted';
        } catch (\Throwable $e) {
            // Do not log the provider URL, credentials or customer number.
            $status = 'unknown';
        }
        DB::table('estate_deliveries')->where('reference',$reference)->update(['status'=>$status]);
        if ($status!=='accepted') $this->warn('SMS not confirmed: '.$reference);
    }
}
