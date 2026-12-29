<?php
namespace App\Support;

use App\Models\{Advertising,Type};

class ListingMatch
{
    public static function number($ad, $key)
    {
        $value = optional($ad->info->firstWhere('key', $key))->value;
        $value = str_replace(['٬',',','٫'],['','','.'],convertNumbers((string)$value,false));
        if (preg_match('/^\s*(-?\d+(?:\.\d+)?)(?:\s|$)/u', $value, $match)) return (float)$match[1];
        return null;
    }

    private static function normalize($text)
    {
        $text = strtr(convertNumbers(strip_tags((string)$text),false),[
            'ي'=>'ی','ك'=>'ک','آ'=>'ا','‌'=>' ','بالکن'=>'تراس','پارکينگ'=>'پارکینگ',
            'دو‌خوابه'=>'2 خواب','دوخوابه'=>'2 خواب','دو خوابه'=>'2 خواب','سه‌خوابه'=>'3 خواب','سه خوابه'=>'3 خواب',
            'سه‌خواب'=>'3 خواب','سه‌اتاقه'=>'3 خواب','سهخوابه'=>'3 خواب','یک خوابه'=>'1 خواب','یکخوابه'=>'1 خواب',
            'نوساخت'=>'نوساز','نور گیر'=>'نورگیر','آفتابگیر'=>'نورگیر',
        ]);
        return trim(preg_replace('/[^\p{L}\p{N}]+/u',' ',$text));
    }

    private static function textFeatures($ad,$lead)
    {
        $wanted = self::normalize($lead->requirements ?? '');
        if ($wanted === '' || !empty($lead->listing_id)) return [];
        $text = ($ad->title ?? '').' '.($ad->address ?? '').' '.($ad->description ?? '');
        foreach ($ad->info as $info) {
            if (isset($info->name) && in_array($info->value,['دارد','بله','1'],true)) $text .= ' '.$info->name;
        }
        $text = self::normalize($text);
        $features = [];
        foreach (['پارکینگ','آسانسور','انباری','تراس','حیاط','نوساز','نورگیر','سند رسمی','تک برگ','بازسازی شده','استخر','جنوبی','شمالی','دربست','همکف'] as $label) {
            $term = self::normalize($label);
            if (mb_strpos($wanted,$term) === false || self::negated($wanted,$term)) continue;
            $features[$label] = mb_strpos($text,$term)!==false && !self::negated($text,$term);
        }
        return $features;
    }

    private static function negated($text,$term)
    {
        return preg_match('/(?:بدون|فاقد) '.preg_quote($term,'/').'|'.preg_quote($term,'/').' (?:ندارد|نمیخواهم|نمی خواهم|لازم نیست)/u',$text);
    }

    // City and category are hard filters. Scores are a weighted measure of fit, not probabilities.
    public static function score($ad, $lead)
    {
        $checks = $weights = [];
        $rental = in_array($ad->type->market_kind ?? null,['monthly','deposit'],true);
        if ($rental) {
            foreach (['max_deposit'=>['ودیعه','deposit_amount'],'max_rent'=>['اجاره ماهانه','monthly_rent']] as $key=>[$title,$field]) {
                if (!isset($lead->$key)) continue;
                $checks[$title] = !$ad->agreement_amount && isset($ad->$field) && $ad->$field <= $lead->$key;
                $weights[$title] = 30;
            }
        }
        if ($lead->district) {
            $checks['محله'] = mb_strpos(self::normalize(($ad->district ?? '').' '.$ad->address),self::normalize($lead->district))!==false;
            $weights['محله'] = 20;
        }
        $wanted = empty($lead->listing_id) ? self::normalize($lead->requirements ?? '') : '';
        $rooms = $lead->rooms;
        if ($rooms===null && preg_match('/\b(\d{1,2})\s*(?:خواب|اتاق)/u',$wanted,$m)) $rooms = $m[1];
        if ($rooms!==null) {
            $checks['اتاق'] = self::number($ad,'rooms') === (float)$rooms;
            $weights['اتاق'] = 15;
        }
        foreach (['budget'=>'بودجه','area'=>'متراژ'] as $field=>$title) {
            if ($rental && $field==='budget') continue;
            $min = $lead->{'min_'.$field};
            $max = $lead->{'max_'.$field};
            if ($field==='budget' && $min===null && $max===null && empty($lead->listing_id)) {
                $raw = str_replace('٫','.',convertNumbers((string)($lead->requirements ?? ''),false));
                if (preg_match('/(?:حداکثر|تا|سقف|بودجه)\s*[:،]?\s*(\d+(?:\.\d+)?)\s*(میلیارد|میلیون)(?!\s*ریال)/u',$raw,$price)) {
                    $max = (float)$price[1]*($price[2]==='میلیارد' ? 1000000000 : 1000000);
                }
            }
            if ($field==='area' && $min===null && $max===null && preg_match('/\b(\d{2,6})\s*متر/u',$wanted,$m)) {
                $min = .9*$m[1];
                $max = 1.1*$m[1];
            }
            if ($min === null && $max === null) continue;
            $value = $field === 'budget' ? ($ad->agreement_amount ? null : $ad->amount) : self::number($ad,'area');
            $checks[$title] = $value > 0 && $value >= ($min ?? 0) && ($max === null || $value <= $max);
            $weights[$title] = $field==='budget' ? 40 : 25;
        }
        $ids = json_decode($lead->amenities ?? '[]', true);
        if ($ids) {
            $checks['امکانات'] = !array_diff($ids, (array)$ad->property_id);
            $weights['امکانات'] = 20;
        }
        $features = self::textFeatures($ad,$lead);
        foreach ($features as $key=>$ok) {
            $checks[$key] = $ok;
            $weights[$key] = 25/count($features);
        }
        $matched = array_keys(array_filter($checks));
        $missing = array_keys(array_filter($checks,function ($ok) { return !$ok; }));
        $score = 100*(20+array_sum(array_intersect_key($weights,array_flip($matched))))/(20+array_sum($weights));
        return ['ad'=>$ad,'score'=>(int)round($score),'missing'=>$missing,'matched'=>array_merge(['شهر','دسته‌بندی'],$matched)];
    }

    public static function suggestions($lead)
    {
        $top = collect();
        $kind = Type::kind($lead->type ?? '');
        if (!$kind && !empty($lead->type_id)) $kind = optional(Type::find($lead->type_id))->market_kind;
        if (!$kind && (!empty($lead->type_id) || !empty($lead->type))) return $top;
        $query = in_array($kind,['monthly','deposit'],true) ? Advertising::rentalOffers($kind) : Advertising::saleOffers();
        $query->where('city_id',$lead->city_id)->where('category_id',$lead->category_id)
            ->with(['info','type'])->chunkById(100, function ($ads) use (&$top,$lead) {
                foreach ($ads as $ad) $top->push(self::score($ad,$lead));
                $top = $top->sortByDesc('score')->take(8)->values();
            });
        return $top;
    }
}
