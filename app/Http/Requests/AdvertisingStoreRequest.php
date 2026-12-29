<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdvertisingStoreRequest extends FormRequest
{
    protected $errorBag='adsStoreForm';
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
        $rules = [
            'title'          => ['required','string','max:150'],
            'province_id'    => ['required','exists:provinces,id'],
            'city_id'        => ['required','exists:cities,id'],
            'description'    => ['required','string','max:5000'],
//            'is_request'     => ['required',Rule::in([true,false])],
//            'show_info'      => ['required',Rule::in([true,false])],
            'address'        => ['required','string','max:255'],
            'type_id'        => ['required','integer',Rule::in(\App\Models\Type::market()->pluck('id')->all())],
            'category_id'    => ['required','exists:categories,id'],
            'property_id.*'  => ['required','exists:properties,id'],
            'pic' => ['nullable','image','mimes:jpeg,png,bmp,jpg,webp','max:2048'],
            'gallery' => ['nullable','array','max:8'],
            'gallery.*' => ['image','mimes:jpeg,png,bmp,jpg,webp','max:2048'],
            'deleted_gallery' => ['nullable','array'],
            'deleted_gallery.*' => ['integer','distinct'],
            'extraData' => ['nullable','array'],
            'property_id' => ['nullable','array'],
            'status' => ['nullable', Rule::in([0,1,2])],
            'for_customer' => ['nullable','boolean'],
            'customer_mobile' => $this->routeIs('dashboard.ads.store') && $this->boolean('for_customer')
                ? ['required', new \App\Rules\CheckMobileNumberFormat()] : ['nullable','string'],
            'agreement_amount' => ['nullable','boolean'],
            'amount' => ['nullable','integer','min:0'],
            'area' => ['nullable','numeric','min:1'],
            'rooms' => ['nullable','integer','between:0,100'],
            'floor' => ['nullable','integer','between:-10,200'],
            'show_info' => ['nullable','boolean'],
            'instantaneous' => ['nullable','boolean'],
            'request_consultant' => ['nullable','boolean'],
            'is_certified' => ['sometimes','boolean'],
            'is_vip' => ['nullable','boolean'],
            'is_request' => ['nullable','boolean'],
            'lat' => ['nullable','numeric','between:-90,90'],
            'lng' => ['nullable','numeric','between:-180,180'],
        ];
        $publicRules = (new EstateSubmissionRequest)->merge($this->only(['province_id','category_id']))->rules();
        foreach ($publicRules as $field=>$constraints) {
            if (strpos($field,'extraData')===0 || in_array($field,['city_id','property_id.*'],true)) $rules[$field]=$constraints;
        }
        return array_replace($rules, \App\Support\HousingPrice::rules($this->input('type_id'),$this->boolean('agreement_amount')));
    }
}
