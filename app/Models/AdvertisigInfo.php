<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdvertisigInfo extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable=['advertisig_id','name','key','value'];
    protected $appends=['property'];
    public function getPropertyAttribute()
    {
        if ($this->attributes['key']=='property_id'){
            return Property::whereIn('id',json_decode($this->attributes['value']))->get();
        }
    }
}
