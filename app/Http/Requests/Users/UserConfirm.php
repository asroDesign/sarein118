<?php

namespace App\Http\Requests\Users;

use App\Rules\CheckMobileNumberFormat;
use Illuminate\Foundation\Http\FormRequest;

class UserConfirm extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $myValid= [
            'mobile' => ['required',new CheckMobileNumberFormat(),'exists:users,mobile'],
            'Code'  => 'required|min:6'
        ];
        if ($this->path()=='api/v1/reset_password'){
            $myValid=array_merge($myValid,[
                'changepassword'  => 'required|min:6'
            ]);
        }
        return $myValid;
    }
}
