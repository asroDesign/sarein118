@extends('estate.layout')
@section('content')
<section class="wrap py-10 space-y-6">
    <h1>{{ $seo['title'] }}</h1>
    <p>{{ $seo['description'] }}</p>
    <nav class="flex flex-wrap gap-3"><a class="outline" href="{{ route('estate.area',$city->id) }}">کل شهر {{ $city->title }}</a>
        @foreach($districts as $name)<a class="outline" href="{{ route('estate.area',[$city->id,$name]) }}">{{ $name }}</a>@endforeach
    </nav>
    <a data-comparison hidden class="button">مقایسه</a>
    <div class="property-grid">@foreach($ads as $item)@include('estate.card')@endforeach</div>
    @include('estate.pagination',['paginator'=>$ads])
</section>
@endsection
