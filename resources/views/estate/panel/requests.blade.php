@extends('estate.panel.layout')
@section('panel-content')
<div class="page-title">
    <div><h1>{{ $title }}</h1><p>درخواست‌های ثبت‌شده از فرم صفحه اصلی</p></div>
    <span class="pill">{{ number_format($leads->total()) }} درخواست</span>
</div>
<nav class="flex flex-wrap gap-2" aria-label="وضعیت پیگیری">
    @foreach([''=>'همه درخواست‌ها','pending'=>'در انتظار تماس','contacted'=>'تماس گرفته شد'] as $value=>$label)
        <a href="{{ route('dashboard.requests.index', $value ? ['state'=>$value] : []) }}"
           class="{{ (string)request('state') === $value ? 'button' : 'outline' }}">{{ $label }}</a>
    @endforeach
</nav>
@forelse($leads as $lead)
    <article class="panel">
        <div class="panel-section-title">
            <h2>{{ $lead->category }} در {{ $lead->city }}</h2>
            <span class="status-badge {{ $lead->contacted_at ? 'active' : 'pending' }}">{{ $lead->contacted_at ? 'تماس گرفته شد' : 'در انتظار تماس' }}</span>
        </div>
        <small>درخواست شماره {{ $lead->id }} · {{ \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($lead->created_at))->format('j F Y، H:i') }}</small>
        <p class="whitespace-pre-wrap break-words">{{ $lead->requirements }}</p>
        <div class="flex flex-wrap items-center gap-3">
            <a class="button" href="tel:{{ $lead->mobile }}" dir="ltr"><svg class="p-icon" aria-hidden="true"><use href="/estate/solar.svg#i-phone"/></svg>{{ $lead->mobile }}</a>
            <form method="post" action="{{ route('dashboard.requests.contacted',$lead->id) }}">
                @csrf @method('PATCH')
                <button class="outline" name="contacted" value="{{ $lead->contacted_at ? 0 : 1 }}">{{ $lead->contacted_at ? 'بازگشت به صف تماس' : 'ثبت انجام تماس' }}</button>
            </form>
        </div>
    </article>
@empty
    <section class="panel panel-empty">درخواستی در این بخش وجود ندارد.</section>
@endforelse
@include('estate.pagination',['paginator'=>$leads])
@endsection
