@extends('estate.layout')

@section('content')

{{-- HERO --}}
<section class="s118-hero">
    <div class="s118-container s118-hero-inner">
        <div class="s118-hero-content">
            <span class="s118-eyebrow">سامانه تخصصی خرید و فروش ملک در سرعین</span>

            <h1>
                خرید و فروش آپارتمان و ملک در سرعین
                <span>جای خوب زندگی، سرمایه‌ای برای آینده</span>
            </h1>

            <p>
                جدیدترین آگهی‌های خرید آپارتمان، فروش ویلا، زمین و املاک
                سرعین را مشاهده کنید. قیمت‌ها را مقایسه کنید،
                ملک مناسب خود را پیدا کنید و مستقیم با آگهی‌دهنده ارتباط بگیرید.
            </p>

            <div class="s118-hero-actions">
                <a href="#listings" class="s118-btn s118-btn-primary">
                    مشاهده آگهی‌های املاک
                </a>
                <a class="s118-btn s118-btn-outline" href="#property-request">ثبت درخواست ملک</a>
                <a href="/ads/submit" class="s118-btn s118-btn-outline">
                    ثبت رایگان آگهی ملک
                </a>
            </div>

            <div class="s118-trust-stats">
                <div>
                    <strong>{{ number_format($total) }}+</strong>
                    <span>آگهی ملک</span>
                </div>
                <div>
                    <strong>{{ $categories->count() }}</strong>
                    <span>دسته‌بندی املاک</span>
                </div>
                <div>
                    <strong>۲۴/۷</strong>
                    <span>دسترسی به آگهی‌ها</span>
                </div>
            </div>
        </div>

        <div class="s118-hero-image">
            <img
                src="/estate/hero.svg"
                width="760"
                height="650"
                fetchpriority="high"
                alt="نمای خانه و ساختمان‌های مدرن برای خرید آپارتمان در سرعین"
            >
            <div class="s118-image-caption">
                <strong>سرعین؛ انتخابی برای زندگی و سرمایه‌گذاری</strong>
                <span>ملک دلخواهتان را هوشمندانه انتخاب کنید.</span>
            </div>
        </div>
    </div>
</section>

@if($featured->isNotEmpty())
    @include('estate.featured')
@endif

{{-- SEARCH --}}
<section class="s118-search-section">
    <div class="s118-container">
        <div class="s118-search-heading">
            <div>
                <span class="s118-eyebrow">جستجوی هوشمند املاک</span>
                <h2>دنبال چه ملکی در سرعین هستید؟</h2>
            </div>
            <p>با انتخاب نوع ملک و بودجه، سریع‌تر به نتیجه برسید.</p>
        </div>

        <form action="{{ url()->current() }}#listings" method="get"
              class="s118-search-form">

            <div class="s118-search-fields">
                <label>
                    <span>عنوان ملک یا محله</span>
                    <input
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        maxlength="120"
                        placeholder="مثلاً خرید آپارتمان در سرعین"
                    >
                </label>

                <label>
                    <span>استان</span>
                    <select name="province">
                        <option value="">همه استان‌ها</option>
                        @foreach($provinces as $province)
                            <option value="{{ $province->id }}"
                                {{ request('province') == $province->id ? 'selected' : '' }}>
                                {{ $province->title }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <label>
                    <span>نوع ملک</span>
                    <select name="category">
                        <option value="">همه دسته‌ها</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->title }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <button type="submit" class="s118-btn s118-btn-primary">
                    جستجوی ملک
                </button>
            </div>

            <details class="s118-advanced-search">
                <summary>فیلترهای بیشتر و محدوده قیمت</summary>

                <div class="s118-search-fields s118-advanced-fields">
                    <label>
                        <span>نوع معامله</span>
                        <select name="type">
                            <option value="">همه موارد</option>
                            @foreach($types as $type)
                                <option value="{{ $type->id }}"
                                    {{ request('type') == $type->id ? 'selected' : '' }}>
                                    {{ $type->title }}
                                </option>
                            @endforeach
                        </select>
                    </label>

                    <label>
                        <span>حداقل قیمت (تومان)</span>
                        <input type="number" name="min" min="0"
                               value="{{ request('min') }}"
                               placeholder="حداقل بودجه">
                    </label>

                    <label>
                        <span>حداکثر قیمت (تومان)</span>
                        <input type="number" name="max" min="0"
                               value="{{ request('max') }}"
                               placeholder="حداکثر بودجه">
                    </label>

                    <label>
                        <span>مرتب‌سازی</span>
                        <select name="sort">
                            <option value="newest"
                                {{ request('sort', 'newest') === 'newest' ? 'selected' : '' }}>
                                جدیدترین آگهی
                            </option>
                            <option value="cheapest"
                                {{ request('sort') === 'cheapest' ? 'selected' : '' }}>
                                ارزان‌ترین
                            </option>
                            <option value="expensive"
                                {{ request('sort') === 'expensive' ? 'selected' : '' }}>
                                گران‌ترین
                            </option>
                        </select>
                    </label>
                </div>
            </details>
        </form>
    </div>
