<?php
namespace App\Support;

use App\Models\{Advertising,Type};
use Illuminate\Support\Facades\DB;

class EstateSearch
{
    public const RULES = [
        'rent_max'=>'nullable|integer|min:0','deposit_max'=>'nullable|integer|min:0',
        'urgent'=>'nullable|boolean','certified'=>'nullable|boolean','reduced'=>'nullable|boolean',
        'city'=>'nullable|integer','q'=>'nullable|string|max:120','province'=>'nullable|integer',
        'category'=>'nullable|integer','type'=>'nullable|integer','min'=>'nullable|integer|min:0','max'=>'nullable|integer|min:0',
    ];

    public static function listings(array $filters)
    {
        $query = Advertising::published();
        if (!empty($filters['q'])) {
            $term='%'.$filters['q'].'%';
            $query->where(function ($q) use ($term) {
                $q->where('title','like',$term)->orWhere('description','like',$term)->orWhere('address','like',$term)->orWhere('district','like',$term);
            });
        }
        foreach (['province','category','type','city'] as $key) if (isset($filters[$key])) $query->where($key.'_id',$filters[$key]);
        if (!empty($filters['urgent'])) $query->where('instantaneous',1);
        if (!empty($filters['certified'])) $query->where('is_certified',1);
        if (isset($filters['deposit_max']) || isset($filters['rent_max'])) {
            $query->where('agreement_amount',0)->whereIn('type_id',Type::rentals()->select('id'));
            if (isset($filters['deposit_max'])) $query->where('deposit_amount','<=',$filters['deposit_max']);
            if (isset($filters['rent_max'])) $query->where('monthly_rent','<=',$filters['rent_max']);
        }
        if (isset($filters['min']) || isset($filters['max']) || !empty($filters['reduced'])) {
            $query->where('agreement_amount',0)->whereNotIn('type_id',Type::rentals()->select('id'));
        }
        if (!empty($filters['reduced'])) {
            $query->where('amount','>',0)->where('amount','<',function ($prices) {
                $prices->select('amount')->from('listing_prices')->whereColumn('listing_id','advertisings.id')->latest('id')->offset(1)->limit(1);
            });
        }
        if (isset($filters['min'])) $query->where('amount','>=',$filters['min']);
        if (isset($filters['max'])) $query->where('amount','<=',$filters['max']);
        return $query;
    }

    public static function recommendations($userId)
    {
        $saved = DB::table('ads_book_marks')->where('user_id',$userId)->pluck('advertisings_id');
        $liked = Advertising::published()->whereIn('id',$saved)->latest()->limit(8)->get(['city_id','category_id','type_id']);
        $searches = DB::table('estate_searches')->where('user_id',$userId)->latest('id')->limit(8)->get();
        if (!$liked->count() && !$searches->count()) return collect();
        return Advertising::published()->with(['type','category','province'])->whereNotIn('id',$saved)->where('user_id','!=',$userId)
            ->where('is_request',0)->where('url','not like','estate-demo-%')->where(function ($q) use ($liked,$searches) {
                foreach ($liked as $item) $q->orWhere(function ($similar) use ($item) {
                    $similar->where('category_id',$item->category_id)->where('city_id',$item->city_id)->where('type_id',$item->type_id);
                });
                foreach ($searches as $search) $q->orWhereIn('id',self::listings(json_decode($search->filters,true))->select('id'));
            })->latest()->limit(6)->get();
    }
}
