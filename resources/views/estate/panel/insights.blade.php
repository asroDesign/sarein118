@extends('estate.panel.layout')
@section('panel-content')
<div class="page-title"><div><h1>{{ $title }}</h1><p>بازدید صفحه ملک و کلیک روی تلفن از زمان فعال‌سازی ثبت می‌شوند؛ این اعداد کاربر یکتا یا تماس موفق نیستند.</p></div></div>
<form method="get" class="panel crm-fields"><label>از تاریخ<jalali-picker><input type="date" name="from" value="{{ $from->toDateString() }}"></jalali-picker></label><label>تا تاریخ<jalali-picker><input type="date" name="to" value="{{ $to->toDateString() }}"></jalali-picker></label><button class="button">اعمال بازه</button>
<a class="outline" href="?from={{ today()->toDateString() }}">امروز</a><a class="outline" href="?from={{ today()->subDays(6)->toDateString() }}">هفته اخیر</a></form>
<div class="metric-grid">
    @foreach(['بازدید ملک'=>array_sum(array_column($days,'view')),'کلیک تلفن'=>array_sum(array_column($days,'phone')),'درخواست بازدید'=>$visits,'پرونده‌های ثبت‌شده'=>$counts->sum(),'معاملات موفق'=>$team->sum('wins'),'کمیسیون ثبت‌شده (تومان)'=>$team->sum('fees')] as $label=>$value)<div class="panel">{{ $label }}<b class="text-xl text-primary">{{ number_format($value) }}</b></div>@endforeach
    <div class="panel">نرخ تبدیل درخواست به معامله<b class="text-xl text-primary">{{ $counts->sum()?round(100*$team->sum('wins')/$counts->sum(),1).'٪':'—' }}</b></div>
</div>
<section class="panel"><h2>بازدید و تماس</h2><div dir="ltr" data-traffic="{{ json_encode($days) }}"></div></section>
<section class="panel"><h2>ساعت‌های پربازدید به وقت تهران</h2><div class="overflow-auto"><div dir="ltr" class="min-w-[680px]" data-heat="{{ json_encode($heat) }}"></div></div></section>
<div class="grid lg:grid-cols-2 gap-5">
    <section class="panel"><h2>مرحله فعلی درخواست‌های ثبت‌شده در بازه</h2>
    @foreach($stages as $key=>$label)<div><div class="flex justify-between"><span>{{ $label }}</span><b>{{ $counts[$key] ?? 0 }}</b></div><progress class="ui-progress ui-progress-primary w-full" value="{{ $counts[$key] ?? 0 }}" max="{{ max(1,$counts->sum()) }}"></progress></div>@endforeach</section>
    <section class="panel"><h2>ترکیب آگهی‌های فعال فعلی</h2>@if($categories->count())<div data-categories="{{ json_encode($categories) }}"></div>@else<p>آگهی فعال نیست.</p>@endif</section>
</div>
<section class="panel"><h2>عملکرد مشاوران برای درخواست‌های همین بازه</h2>
    <div class="table-scroll"><table class="estate-table"><thead><tr><th>مشاور</th><th>پرونده</th><th>موفق</th><th>کمیسیون (تومان)</th></tr></thead><tbody>
        @foreach($team as $row)<tr><td>{{ isset($advisors[$row->advisor_id])?$advisors[$row->advisor_id]->first_name.' '.$advisors[$row->advisor_id]->last_name:($row->advisor_id ?: 'بدون مشاور') }}</td><td>{{ $row->total }}</td><td>{{ $row->wins }}</td><td>{{ number_format($row->fees ?? 0) }}</td></tr>@endforeach
    </tbody></table></div>
</section>
<section class="panel" id="reports"><h2>همه گزارش‌های باز کاربران</h2>
    @forelse($reports as $report)<form method="post" action="/dashboard/reports/{{ $report->id }}" class="flex flex-wrap items-center gap-4">@csrf @method('PATCH')<a class="text-primary" href="/dashboard/ads/edit/{{ $report->listing_id }}">ملک {{ $report->listing_id }}</a><p class="break-words min-w-0">{{ $report->reason }}</p><button class="outline">بررسی شد</button></form>@empty<p>گزارش بازی نیست.</p>@endforelse
    @include('estate.pagination',['paginator'=>$reports])
</section>
<script defer src="/estate/charts.js?v=4"></script>
@endsection
