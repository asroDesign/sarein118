<?php

namespace App\Models\Users;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SMS extends Model
{
    use HasFactory;
    protected $guarded=['id'];
    protected $primaryKey='id';

    public function creator(){
        return $this->belongsTo(User::class,'created_user')->withDefault(['fullName'=>'کاربر سایت']);
    }

}
