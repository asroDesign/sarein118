<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TypeRequest extends FormRequest
{
    protected $errorBag='typeForm';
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
            'title'        => ['required','unique:types,title'],
            'is_planed'    => ['required','numeric'],
        ];
        if ($this->request->get('is_planed')==1)
        {
            $myValid=array_merge($myValid,[
                'amount'       => ['required','numeric'],
                'exp_date_ads' => ['required','numeric'],
                'offer'        => ['required','numeric'],
            ]);
        }

        return $myValid;
    }
}
