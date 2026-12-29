@extends('estate.panel.layout')
@section('panel-content')
@php
    $list = $admin ? '/dashboard/ads' : '/user/ads-list';
    $ticketsUrl = $admin ? '/dashboard/tickets' : '/user/ticket';
    $distribution = [$stats['active'], $stats['pending'], $stats['all']-$stats['active']-$stats['pending']];
    $requests = array_sum(array_column(array_slice($activity,-7),'requests'));
    $metrics = [
        [$list,'همه آگهی‌ها',$stats['all'],'bag','blue'],
        [$list.'?state=active','آگهی‌های فعال',$stats['active'],'buy','mint'],
        [$list.'?state=pending','در انتظار بررسی',$stats['pending'],'message','gold'],
        [$admin?'/dashboard/users':'/user/saved',$admin?'کاربران سامانه':'نشان‌شده‌ها',$stats['fourth'],$admin?'users':'heart','purple'],
    ];
@endphp
<div class="page-title">
    <div><h1>{{ $user->first_name ?: 'کاربر' }} عزیز، روزتان بخیر</h1><p>{{ $title }} · {{ \Morilog\Jalali\Jalalian::now()->format('l، j F Y') }}</p></div>
    <a class="button" href="{{ route($admin ? 'dashboard.ads.create' : 'adsSubmit') }}"><svg class="p-icon"><use href="/estate/solar.svg#i-add"/></svg>ثبت آگهی جدید</a>
</div>
<div class="metric-grid">
    @foreach($metrics as [$href,$label,$value,$icon,$tone])
        <a class="metric {{ $tone }}" href="{{ $href }}">
            @if($icon==='heart')<svg class="p-icon"><use href="/estate/solar.svg#i-heart"/></svg>
            @else<img src="/estate/glass/ic-glass-{{ $icon }}.svg" alt="" width="48" height="48">@endif
            <div>{{ $label }}<strong>{{ number_format($value) }}</strong></div>
        </a>
    @endforeach
</div>
@if($admin)
    <div class="metric-grid">
        @foreach([['property-requests?state=due','موعد پیگیری','due'],['visits?state=pending','رزرو در انتظار','visits'],['insights#reports','گزارش بررسی‌نشده','reports'],['ads?state=expiring','انقضا تا ۷ روز','expiring']] as [$url,$label,$key])
            <a class="panel" href="/dashboard/{{ $url }}">{{ $label }}<strong class="text-primary text-xl">{{ number_format($stats[$key]) }}</strong></a>
        @endforeach
    </div>
    <section class="panel lead-summary">
        <div><h2>درخواست‌های ملک</h2><small>فرم اصلی و صفحات ملک</small></div>
        <div>کل درخواست‌ها <b>{{ number_format($stats['requests']->total) }}</b></div>
        <div>۷ روز اخیر <b>{{ number_format($stats['requests']->weekly) }}</b></div>
        <a href="{{ route('dashboard.requests.index',['state'=>'pending']) }}">در انتظار تماس <b>{{ number_format($stats['requests']->pending) }}</b></a>
        <a class="button" href="{{ route('dashboard.requests.index') }}">مشاهده و تماس</a>
    </section>
@endif
<div class="dashboard-columns">
    <section class="panel">
        <div class="panel-section-title"><h2>روند ثبت آگهی</h2>
            <select id="period" aria-label="بازه نمودار"><option value="7">۷ روز اخیر</option><option value="14">۱۴ روز اخیر</option></select>
        </div>
        <div class="chart-key"><span>ثبت آگهی</span><span>فعال از این تعداد</span></div>
        <div dir="ltr" data-activity='@json($activity)' role="img" aria-label="تعداد آگهی‌های ثبت‌شده و فعال به تفکیک روز"></div>
    </section>
    <div class="grid gap-5 min-w-0">
        <section class="panel breakdown">
            <div><h2>وضعیت انتشار</h2>
                @foreach(['فعال','در انتظار','سایر'] as $index=>$label)<div class="legend-row">{{ $label }} <b>{{ number_format($distribution[$index]) }}</b></div>@endforeach
            </div>
            <div dir="ltr" data-distribution='@json($distribution)'>@if(!$stats['all'])بدون آگهی@endif</div>
        </section>
        <section class="panel request-trend">
            <div class="panel-section-title"><h2>استعلام قیمت ملک</h2><span class="pill">۷ روز اخیر</span></div>
            <strong class="text-2xl">{{ number_format($requests) }}</strong>
            <div dir="ltr" data-trend></div>
        </section>
    </div>
</div>
<div class="dashboard-columns">
    <section class="panel"><div class="panel-section-title"><h2>{{ $admin?'آخرین آگهی‌ها':'آگهی‌های اخیر من' }}</h2><a class="text-link" href="{{ $list }}">مشاهده همه</a></div>@include('estate.panel.table')</section>
    <section class="panel" id="notifications">
        <div class="panel-section-title"><h2>اعلان‌های اخیر</h2><span class="pill">{{ $messages->count() }}</span></div>
        @forelse($messages as $message)
            <div class="notification-row"><strong>{{ $message->subject }}</strong><p>{{ \Illuminate\Support\Str::limit(strip_tags($message->value),140) }}</p></div>
        @empty<p class="p-muted">هنوز اعلان تازه‌ای ندارید.</p>@endforelse
        <a class="quick-link" href="{{ $ticketsUrl }}"><svg class="p-icon"><use href="/estate/solar.svg#i-chat"/></svg>درخواست پشتیبانی باز <b>{{ $openTickets }}</b></a>
        @if($admin)
            <a class="quick-link" href="/dashboard/blogs/create"><svg class="p-icon"><use href="/estate/solar.svg#i-blog"/></svg>نوشتن مقاله</a>
            <a class="quick-link" href="/dashboard/properties"><svg class="p-icon"><use href="/estate/solar.svg#i-sliders"/></svg>مدیریت ویژگی‌های ملک</a>
        @endif
    </section>
</div>
<script src="/estate/charts.js?v=4" defer></script>
@endsection
