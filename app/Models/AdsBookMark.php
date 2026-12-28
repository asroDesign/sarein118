<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdsBookMark extends Model
{
    use HasFactory;
    protected $fillable=['advertisings_id','user_id'];
    public function ads()
    {
        return $this->belongsTo(Advertising::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
