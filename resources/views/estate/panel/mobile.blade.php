@extends('estate.panel.layout')
@section('panel-content')
<h1>تغییر شماره همراه</h1>
<form class="panel" method="post" action="{{ url('/changeMobileNumber') }}">@csrf
@if(session('pending_mobile'))
<p>کد تأیید برای <bdi>{{ session('pending_mobile.number') }}</bdi> ارسال شد.</p>
<label>کد تأیید<input name="code" inputmode="numeric" autocomplete="one-time-code" required></label>
@else
<label>شماره همراه جدید<input name="mobile" type="tel" autocomplete="tel" required></label>
@endif
<button class="button">ادامه</button></form>
@endsection
