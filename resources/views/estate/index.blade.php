@extends('estate.layout')

@section('content')
<style>


.s118-container {
    width: min(1200px, calc(100% - 40px));
    margin-inline: auto;
}

.s118-hero {
    background: linear-gradient(135deg, #f3f6f2, #e8eee8);
    overflow: hidden;
    padding: 65px 0 75px;
}

.s118-hero-inner,
.s118-seo-inner,
.s118-final-inner {
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 50px;
}

.s118-hero-content { max-width: 570px; }

.s118-eyebrow {
    display: inline-block;
    color: #a87938;
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 16px;
}

.s118-hero h1 {
    font-size: clamp(30px, 4vw, 35px);
    line-height: 1.65;
    color: #183b35;
    margin: 0 0 20px;
    font-weight: 900;
}

.s118-hero h1 span {
    display: block;
    font-size: .58em;
    color: #a87938;
}

.s118-hero-content > p,
.s118-seo-main p {
    line-height: 2.2;
    color: #66716e;
}

.s118-hero-actions,
.s118-final-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 28px;
}

.s118-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    border-radius: 9px;
    padding: 13px 22px;
    font-weight: 700;
    border: 1px solid transparent;
    cursor: pointer;
    transition: .2s ease;
}

.s118-btn:hover { transform: translateY(-2px); }

.s118-btn-primary {
    background: #174b40;
    color: white;
}

.s118-btn-outline {
    border-color: #174b40;
    color: #174b40;
    background: transparent;
}

.s118-btn-light {
    background: #fff;
    color: #174b40;
}

.s118-btn-outline-light {
    border-color: #fff;
    color: #fff;
}

.s118-hero-image {
    position: relative;
}

.s118-hero-image img {
    display: block;
    width: 100%;
    height: auto;
}

