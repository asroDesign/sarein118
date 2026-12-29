<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule;
use App\Models\CategoryFormOption;
use Illuminate\Support\Facades\Storage;

class EstateSubmissionRequest extends FormRequest
{
    public function authorize() { return $this->user() !== null && $this->user()->account_status === 'active'; }

    protected function prepareForValidation()
    {
        $values=[];
        foreach (['amount','monthly_rent','deposit_amount','area','rooms','floor','lat','lng'] as $field) {
            if ($this->filled($field) && is_scalar($this->input($field))) {
                $values[$field]=strtr((string)$this->input($field),array_combine(preg_split('//u','۰۱۲۳۴۵۶۷۸۹٠١٢٣٤٥٦٧٨٩',-1,PREG_SPLIT_NO_EMPTY),str_split('01234567890123456789')));
            }
        }
        $this->merge($values);
    }

    public function rules()
    {
        $rules = [
            'title'=>['required','string','max:150'],
            'description'=>['required','string','max:5000'],
            'category_id'=>['required','integer',Rule::exists('categories','id')->where('status',1)->whereNull('deleted_at')],
            'type_id'=>['required','integer',Rule::in(\App\Models\Type::market()->pluck('id')->all())],
            'province_id'=>['required','integer',Rule::exists('provinces','id')->where('is_active',1)],
            'city_id'=>['required','integer',Rule::exists('cities','id')->where('province_id',$this->input('province_id'))],
            'address'=>['required','string','max:255'],
            'agreement_amount'=>['nullable','boolean'],
            'amount'=>['nullable','required_unless:agreement_amount,1','integer','min:0','max:999999999999999'],
            'area'=>['nullable','numeric','min:1','max:10000000'],
            'rooms'=>['nullable','integer','min:0','max:100'],
            'floor'=>['nullable','integer','min:-10','max:200'],
            'show_info'=>['nullable','boolean'],
            'request_consultant'=>['nullable','boolean'],
            'instantaneous'=>['nullable','boolean'],
            'is_request'=>['nullable','boolean'],
            'lat'=>['nullable','required_with:lng','numeric','between:-90,90'],
            'lng'=>['nullable','required_with:lat','numeric','between:-180,180'],
            'property_id'=>['nullable','array','max:50'],
            'property_id.*'=>['integer','distinct',Rule::exists('properties','id')->where('category_id',$this->input('category_id'))->where('status',1)->whereNull('deleted_at')],
            'extraData'=>['nullable','array','max:50'],
            'pic'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'gallery'=>['nullable','array','max:8'],
            'gallery.*'=>['image','mimes:jpg,jpeg,png,webp','max:2048'],
        ];
        $formOptions=CategoryFormOption::with('form_option')->where('category_id',$this->input('category_id'))->get();
        foreach($formOptions as $link) {
            $option=$link->form_option;
            if(!$option || !(int)$option->status) continue;
            $key='extraData.'.$option->id;
            $choices=(array)($option->valueDecode ?: []);
            if($option->type==='checkbox') {
                $rules[$key]=['nullable','array','max:50'];
                $rules[$key.'.*']=['string','max:191',Rule::in($choices)];
            } elseif(in_array($option->type,['select','radio'],true)) {
                $rules[$key]=['nullable','string','max:191',Rule::in($choices)];
            } elseif($option->type==='number') {
                $rules[$key]=['nullable','numeric','min:0','max:100000000'];
            } else {
                $rules[$key]=['nullable','string','max:5000'];
            }
        }
        if ($this->is('api/*')) {
            $rules['amount'] = ['nullable','integer','min:0','max:999999999999999'];
        }
        return array_replace($rules, \App\Support\HousingPrice::rules($this->input('type_id'),$this->boolean('agreement_amount')));
    }

    public function withValidator($validator)
    {
        $validator->after(function($validator) {
            $files=array_merge($this->hasFile('pic')?[$this->file('pic')]:[],(array)$this->file('gallery',[]));
            $bytes=0;
            foreach($files as $file) if($file instanceof \Illuminate\Http\UploadedFile && $file->isValid()) $bytes+=$file->getSize();
            $pending=$this->hasSession() ? (array)$this->session()->get('estate_pending_uploads',[]) : [];
            $pendingGallery=(array)($pending['gallery']??[]);
            if(!$this->hasFile('gallery') && count($pendingGallery)>8) $validator->errors()->add('gallery','حداکثر ۸ تصویر گالری مجاز است.');
            $pendingFiles=array_merge($this->hasFile('pic')?[]:(array)($pending['pic']??[]),$this->hasFile('gallery')?[]:$pendingGallery);
            foreach($pendingFiles as $item) {
                if(!empty($item['path']) && Storage::disk('local')->exists($item['path'])) $bytes+=Storage::disk('local')->size($item['path']);
            }
            if($bytes>6*1024*1024) $validator->errors()->add('gallery','حجم مجموع تصاویر نباید بیشتر از ۶ مگابایت باشد.');
        });
    }

    protected function failedValidation(Validator $validator)
    {
        if (!$this->hasSession() || $this->expectsJson()) parent::failedValidation($validator);
        $pending=$this->hasSession() ? (array)$this->session()->get('estate_pending_uploads',[]) : [];
        foreach(['pic','gallery'] as $field) {
            $uploads=$field==='pic' ? ($this->hasFile($field)?[$this->file($field)]:[]) : (array)$this->file($field,[]);
            $uploads=array_values(array_filter($uploads,function($file){return $file instanceof \Illuminate\Http\UploadedFile;}));
            if(!$uploads) continue;
            foreach((array)($pending[$field]??[]) as $old) if(!empty($old['path'])) Storage::disk('local')->delete($old['path']);
            $pending[$field]=[];
            foreach($uploads as $file) {
                if(!$file->isValid() || $file->getSize()>2*1024*1024 || !in_array($file->getMimeType(),['image/jpeg','image/png','image/webp'],true)) continue;
                $path=$file->store('estate-pending','local');
                if($path) $pending[$field][]=['path'=>$path,'name'=>$file->getClientOriginalName()];
            }
        }
        $this->session()->flash('estate_pending_uploads',$pending);
        parent::failedValidation($validator);
    }

    public function messages()
    {
        return ['required'=>'وارد کردن :attribute الزامی است.','required_unless'=>'قیمت را وارد کنید یا گزینهٔ توافقی را انتخاب کنید.','exists'=>':attribute انتخاب‌شده معتبر نیست.','integer'=>':attribute باید عدد صحیح باشد.','numeric'=>':attribute باید عدد باشد.','image'=>'فایل انتخاب‌شده باید تصویر باشد.','max.file'=>'حجم هر تصویر نباید بیشتر از ۲ مگابایت باشد.','mimes'=>'فرمت تصویر باید JPG، PNG یا WebP باشد.','gallery.max'=>'حداکثر ۸ تصویر گالری مجاز است.','city_id.exists'=>'شهر انتخاب‌شده باید متعلق به استان انتخاب‌شده باشد.'];
    }

    public function attributes()
    {
        return ['title'=>'عنوان آگهی','description'=>'توضیحات','category_id'=>'دسته‌بندی','type_id'=>'نوع آگهی','province_id'=>'استان','city_id'=>'شهر','address'=>'آدرس','amount'=>'قیمت','monthly_rent'=>'اجاره ماهانه','district'=>'نام محله','deposit_amount'=>'ودیعه','area'=>'متراژ','rooms'=>'تعداد اتاق','floor'=>'طبقه','pic'=>'تصویر اصلی','gallery'=>'گالری'];
    }
}
