@extends('estate.panel.layout')
@section('panel-content')
<h1>{{ $title }}</h1>
@if($admin)
    @foreach($packages->concat([null]) as $package)
        <form method="post" class="panel" action="{{ $package ? route('dashboard.packages.update',$package->id) : route('dashboard.packages.store') }}">
            @csrf @if($package) @method('PUT') @endif
            <h2>{{ $package ? $package->title : 'افزودن بسته' }}</h2>
            <div class="submission-fields">
                <label>نام بسته<input name="title" maxlength="150" value="{{ $package->title ?? '' }}" required></label>
                <label>قیمت (ریال)<input name="amount" type="number" min="1" value="{{ $package->amount ?? '' }}" required></label>
                <label>تعداد آگهی<input name="quota" type="number" min="1" value="{{ $package->quota ?? '' }}" required></label>
                <label>اعتبار (روز)<input name="days" type="number" min="1" value="{{ $package->days ?? '' }}" required></label>
                <label>وضعیت فروش<select name="active"><option value="1">فعال</option><option value="0" {{ $package && !$package->active ? 'selected' : '' }}>غیرفعال</option></select></label>
            </div><button class="button">ذخیره بسته</button>
        </form>
    @endforeach
@else
    @forelse($packages as $package)
        <section class="panel"><h2>{{ $package->title }}</h2><p>{{ $package->quota }} آگهی هزینه‌دار · {{ $package->days }} روز از زمان پرداخت · {{ number_format($package->amount) }} ریال</p>
        <form method="post" action="{{ route('user.package.buy') }}">@csrf<input type="hidden" name="package_id" value="{{ $package->id }}"><button class="button">خرید از طریق سامان</button></form></section>
    @empty <p>در حال حاضر بسته‌ای برای خرید فعال نیست.</p> @endforelse
    <section class="panel"><h2>بسته‌های خریداری‌شده</h2>@forelse($purchases as $item)<p>{{ $item->description }} · {{ $item->remaining }} آگهی باقی‌مانده · معتبر تا {{ $item->expires_at ? \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($item->expires_at))->format('j F Y، H:i') : '—' }}</p>@empty<p>هنوز بسته‌ای خریداری نکرده‌اید.</p>@endforelse
    @include('estate.pagination',['paginator'=>$purchases])</section>
@endif
@endsection
