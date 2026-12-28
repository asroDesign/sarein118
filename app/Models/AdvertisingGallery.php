<?php

namespace App\Models;

use App\Lib\FileHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Intervention\Image\ImageManagerStatic as Image;
use Spatie\LaravelImageOptimizer\Facades\ImageOptimizer;

class AdvertisingGallery extends Model
{
    use HasFactory,SoftDeletes;
    protected $fillable=['advertisig_id','image_url'];
//    protected $appends=['image'];
    public function getImageAttribute()
    {
//        return get_thumbnail_image_url($this->attributes['image_url'],'files/ads','350');
        return FileHelper::url($this,'full',false);
    }

    public static function store($request,$ads_id)
    {
        foreach ($request->file('gallery', []) as $file) {
            $path = upload($file, 'gallery', auth()->id(), 'ads');
            static::create(['advertisig_id'=>$ads_id, 'image_url'=>$path]);
        }
    }
}
