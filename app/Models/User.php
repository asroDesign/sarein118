<?php

namespace App\Models;

use App\Lib\SMS;
use App\Notifications\SMSNotification;
use Carbon\Carbon;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Inertia\Inertia;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'first_name','last_name','mobile','age','national_code','birth_date','role','is_admin','account_status',
        'verification_code','verification_code_generate_time','username','forget_password_code','province_id','city_id',
        'email', 'password','profile_photo_path','company_name','banner_url','company_info'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];


    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'company_info'     =>'object'
    ];

    public function findForPassport($mobile)
    {
        return $this->where('mobile',$mobile)->first();
    }
    public function province(){
        return $this->belongsTo(Province::class);
    }
    public function city()
    {
        return $this->belongsTo(City::class);
    }
    protected $appends = [
        'profile_photo_url', 'statusText','fullName', 'levelText', /*'companyLogoUrl'*/
    ];

    public function getFullNameAttribute()
    {
        return trim($this->first_name.' '.$this->last_name);
    }
    public function getStatusTextAttribute()
    {
        switch ($this->account_status) {
            case 'active':
                return 'فعال';
            case 'InActive':
                return 'غیر فعال';
        }
    }
    public static function userLevel()
    {
        $array=array();
        $array[0]=['id'=>'admin','name'=>'مدیر کل'];
        $array[1]=['id'=>'user','name'=>'کاربر'];
        $array[2]=['id'=>'consultant','name'=>'مشاور'];
        return $array;
    }
    public function getLevelTextAttribute()
    {
        switch ($this->attributes['role'] ?? 'user') {
            case 'admin':
                return 'مدیرکل';
            case 'consultant':
                return 'مشاور';
            case 'user':
                return 'کاربر';
        }
    }
    public function role()
    {
        return $this->attributes['role'] ?? 'user';
    }
    protected function defaultProfilePhotoUrl()
    {
        if (!empty($this->attributes['profile_photo_path']))
        {
            return  url('files/'.$this->profile_photo_path);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode(trim($this->first_name.' '.$this->last_name)) . '&color=7F9CF5&background=EBF4FF';
    }
    public static function resend($request)
    {
        $VerificationCode=rand(99999,1000000);
        $mobile=$request->get('mobile');
        $forget_password=$request->get('forget_password',false);
        $user=null;
        $result='error';
        $forget=false;
        $user=User::where(['mobile'=>$mobile])->first();
        if($forget_password==true)
        {
            if($user->account_status=='active')
            {
                $forget=true;
                $user->forget_password_code=$VerificationCode;
                $user->verification_code_generate_time = Carbon::now()->addMinutes(3);
                $result='ok';
            }
            else{
                $body = [
                    'msg' => 'حساب کاربری شما تاکنون فعال نشده است لطفا مجددا ثبت نام کنید',
                    'status'=>402
                ];
            }
        }
        else{
            if($user->account_status=='InActive')
            {
                $user->verification_code=$VerificationCode;
                $user->verification_code_generate_time = Carbon::now()->addMinutes(3);
                $result='ok';
            }
            if ($user->account_status=='active')
            {
                $body = [
                    'msg' => 'شماره تلفن وارد شده قبلا ثبت نام شده است',
                    'status'=>422
                ];
            }
        }
        if( $result=='ok' && $user)
        {
            $user->update();
            $c= $forget ? $user->forget_password_code : $user->verification_code;
            $message=env("APP_NAME",'املاک مسعود')."\n";
            $message.='کد تایید';
            $message.=" : ".$c;
//            $sms=new SMS($user->mobile,$message);
//            $sms->sendSms();
            $user->notify(new SMSNotification($user->mobile,$message));
            $body= [
                'status'=>200,
                'msg'=>'کد ارسال شد'
            ];
        }
        if ($request->path()=='forget-password')
        {
            session()->put('mobile_number',$request['mobile']);
            return redirect()->route('reset_password');
        }
        else{
            return response()->json($body,$body['status']);
        }
    }

}
