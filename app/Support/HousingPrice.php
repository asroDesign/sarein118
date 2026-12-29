<?php
namespace App\Support;

use App\Models\Type;

class HousingPrice
{
    public static function rules($typeId, $agreement)
    {
        $type = is_numeric($typeId) ? Type::market()->find($typeId) : null;
        $kind = $type->market_kind ?? null;
        $rental = in_array($kind,['monthly','deposit'],true);
        $rules = ['district'=>['nullable','string','max:100','regex:~^[\pL\pM\pN_ \-\x{200C}]+$~uD']];
        foreach (['deposit_amount','monthly_rent'] as $field) {
            $needed = $rental && !$agreement && ($kind==='monthly' || $field==='deposit_amount');
            $positive = ($field==='monthly_rent' && $kind==='monthly') || ($field==='deposit_amount' && $kind==='deposit');
            $rules[$field] = $needed ? 'required|integer|min:'.($positive?1:0).'|max:999999999999999' : 'nullable|integer|min:0|max:999999999999999';
        }
        if ($rental) $rules['amount']='nullable';
        return $rules;
    }

    public static function normalize(array $data, $kind)
    {
        $rental = in_array($kind,['deposit','monthly'],true);
        $agreed = !empty($data['agreement_amount']);
        if ($rental || $agreed) $data['amount']=null;
        if (!$rental || $agreed) $data['deposit_amount']=$data['monthly_rent']=null;
        elseif ($kind==='deposit') $data['monthly_rent']=0;
        return $data;
    }

    public static function label($ad)
    {
        if ($ad->agreement_amount) return 'قیمت توافقی';
        $kind = Type::kind($ad->type->title ?? '');
        if (in_array($kind,['deposit','monthly'],true)) {
            if ($ad->deposit_amount===null || ($kind==='monthly' && $ad->monthly_rent===null)) return 'استعلام مبلغ رهن و اجاره';
            if ($kind==='deposit') return 'رهن کامل: '.number_format($ad->deposit_amount).' تومان';
            return 'ودیعه: '.number_format($ad->deposit_amount).' · ماهانه: '.number_format($ad->monthly_rent).' تومان';
        }
        return $ad->amount ? number_format($ad->amount).' تومان' : 'قیمت توافقی';
    }
}
