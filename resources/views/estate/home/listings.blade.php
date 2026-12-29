{{-- LISTINGS --}}
<section class="s118-container s118-listings" id="listings">

    <div class="s118-section-heading">
        <div>
            <span class="s118-eyebrow">جدیدترین فرصت‌های بازار مسکن</span>

            <h2>
                @if(request()->filled('q') || request()->filled('category'))
                    نتایج جستجوی املاک
                @else
                    جدیدترین آگهی‌های خرید، فروش، رهن و اجاره ماهانه ملک در سرعین
                @endif
            </h2>
        </div>

        <div class="s118-listing-count">
            <strong>{{ number_format($ads->total()) }}</strong>
            <span>آگهی</span>
            <a href="/">حذف فیلترها <svg class="p-icon" aria-hidden="true"><use href="/estate/solar.svg#i-restore"/></svg></a>
        </div>
    </div>

    <div class="listing-tools flex flex-wrap gap-3 mb-5 items-center">
        <a href="/property-tools" class="outline">ماشین حساب ملک</a>
        <a class="outline" href="/?urgent=1#listings">آگهی‌های فوری</a>
        <a class="outline" href="/?certified=1#listings">گواهی‌شده</a>
        <a class="outline" href="/?reduced=1#listings">کاهش قیمت</a>
        <a data-recent class="outline" hidden>بازدیدهای اخیر</a>
        <a data-comparison class="button" hidden>مقایسه</a>
        <button class="text-primary" type="button" data-toggle-list>نمای فهرستی</button>
    </div>
    @auth
    @if(request()->anyFilled(array_keys(\App\Support\EstateSearch::RULES)))
    <form action="/user/searches" method="post" class="panel mb-5">@csrf
        @foreach(request()->only(array_keys(\App\Support\EstateSearch::RULES)) as $key=>$value)
            @if($value!==null)<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endif
        @endforeach
        <label>نام جستجو<input name="name" required maxlength="80" placeholder="مثلاً آپارتمان نزدیک مرکز شهر"></label>
        <button class="button">ذخیره فیلترهای فعلی و فعال‌سازی اعلان</button>
    </form>
    @endif
    @endauth
    <div class="s118-category-pills">
        <a href="/#listings"
           class="{{ !request('category') ? 'active' : '' }}">
            همه املاک
        </a>

        @foreach($categories->take(8) as $category)
            <a href="{{ url('/') . '?' . http_build_query(['category' => $category->id]) }}#listings"
               class="{{ request('category') == $category->id ? 'active' : '' }}">
                {{ $category->title }}
            </a>
        @endforeach
    </div>

    @if($errors->any())
        <div class="s118-notice" role="alert">
            مقادیر فیلتر را بررسی کنید.
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <details class="panel mb-5" data-map>
        <summary class="cursor-pointer text-primary">مشاهده محدوده املاک این صفحه روی نقشه</summary>
        <p class="fine">فقط آگهی‌های دارای مختصات نمایش داده می‌شوند. موقعیت‌ها تقریبی‌اند. نقشه از OpenStreetMap بارگذاری می‌شود.</p>
        <div data-canvas class="h-96 relative z-0 rounded-xl"></div>
    </details>
    <div class="s118-property-grid">
        @forelse($ads as $item)
            @include('estate.card')
        @empty
            <div class="s118-empty">
                <h3>هنوز ملکی با مشخصات مورد نظر پیدا نشد.</h3>
                <p>محدوده جستجو یا فیلتر قیمت را تغییر دهید.</p>
                <a href="/" class="s118-btn s118-btn-primary">
                    مشاهده همه آگهی‌ها
                </a>
            </div>
        @endforelse
    </div>

    @include('estate.pagination', ['paginator' => $ads])

</section>
