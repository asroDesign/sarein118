<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryFormOption extends Model
{
    use HasFactory;
    protected $fillable=['form_option_id','category_id'];
    public function form_option()
    {
        return $this->belongsTo(FormOption::class);
    }
}
