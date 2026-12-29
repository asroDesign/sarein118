<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Type extends Model
{
    use HasFactory, SoftDeletes;
    const SALE_LABELS = ['فروش','پیش فروش','پیش‌فروش','پیشفروش','خرید و فروش','sale'];
    const BUY_LABELS = ['خرید','درخواست خرید','buy'];
    const EXCLUDED = ['اجاره','رهن','روزانه','ساعتی','rent'];

    // These are transaction labels, not the free-text description of a property.
    public function scopeMarket($query, $offersOnly = false)
    {
        $query->where('status',1)->where(function ($q) use ($offersOnly) {
            foreach ($offersOnly ? self::SALE_LABELS : array_merge(self::SALE_LABELS,self::BUY_LABELS) as $title) {
                $q->orWhere('title','like',$title.'%');
            }
        });
        foreach (self::EXCLUDED as $term) $query->where('title','not like','%'.$term.'%');
        return $query;
    }

    protected $fillable=['title','status','is_planed','amount','exp_date_ads','offer'];
}
