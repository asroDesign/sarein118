<?php

namespace App\Models\Users;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;
    protected $guarded=['id'];
    protected $primaryKey='id';
    public function getpeoplesAttribute(){
        return (array)json_decode($this->attributes['peoples']);
    }
}
