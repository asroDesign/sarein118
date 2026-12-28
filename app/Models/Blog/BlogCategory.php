<?php

namespace App\Models\Blog;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BlogCategory extends Model
{
    use HasFactory,SoftDeletes;
    protected $primaryKey='id';
    protected $guarded=['id'];

    public function getImageAttribute(){
        if ($this->attributes['image_url'])
        {
            return url('files/'.$this->attributes['image_url'].'?version='.time());
        }
    }
    public function blogs()
    {
        return $this->hasMany(Blog::class,'category_id');
    }

    public function delete()
    {
        $this->blogs()->delete();
        return parent::delete();
    }
}
