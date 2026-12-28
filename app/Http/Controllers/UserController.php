<?php

namespace App\Http\Controllers;


use App\Http\Requests\Users\PhoneRequest;
use App\Http\Requests\Users\UserConfirm;
use App\Http\Requests\Users\UserRegister;
use App\Http\Requests\Users\UserUpdateRequest;
use App\Lib\SMS;
use App\Models\User;
use App\Notifications\SMSNotification;
use App\Rules\CheckMobileNumberFormat;
use App\Rules\PasswordCheck;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use Laravel\Fortify\Contracts\LoginResponse;
use Session;
class UserController extends Controller
{
    public function confirm()
    {
        $mobile=Session::get('mobile_number');
        if($mobile)
        {
            return Inertia::render('Auth/Confirm',compact('mobile'));
        }
        else{
            return redirect('/');
        }
    }
    public function active_account_site(Request $request)
    {
        $request->validateWithBag('mobileConfirmForm',[
            'mobile'  => ['required','digits:11',new CheckMobileNumberFormat()],
            'active_code'  => ['required','digits:6']
        ],[],['active_code'=>'کد فعال سازی']);
        $user=User::where('mobile',$request['mobile'])->first();
        $mobile=$request->get('mobile');
        if ($user && $user->verification_code_generate_time && Carbon::parse($user->verification_code_generate_time)->isFuture())
        {
            $VerificationCode=$request->get('active_code');
            if ($user->verification_code==$VerificationCode)
            {
                $user->account_status='active';
                $user->verification_code=null;
                $user->update();
                \Illuminate\Support\Facades\Auth::guard()->login($user);
                $request->session()->regenerate();
                return redirect()->intended($user->is_admin ? '/dashboard' : '/user/dashboard');
            }
            else{
                return redirect()->back()
                    ->with('error',$mobile)->with('validate_error','کد وارد شده اشتباه می باشد')->withInput();
            }
        }
        else{
            return redirect()->back()
                ->with(['mobile_number'=>$mobile,'t'=>0])->with('error','تاریخ انقضا کد وارد شده اشتباه می باشد')->withInput();
        }
    }
    public function register(UserRegister $request)
    {
        $validator=$request->validated();
        $active_code = rand(99999, 1000000);
        $user=User::create([
            'mobile' => $validator['mobile'],
            'password' => Hash::make($validator['password']),
            'verification_code' => $active_code,
            'verification_code_generate_time' => Carbon::now()->addMinutes(3),
        ]);
        if($user)
        {
            $message=env("APP_NAME",'')."\n";
            $message.='کد تایید';
            $message.=" : ".$user->verification_code;
//            $sms=new SMS($validator['mobile'],$message);
//            $sms->paternSMS();
            $user->notify(new SMSNotification($validator['mobile'],$message));
        }
        $body = [
            'msg' => 'کد فعال سازی با موفقیت ارسال شد',
            'status'=>200,
        ];
        return response()->json($body,200);
    }
    public function SiteRegister(Request $request)
    {
        $request['mobile']=replace_number2($request->input('mobile'));
        $request->validateWithBag('userForm',[
            'mobile'    => ['required','numeric',new CheckMobileNumberFormat()],
            'password' => ['required','string','min:6',new PasswordCheck($request)],
        ],[],[]);
        $user=User::where('mobile',$request['mobile'])->first();
        if($user && $user->account_status=='active' && Hash::check($request->password, $user->password)) {
            \Illuminate\Support\Facades\Auth::guard()->login($user);
            return 'ok';
        }
        $active_code = rand(99999, 1000000);
        $user=User::updateOrCreate(
            ['mobile'  => $request['mobile']],[
            'password' => Hash::make($request['password']),
            'verification_code' => $active_code,
            'verification_code_generate_time' => Carbon::now()->addMinutes(3),
        ]);
        if($user)
        {
            $message=env("APP_NAME",'')."\n";
            $message.='کد تایید';
            $message.=" : ".$user->verification_code;
//            $sms=new SMS($request['mobile'],$message);
//            $sms->paternSMS();
            $user->notify(new SMSNotification($request['mobile'],$message));
        }
        $body = [
            'msg' => 'کد فعال سازی با موفقیت ارسال شد',
            'status'=>200,
        ];
        return response()->json($body,200);
    }
    public function active_account(UserConfirm $request)
    {
        $validator=$request->validated();
        $mobile=$request->get('mobile');
        $VerificationCodeGenrateTime=User::where('mobile',$mobile)->first();
        if ($VerificationCodeGenrateTime->account_status!='active')
        {
            if ($VerificationCodeGenrateTime->verification_code_generate_time > Carbon::now())
            {
                $VerificationCode=$request->get('Code');
                $user=User::with(['province','city'])->where(['mobile'=>$mobile,'verification_code'=>$VerificationCode,'account_status'=>'InActive'])->first();
                if ($user)
                {
                    $user->account_status='active';
                    $user->verification_code=null;
                    $user->update();
                    \Illuminate\Support\Facades\Auth::guard()->login($user);
                    return response()->json([
                        'status'=>200,
                        'msg'=>'حساب کاربری با موفقیت فعال شد',
                        'token'=>Auth::user()->createToken('estate')->accessToken,
                        'user' => $user
                    ]);

                }
                else{
                    $body = [
                        'msg' => 'کد وارد شده اشتباه می باشد',
                        'status'=>422,
                    ];

                    return response()->json($body,422);
                }
            }
            else{
                $body = [
                    'msg' => 'تاریخ انقضا کد وارد شده سپری شده است',
                    'status'=>400,
                ];
                return response()->json($body,400);
            }
        }
        else{
            $body = [
                'msg' => 'شماره تلفن وارد شده در حال حاضر فعال می باشد',
                'status'=>400,
            ];
            return response()->json($body,400);
        }
    }
    public function resend(PhoneRequest $request)
    {
        $validator=$request->validated();
        return User::resend($request);
    }
    public function sendCode(PhoneRequest $request)
    {
        $request->validateWithBag('sendCodeForm',[
            'mobile'  => ['required',new CheckMobileNumberFormat()]
        ]);
        $mobile=$request['mobile'];
        $user=User::where('mobile',$mobile)->first();
        if ($user)
        {
            $active_code=rand(99999,1000000);
            $user->update([
                'verification_code' => $active_code,
                'verification_code_generate_time' => Carbon::now()->addMinutes(3),
            ]);
            $user->notify(new SMSNotification($mobile,$active_code));
            return Inertia::render('Auth/Confirm',compact('mobile'));
        }
        session()->flash('error','شماره تلفن وارد شده در سامانه یافت نشد');
        return redirect()-> back();
    }
    public function forget_password(PhoneRequest $request)
    {
        $validator=$request->validated();
        return User::resend($request);
    }
    public function reset_password()
    {
        $mobile=Session::get('mobile_number');
        if($mobile)
        {
            return Inertia::render('Auth/ResetPasswordFromCode',compact('mobile'));
        }
        else{
            return redirect('/');
        }
    }
    public function change_password(UserConfirm $request)
    {
        $validator=$request->validated();
        $mobile=$request->get('mobile');
        if ($request->path()=='change-password'){
            $request->validateWithBag('ResetPasswordFromCodeForm',[
                'mobile' => ['required',new CheckMobileNumberFormat(),'exists:users,mobile'],
                'Code'   => ['required','digits:6'],
                'changepassword' => ['required','min:6']
            ],[],['Code'=>'کد فعالسازی']);
        }
        $user=User::where('mobile',$mobile)->first();
        if ($user)
        {
            if ($user->account_status=='active')
            {
                if ($user && $user->verification_code_generate_time && Carbon::parse($user->verification_code_generate_time)->isFuture())
                {
                    $VerificationCode=$request->get('Code');
                    $user=User::where(['mobile'=>$mobile,'forget_password_code'=>$VerificationCode])->first();
                    if ($user)
                    {
                        $user->forget_password_code=null;
                        $user->password=$user->password=Hash::make($request['changepassword']);
                        $user->update();
                        \Illuminate\Support\Facades\Auth::guard()->login($user);
                        if ($request->path()=='change-password'){
                            return app(LoginResponse::class);
                        }
                        else{
                            return response()->json([
                                'status'=>200,
                                'msg'=>'رمز عبور تغییر یافت',
                                'token'=>Auth::user()->createToken('estate')->accessToken,
                                'user' => $user
                            ]);
                        }
                    }
                    else{
                        $body = [
                            'msg' => 'کد تایید وارد شده اشتباه می باشد',
                            'status'=>400,
                        ];
                    }
                }
                else{
                    $body = [
                        'msg' => 'تاریخ انقضا کد وارد شده سپری شده است',
                        'status'=>400,
                    ];
                }
            }
            else{
                $body = [
                    'msg' => 'شماره تماس وارد شده فعال نشده است',
                    'status'=>400,
                ];
            }
        }
        else{
            $body = [
                'msg' => 'شماره تماس وارد شده در سیستم موجود نیست',
                'status'=>400,
            ];
        }
        if ($request->path()=='change-password'){
            session()->flash('error',$body['msg']);
            return back();
        }
        return response()->json($body,$body['status']);
    }

