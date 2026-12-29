<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Type extends Model
{
    use HasFactory, SoftDeletes;

    const SALE_LABELS = ['فروش','پیش فروش','پیش‌فروش','پیشفروش','خرید و فروش','sale'];
    const BUY_LABELS = ['خرید','درخواست خرید','buy'];
    const DEPOSIT = ['رهن کامل','رهن','ودیعه کامل'];
    const MONTHLY = ['اجاره','اجاره ماهانه','اجاره ماهیانه','رهن و اجاره','رهن و اجاره ماهانه','اجاره و رهن','رهن و اجاره ماهیانه','monthly rent'];
    const EXCLUDED = ['اجاره','رهن','روزانه','ساعتی','ساعتي','روزانه‌','rent','daily','hourly'];
    protected $fillable=['title','status','is_planed','amount','exp_date_ads','offer'];
    protected $appends=['market_kind'];

    public static function kind($title)
    {
        $title = Str::lower((string)$title);
        if (in_array($title,self::DEPOSIT,true)) return 'deposit';
        if (in_array($title,self::MONTHLY,true)) return 'monthly';
        if (Str::contains($title,self::EXCLUDED)) return null;
        if (Str::startsWith($title,self::SALE_LABELS)) return 'sale';
        return Str::startsWith($title,self::BUY_LABELS) ? 'buy' : null;
    }

    public function getMarketKindAttribute()
    {
        return self::kind($this->title);
    }

    public function scopeRentals($query)
    {
        return $query->where('status',1)->whereIn('title',array_merge(self::DEPOSIT,self::MONTHLY));
    }

    public function scopeMarket($query, $offersOnly = false)
    {
        return $query->where('status',1)->where(function ($market) use ($offersOnly) {
            $market->where(function ($sales) use ($offersOnly) {
                $sales->where(function ($q) use ($offersOnly) {
                    foreach ($offersOnly ? self::SALE_LABELS : array_merge(self::SALE_LABELS,self::BUY_LABELS) as $title) {
                        $q->orWhere('title','like',$title.'%');
                    }
                });
                foreach (self::EXCLUDED as $term) $sales->where('title','not like','%'.$term.'%');
            });
            if (!$offersOnly) $market->orWhereIn('title',array_merge(self::DEPOSIT,self::MONTHLY));
        });
    }
}