.s118-image-caption {
    position: absolute;
    bottom: 20px;
    right: 20px;
    left: 20px;
    padding: 16px;
    background: rgba(255,255,255,.94);
    border-radius: 12px;
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.s118-image-caption strong { color: #174b40; }
.s118-image-caption span { color: #68716e; font-size: 13px; }

.s118-trust-stats {
    display: flex;
    gap: 35px;
    margin-top: 35px;
}

.s118-trust-stats div {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.s118-trust-stats strong {
    color: #174b40;
    font-size: 23px;
}

.s118-trust-stats span {
    color: #777;
    font-size: 12px;
}

.s118-search-section {
    margin-top: -30px;
    position: relative;
    z-index: 2;
}

.s118-search-section .s118-container {
    background: white;
    padding: 28px;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0,0,0,.09);
}

.s118-search-heading,
.s118-section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}

.s118-search-heading h2,
.s118-section-heading h2 {
    color: #183b35;
    font-size: 23px;
    margin: 0;
}

.s118-search-heading p,
.s118-section-heading > span {
    color: #777;
    font-size: 13px;
}

.s118-search-fields {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1fr auto;
    gap: 14px;
    align-items: end;
}

.s118-search-fields label {
    display: flex;
    flex-direction: column;
    gap: 9px;
    color: #444;
    font-size: 13px;
    font-weight: 600;
}

.s118-search-fields input,
.s118-search-fields select {
    width: 100%;
    min-width: 0;
    height: 48px;
    padding: 0 12px;
    border: 1px solid #e1e6e2;
    border-radius: 8px;
    background: #fff;
    color: #333;
    font: inherit;
}

.s118-search-fields input:focus,
.s118-search-fields select:focus {
    outline: 2px solid #b9d1c5;
    border-color: #174b40;
}

.s118-advanced-search { margin-top: 20px; }

.s118-advanced-search summary {
    cursor: pointer;
    color: #174b40;
    font-size: 13px;
    font-weight: 700;
}

.s118-advanced-fields {
    grid-template-columns: repeat(4, 1fr);
    margin-top: 20px;
}

.s118-categories,
.s118-listings,
.s118-faq {
    padding-top: 75px;
    padding-bottom: 30px;
}

.s118-category-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
}

.s118-category-card {
    display: flex;
    flex-direction: column;
    gap: 12px;
    padding: 25px;
    text-decoration: none;
    border: 1px solid #e9ece8;
    border-radius: 12px;
    background: #fff;
    transition: .2s;
}

.s118-category-card:hover {
    border-color: #174b40;
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(0,0,0,.06);
}

.s118-category-icon {
    width: 45px;
    height: 45px;
    border-radius: 12px;
    display: grid;
    place-items: center;
    background: #edf3ee;
    color: #174b40;
    font-size: 26px;
}

.s118-category-card strong { color: #183b35; }
.s118-category-card > span:last-child {
    color: #a87938;
    font-size: 12px;
}

.s118-listings { padding-top: 60px; }

.s118-listing-count {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #777;
    font-size: 13px;
}

.s118-listing-count strong { color: #174b40; }
.s118-listing-count a {
    color: #a87938;
    text-decoration: none;
    margin-right: 10px;
}

.s118-category-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 25px;
}

.s118-category-pills a {
    padding: 9px 16px;
    border: 1px solid #e6eae6;
    border-radius: 30px;
    color: #555;
    text-decoration: none;
    font-size: 13px;
}

.s118-category-pills a.active,
.s118-category-pills a:hover {
    background: #174b40;
    border-color: #174b40;
    color: #fff;
}

.s118-property-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
}

.s118-empty {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px 20px;
    background: #f7f8f6;
    border-radius: 12px;
}

.s118-notice {
    padding: 15px;
    margin-bottom: 20px;
    background: #fff4e8;
    border-radius: 8px;
    color: #8a5726;
}

.s118-seo-content {
    margin-top: 75px;
    padding: 65px 0;
    background: #f5f7f4;
}

.s118-seo-inner { align-items: start; }

.s118-seo-main h2 {
    font-size: 27px;
    color: #183b35;
    line-height: 1.8;
}

.s118-seo-main h3 {
    color: #174b40;
    font-size: 19px;
    margin-top: 30px;
}

.s118-text-link {
    display: inline-block;
    margin-top: 15px;
    color: #a87938;
    text-decoration: none;
    font-weight: 700;
}

.s118-seo-aside {
    display: grid;
    gap: 20px;
}

.s118-seo-aside > div {
    padding: 27px;
    background: white;
    border-radius: 13px;
    border: 1px solid #e9ece8;
}

.s118-seo-aside h3 {
    color: #174b40;
    line-height: 1.8;
}

.s118-seo-aside p {
    color: #777;
    line-height: 2;
    font-size: 14px;
}

.s118-faq-list details {
    border-bottom: 1px solid #e8ebe7;
    padding: 20px 5px;
}

.s118-faq-list summary {
    cursor: pointer;
    color: #183b35;
    font-weight: 700;
    line-height: 1.9;
}

.s118-faq-list p {
    color: #707875;
    line-height: 2.2;
    font-size: 14px;
    margin: 15px 0 0;
}

.s118-final-cta {
    background: #174b40;
    padding: 55px 0;
    margin-top: 55px;
}

.s118-final-inner { color: #fff; }

.s118-final-inner h2 {
    font-size: 29px;
    line-height: 1.8;
}

.s118-final-inner p {
    color: #d3e2db;
    line-height: 2;
}

.s118-final-inner .s118-eyebrow { color: #e8c48e; }

@media(max-width: 900px) {
    .s118-hero-inner,
    .s118-seo-inner,
    .s118-final-inner {
        grid-template-columns: 1fr;
    }

    .s118-hero-image { max-width: 650px; margin: auto; }
    .s118-search-fields { grid-template-columns: repeat(2, 1fr); }
    .s118-category-grid { grid-template-columns: repeat(2, 1fr); }
    .s118-property-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}

@media(max-width: 600px) {
    .s118-container { width: calc(100% - 28px); }

    .s118-hero { padding: 40px 0 55px; }
    .s118-hero h1 { font-size: 30px; }
    .s118-trust-stats { gap: 18px; }
    .s118-trust-stats strong { font-size: 18px; }

    .s118-search-section .s118-container { padding: 20px 15px; }
    .s118-search-fields,
    .s118-advanced-fields,
    .s118-property-grid { grid-template-columns: 1fr; }

    .s118-search-heading,
    .s118-section-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .s118-category-grid { gap: 10px; }
    .s118-category-card { padding: 17px 12px; }

    .s118-categories,
    .s118-listings,
    .s118-faq { padding-top: 45px; }

    .s118-seo-content { padding: 40px 0; }
    .s118-final-inner h2 { font-size: 23px; }
    .s118-final-actions { flex-direction: column; }
}

</style>
{{-- HERO --}}
<section class="s118-hero">
    <div class="s118-container s118-hero-inner">
        <div class="s118-hero-content">
            <span class="s118-eyebrow">سامانه تخصصی خرید و فروش ملک در سرعین</span>

            <h1>
                خرید و فروش آپارتمان و ملک در سرعین
                <span>خانه‌ای برای زندگی، سرمایه‌ای برای آینده</span>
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
            <a href="/">حذف فیلترها ↺</a>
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
                <h3>ملکی با مشخصات مورد نظر پیدا نشد.</h3>
                <p>محدوده جستجو یا فیلتر قیمت را تغییر دهید.</p>
                <a href="/" class="s118-btn s118-btn-primary">
                    مشاهده همه آگهی‌ها
                </a>
            </div>
        @endforelse
    </div>

    @include('estate.pagination', ['paginator' => $ads])

</section>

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
                    مطالعه مطالب و راهنمای بازار املاک ←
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
                        ثبت آگهی ملک ←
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
                ثبت آگهی ＋
            </a>
        </div>
    </div>
</section>

@endsection