<!doctype html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>{{ $title }} | {{ $brand }}</title><link rel="stylesheet" href="/estate/estate.css"><link rel="stylesheet" href="/estate/panel.css"><meta name="theme-color" content="#173e35"></head><body class="estate-panel">
<svg xmlns="http://www.w3.org/2000/svg" class="icon-sprite" aria-hidden="true"><symbol id="i-home" viewBox="0 0 24 24"><path d="m3 10 9-7 9 7v11h-6v-7H9v7H3z"/></symbol><symbol id="i-grid" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></symbol><symbol id="i-list" viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="3"/><path d="M8 8h8M8 12h8M8 16h5"/></symbol><symbol id="i-users" viewBox="0 0 24 24"><circle cx="9" cy="8" r="4"/><path d="M2 21v-3a7 7 0 0 1 14 0v3M17 4a4 4 0 0 1 0 8M18 15a5 5 0 0 1 4 5"/></symbol><symbol id="i-chat" viewBox="0 0 24 24"><path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4zM7 8h10M7 12h7"/></symbol><symbol id="i-heart" viewBox="0 0 24 24"><path d="M12 21 3 12C-3 4 8-1 12 6c4-7 15-2 9 6z"/></symbol><symbol id="i-wallet" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M3 8V5l14-3v3M21 11h-6v5h6"/></symbol><symbol id="i-settings" viewBox="0 0 24 24"><path d="M4 4v16M12 4v16M20 4v16M1 9h6M9 16h6M17 8h6"/></symbol><symbol id="i-arrow" viewBox="0 0 24 24"><path d="M20 12H4m6-6-6 6 6 6"/></symbol></svg>
<a class="skip" href="#panel-main">رفتن به محتوای پنل</a>
<div class="panel-mobile-top"><a class="brand" href="/">{{ $brand }}</a><button type="button" data-menu-toggle aria-controls="panel-sidebar" aria-expanded="false">☰ منو</button></div>
<aside class="panel-sidebar" id="panel-sidebar"><a class="brand" href="/"><span class="brand-mark">⌂</span><span>{{ $brand }}<small>{{ $admin?'مدیریت سامانه املاک':'فضای شخصی شما' }}</small></span></a><div class="workspace-label">{{ $admin?'میز کار مدیریت':'پنل کاربری' }} <span>●</span></div>
@php
$items=$admin ? [
['/dashboard','نمای کلی','grid'],
['/dashboard/ads','مدیریت آگهی‌ها','list'],
['/dashboard/packages','بسته‌های آگهی','list'],
['/dashboard/referrals','مشتریان معرفی‌شده','users'],
['/dashboard/users','کاربران','users'],
['/dashboard/tickets','پشتیبانی','chat'],
['/dashboard/categories','دسته‌بندی املاک','grid'],
['/dashboard/types','انواع معامله','grid'],
['/dashboard/properties','ویژگی‌های ملک','settings'],
['/dashboard/forms','فرم‌ها و فیلدها','list'],
['/dashboard/setting/main','تنظیمات عمومی','settings'],
['/dashboard/setting/system','تنظیمات سامانه','settings'],
['/dashboard/seo','مدیریت سئو','settings'],
['/dashboard/sms','پیامک‌ها','chat'],
['/dashboard/sms/contacts','مخاطبان پیامکی','users'],
['/dashboard/blogs','مطالب و مجله','list'],
['/dashboard/blogs/category','دسته‌های مجله','grid'],
['/dashboard/faq','پرسش‌های متداول','chat'],
['/dashboard/faq-category','دسته‌های پرسش‌ها','grid']
] : [['/user/package','بسته‌های آگهی','list'],['/user/introduction-link','معرفی مشتری','users'],['/user/dashboard','خانهٔ من','grid'],['/user/ads-list','آگهی‌های من','list'],['/user/saved','نشان‌شده‌ها','heart'],['/user/ticket','پشتیبانی','chat'],['/user/wallet','تراکنش‌ها','wallet'],['/user/profile','حساب کاربری','users']];
@endphp
<nav aria-label="منوی پنل">@foreach($items as [$href,$label,$icon])<a href="{{ $href }}" class="{{ request()->getPathInfo()===$href ? 'selected':'' }}" @if(request()->getPathInfo()===$href) aria-current="page" @endif><svg class="p-icon"><use href="#i-{{ $icon }}"/></svg>{{ $label }}@if(request()->getPathInfo()===$href)<span class="nav-dot">●</span>@endif</a>@endforeach</nav>
<div class="sidebar-bottom"><div class="sidebar-tip"><strong>{{ $admin?'مدیریت روشن، تجربه بهتر':'خانه بعدی‌تان را پیدا کنید' }}</strong><p>{{ $admin?'اطلاعات به‌روز، پایهٔ اعتماد کاربران است.':'انتخاب‌های خوب از یک جستجوی ساده شروع می‌شوند.' }}</p><a href="/">مشاهده وب‌سایت ←</a></div><form action="/logout" method="post">@csrf<button type="submit" class="logout-button">خروج از حساب ↗</button></form></div></aside>
<div class="panel-workspace"><header class="panel-topbar"><div><span class="p-muted">{{ $admin?'پنل مدیریت':'پنل کاربر' }}</span><span class="crumb-divider">/</span><strong>{{ $title }}</strong></div><div class="topbar-actions">@if(auth()->user()->is_admin==1)<a href="{{ $admin?'/user/dashboard':'/dashboard' }}" class="switch-panel">{{ $admin?'پنل کاربری':'پنل مدیریت' }}</a>@endif<span class="avatar">{{ mb_substr($user->first_name?:'ک',0,1) }}</span><div class="account-name"><b>{{ trim($user->first_name.' '.$user->last_name)?:'کاربر' }}</b><small>{{ $admin?'مدیر سامانه':'حساب شخصی' }}</small></div></div></header>
<main class="panel-main" id="panel-main">@if(session('success'))<div class="notice" role="status">{{ session('success') }}</div>@endif @if($errors->any())<div class="notice form-errors" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif @yield('panel-content')</main><div class="panel-copyright">{{ $brand }} · فضایی برای انتخاب بهتر</div></div><script src="/estate/panel.js" defer></script></body></html>
