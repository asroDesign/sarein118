@extends('estate.layout')
@section('content')
<article class="wrap admin-page"><nav class="breadcrumbs"><a href="/">صفحه اصلی</a> / <a href="/blogs">مجله املاک</a></nav><h1>{{ $blog->title }}</h1><div class="panel"><p class="description">{{ strip_tags(str_replace(['</p>','<br>','<br/>','<br />'],"\n",$blog->description)) }}</p></div><a class="text-link" href="/blogs">بازگشت به مجله ←</a></article>
@endsection
