<?php

namespace App\Models\Possibilities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FaqQuestion extends Model
{
    use HasFactory;
    protected $fillable=['faq_category_id','title','body','position','location','status'];

    public function category()
    {
        return $this->belongsTo(FaqCategory::class,'faq_category_id');
    }

    protected static function boot()
    {
        parent::boot();
        static::deleting(function($category){
            cache()->forget('faqList');
            foreach ($category->get() as $cat)
            {
                $cat->delete();
            }
        });
        static::creating(function(){
            cache()->forget('faqList');
        });
        static::updating(function(){
            cache()->forget('faqList');
        });
    }
}
