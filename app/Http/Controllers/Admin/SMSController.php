<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Users\Contact;
use App\Models\Users\SMS;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class SMSController extends Controller
{
    public function index(Request $request)
    {
        $dataList=SMS::with('creator')->orderBy('id','DESC');

        if (array_key_exists('string',$request->all()) && !empty($request['string'])){
            $dataList=$dataList->where('mobile','like','%'.$request['string'].'%')
                ->orWhere('message','like','%'.$request['string'.'%']);
        }
        $dataList=$dataList->paginate();
        $paginatedLinks=paginationLinks($dataList);
        return Inertia::render('Dashboard/SMS/Index',compact('dataList','paginatedLinks'));
    }
    public function store(Request $request){
        $request->validateWithBag('smsForm',[
            'contact_id'   => ['required','exists:contacts,id'],
            'message'      => ['required','max:250']
        ],[],['contact_id'=>'گروه مخاطب']);
        $contacts=Contact::find($request['contact_id']);
        foreach ($contacts->peoples as $index => $item) {
            SMS::create([
                'mobile'    => replace_number2($item->mobile),
                'message'   => $request['message'],
                'created_user' => Auth::id(),
            ]);
            $sms=new \App\Lib\SMS($item->mobile,$request['message'],'h6cb5viqrf');
            $sms->paternSMS();
        }
        return redirect()->back()->with('message','پیام های ارسالی در صف ارسال قرار گرفت');
    }
}
