@extends('estate.layout')
@section('content')
<div class="wrap py-10 space-y-6">
    <h1>قیمت ملک شما چقدر است؟</h1>
    <p>با آگهی‌های فروش مشابه مقایسه کنید. برای مقایسه محلی، مختصات تقریبی ملک را هم وارد کنید.</p>
    <form class="panel submission-fields" method="post" action="/valuation#estimate">
        @csrf
        @if($errors->any())<div role="alert" class="notice span-all">شهر، نوع ملک و متراژ را بررسی کنید. مختصات باید به‌صورت جفت وارد شود.</div>@endif
        @foreach(['city_id'=>['شهر',$cities],'category_id'=>['نوع ملک',$categories]] as $key=>[$label,$options])
            <label>{{ $label }}<select name="{{ $key }}" required><option value="">انتخاب کنید</option>
            @foreach($options as $option)<option value="{{ $option->id }}" {{ ($values[$key] ?? old($key))==$option->id?'selected':'' }}>{{ $option->title }}</option>@endforeach
            </select></label>
        @endforeach
        @foreach(['area'=>'متراژ (متر مربع)','rooms'=>'اتاق (اختیاری)','floor'=>'طبقه (اختیاری)','amount'=>'قیمت پیشنهادی به تومان (اختیاری)','lat'=>'عرض جغرافیایی (اختیاری)','lng'=>'طول جغرافیایی (اختیاری)'] as $key=>$label)
            <label>{{ $label }}<input inputmode="decimal" name="{{ $key }}" dir="ltr" {{ $key==='area'?'required':'' }} value="{{ $values[$key] ?? (is_scalar(old($key))?old($key):'') }}"></label>
        @endforeach
        <button class="button">تخمین و مقایسه قیمت</button>
    </form>
    @if($valuation) @include('estate.valuation-result') @endif
</div>
@endsection
