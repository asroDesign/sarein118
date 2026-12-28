@extends('estate.layout')
@section('content')
<div class="wrap magazine">
    <nav class="breadcrumbs"><a href="/">صفحه اصلی</a> / مجله املاک</nav>
    <h1>مجله املاک</h1>
    <form class="sheet" action="{{ route('blogsPage') }}" method="get" role="search">
        <label>جستجو در مجله<input type="search" name="q" maxlength="120" value="{{ request('q') }}" placeholder="عنوان یا موضوع مقاله"></label>
        <label>دسته‌بندی<select name="category">
            <option value="">همه موضوعات</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->title }}</option>
            @endforeach
        </select></label>
        <button class="button"><svg class="p-icon"><use href="/estate/solar.svg#i-search"/></svg>جستجو</button>
        @if(request()->filled('q') || request()->filled('category'))<a class="text-link" href="/blogs">حذف فیلترها</a>@endif
    </form>
    <div class="story-grid">
        @forelse($blogs as $post)
            <article class="sheet">
                <a href="{{ route('blogShow',$post->url) }}">
                    <img class="cover" src="{{ $post->image }}" alt="" width="600" height="350" loading="lazy">
                    <div class="story-meta">
                        <span class="category">{{ optional($post->category)->title ?: 'مجله' }}</span>
                        @if($post->created_at)<small>{{ \Morilog\Jalali\Jalalian::fromCarbon($post->created_at)->format('j F Y') }}</small>@endif
                    </div>
                    <h2>{{ $post->title }}</h2>
                    <p>{{ $post->meta }}</p>
                    <span class="text-link">مطالعه مقاله <svg class="p-icon"><use href="/estate/solar.svg#i-arrow"/></svg></span>
                </a>
            </article>
        @empty
            <section class="sheet col-span-full text-center">
                @if(request()->filled('q') || request()->filled('category'))
                    <h2>مقاله‌ای با این مشخصات پیدا نشد.</h2><a href="/blogs" class="text-link">نمایش همه مطالب</a>
                @else
                    <h2>مطالب تازه در راه‌اند</h2><a href="/" class="text-link">جستجوی ملک</a>
                @endif
            </section>
        @endforelse
    </div>
    @include('estate.pagination',['paginator'=>$blogs])
</div>
@endsection
