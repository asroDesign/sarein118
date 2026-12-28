<?php

namespace App\Http\Requests\Users;

use App\Models\User;
use App\Rules\NationalCode;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserUpdateRequest extends FormRequest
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
        $user= $this->route()->getName()=='dashboard.users.update' ? User::firstWhere('mobile',$this->get('mobile')) : Auth::id();
        return [
            'first_name'       => ['required'],
            'last_name'        => ['required'],
            'password'         => ['nullable','min:6','max:100'],
            'email'            => ['nullable','string','email',Rule::unique('users')->ignore($user)],
            'national_code'    => ['nullable',new NationalCode(),Rule::unique('users')->ignore($user)],
            'pic'              => ['nullable','mimes:jpeg,png,jpg']
        ];
    }
}
