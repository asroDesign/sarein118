<?php
namespace App\Support;

use Illuminate\Support\Facades\DB;

class EstateAlerts
{
    public static function inbox($reference, $userId, $subject, $message)
    {
        DB::transaction(function () use ($reference,$userId,$subject,$message) {
            $sent = DB::table('estate_deliveries')->insertOrIgnore([
                'reference'=>$reference.':'.$userId,'created_at'=>now(),'status'=>'inbox',
            ]);
            if ($sent) DB::table('messages')->insert([
                'user_id'=>$userId,'subject'=>$subject,'value'=>$message,'role'=>'user_notify',
                'created_at'=>now(),'updated_at'=>now(),
            ]);
        });
    }
}