    public function user_info(Request $request)
    {
        $user=User::with(['province','city'])->firstWhere('id',Auth::id());
        return response()->json($user);
    }
    public function user_update(UserUpdateRequest $request)
    {
        $user=Auth::user();
        $image=null;
        if ($request->hasFile('pic')){
            if ($user->profile_photo_path){
                Storage::disk('public')->delete($user->profile_photo_path );
            }
            $image=self::upload($request['pic'],'avatar',rand(100,999),'avatar/'.$user->id);
        }
        $user->profile_photo_path=$image;
        if ($request['password'] && !empty($request['password'])){
            $user->password=Hash::make($request['password']);
        }
        $user->update($request->except(['password']));

        return response()->json([
            'msg'  => 'ویرایش اطلاعات با موفقیت انجام شد'
        ]);
    }
    public function login(Request $request)
    {
        $user=User::firstWhere('mobile',$request['mobile']);
        $validation=Validator::make($request->all(), [
            'mobile' => ['required', 'string',new CheckMobileNumberFormat(),'exists:users,mobile'],
            'password' => ['required','min:6'],
        ])->after(function ($validator) use ($user, $request) {
            if ($user && (! isset($request['password']) || ! Hash::check($request['password'], $user->password))) {
                $validator->errors()->add('password', 'رمز عبور وارد شده اشتباه است.');
            }
        });
        if (sizeof($validation->errors())>0)
        {
            return response()->json(["errors"=>$validation->errors()],422);
        }
        if ($user->account_status=='active')
        {
            \Illuminate\Support\Facades\Auth::guard()->login($user);
            return response()->json([
                'status'=>200,
                'msg'=>'ok',
                'token'=> Auth::user()->createToken('estate_token')->accessToken,
                'user' => User::with(['city','province'])->where('id',$user->id)->first()
            ]);
        }
        $body = [
            'msg' => 'حساب کاربری شما غیر فعال است.',
            'status'=>400,
        ];

        header('Content-Type: application/json', true, 400);
        return response()->json($body,400);
    }
}