</section>


{{-- LISTINGS --}}
<section class="s118-container s118-listings" id="listings">

    <div class="s118-section-heading">
        <div>
            <span class="s118-eyebrow">جدیدترین فرصت‌های بازار مسکن</span>

            <h2>
                @if(request()->filled('q') || request()->filled('category'))
                    نتایج جستجوی املاک
                @else
                    جدیدترین آگهی‌های خرید و فروش ملک در سرعین
                @endif
            </h2>
        </div>

        <div class="s118-listing-count">
            <strong>{{ number_format($ads->total()) }}</strong>
            <span>آگهی</span>
            <a href="/">حذف فیلترها <svg class="p-icon" aria-hidden="true"><use href="/estate/solar.svg#i-restore"/></svg></a>
        </div>
    </div>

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

@include('estate.property-request')

{{-- SEO CONTENT --}}
<section class="s118-seo-content">
    <div class="s118-container">
        <div class="s118-seo-inner">
            <div class="s118-seo-main">
                <span class="s118-eyebrow">راهنمای بازار املاک</span>

                <h2>راهنمای خرید آپارتمان و سرمایه‌گذاری در سرعین</h2>

                <p>
                    سرعین یکی از شهرهای شناخته‌شده گردشگری استان اردبیل است.
                    همین ویژگی باعث شده خرید و فروش ملک، آپارتمان، ویلا و زمین
                    در این شهر برای گروه‌های مختلف خریداران جذابیت داشته باشد.
                    برخی افراد به دنبال خانه‌ای برای سکونت هستند و برخی دیگر
                    خرید ملک را با هدف استفاده در سفرهای خانوادگی یا سرمایه‌گذاری
                    بلندمدت بررسی می‌کنند.
                </p>

                <h3>برای خرید آپارتمان در سرعین به چه نکاتی توجه کنیم؟</h3>

                <p>
                    هنگام خرید آپارتمان در سرعین، فقط به قیمت پیشنهادی توجه نکنید.
                    موقعیت ساختمان، دسترسی به مراکز شهری و خدمات مورد نیاز،
                    کیفیت ساخت، وضعیت سند، امکانات ساختمان، پارکینگ،
                    آسانسور و شرایط مشاعات از مواردی هستند که باید بررسی شوند.
                </p>

                <p>
                    همچنین متراژ، سن بنا، طبقه، نورگیری و هزینه‌های نگهداری
                    می‌توانند در ارزش یک آپارتمان تأثیرگذار باشند.
                    پیش از پرداخت وجه یا امضای قرارداد، مدارک مالکیت را
                    بررسی کرده و از وضعیت حقوقی ملک اطمینان حاصل کنید.
                </p>

                <h3>خرید ویلا و زمین در سرعین</h3>

                <p>
                    اگر قصد خرید ویلا یا زمین در سرعین را دارید، ابتدا
                    کاربری ملک، وضعیت سند، مجوزهای ساخت، دسترسی به راه،
                    امکانات زیربنایی و ضوابط قانونی مربوط به ملک را بررسی کنید.
                    زمین‌هایی با قیمت‌های مشابه ممکن است از نظر کاربری و
                    قابلیت ساخت تفاوت‌های مهمی داشته باشند.
                </p>

                <h3>چگونه قیمت املاک سرعین را مقایسه کنیم؟</h3>

                <p>
                    برای مقایسه قیمت آپارتمان و سایر املاک، چند آگهی با
                    شرایط مشابه از نظر موقعیت، متراژ، سن بنا و امکانات
                    انتخاب کنید. قیمت آگهی لزوماً قیمت نهایی معامله نیست؛
                    بنابراین بازدید حضوری و بررسی شرایط واقعی ملک اهمیت دارد.
                </p>

                <p>
                    در sarein118.com می‌توانید آگهی‌های خرید و فروش ملک
                    را بررسی کنید، گزینه‌های مختلف را با یکدیگر مقایسه
                    کرده و برای دریافت اطلاعات بیشتر با آگهی‌دهنده تماس بگیرید.
                </p>

                <a href="/blogs" class="s118-text-link">
                    مطالعه مطالب و راهنمای بازار املاک <svg class="p-icon" aria-hidden="true"><use href="/estate/solar.svg#i-arrow"/></svg>
                </a>
            </div>

            <aside class="s118-seo-aside">
                <div>
                    <span>خریدار ملک هستید؟</span>
                    <h3>انتخابتان را با مقایسه شروع کنید.</h3>
                    <p>آگهی‌های جدید آپارتمان، ویلا و زمین را بررسی کنید.</p>
                    <a href="#listings" class="s118-btn s118-btn-primary">
                        مشاهده آگهی‌ها
                    </a>
                </div>

                <div>
                    <span>مالک یا مشاور املاک هستید؟</span>
                    <h3>ملک خود را معرفی کنید.</h3>
                    <p>آگهی خود را ثبت کنید تا در دسترس جستجوگران قرار بگیرد.</p>
                    <a href="/ads/submit" class="s118-text-link">
                        ثبت آگهی ملک <svg class="p-icon" aria-hidden="true"><use href="/estate/solar.svg#i-arrow"/></svg>
                    </a>
                </div>
            </aside>
        </div>
    </div>
