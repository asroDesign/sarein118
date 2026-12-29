<!doctype html>
<html lang="fa" dir="rtl" data-theme="estate">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $seo['title'] }}</title><meta name="description" content="{{ $seo['description'] }}">
<meta name="robots" content="{{ $seo['noindex'] ? 'noindex,follow' : 'index,follow,max-image-preview:large' }}">
<link rel="canonical" href="{{ $seo['canonical'] }}">
<meta property="og:type" content="{{ isset($blog) ? 'article' : 'website' }}"><meta property="og:locale" content="fa_IR"><meta property="og:site_name" content="{{ $seo['brand'] }}">
@foreach(['title','description','image','url'] as $key)<meta property="og:{{ $key }}" content="{{ $seo[$key==='url'?'canonical':$key] }}">@endforeach
<meta name="twitter:card" content="summary_large_image"><meta name="twitter:title" content="{{ $seo['title'] }}"><meta name="twitter:description" content="{{ $seo['description'] }}"><meta name="twitter:image" content="{{ $seo['image'] }}">
<meta name="theme-color" content="#696cff">
<script type="application/ld+json">{!! json_encode($seo['schema'], JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT) !!}</script>
<link rel="preload" href="/fonts/IRANSansWeb.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/estate/ui.css">
<script src="{{ asset('estate/estate.js') }}" defer></script>
</head>
<body class="estate-site">
<a class="skip" href="#main">رفتن به محتوای اصلی</a>
<header class="header"><div class="wrap nav"><a class="brand" href="/" aria-label="{{ $seo['brand'] }}، صفحه اصلی"><span class="brand-mark"><svg class="p-icon"><use href="/estate/solar.svg#i-home"/></svg></span><span>{{ $seo['brand'] }}<small>آغاز یک جای بهتر</small></span></a><nav aria-label="منوی اصلی"><a href="/#listings">جستجوی ملک</a><a href="/blogs">مجله املاک</a><a href="/about-us">درباره ما</a><a href="/contact-us">تماس با ما</a></nav><div class="nav-actions"><a href="{{ auth()->check()?'/user/dashboard':'/login' }}">حساب کاربری</a><a class="button" href="/ads/submit"><svg class="p-icon"><use href="/estate/solar.svg#i-add"/></svg> ثبت آگهی</a></div></div></header>
<main id="main">@yield('content')</main>
<footer><div class="wrap footer-grid"><div><a class="brand" href="/">{{ $seo['brand'] }}</a><p>هر خانه، شروع یک داستان تازه است.<br>ملک مناسب خود را با اطلاعات روشن و انتخاب آگاهانه پیدا کنید.</p></div><div><strong>همراه شما</strong><a href="/#listings">مشاهده آگهی‌ها</a><a href="/ads/submit">ثبت ملک شما</a></div><div><strong>بیشتر بدانید</strong><a href="/blogs">مجله املاک</a><a href="/about-us">درباره ما</a><a href="/contact-us">تماس با ما</a>@auth @if(auth()->user()->is_admin == 1)<a href="/dashboard/seo">مدیریت سئو</a>@endif @endauth</div></div><div class="wrap footer-bottom">خرید، فروش و اجاره املاک <span>خانه‌ای برای زندگی، فضایی برای آینده</span></div></footer>
<a class="floating-call" href="tel:09120723513" aria-label="تماس با 09120723513" dir="ltr">
    <svg class="p-icon motion-safe:animate-phone-ring" aria-hidden="true"><use href="/estate/solar.svg#i-phone"/></svg>
    <span>09120723513</span>
</a>
</body></html>
