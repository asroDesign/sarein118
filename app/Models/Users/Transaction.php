<?php

namespace App\Models\Users;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;
    protected $fillable=['user_id',
'amount',
'order_id',
'role' ,
'description',
'user_ip'];
    protected $appends=['statusText'];
    public function getStatusTextAttribute()
    {
        switch ($this->attributes['status'])
        {
            case 0:
                return 'پرداخت نشده';
                break;
            case 1:
                return 'پرداخت موفق';
                break;
            case -1:
                return 'پرداخت ناموفق';
                break;
            case -2:
                return 'لغو شده توسط کاربر';
                break;
        }
    }
}
