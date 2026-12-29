{!! '<'.'?xml version="1.0" encoding="UTF-8"?'.'>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"><url><loc>{{ url('/') }}</loc></url><url><loc>{{ url('/valuation') }}</loc></url><url><loc>{{ url('/property-tools') }}</loc></url>@foreach($ads as $ad)<url><loc>{{ route('advertisingShow',$ad->id) }}</loc><lastmod>{{ $ad->updated_at->toAtomString() }}</lastmod></url>@endforeach<url><loc>{{ route('blogsPage') }}</loc></url>
@foreach($areas->pluck('city_id')->unique() as $city)<url><loc>{{ route('estate.area',$city) }}</loc></url>@endforeach
@foreach($areas as $area)@if($area->district)<url><loc>{{ route('estate.area',[$area->city_id,$area->district]) }}</loc></url>@endif @endforeach
@foreach($blogs as $blog)
<url><loc>{{ route('blogShow',$blog->url) }}</loc>@if($blog->updated_at)<lastmod>{{ $blog->updated_at->toAtomString() }}</lastmod>@endif</url>
@endforeach
</urlset>
