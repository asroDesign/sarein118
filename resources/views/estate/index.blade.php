@extends('estate.layout')
@section('content')
@foreach($blocks as $block)
    @if($block === 'featured')
        @if($featured->isNotEmpty()) @include('estate.featured') @endif
    @elseif($block === 'request')
        @include('estate.property-request')
    @else
        @include('estate.home.'.$block)
    @endif
@endforeach
@endsection
