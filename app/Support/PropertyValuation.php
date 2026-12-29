<?php

namespace App\Support;

use App\Models\Advertising;

/** Distance-weighted k-nearest-neighbour regression on advertised price per m². */
class PropertyValuation
{
    const K = 8;
    const MIN_SAMPLES = 3;
    const RADIUS_KM = 5;

    public static function forListing($ad)
    {
        return self::estimate([
            'id'=>$ad->id, 'city_id'=>$ad->city_id, 'category_id'=>$ad->category_id,
            'area'=>ListingMatch::number($ad,'area'), 'rooms'=>ListingMatch::number($ad,'rooms'),
            'floor'=>ListingMatch::number($ad,'floor'), 'amenities'=>(array)$ad->property_id,
            'lat'=>$ad->lat, 'lng'=>$ad->lng,
            'amount'=>$ad->agreement_amount || $ad->is_request || !\Illuminate\Support\Str::startsWith((string)optional($ad->type)->title,\App\Models\Type::SALE_LABELS) ? null : $ad->amount,
        ]);
    }

    public static function estimate(array $target)
    {
        $pool = [];
        if (!empty($target['area']) && $target['area']>0) {
            $query = Advertising::saleOffers()->where('city_id',$target['city_id'])->where('category_id',$target['category_id'])
                ->where('agreement_amount',0)->where('amount','>',0)->where('id','!=',$target['id'] ?? 0);
            if (self::point($target)) {
                $query->whereBetween('lat',[$target['lat']-.06,$target['lat']+.06])
                    ->whereBetween('lng',[$target['lng']-.08,$target['lng']+.08]);
            }
            $query->with('info')->chunkById(150,function ($ads) use (&$pool,$target) {
                foreach ($ads as $ad) {
                    $sample = self::neighbor($target,$ad);
                    if ($sample) $pool[] = $sample;
                }
            });
        }
        return self::predict($target,$pool);
    }

    private static function point(array $item)
    {
        if (!is_numeric($item['lat'] ?? null) || !is_numeric($item['lng'] ?? null) || !$item['lat'] || !$item['lng']) return null;
        // Use the same coarse coordinates as the public map; never send precise positions to the browser.
        return [deg2rad(round($item['lat'],2)),deg2rad(round($item['lng'],2))];
    }

    public static function neighbor(array $target,$ad)
    {
        if (($target['id'] ?? null)==$ad->id || $ad->city_id!=$target['city_id'] || $ad->category_id!=$target['category_id']
            || $ad->is_request || $ad->agreement_amount || $ad->amount<=0 || strpos((string)$ad->url,'estate-demo-')===0) return null;
        $area = ListingMatch::number($ad,'area');
        if (!$area || $area<=0 || $target['area']<=0) return null;
        $ratio = $area/$target['area'];
        if ($ratio < 0.65 || $ratio > 1.35) return null;
        $distance = null;
        $loss = pow(log($ratio)/.30,2);
        $origin = self::point($target);
        if ($origin) {
            $point = self::point(['lat'=>$ad->lat,'lng'=>$ad->lng]);
            if (!$point) return null;
            $h = sin(($point[0]-$origin[0])/2)**2 + cos($point[0])*cos($origin[0])*sin(($point[1]-$origin[1])/2)**2;
            $distance = 12742*asin(sqrt(min(1,$h)));
            if ($distance > self::RADIUS_KM) return null;
            $loss += ($distance/2)**2;
        }
        foreach (['rooms'=>1.5,'floor'=>5] as $key=>$scale) {
            if (!isset($target[$key])) continue;
            $value = ListingMatch::number($ad,$key);
            $loss += $value === null ? .5 : min(2,(($target[$key]-$value)/$scale)**2);
        }
        if (!empty($target['amenities'])) {
            $loss += count(array_diff($target['amenities'],(array)$ad->property_id))/count($target['amenities']);
        }
        return ['id'=>$ad->id,'title'=>$ad->title,'unit'=>$ad->amount/$area,'area'=>$area,
            'amount'=>$ad->amount,'distance'=>$distance,'loss'=>$loss];
    }

    public static function predict(array $target,array $pool)
    {
        usort($pool,function ($a,$b) { return $a['loss'] <=> $b['loss'] ?: $b['id'] <=> $a['id']; });
        $units = collect($pool)->pluck('unit');
        $median = $units->median();
        $mad = $units->map(function ($value) use ($median) { return abs($value-$median); })->median();
        $samples = [];
        foreach ($pool as $row) {
            if (count($pool)>=3 && abs($row['unit']-$median)>max(.45*$median,3.5*$mad)) continue;
            $samples[] = $row;
            if (count($samples)===self::K) break;
        }
        $result = ['local'=>(bool)self::point($target),'area'=>$target['area'],'samples'=>$samples,'estimate'=>null,'delta'=>null];
        if (count($samples)<self::MIN_SAMPLES) return $result;
        $sum = $weights = 0;
        foreach ($samples as $row) {
            $weight = 1/(.25+$row['loss']);
            $weights += $weight;
            $sum += $row['unit']*$weight;
        }
        $unit = $sum/$weights;
        $result['unit'] = round($unit);
        $result['estimate'] = round($target['area']*$unit);
        if (($target['amount'] ?? 0)>0 && $result['estimate']>0) {
            $result['delta'] = round(100*($target['amount']/$result['estimate']-1),1);
        }
        return $result;
    }
}
