<!doctype html>
<html lang="fa" dir="rtl" data-theme="estate">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>{{ $title }} | {{ $brand }}</title>
    <link rel="stylesheet" href="/estate/ui.css?v=9">
    <script src="/estate/panel.js?v=7" defer></script>
    <script src="/estate/jalali.js?v=1" defer></script>
@php $appearance=\App\Support\EstateSeo::settings(); @endphp
@include('estate.appearance')
</head>
<body class="estate-panel">
<a class="skip" href="#panel-main">رفتن به محتوای پنل</a>
@php
    $items = $admin ? json_decode(file_get_contents(resource_path('ui/navigation.json')),true) : collect([
        ['/user/dashboard','خانهٔ من','grid'], ['/user/ads-list','آگهی‌های من','list'],
        ['/user/saved','نشان‌شده‌ها','heart'], ['/user/package','بسته‌های آگهی','box'],
        ['/user/introduction-link','معرفی مشتری','referral'], ['/user/ticket','پشتیبانی','chat'],
        ['/user/wallet','تراکنش‌ها','wallet'], ['/user/profile','حساب کاربری','user']
    ])->map(function ($row) { return array_combine(['href','label','icon'],$row); });
@endphp
<aside class="panel-sidebar" id="panel-sidebar">
    <a class="panel-brand" href="/">@if(!empty($appearance['ESTATE_LOGO']))<img class="h-10 w-12 object-contain" alt="" src="{{ asset('files/'.$appearance['ESTATE_LOGO']) }}">@else<svg class="p-icon"><use href="/estate/solar.svg#i-home"/></svg>@endif {{ $brand }}</a>
    <nav aria-label="منوی پنل">
        @foreach($items as $item)
            @if(!empty($item['group']))<div class="workspace-label">{{ $item['group'] }}</div>@endif
            <a href="{{ $item['href'] }}" @if(request()->getPathInfo()===$item['href']) aria-current="page" @endif>
                <svg class="p-icon"><use href="/estate/solar.svg#i-{{ $item['icon'] }}"/></svg>{{ $item['label'] }}
            </a>
        @endforeach
    </nav>
    <form action="/logout" method="post">@csrf<button type="submit" class="logout-button"><svg class="p-icon"><use href="/estate/solar.svg#i-logout"/></svg>خروج از حساب</button></form>
</aside>
<div class="panel-workspace">
    <header class="panel-topbar">
        <button type="button" class="nav-toggle" data-menu-toggle aria-label="منو" aria-controls="panel-sidebar" aria-expanded="false"><svg class="p-icon"><use href="/estate/solar.svg#i-menu"/></svg></button>
        <form class="panel-search" action="{{ $admin?'/dashboard/ads':'/user/ads-list' }}">
            <svg class="p-icon"><use href="/estate/solar.svg#i-search"/></svg>
            <input type="search" name="q" maxlength="120" aria-label="جستجوی ملک" placeholder="جستجو در آگهی‌ها…">
        </form>
        <div class="topbar-actions">
            @if(auth()->user()->is_admin==1)<a href="{{ $admin?'/user/dashboard':'/dashboard' }}" class="switch-panel">{{ $admin?'پنل کاربری':'پنل مدیریت' }}</a>@endif
            <a href="{{ $admin?'/dashboard':'/user/dashboard' }}#notifications" aria-label="اعلان‌ها"><svg class="p-icon"><use href="/estate/solar.svg#i-bell"/></svg></a>
            <a href="/user/profile" class="avatar" aria-label="حساب کاربری">{{ mb_substr($user->first_name?:'ک',0,1) }}</a>
            <div class="account-name"><b>{{ trim($user->first_name.' '.$user->last_name)?:'کاربر' }}</b><small>{{ $admin?'مدیر سامانه':'حساب شخصی' }}</small></div>
        </div>
    </header>
    <main class="panel-main" id="panel-main">
        @if(session('success'))<div class="notice" role="status">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="notice form-errors" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
        @yield('panel-content')
    </main>
</div>
</body></html>
