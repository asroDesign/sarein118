{{-- FAQ --}}
<section class="s118-container s118-faq">
    <div class="s118-section-heading">
        <div>
            <span class="s118-eyebrow">پاسخ به سوالات شما</span>
            <h2>سوالات متداول خرید و فروش ملک در سرعین</h2>
        </div>
    </div>

    <div class="s118-faq-list">
        @php
            $questions = [
                'چگونه آپارتمان برای خرید در سرعین پیدا کنم؟'=>'در بخش جستجوی املاک، دسته‌بندی مورد نظر و محدوده قیمت را انتخاب کنید. سپس آگهی‌ها را بررسی کرده و برای هماهنگی بازدید با آگهی‌دهنده تماس بگیرید.',
                'قیمت آپارتمان در سرعین چقدر است؟'=>'قیمت آپارتمان به عواملی مانند موقعیت، متراژ، سن ساختمان، امکانات و وضعیت سند بستگی دارد. برای برآورد بهتر، آگهی‌های مشابه را مقایسه و از ملک بازدید کنید.',
                'آیا امکان خرید ویلا و زمین در سرعین وجود دارد؟'=>'می‌توانید آگهی‌های مرتبط با ویلا و زمین را در دسته‌بندی املاک بررسی کنید و برای اطلاع از جزئیات با آگهی‌دهنده ارتباط بگیرید.',
                'چگونه ملک خود را در سرعین آگهی کنم؟'=>'از طریق بخش ثبت آگهی ملک می‌توانید اطلاعات ملک خود را ثبت کنید تا در معرض دید متقاضیان خرید و اجاره قرار بگیرد.',
                'قبل از خرید ملک در سرعین چه مدارکی را بررسی کنیم؟'=>'وضعیت سند و مالکیت، هویت فروشنده، محدودیت‌های حقوقی، کاربری ملک و مجوزهای مرتبط را بررسی کنید و پیش از انجام معامله از مشاوره حقوقی مناسب استفاده کنید.',
            ];
            $entities = [];
            foreach ($questions as $question=>$answer) {
                $entities[] = ['@type'=>'Question','name'=>$question,'acceptedAnswer'=>['@type'=>'Answer','text'=>$answer]];
            }
        @endphp
        @foreach($questions as $question=>$answer)
            <details><summary>{{ $question }}</summary><p>{{ $answer }}</p></details>
        @endforeach
        <script type="application/ld+json">{!! json_encode(['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>$entities],JSON_UNESCAPED_UNICODE|JSON_HEX_TAG) !!}</script>
    </div>
</section>
