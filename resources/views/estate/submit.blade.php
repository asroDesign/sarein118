@extends('estate.layout')
@section('content')
<div class="wrap submission-page">
    <nav class="breadcrumbs" aria-label="مسیر صفحه"><a href="/">صفحه اصلی</a> / ثبت آگهی ملک</nav>
    <div class="section-heading"><div><p class="overline">یک فرصت تازه برای ملک شما</p><h1>ملک‌تان را معرفی کنید.</h1><p>مشخصات دقیق و تصاویر روشن، به انتخاب بهتر کمک می‌کنند.</p></div><span class="submission-badge"><svg class="p-icon" aria-hidden="true"><use href="/estate/solar.svg#i-home"/></svg> ثبت آگهی املاک</span></div>
    @if(session('success'))
        <section class="notice" role="status"><h2>آگهی شما ثبت شد</h2><p>{{ session('success') }}</p>
        @if(session('payment_pending'))<p>این نوع آگهی هزینه دارد.</p><form method="post" action="{{ route('user.adsPayment') }}">@csrf<input type="hidden" name="id" value="{{ session('submission_id') }}"><button class="button">پرداخت با سامان</button></form><p>برای پیگیری می‌توانید با دفتر املاک هماهنگ کنید.</p>@endif
        <a href="/">بازگشت به آگهی‌ها <svg class="p-icon" aria-hidden="true"><use href="/estate/solar.svg#i-arrow"/></svg></a></section>
    @endif
    @guest
        <section class="panel login-required"><span class="brand-mark"><svg class="p-icon" aria-hidden="true"><use href="/estate/solar.svg#i-home"/></svg></span><h2>برای ثبت آگهی وارد حساب خود شوید</h2><p>پس از ورود به همین صفحه برمی‌گردید و می‌توانید مشخصات ملک را ثبت کنید.</p><div><a class="button" href="/login">ورود و ادامه ثبت آگهی <svg class="p-icon" aria-hidden="true"><use href="/estate/solar.svg#i-arrow"/></svg></a><a class="outline" href="/register">ایجاد حساب کاربری</a></div></section>
    @else
        @if($errors->any())
            <div class="notice form-errors" role="alert" tabindex="-1">
                <strong>لطفاً موارد زیر را بررسی کنید:</strong>
                <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                @if($errors->has('pic') || $errors->has('gallery'))
                    <p>تصویر اصلی باید JPG، PNG یا WebP و حداکثر ۲ مگابایت باشد؛ مجموع تصاویر نباید از ۶ مگابایت بیشتر شود.</p>
                @endif
                @if(session('estate_pending_uploads.pic.0') || session('estate_pending_uploads.gallery.0'))
                    <p>تصاویر معتبر قبلی نگه داشته شده‌اند و همراه فرم ارسال می‌شوند.</p>
                @endif
            </div>
        @endif
        <div class="submission-layout">
            <form method="post" action="{{ route('adsStore') }}" enctype="multipart/form-data" data-estate-form>
                @csrf
                <section class="panel"><h2><span class="step-number">۱</span> مشخصات اصلی</h2><div class="submission-fields">
                    <label class="span-all" for="listing-title">عنوان آگهی <span>*</span><input id="listing-title" name="title" maxlength="150" required value="{{ old('title') }}" placeholder="مثلاً آپارتمان ۱۱۰ متری دوخوابه با تراس"></label>
                    <label for="listing-category">دسته‌بندی ملک <span>*</span><select id="listing-category" name="category_id" required><option value="">انتخاب دسته‌بندی</option>@foreach($categories as $category)<option value="{{ $category->id }}" {{ old('category_id')==$category->id?'selected':'' }}>{{ $category->title }}</option>@endforeach</select></label>
                    <label for="listing-type">نوع آگهی <span>*</span><select id="listing-type" name="type_id" required><option value="">انتخاب نوع آگهی</option>@foreach($types as $type)<option data-kind="{{ $type->market_kind }}" value="{{ $type->id }}" {{ old('type_id')==$type->id?'selected':'' }}>{{ $type->title }}{{ $type->is_planed && $type->amount ? ' — دارای هزینه ثبت' : '' }}</option>@endforeach</select></label>
                    <label class="span-all" for="listing-description">توضیحات ملک <span>*</span><textarea id="listing-description" name="description" required maxlength="5000" rows="8" placeholder="درباره نورگیری، نقشه، دسترسی و شرایط معامله بنویسید.">{{ old('description') }}</textarea><small data-description-error hidden>توضیحات ملک را وارد کنید.</small></label>
                </div></section>
                <section class="panel"><h2><span class="step-number">۲</span> موقعیت و قیمت</h2><div class="submission-fields">
                    <label for="listing-province">استان <span>*</span><select id="listing-province" name="province_id" required><option value="">انتخاب استان</option>@foreach($provinces as $province)<option value="{{ $province->id }}" {{ old('province_id')==$province->id?'selected':'' }}>{{ $province->title }}</option>@endforeach</select></label>
                    <label for="listing-city">شهر <span>*</span><select id="listing-city" name="city_id" required><option value="">انتخاب شهر</option>@foreach($cities as $city)<option value="{{ $city->id }}" data-province="{{ $city->province_id }}" {{ old('city_id')==$city->id?'selected':'' }}>{{ $city->title }}</option>@endforeach</select></label>
                    <label class="span-all" for="listing-address">محله و آدرس <span>*</span><input id="listing-address" name="address" maxlength="255" required value="{{ old('address') }}" placeholder="محله، خیابان اصلی و محدوده ملک"><small>این آدرس در صفحه آگهی نمایش داده می‌شود.</small></label>
                    <label>نام محله<input name="district" maxlength="100" value="{{ old('district') }}"></label>
                    <label data-deposit hidden>ودیعه / رهن (تومان)<input name="deposit_amount" inputmode="numeric" value="{{ old('deposit_amount') }}" placeholder="برای اجاره بدون ودیعه، صفر وارد کنید"></label>
                    <label data-rent hidden>اجاره ماهانه (تومان)<input name="monthly_rent" inputmode="numeric" value="{{ old('monthly_rent') }}"></label>
                    <label for="listing-amount">قیمت پیشنهادی (تومان)<input id="listing-amount" name="amount" type="text" inputmode="numeric" value="{{ old('amount') }}" placeholder="مثلاً ۵۰۰۰۰۰۰۰۰۰"></label>
                    <label class="check" for="listing-agreement"><input id="listing-agreement" type="checkbox" name="agreement_amount" value="1" {{ old('agreement_amount')?'checked':'' }}>قیمت توافقی است</label>
                    <details class="span-all"><summary>مختصات روی نقشه (اختیاری)</summary><div class="submission-fields"><label for="listing-lat">عرض جغرافیایی<input id="listing-lat" name="lat" type="number" step="any" min="-90" max="90" value="{{ old('lat') }}"></label><label for="listing-lng">طول جغرافیایی<input id="listing-lng" name="lng" type="number" step="any" min="-180" max="180" value="{{ old('lng') }}"></label></div></details>
                </div></section>
                <section class="panel"><h2><span class="step-number">۳</span> جزئیات و امکانات</h2><div class="submission-fields">
                    <label for="listing-area">متراژ (متر مربع)<input id="listing-area" name="area" inputmode="decimal" value="{{ old('area') }}" placeholder="۱۱۰"></label>
                    <label for="listing-rooms">تعداد اتاق خواب<input id="listing-rooms" name="rooms" inputmode="numeric" value="{{ old('rooms') }}" placeholder="۲"></label>
                    <label for="listing-floor">طبقه<input id="listing-floor" name="floor" inputmode="numeric" value="{{ old('floor') }}" placeholder="۳"></label>
                </div>@if($properties->count())<div class="amenities">@foreach($properties as $property)<label class="check" data-category="{{ $property->category_id }}"><input type="checkbox" name="property_id[]" value="{{ $property->id }}" {{ in_array($property->id,(array)old('property_id',[]))?'checked':'' }}>{{ $property->title }}</label>@endforeach</div>@endif
                    @if($categoryFormOptions->count())<div class="submission-fields custom-form-fields">@foreach($categoryFormOptions as $link)@php($field=$link->form_option)@php($choices=(array)($field->valueDecode?:[]))
                        <div class="custom-field span-all" data-category-option data-category="{{ $link->category_id }}">
                            @if($field->type==='textarea')<label>{{ $field->name }}<textarea name="extraData[{{ $field->id }}]" rows="3">{{ old('extraData.'.$field->id) }}</textarea></label>
                            @elseif($field->type==='select')<label>{{ $field->name }}<select name="extraData[{{ $field->id }}]"><option value="">انتخاب کنید</option>@foreach($choices as $choice)<option value="{{ $choice }}" {{ old('extraData.'.$field->id)==$choice?'selected':'' }}>{{ $choice }}</option>@endforeach</select></label>
                            @elseif($field->type==='checkbox')<fieldset><legend>{{ $field->name }}</legend><div class="amenities">@foreach($choices as $choice)<label class="check"><input type="checkbox" name="extraData[{{ $field->id }}][]" value="{{ $choice }}" {{ in_array($choice,(array)old('extraData.'.$field->id,[]))?'checked':'' }}>{{ $choice }}</label>@endforeach</div></fieldset>
                            @elseif($field->type==='radio')<fieldset><legend>{{ $field->name }}</legend><div class="amenities">@foreach($choices as $choice)<label class="check"><input type="radio" name="extraData[{{ $field->id }}]" value="{{ $choice }}" {{ old('extraData.'.$field->id)==$choice?'checked':'' }}>{{ $choice }}</label>@endforeach</div></fieldset>
                            @else<label>{{ $field->name }}<input type="{{ $field->type==='number'?'number':'text' }}" name="extraData[{{ $field->id }}]" value="{{ old('extraData.'.$field->id) }}"></label>@endif
                        </div>
                    @endforeach</div>@endif
                </section>
                <section class="panel"><h2><span class="step-number">۴</span> تصاویر ملک</h2><p class="fine">فرمت JPG، PNG یا WebP؛ حداکثر ۲ مگابایت برای هر تصویر، ۸ تصویر در گالری و ۶ مگابایت در مجموع.</p><div class="submission-fields">
                    <label for="listing-photo">تصویر اصلی<input id="listing-photo" name="pic" type="file" accept="image/jpeg,image/png,image/webp" data-image-picker></label>
                    <label for="listing-gallery">تصاویر بیشتر<input id="listing-gallery" name="gallery[]" type="file" accept="image/jpeg,image/png,image/webp" multiple data-image-picker></label>
                </div><div data-image-previews class="image-previews" aria-live="polite"></div><p data-upload-error class="upload-error" role="alert"></p></section>
                <section class="panel"><h2>تنظیمات انتشار</h2><div class="submission-options">
                    @foreach(['show_info'=>'شماره تماس حساب من در آگهی نمایش داده شود','request_consultant'=>'برای قیمت‌گذاری به مشاوره نیاز دارم','instantaneous'=>'آگهی فوری است','is_request'=>'این آگهی درخواست ملک است'] as $key=>$label)<label class="check"><input name="{{ $key }}" type="checkbox" value="1" {{ old($key)?'checked':'' }}>{{ $label }}</label>@endforeach
                </div><div class="submit-actions"><p class="fine">آگهی پس از بررسی مدیریت منتشر می‌شود.</p><button class="button" type="submit" data-submit-listing>ثبت آگهی برای بررسی <svg class="p-icon" aria-hidden="true"><use href="/estate/solar.svg#i-arrow"/></svg></button></div></section>
            </form>
            <aside><div class="panel submission-help"><p class="overline">یک آگهی بهتر</p><h2>جزئیات کوچک، تفاوت‌های بزرگ</h2><ul><li>عنوانی کوتاه و دقیق بنویسید.</li><li>متراژ و امکانات واقعی را وارد کنید.</li><li>از تصاویر روشن و واضح استفاده کنید.</li><li>شرایط قیمت و معامله را شفاف توضیح دهید.</li></ul><a class="text-link" href="/contact-us">نیاز به راهنمایی دارید؟ <svg class="p-icon" aria-hidden="true"><use href="/estate/solar.svg#i-arrow"/></svg></a></div></aside>
        </div>
    @endguest
</div>
<script src="{{ asset('libs/tinymce/js/tinymce/tinymce.min.js') }}" defer></script>
<script src="{{ asset('estate/submission.js') }}?v=2" defer></script>
@endsection
