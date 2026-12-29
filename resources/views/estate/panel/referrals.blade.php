@extends('estate.panel.layout')
@section('panel-content')
<h1>{{ $title }}</h1>
@if(!$admin)
<section class="panel"><label>لینک معرفی شما<input readonly dir="ltr" value="{{ $link }}"></label>
<form method="post" action="{{ route('user.addMobileForMarketing') }}">@csrf<label>شماره همراه مشتری<input type="tel" name="mobile" required value="{{ old('mobile') }}"></label><button class="button">ثبت معرفی</button></form></section>
@endif
<section class="panel"><h2>معرفی‌های ثبت‌شده</h2>@forelse($referrals as $row)<p><bdi>{{ $row->mobile }}</bdi> · {{ $row->created_at ? \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($row->created_at))->format('j F Y، H:i') : '—' }} @if($admin) · شناسه معرف {{ $row->user_id }} @endif</p>@empty<p>هنوز معرفی ثبت نشده است.</p>@endforelse
@include('estate.pagination',['paginator'=>$referrals])</section>
@endsection
