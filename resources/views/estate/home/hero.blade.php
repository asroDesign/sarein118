{{-- HERO --}}
<section class="s118-hero">
    <div class="s118-container s118-hero-inner">
        <div class="s118-hero-content">
            <span class="s118-eyebrow">سامانه تخصصی املاک سرعین</span>

            <h1>
                خرید، فروش، رهن و اجاره ماهانه آپارتمان و ملک در سرعین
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
                <a href="/valuation" class="s118-btn s118-btn-outline">تخمین هوشمند قیمت</a>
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
