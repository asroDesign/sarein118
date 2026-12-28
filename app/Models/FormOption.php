<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormOption extends Model
{
    use HasFactory;
    protected $fillable=['name','key','type','value','status'];
    protected $casts=[
        'value' => 'array'
    ];
    public static function type()
    {
        $array['text']='اینپوت تکست';
        $array['textarea']='باکس نوشتاری';
        $array['number']='اینپوت عدد';
        $array['checkbox']='چک باکس';
        $array['radio']='رادیو باکس';
        $array['select']='منوی آبشاری';
        return $array;
    }
    protected $appends=['typeText','valueDecode'];
    public function getTypeTextAttribute(){
       return self::type()[$this->attributes['type']];
    }
    public function getValueDecodeAttribute()
    {
        return json_decode($this->attributes['value']);
    }
}
