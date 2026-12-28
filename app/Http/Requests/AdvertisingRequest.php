<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdvertisingRequest extends FormRequest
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
        return [
            'user_id'      => ['required','exists:users,id'],
            'province_id'  => ['required','exists:provinces,id'],
            'city_id'      => ['required','exists:cities,id'],
            'title'        => ['required'],
            'description'  => ['required'],
            'pic'          => ['nullable','mimes:jpeg,png,bmp,jpg'],
//            'file.*'       => ['nullable','mimes:jpeg,png,bmp,jpg','video|mimetypes:video/mkv,mimetypes:video/mp4,mimetypes:video/3gp'],
        ];
    }
}
