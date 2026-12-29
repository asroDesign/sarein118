<?php
namespace App\Console\Commands;

use App\Models\Advertising;
use App\Support\{EstateAlerts,ListingMatch};
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class EstateMatches extends Command
{
    protected $signature = 'estate:matches';
    protected $description = 'Check changed listings against open property requests and bookmark prices';

    public function handle()
    {
        $admins = DB::table('users')->where('is_admin',1)->pluck('id');
        $since = now()->subDay();
        // Include existing offers when a buyer has just registered a new request.
        Advertising::saleOffers()->where(function ($query) use ($since) {
            $query->where('updated_at','>=',$since)->orWhereExists(function ($recent) use ($since) {
                $recent->selectRaw('1')->from('property_requests')->whereNull('listing_id')
                    ->whereColumn('city_id','advertisings.city_id')->whereColumn('category_id','advertisings.category_id')
                    ->where('created_at','>=',$since);
            });
        })->with('info')->chunkById(100,function ($ads) use ($admins,$since) {
            foreach ($ads as $ad) {
                $prices = DB::table('listing_prices')->where('listing_id',$ad->id)->latest('id')->limit(2)->get();
                if (count($prices)===2 && $prices[0]->amount>0 && $prices[0]->amount<$prices[1]->amount) {
                    $watchers = DB::table('ads_book_marks')->where('advertisings_id',$ad->id)->where('created_at','<',$prices[0]->created_at)->pluck('user_id');
                    foreach ($watchers as $uid) EstateAlerts::inbox('reduced:'.$prices[0]->id,$uid,'کاهش قیمت ملک نشان‌شده',
                        'قیمت آگهی '.$ad->id.' به '.number_format($prices[0]->amount).' تومان کاهش یافت.');
                }
                $leads = DB::table('property_requests')->where(function ($q) {
                    $q->whereNull('type_id')->orWhereIn('type_id',\App\Models\Type::market()->select('id'));
                })->where('city_id',$ad->city_id)->where('category_id',$ad->category_id)
                    ->whereNull('listing_id')->whereNotIn('stage',['won','lost']);
                if ($ad->updated_at < $since) $leads->where('created_at','>=',$since);
                foreach ($leads->cursor() as $lead) {
                    if (ListingMatch::score($ad,$lead)['missing']) continue;
                    foreach ($admins as $uid) EstateAlerts::inbox('match:'.$ad->id.':'.$lead->id,$uid,'تطابق معیارهای درخواست',
                        'ملک '.$ad->id.' با معیارهای تشخیص‌داده‌شده پرونده '.$lead->id.' منطبق است. توضیحات را بررسی کنید.');
                }
            }
        });
        return 0;
    }
}
