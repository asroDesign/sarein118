<?php

namespace App\Http\Requests\Users;

use App\Rules\BankCode;
use App\Rules\CheckIBANCode;
use App\Rules\CheckMobileNumberFormat;
use App\Rules\NationalCode;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserStoreRequest extends FormRequest
{
    protected $errorBag='userForm';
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
        $mayValid=[
//            'first_name'       => ['required','string','min:3'],
            'last_name'        => ['required','string'],
            'national_code'    => ['required',new NationalCode(),'unique:users'],
            'mobile'           => ['required',new CheckMobileNumberFormat(),'unique:users'],
            'username'         => ['required','string','min:5','unique:users,username'],
            'province_id'      => ['required','exists:provinces,id'],
            'city_id'          => ['required','exists:cities,id'],
            'email'            => ['nullable','email','unique:users'],
            'bank_card_number' => ['nullable',new BankCode()],
            'sheba'            => ['nullable',new CheckIBANCode()],
            'account_status'   => ['required',Rule::in(['active', 'InActive'])],
            'gender'           => ['nullable',Rule::in(['male', 'female'])],
            'password'         => ['required',]
        ];
        return $mayValid;

    }
}
