<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Property extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable=['title','icon','status','category_id'];
    protected $appends=['imageUrl'];
    public function getImageUrlAttribute()
    {
        $icon = $this->attributes['icon'];
        if (!$icon) return null;
        return strpos($icon,'properties/') === 0 ? asset('files/'.$icon) : asset('uploads/'.basename($icon));
    }
}
