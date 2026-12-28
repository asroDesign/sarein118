<?php

namespace App\Rules;

use App\Models\User;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class PasswordCheck implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    protected $mobile;
    public function __construct($request)
    {
        $this->mobile=$request['mobile'];
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $user=User::where('mobile',$this->mobile)->first();
        if ($user && $user->account_status=='active' )
        {
            if ( Hash::check($value, $user->password))
            {
                return true;
            }
            return false;
        }
        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'رمز عبور وارد شده اشتباه است.';
    }
}
