@extends('estate.layout')
@section('content')
<div class="wrap magazine article-page">
    <nav class="breadcrumbs"><a href="/">صفحه اصلی</a> / <a href="/blogs">مجله املاک</a></nav>
    <article class="sheet">
        <div class="story-meta">
            @if($blog->category)<a class="category" href="{{ route('blogsPage',['category'=>$blog->category_id]) }}">{{ $blog->category->title }}</a>@endif
            @if($blog->created_at)<small>{{ \Morilog\Jalali\Jalalian::fromCarbon($blog->created_at)->format('j F Y') }}</small>@endif
        </div>
        <h1>{{ $blog->title }}</h1>
        @if($blog->image_url)<img class="cover" src="{{ $blog->image }}" alt="{{ $blog->title }}">@endif
        <div class="article-body">{!! $content !!}</div>
        <a class="text-link" href="/blogs">بازگشت به مجله</a>
    </article>
    @if($related->count())
        <aside class="sheet"><h2>مطالب مرتبط</h2>
            @foreach($related as $post)<a href="{{ route('blogShow',$post->url) }}">{{ $post->title }}</a>@endforeach
        </aside>
    @endif
</div>
@endsection