</section>

{{-- FAQ --}}
<section class="s118-container s118-faq">
    <div class="s118-section-heading">
        <div>
            <span class="s118-eyebrow">پاسخ به سوالات شما</span>
            <h2>سوالات متداول خرید و فروش ملک در سرعین</h2>
        </div>
    </div>

    <div class="s118-faq-list">
        <details>
            <summary>چگونه آپارتمان برای خرید در سرعین پیدا کنم؟</summary>
            <p>
                در بخش جستجوی املاک، دسته‌بندی مورد نظر و محدوده قیمت را
                انتخاب کنید. سپس آگهی‌ها را بررسی کرده و برای هماهنگی
                بازدید با آگهی‌دهنده تماس بگیرید.
            </p>
        </details>

        <details>
            <summary>قیمت آپارتمان در سرعین چقدر است؟</summary>
            <p>
                قیمت آپارتمان به عواملی مانند موقعیت، متراژ، سن ساختمان،
                امکانات و وضعیت سند بستگی دارد. برای برآورد بهتر،
                آگهی‌های مشابه را مقایسه و از ملک بازدید کنید.
            </p>
        </details>

        <details>
            <summary>آیا امکان خرید ویلا و زمین در سرعین وجود دارد؟</summary>
            <p>
                می‌توانید آگهی‌های مرتبط با ویلا و زمین را در دسته‌بندی
                املاک بررسی کنید و برای اطلاع از جزئیات با آگهی‌دهنده
                ارتباط بگیرید.
            </p>
        </details>

        <details>
            <summary>چگونه ملک خود را در سرعین آگهی کنم؟</summary>
            <p>
                از طریق بخش ثبت آگهی ملک می‌توانید اطلاعات ملک خود را
                ثبت کنید تا در معرض دید متقاضیان خرید و اجاره قرار بگیرد.
            </p>
        </details>

        <details>
            <summary>قبل از خرید ملک در سرعین چه مدارکی را بررسی کنیم؟</summary>
            <p>
                وضعیت سند و مالکیت، هویت فروشنده، محدودیت‌های حقوقی،
                کاربری ملک و مجوزهای مرتبط را بررسی کنید و پیش از
                انجام معامله از مشاوره حقوقی مناسب استفاده کنید.
            </p>
        </details>
    </div>
</section>

{{-- FINAL CTA --}}
<section class="s118-final-cta">
    <div class="s118-container s118-final-inner">
        <div>
            <span class="s118-eyebrow">برای شروع آماده‌اید؟</span>
            <h2>خانه بعدی شما شاید همین‌جا باشد.</h2>
            <p>
                آگهی‌های املاک سرعین را بررسی کنید یا ملک خود را
                برای فروش و اجاره معرفی کنید.
            </p>
        </div>

        <div class="s118-final-actions">
            <a href="#listings" class="s118-btn s118-btn-light">
                جستجوی املاک
            </a>
            <a href="/ads/submit" class="s118-btn s118-btn-outline-light">
                ثبت آگهی <svg class="p-icon" aria-hidden="true"><use href="/estate/solar.svg#i-add"/></svg>
            </a>
        </div>
    </div>
</section>

@endsection