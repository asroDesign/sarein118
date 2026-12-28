<?php

namespace App\Models\Blog;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blog extends Model
{
    use HasFactory,SoftDeletes;
    protected $primaryKey='id';
    protected $guarded=['id'];


    protected $appends=['statusText'];
    public function getImageAttribute()
    {
        return url('files/'.$this->attributes['image_url'].'?version='.time());
    }
    public function getThumImageAttribute()
    {
        return get_thumbnail_image_url($this->attributes['image_url'],'files/blog','205,220');
    }
    public function getKeywordAttribute(){
        return json_decode($this->attributes['keyword']);
    }
    public function getStatusTextAttribute()
    {
        switch ($this->attributes['status'])
        {
            case 1:
                return 'منتشر شده';
                break;
            case -1:
                return  'پیش نویس';
                break;
            case 0:
                return  'منتشر نشده';
                break;
        }
    }
    public function creator()
    {
        return $this->belongsTo(User::class,'create_user');
    }
    public function category()
    {
        return $this->belongsTo(BlogCategory::class,'category_id');
    }
}
