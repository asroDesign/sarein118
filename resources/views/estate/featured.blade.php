<section class="s118-container pt-10" aria-labelledby="featured-title" data-featured>
    <div class="s118-section-heading">
        <div><span class="s118-eyebrow">پیشنهادهای ویژه</span><h2 id="featured-title">آگهی‌های برجسته</h2></div>
        <div class="flex gap-2" data-controls hidden>
            <button class="slide-button" aria-label="آگهی قبلی" aria-controls="featured-track" data-prev>
                <svg class="p-icon rotate-180" aria-hidden="true"><use href="/estate/solar.svg#i-arrow"/></svg>
            </button>
            <button class="slide-button" aria-label="آگهی بعدی" aria-controls="featured-track" data-next>
                <svg class="p-icon" aria-hidden="true"><use href="/estate/solar.svg#i-arrow"/></svg>
            </button>
        </div>
    </div>
    <div id="featured-track" tabindex="0" aria-label="مرور آگهی‌های برجسته">
        @foreach($featured as $item)
            @include('estate.card')
        @endforeach
    </div>
</section>
