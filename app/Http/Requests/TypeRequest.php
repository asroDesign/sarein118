<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Type;
use Illuminate\Support\Str;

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
            'title'        => ['bail','required','string','max:100',Rule::unique('types','title')->ignore((int)$this->route('id')),
                function ($field,$title,$fail) {
                    $title = Str::lower($title);
                    if (!Type::kind($title)) {
                        $fail('نوع مجاز: خرید، فروش، رهن کامل، رهن و اجاره یا اجاره ماهانه.');
                    }
                }],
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
