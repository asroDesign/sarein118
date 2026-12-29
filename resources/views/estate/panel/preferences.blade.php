@extends('estate.panel.layout')
@section('panel-content')
<div class="page-title"><h1>{{ $title }}</h1><a class="outline" href="/dashboard/seo">چیدمان صفحه، رسانه و سئو</a></div>
<form method="post" action="/dashboard/estate-settings" enctype="multipart/form-data" class="space-y-5">@csrf
<section class="panel"><h2>هویت بصری و تصویر آگهی</h2>
    <div class="grid sm:grid-cols-2 gap-4">
        <label>رنگ اصلی<input type="color" name="ESTATE_COLOR" value="{{ $settings['ESTATE_COLOR'] ?? '#696cff' }}"></label>
        <label>قلم سایت<select name="ESTATE_FONT">@foreach(['Estate'=>'ایران سنس','Tahoma'=>'Tahoma','Arial'=>'Arial'] as $key=>$font)<option value="{{ $key }}" {{ ($settings['ESTATE_FONT']??'Estate')===$key?'selected':'' }}>{{ $font }}</option>@endforeach</select></label>
        <label>لوگو برای سربرگ و واترمارک (PNG یا JPG)<input type="file" name="logo" accept="image/png,image/jpeg"></label>
        @if(!empty($settings['ESTATE_LOGO']))<label><img class="w-16" src="{{ asset('files/'.$settings['ESTATE_LOGO']) }}" alt="لوگوی سایت"><input type="checkbox" name="clear_logo" value="1">حذف لوگو</label>@endif
        <label>خروجی تصویر<select name="ESTATE_FORMAT">@foreach(['webp'=>'WebP','avif'=>'AVIF','original'=>'فرمت اولیه'] as $key=>$format)<option value="{{ $key }}" {{ ($settings['ESTATE_FORMAT']??'webp')===$key?'selected':'' }}>{{ $format }}</option>@endforeach</select></label>
        <label>واترمارک تصاویر جدید<select name="ESTATE_MARK"><option value="0">خاموش</option><option value="1" {{ !empty($settings['ESTATE_MARK'])?'selected':'' }}>روشن</option></select></label>
    </div>
    <p>GD: {{ extension_loaded('gd')?'فعال':'غیرفعال' }} · WebP: {{ function_exists('imagewebp')?'فعال':'غیرفعال' }} · AVIF: {{ function_exists('imageavif')?'فعال':'غیرفعال' }}</p>
</section>
<section class="panel"><h2>قالب‌های پیامک</h2><p>{{ config('estate.sms_key')?'کلید درگاه تنظیم شده است.':'درگاه غیرفعال است. کلید کاوه‌نگار را در محیط سرور تنظیم کنید.' }} ارسال نیازمند رضایت گیرنده است.</p>
    <div class="grid lg:grid-cols-2 gap-4">
        @foreach($templates as $key=>[$label,$default])
        <div class="bg-base-200 rounded-xl p-4 space-y-2"><label>{{ $label }}<input required maxlength="240" name="SMS_{{ $key }}" value="{{ $settings['SMS_'.$key] ?? $default }}"></label>
            <small>{{ $default }}</small><label>ارسال<select name="SEND_{{ $key }}"><option value="0">غیرفعال</option><option value="1" {{ ($settings['SEND_'.$key]??in_array($key,['confirmation','reminder']))?'selected':'' }}>فعال</option></select></label>
        </div>
        @endforeach
    </div>
    <button class="button">ذخیره تنظیمات</button>
</section>
</form>
<section class="panel" id="paths"><h2>نشانی‌های ۴۰۴ و انتقال دائمی ۳۰۱</h2><p>فقط مسیرهای داخلی پیدا نشده؛ بدون دامنه یا پارامترهای جستجو.</p>
    <form class="grid sm:grid-cols-3 items-end gap-4" method="post" action="/dashboard/estate-paths">@csrf
        <label>مسیر قدیمی<input id="source" name="source" required dir="ltr" placeholder="/old-address"></label>
        <label>مقصد<input name="target" required dir="ltr" placeholder="/blogs"></label><button class="button">ثبت انتقال</button>
    </form>
    @forelse($paths as $path)<div class="flex flex-wrap gap-3 items-center border-t pt-3">
        <button type="button" dir="ltr" class="break-all text-primary" data-source="{{ $path->source }}">{{ $path->source }}</button>
        <span dir="ltr" class="break-all">{{ $path->target ?? '404' }}</span><small>{{ $path->hits }} بازدید</small>
        <form class="mr-auto" method="post" action="/dashboard/estate-paths/{{ $path->id }}">@csrf @method('DELETE')<button class="text-error">حذف</button></form>
    </div>@empty<p>هنوز نشانی ثبت نشده است.</p>@endforelse
    @include('estate.pagination',['paginator'=>$paths])
</section>
@endsection
