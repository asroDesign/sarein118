<?php
namespace App\Support;

use App\Models\Advertising;

class ListingMatch
{
    public static function number($ad, $key)
    {
        $value = optional($ad->info->firstWhere('key', $key))->value;
        if (preg_match('/^\s*(\d+(?:\.\d+)?)(?:\s|$)/u', convertNumbers((string)$value, false), $match)) {
            return (float)$match[1];
        }
        return null;
    }

    // City and category are mandatory. Only explicitly supplied preferences count.
    public static function score($ad, $lead)
    {
        $checks = [];
        if ($lead->type_id) $checks['نوع معامله'] = $lead->type_id == $ad->type_id;
        if ($lead->district) $checks['محله'] = mb_strpos((string)$ad->address, $lead->district) !== false;
        if ($lead->rooms !== null) $checks['اتاق'] = self::number($ad,'rooms') === (float)$lead->rooms;
        foreach (['budget'=>'بودجه','area'=>'متراژ'] as $field=>$title) {
            $min = $lead->{'min_'.$field};
            $max = $lead->{'max_'.$field};
            if ($min === null && $max === null) continue;
            $value = $field === 'budget' ? ($ad->agreement_amount ? null : $ad->amount) : self::number($ad,'area');
            $checks[$title] = $value > 0 && $value >= ($min ?? 0) && ($max === null || $value <= $max);
        }
        $ids = json_decode($lead->amenities ?? '[]', true);
        if ($ids) $checks['امکانات'] = !array_diff($ids, (array)$ad->property_id);
        return ['ad'=>$ad, 'score'=>round(100 * (2 + count(array_filter($checks))) / (2 + count($checks))),
            'missing'=>array_keys(array_filter($checks, function ($ok) { return !$ok; }))];
    }

    public static function suggestions($lead)
    {
        $top = collect();
        Advertising::published()->where('city_id',$lead->city_id)->where('category_id',$lead->category_id)
            ->with('info')->chunkById(100, function ($ads) use (&$top,$lead) {
                foreach ($ads as $ad) $top->push(self::score($ad,$lead));
                $top = $top->sortByDesc('score')->take(8)->values();
            });
        return $top;
    }
}
