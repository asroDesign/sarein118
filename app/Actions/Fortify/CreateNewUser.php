<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Rules\CheckMobileNumberFormat;
use App\Rules\ValidateMobileNumber;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array  $input
     * @return \App\Models\User
     */
    public function create(array $input)
    {
        Validator::make($input, [
//            'name' => ['required', 'string', 'max:255'],
            'mobile' => ['required', 'digits:11', 'unique:users,mobile', new CheckMobileNumberFormat() ],
            'password' => $this->passwordRules(),
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['required', 'accepted'] : '',
        ])->validate();

        $active_code=random_int(100000,999999);
        $user = User::create([
            'account_status'=>'InActive',
//            'name' => $input['name'],
            'mobile' => $input['mobile'],
            'password' => Hash::make($input['password']),
            'verification_code' => $active_code,
            'verification_code_generate_time'  => Carbon::now()->addMinutes(3)
        ]);
        $user->notify(new \App\Notifications\SMSNotification($user->mobile, 'کد تأیید ثبت‌نام: '.$active_code));
        return $user;
    }
}
