@extends('estate.panel.layout')
@section('panel-content')
<div class="page-title"><div><p class="overline">انتخاب‌های شما</p><h1>نشان‌شده‌ها</h1><p>ملک‌هایی که برای بررسی بیشتر کنار گذاشته‌اید.</p></div><a href="/" class="outline">جستجوی ملک ←</a></div><div class="property-grid">@forelse($ads as $item)@include('estate.card')@empty<section class="panel panel-empty"><svg class="p-icon"><use href="#i-heart"/></svg><h2>لیست علاقه‌مندی‌ها هنوز خالی است</h2><p>از صفحهٔ هر ملک، آن را به نشان‌شده‌ها اضافه کنید.</p><a class="button" href="/">کشف آگهی‌ها ←</a></section>@endforelse</div>@include('estate.pagination',['paginator'=>$ads])
@endsection
