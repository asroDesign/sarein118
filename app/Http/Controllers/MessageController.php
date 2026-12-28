<?php

namespace App\Http\Controllers;


use App\Models\Users\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function show_read(Request $request)
    {
        $message=Message::firstWhere('id',$request['id']);
        $message->is_read=1;
        $message->read_date=now();
        $message->update();
        return 'ok';
    }
    public function get_my_notifications(Request $request)
    {
        $messages=Message::orderBy('id','DESC');
        $user=Auth::user();
        if ($user->role!='user')
        {
            $messages=$messages->where(['role'=>'admin_notify','user_id'=>$user->id]);
        }
        elseif ($user->role=='user')
        {
            $messages=$messages->where(['role'=>'user_notify','user_id'=>$user->id]);
        }
        $messages=$messages->limit(15)->get();

        return $messages;
    }
}
