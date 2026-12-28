<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable=['title','ename','url','status','image_url','body'];
    protected $appends=['image'];
    public function getImageAttribute()
    {
        if ($this->attributes['image_url'])
        {
            return url('uploads/'.$this->attributes['image_url']);
        }
    }
}
