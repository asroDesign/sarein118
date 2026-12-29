<article class="property-card {{ $item->is_vip ? 'highlighted' : '' }}">
<a class="card-image" href="{{ route('advertisingShow',$item->id) }}"><img src="{{ \App\Support\EstateSeo::image($item) }}" alt="{{ $item->title }}" width="600" height="400" loading="lazy"><span class="badge">{{ optional($item->category)->title ?: 'ملک' }}</span>@if($item->is_vip)<span class="vip">پیشنهاد ویژه</span>@endif</a>
<div class="card-body"><p class="eyebrow">{{ optional($item->province)->title }} · {{ $item->address }}</p><h3><a href="{{ route('advertisingShow',$item->id) }}">{{ $item->title }}</a></h3>
@if($item->is_certified) @include('estate.certified') @endif
<div class="card-facts"><span>{{ optional($item->type)->title ?: 'آگهی ملک' }}</span><span>{{ $item->instantaneous ? 'فوری' : 'آماده بازدید' }}</span></div><div class="card-bottom"><strong>{{ $item->agreement_amount || !$item->amount ? 'قیمت توافقی' : number_format($item->amount).' تومان' }}</strong><a href="{{ route('advertisingShow',$item->id) }}" aria-label="جزئیات {{ $item->title }}"><svg class="p-icon" aria-hidden="true"><use href="/estate/solar.svg#i-arrow"/></svg></a></div></div>
</article>
