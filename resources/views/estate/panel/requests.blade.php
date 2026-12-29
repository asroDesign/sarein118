@extends('estate.panel.layout')
@section('panel-content')
<div class="page-title"><div><h1>{{ $title }}</h1><p>پیگیری درخواست‌های ملک، تماس و بازدید</p></div>
    <div class="flex flex-wrap gap-2"><a class="outline" href="{{ request()->fullUrlWithQuery(['board'=>$board?0:1,'stage'=>null,'page'=>null]) }}">{{ $board?'نمای فهرست':'تخته مراحل' }}</a>
    <a class="button" href="/dashboard/property-requests/export?{{ http_build_query(request()->only('q','advisor','stage','state')) }}">خروجی CSV</a></div>
</div>
<form class="panel crm-fields" method="get">
    @if($board)<input type="hidden" name="board" value="1">@endif
    <label>جستجو<input name="q" value="{{ request('q') }}" placeholder="نام، شهر یا موبایل"></label>
    <label>وضعیت<select name="state"><option value="">همه درخواست‌ها</option>
        @foreach(['pending'=>'در انتظار تماس','contacted'=>'تماس گرفته شد','due'=>'موعد پیگیری'] as $key=>$label)<option value="{{ $key }}" {{ request('state')===$key?'selected':'' }}>{{ $label }}</option>@endforeach
    </select></label>
    <label>مشاور<select name="advisor"><option value="">همه مشاوران</option>
        @foreach($advisors as $a)<option value="{{ $a->id }}" {{ request('advisor')==$a->id?'selected':'' }}>{{ $a->first_name }} {{ $a->last_name }}</option>@endforeach
    </select></label>
    @unless($board)<label>مرحله<select name="stage"><option value="">همه مراحل</option>
        @foreach($stages as $key=>$label)<option value="{{ $key }}" {{ request('stage')===$key?'selected':'' }}>{{ $label }}</option>@endforeach
    </select></label>@endunless
    <button class="button">اعمال فیلتر</button>
</form>
@if($board)<p>کارت را به مرحله بعد بکشید یا از فهرست روی کارت استفاده کنید.</p>@endif
<div class="{{ $board?'crm-board':'space-y-4' }}">
@foreach($board ?: ['all'=>$leads] as $stage=>$rows)
<section class="space-y-3" data-stage="{{ $stage }}">
    @if($board)<div class="flex justify-between"><b>{{ $stages[$stage] }}</b><span class="pill">{{ $rows->total() }}</span></div>@endif
    @forelse($rows as $lead)
        <article class="panel" @if($board) draggable="true" @endif>
            <div class="flex flex-wrap items-center justify-between gap-2"><a class="text-primary font-bold" href="/dashboard/property-requests/{{ $lead->id }}">{{ $lead->name ?: 'درخواست '.$lead->id }} · {{ $lead->type ?: 'خرید' }} · {{ $lead->category }} در {{ $lead->city }}</a>
                <span class="status-badge {{ $lead->contacted_at?'active':'pending' }}">{{ $stages[$lead->stage] }}</span></div>
            <small>{{ \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($lead->created_at))->format('j F Y، H:i') }}</small>
            <p class="break-words {{ $board?'line-clamp-3':'' }}">{{ $lead->requirements }}</p>
            @if($lead->follow_at)<b class="{{ $lead->follow_at <= now()->toDateTimeString()?'text-error':'text-primary' }}">پیگیری: {{ \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($lead->follow_at))->format('j F Y، H:i') }}</b>@endif
            <div class="flex flex-wrap gap-2"><a class="outline" dir="ltr" href="tel:{{ $lead->mobile }}">{{ $lead->mobile }}</a><a class="button" href="/dashboard/property-requests/{{ $lead->id }}">پرونده و پیشنهادها</a></div>
            <form method="post" action="{{ route('dashboard.requests.contacted',$lead->id) }}" class="flex flex-wrap gap-2 items-end">@csrf @method('PATCH')
                @if($board)<label>انتقال به<select name="stage">@foreach($stages as $key=>$label)<option value="{{ $key }}" {{ $lead->stage===$key?'selected':'' }}>{{ $label }}</option>@endforeach</select></label><button class="outline">ثبت</button>
                @else<button class="text-primary" name="contacted" value="{{ $lead->contacted_at?0:1 }}">{{ $lead->contacted_at?'بازگشت به مرحله جدید و صف تماس':'ثبت انجام تماس' }}</button>@endif
            </form>
        </article>
    @empty<div class="panel panel-empty">درخواستی وجود ندارد.</div>@endforelse
    @include('estate.pagination',['paginator'=>$rows])
</section>
@endforeach
</div>
@endsection
