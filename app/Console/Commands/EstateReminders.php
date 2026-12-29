<?php
namespace App\Console\Commands;

use App\Models\Advertising;
use App\Support\{EstateAlerts,EstateSms};
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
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
                if ($lead->advisor_id) EstateSms::account('follow','follow:'.$lead->id.':'.$lead->follow_at,$lead->advisor_id,[':lead'=>$lead->id]);
                $targets = $lead->advisor_id ? $admins->merge([$lead->advisor_id])->unique() : $admins;
                foreach ($targets as $userId) EstateAlerts::inbox('follow:'.$lead->id.':'.$lead->follow_at,$userId,
                    'موعد پیگیری مشتری','زمان پیگیری پرونده '.$lead->id.' رسیده است.');
            }
        });
        Advertising::published()->where('exp_date','<=',now()->addDays(3))->chunkById(200,function ($ads) {
            foreach ($ads as $ad) EstateSms::account('expiry','expiry:'.$ad->id.':'.$ad->exp_date,$ad->user_id,[':listing'=>$ad->id]);
            foreach ($ads as $ad) EstateAlerts::inbox('expiry:'.$ad->id.':'.$ad->exp_date,$ad->user_id,
                'پایان مهلت آگهی','کمتر از سه روز تا پایان نمایش آگهی شماره '.$ad->id.' باقی مانده است.');
        });
        $visits = DB::table('estate_visits as v')->join('visit_slots as s','s.id','=','v.active_slot')
            ->join('property_requests as r','r.id','=','v.lead_id')->join('advertisings as a','a.id','=','r.listing_id')
            ->whereIn('a.id',Advertising::published()->select('id'))->whereColumn('a.exp_date','>','s.starts_at')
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
            EstateSms::send($kind,$base.$kind,$v->mobile,[':listing'=>$v->listing_id,':time'=>$time]);
        }
        if (config('estate.sms_key')) $this->changes();
        return 0;
    }

    private function changes()
    {
        $since=now()->subDay();
        DB::table('property_requests')->where('sms_consent',1)->where('created_at','>=',$since)->chunkById(100,function ($rows) {
            foreach ($rows as $lead) EstateSms::send('request','request:'.$lead->id,$lead->mobile,[':lead'=>$lead->id]);
        });
        $cancelled=DB::table('estate_visits as v')->join('property_requests as r','r.id','=','v.lead_id')
            ->join('visit_slots as s','s.id','=','v.slot_id')->where('v.sms_consent',1)->whereIn('v.state',['cancelled','rejected'])
            ->where('v.updated_at','>=',$since)->select('v.id','r.mobile','r.listing_id','s.starts_at')->get();
        foreach ($cancelled as $v) EstateSms::send('cancelled','cancelled:'.$v->id.':'.$v->starts_at,$v->mobile,
            [':listing'=>$v->listing_id,':time'=>Jalalian::fromCarbon(Carbon::parse($v->starts_at))->format('j F ساعت H:i')]);
        Advertising::where('updated_at','>=',$since)->whereIn('type_id',\App\Models\Type::market()->select('id'))
            ->chunkById(100,function ($ads) use ($since) {
                foreach ($ads as $ad) {
                    if ($ad->created_at >= $since) EstateSms::account('created','created:'.$ad->id,$ad->user_id,[':listing'=>$ad->id]);
                    if (!$ad->status_changed_at || Carbon::parse($ad->status_changed_at)<$since) continue;
                    $kind=[0=>'pending',1=>'published',2=>'suspended'][$ad->status] ?? null;
                    if ($kind) EstateSms::account($kind,$kind.':'.$ad->id.':'.$ad->status_changed_at,$ad->user_id,[':listing'=>$ad->id]);
                }
            });
    }
}
