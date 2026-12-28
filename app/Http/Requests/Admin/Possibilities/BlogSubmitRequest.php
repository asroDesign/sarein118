<?php

namespace App\Http\Requests\Admin\Possibilities;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class BlogSubmitRequest extends FormRequest
{
    protected $errorBag='blogForm';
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
        $myValid=[
            'title'       => ['required','string','max:150'],
            'meta'        => ['required','string','max:160'],
            'category_id' => ['required','exists:blog_categories,id'],
            'status'      => ['required',Rule::in([1,0,-1])],
            'description' => ['required'],
            'pic'         => [
    'nullable',
    'file',
    'mimes:jpeg,jpg,png,bmp,webp',
    'max:5120',
],
            'e_name'      => ['required','string','max:180'],
            'keyword'     => ['nullable','array','max:250'],
        ];
        $myValid['e_name'][] = Rule::unique('blogs', 'e_name')->ignore($this->route('id'));
        return $myValid;
    }
}
