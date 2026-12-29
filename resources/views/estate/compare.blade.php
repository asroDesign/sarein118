@extends('estate.layout')
@section('content')
<section class="wrap py-10 space-y-6">
    <div class="section-heading"><h1>{{ request()->boolean('recent')?'آخرین ملک‌های مشاهده‌شده':'مقایسه املاک' }}</h1><a class="text-primary" href="/#listings">انتخاب ملک</a></div>
    @if($ads->isEmpty())<a href="/#listings" data-clear-compare>پاک کردن مقایسه</a><p class="notice">ملک فعالی در این فهرست نیست.</p>
    @elseif(request()->boolean('recent'))<a class="text-primary" data-comparison hidden>مقایسه</a><div class="property-grid">@foreach($ads as $item)@include('estate.card')@endforeach</div>
    @else
    <div class="panel comparison-scroll overflow-x-auto" role="region" aria-label="جدول مقایسه املاک" tabindex="0"><table class="ui-table text-right"><thead><tr><th>مشخصات</th>
        @foreach($ads as $ad)<th class="min-w-52"><a href="{{ route('advertisingShow',$ad->id) }}"><img class="rounded-xl mb-3 w-48 h-32 object-cover" src="{{ \App\Support\EstateSeo::image($ad) }}" alt="">{{ $ad->title }}</a></th>@endforeach
    </tr></thead><tbody>
        <tr><th>شهر</th>@foreach($ads as $ad)<td>{{ optional($ad->city)->title }}</td>@endforeach</tr>
        <tr><th>نوع</th>@foreach($ads as $ad)<td>{{ optional($ad->category)->title }} · {{ optional($ad->type)->title }}</td>@endforeach</tr>
        <tr><th>قیمت (تومان)</th>@foreach($ads as $ad)<td>{{ \App\Support\HousingPrice::label($ad) }}</td>@endforeach</tr>
        <tr><th>قیمت هر متر (تومان)</th>@foreach($ads as $ad)@php($area=\App\Support\ListingMatch::number($ad,'area'))<td>{{ $area && !in_array($ad->type->market_kind,['monthly','deposit']) && !$ad->agreement_amount && $ad->amount?number_format($ad->amount/$area):'—' }}</td>@endforeach</tr>
        @foreach($ads->pluck('info')->collapse()->pluck('name')->unique() as $name)<tr><th>{{ $name }}</th>@foreach($ads as $ad)<td>{{ optional($ad->info->firstWhere('name',$name))->value ?? '—' }}</td>@endforeach</tr>@endforeach
    </tbody></table></div>
    <a class="outline" href="/#listings" data-clear-compare>پاک کردن مقایسه</a>
    @endif
</section>
@endsection
