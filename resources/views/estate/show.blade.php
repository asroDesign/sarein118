@extends('estate.layout')
@section('content')
<script type="application/ld+json">{!! json_encode(['@context'=>'https://schema.org','@type'=>'BreadcrumbList','itemListElement'=>[['@type'=>'ListItem','position'=>1,'name'=>'صفحه اصلی','item'=>url('/')],['@type'=>'ListItem','position'=>2,'name'=>$ad->title,'item'=>route('advertisingShow',$ad->id)]]],JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT) !!}</script>
<div class="wrap detail"><nav class="breadcrumbs" aria-label="مسیر صفحه"><a href="/">صفحه اصلی</a><span> / </span><a href="/?category={{ $ad->category_id }}#listings">{{ optional($ad->category)->title }}</a><span> / </span><a href="{{ route('estate.area',[$ad->city_id,$ad->district]) }}">{{ $ad->district ?: 'سایر املاک شهر' }}</a><span> / جزئیات ملک</span></nav><div class="detail-heading"><div><p class="overline">{{ optional($ad->type)->title }} · کد ملک {{ $ad->id }}</p><h1>{{ $ad->title }}</h1>
@if($ad->is_certified) @include('estate.certified') @endif
@if($ad->is_vip)<span class="featured-tag">آگهی برجسته</span>@endif
<p>{{ optional($ad->province)->title }} · {{ $ad->address }}</p></div><button type="button" class="outline" data-share>اشتراک‌گذاری <svg class="p-icon" aria-hidden="true"><use href="/estate/solar.svg#i-arrow"/></svg></button><span data-share-status role="status"></span></div><div class="detail-grid"><div><button class="gallery w-full cursor-zoom-in" type="button" aria-label="مشاهده تمام صفحه"><img id="main-photo" src="{{ \App\Support\EstateSeo::image($ad) }}" width="1200" height="800" alt="{{ $ad->title }}" fetchpriority="high"></button>@if($ad->gallery->count())<div class="thumbnails"><button type="button" data-photo="{{ \App\Support\EstateSeo::image($ad) }}"><img src="{{ \App\Support\EstateSeo::image($ad) }}" alt="تصویر اصلی"></button>@foreach($ad->gallery as $photo)<button type="button" data-photo="{{ \App\Lib\FileHelper::url($photo,'full',false) }}"><img src="{{ \App\Lib\FileHelper::url($photo,'full',false) }}" alt="تصویر {{ $loop->iteration }} از {{ $ad->title }}" loading="lazy"></button>@endforeach</div>@endif
@if($ad->video_path || $ad->tour_url || $ad->tour_scenes)
<section class="panel"><h2>بازدید مجازی</h2>
    @if($ad->video_path)<video class="w-full rounded-xl" preload="none" controls playsinline poster="{{ \App\Support\EstateSeo::image($ad) }}"><source src="{{ asset('files/'.$ad->video_path) }}" type="video/mp4"></video>@endif
    @if($ad->tour_scenes)
        <link rel="stylesheet" href="/estate/pannellum.css">
        <script defer src="/estate/pannellum.js"></script>
        <h3>بازدید ۳۶۰ درجه</h3>
        <div class="flex flex-wrap gap-2">
            @foreach($ad->tour_scenes as $scene)
                <button class="outline" type="button" aria-pressed="false" data-yaw="{{ $scene['yaw'] }}" data-panorama="{{ asset('files/'.$scene['file']) }}">{{ $scene['title'] }}</button>
            @endforeach
        </div>
        <div hidden id="panorama" class="h-96 rounded-xl" dir="ltr"></div>
    @endif
    @if($ad->tour_url)<a href="{{ $ad->tour_url }}" target="_blank" rel="noopener noreferrer" class="outline">مشاهده تور ۳۶۰ درجه</a>@endif
</section>
@endif
<div class="panel"><h2>درباره این ملک</h2><div class="description">{!! \App\Support\RichText::sanitize($ad->description) !!}</div></div><div class="panel"><h2>مشخصات و امکانات</h2><dl class="facts"><div><dt>دسته‌بندی</dt><dd>{{ optional($ad->category)->title }}</dd></div><div><dt>موقعیت</dt><dd>{{ optional($ad->province)->title }}</dd></div>@foreach($ad->info as $info)<div><dt>{{ $info->name }}</dt><dd>{{ $info->value }}</dd></div>@endforeach</dl></div>@if($valuation) @include('estate.valuation-result') @endif
@include('estate.inquiry')
@include('estate.listing-extras')
<div class="panel"><h2>موقعیت ملک</h2><p>{{ $ad->address }}</p>@if(is_numeric($ad->lat) && is_numeric($ad->lng))<a class="text-link" href="https://www.openstreetmap.org/?mlat={{ round($ad->lat,2) }}&mlon={{ round($ad->lng,2) }}#map=16/{{ round($ad->lat,2) }}/{{ round($ad->lng,2) }}" target="_blank" rel="noopener noreferrer">مشاهده محدوده تقریبی روی نقشه <svg class="p-icon" aria-hidden="true"><use href="/estate/solar.svg#i-arrow"/></svg></a>@endif</div></div><aside><div class="panel contact-card"><span class="overline">قیمت پیشنهادی</span><h2>{{ \App\Support\HousingPrice::label($ad) }}</h2>@if($valuation && $area && $ad->amount && !$ad->agreement_amount)<p>هر متر مربع: <b>{{ number_format($ad->amount/$area) }} تومان</b></p>@endif
@if($valuation)<a class="text-link" href="#estimate">مقایسه با املاک مشابه</a>@endif
<a class="outline" href="#inquiry">درخواست بازدید یا تماس</a>
<button class="text-primary" type="button" data-compare="{{ $ad->id }}">افزودن به مقایسه</button>
<a class="text-primary" data-comparison hidden>مقایسه</a>
<hr><h3>یک قدم نزدیک‌تر به خانه شما</h3><p>برای اطلاعات بیشتر و هماهنگی بازدید با آگهی‌دهنده تماس بگیرید.</p>@if($ad->show_info && $ad->user && $ad->user->mobile)<a class="button" href="tel:{{ preg_replace('/[^+0-9]/','',$ad->user->mobile) }}">تماس با آگهی‌دهنده</a>@else<p class="notice">شماره تماس این آگهی عمومی نیست.</p><a class="button" href="/contact-us">ارتباط با دفتر املاک</a>@endif
@auth<form method="post" action="{{ route('estate.bookmark',$ad->id) }}">@csrf<button class="outline" type="submit">{{ $ad->bookmark ? 'حذف از نشان‌شده‌ها' : 'ذخیره در نشان‌شده‌ها' }}</button></form>@else<a class="outline" href="/login">ورود برای ذخیره آگهی</a>@endauth @if(session('success'))<p role="status">{{ session('success') }}</p>@endif<p class="fine">پیش از پرداخت وجه، هویت آگهی‌دهنده و مدارک ملک را بررسی کنید.</p>@auth @if(auth()->user()->is_admin==1)<a href="/dashboard/seo#listing-{{ $ad->id }}">ویرایش سئوی آگهی</a>@endif @endauth</div></aside></div><section class="listings"><div class="section-heading"><h2>شاید خانهٔ شما اینجا باشد</h2><a href="/">همه آگهی‌ها <svg class="p-icon" aria-hidden="true"><use href="/estate/solar.svg#i-arrow"/></svg></a></div><div class="property-grid">@foreach($similar as $item)@include('estate.card')@endforeach</div></section></div>
@endsection
