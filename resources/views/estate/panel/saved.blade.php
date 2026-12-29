@extends('estate.panel.layout')
@section('panel-content')
<div class="page-title"><div><p class="overline">انتخاب‌های شما</p><h1>نشان‌شده‌ها</h1><p>ملک‌هایی که برای بررسی بیشتر کنار گذاشته‌اید.</p></div><a href="/" class="outline">جستجوی ملک <svg class="p-icon" aria-hidden="true"><use href="/estate/solar.svg#i-arrow"/></svg></a></div><script src="/estate/discovery.js" defer></script><a class="text-primary" data-comparison hidden>مقایسه</a><div class="property-grid">@forelse($ads as $item)@include('estate.card')@empty<section class="panel panel-empty"><svg class="p-icon"><use href="/estate/solar.svg#i-heart"/></svg><h2>لیست علاقه‌مندی‌ها هنوز خالی است</h2><p>از صفحهٔ هر ملک، آن را به نشان‌شده‌ها اضافه کنید.</p><a class="button" href="/">کشف آگهی‌ها <svg class="p-icon" aria-hidden="true"><use href="/estate/solar.svg#i-arrow"/></svg></a></section>@endforelse</div>@include('estate.pagination',['paginator'=>$ads])
<section class="panel"><h2>جستجوهای ذخیره‌شده</h2>
@forelse($searches as $search)
<div class="flex flex-wrap gap-3 items-center"><a class="text-primary" href="/?{{ http_build_query(json_decode($search->filters,true)) }}#listings">{{ $search->name }}</a>
<form action="/user/searches/{{ $search->id }}" method="post">@csrf @method('PATCH')<button class="outline" name="notify" value="{{ $search->notify?0:1 }}">{{ $search->notify?'قطع اعلان':'فعال‌سازی اعلان' }}</button></form>
<form action="/user/searches/{{ $search->id }}" method="post">@csrf @method('DELETE')<button class="text-error">حذف</button></form></div>
@empty<p>برای ذخیره جستجو، ابتدا در صفحه اصلی فیلتر انتخاب کنید.</p>@endforelse
<form method="post" action="/user/sms-consent">@csrf @method('PATCH')<button class="outline" name="estate_sms" value="{{ $user->estate_sms?0:1 }}">{{ $user->estate_sms?'لغو پیامک‌های ملک و پیگیری':'دریافت پیامک‌های ملک و پیگیری را می‌پذیرم' }}</button></form>
</section>
@if($recommendations->isNotEmpty())<h2>پیشنهاد برای شما بر اساس نشان‌ها و جستجوها</h2><div class="property-grid">@foreach($recommendations as $item)@include('estate.card')@endforeach</div>@endif
@endsection
