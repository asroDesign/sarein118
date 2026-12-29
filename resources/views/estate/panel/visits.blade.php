@extends('estate.panel.layout')
@section('panel-content')
@php
    $stamp = function ($at) { return \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($at))->format('l j F Y، H:i'); };
    $advisor = function ($id) use ($advisors) { return isset($advisors[$id]) ? $advisors[$id]->first_name.' '.$advisors[$id]->last_name : 'مشاور '.$id; };
@endphp
<div class="page-title"><div><h1>{{ $title }}</h1><p>زمان‌ها به وقت تهران است. برای هر مشاور در هر ساعت یک بازدید قابل رزرو است.</p></div></div>
<section class="panel"><h2>تعریف ساعت کاری</h2>
    <form class="crm-fields" action="/dashboard/visits" method="post">@csrf
        <label>مشاور<select name="advisor_id" required>@foreach($advisors as $a)<option value="{{ $a->id }}">{{ $advisor($a->id) }}</option>@endforeach</select></label>
        <label>تاریخ<jalali-picker><input type="date" name="day" min="{{ today()->toDateString() }}" value="{{ old('day') }}" required></jalali-picker></label>
        <label>از ساعت<input type="number" name="start" min="0" max="23" value="9" required></label>
        <label>تا ساعت<input type="number" name="end" min="1" max="24" value="17" required></label>
        <button class="button">ثبت ساعت‌ها</button>
    </form>
    <details><summary>زمان‌های آزاد پیش رو (۱۰۰ مورد نخست)</summary><div class="grid md:grid-cols-2 gap-3 mt-4">
        @forelse($slots as $slot)<form class="flex gap-3 items-center justify-between" action="/dashboard/visit-slots/{{ $slot->id }}" method="post">@csrf @method('DELETE')<small>{{ $stamp($slot->starts_at) }} · {{ $advisor($slot->advisor_id) }}</small><button class="text-error">حذف</button></form>
        @empty<p>ابتدا ساعت کاری ثبت کنید.</p>@endforelse
    </div></details>
</section>
<form class="panel crm-fields" method="get"><label>تاریخ بازدید<jalali-picker><input type="date" name="day" value="{{ request('day') }}"></jalali-picker></label>
    <label>وضعیت<select name="state"><option value="">همه</option>@foreach($states as $key=>$label)<option value="{{ $key }}" {{ request('state')===$key?'selected':'' }}>{{ $label }}</option>@endforeach</select></label><button class="button">فیلتر بازدیدها</button>
</form>
@forelse($visits as $v)
<section class="panel"><div class="panel-section-title"><h2>{{ $stamp($v->starts_at) }}</h2><span class="pill">{{ $states[$v->state] }}</span></div>
    <div class="flex flex-wrap gap-4"><a class="text-primary" href="/dashboard/property-requests/{{ $v->lead_id }}">پرونده {{ $v->name }}</a><a href="tel:{{ $v->mobile }}" dir="ltr">{{ $v->mobile }}</a><a href="/advertising/{{ $v->listing_id }}">ملک {{ $v->listing_id }}</a><span>مشاور: {{ $advisor($v->advisor_id) }}</span></div>
    <form method="post" action="/dashboard/visits/{{ $v->id }}" class="crm-fields">@csrf @method('PATCH')
        <label>وضعیت<select name="state">@foreach($states as $key=>$label)<option value="{{ $key }}" {{ $v->state===$key?'selected':'' }}>{{ $label }}</option>@endforeach</select></label>
        <label>تغییر زمان<select name="slot"><option value="">بدون تغییر</option>@foreach($slots as $slot)<option value="{{ $slot->id }}">{{ $stamp($slot->starts_at) }} · {{ $advisor($slot->advisor_id) }}</option>@endforeach</select></label>
        <label class="md:col-span-2">نتیجه بازدید<input name="result" maxlength="1500" value="{{ $v->result }}"></label><button class="button">ذخیره</button>
    </form>
</section>
@empty<section class="panel">بازدید ثبت‌شده‌ای در این بخش نیست.</section>@endforelse
@include('estate.pagination',['paginator'=>$visits])
@endsection
