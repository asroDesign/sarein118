<?php

namespace App\Models\Possibilities;

use App\Models\Possibilities\TicketMessage;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Ticket extends Model
{
    use HasFactory;
    protected $fillable=['user_id','subject','department','status','is_read','priority'];

    public static function getData($request)
    {
        $dataList=Ticket::with(['user','messages.user'])->orderBy('id','DESC');
        if (array_key_exists('string',$request->all()) && !empty($request['string']))
        {
            $dataList=$dataList->where('subject','like','%'.$request['string'].'%')
                ->orWhereHas('messages',function ($query) use($request){
                    $query->where('message','like','%'.$request['string'].'%');
                });
        }
        if (array_key_exists('filter',$request->all()) && $request['filter']=='deactive')
        {
            $dataList=$dataList->where('status','deactive');
        }
        $dataList=$dataList->paginate();
        return $dataList;
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function messages()
    {
        return $this->hasMany(TicketMessage::class)->orderBy('id','DESC');
    }
    protected $appends=['statusText','humanDate'];
    public function getStatusTextAttribute()
    {
        switch ($this->attributes['status']){
            case 'deactive':
                return 'بسته شده';
            case 'admin_res':
                return 'پاسخ مدیر';
            case 'user_res':
                if (Auth::user()->user_role_id!=2 )
                {
                    return 'پاسخ کاربر';
                }
                else{
                    return 'پاسخ شما';
                }
            case 'pending':
                return 'درحال پردازش';
                break;
        }
    }
    public function getHumanDateAttribute()
    {
        return Carbon::parse($this->updated_at)->diffForHumans();
    }
}
