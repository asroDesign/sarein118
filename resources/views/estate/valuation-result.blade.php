<section class="panel valuation" id="estimate">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h2>تخمین هوشمند قیمت فروش</h2><span class="pill">{{ count($valuation['samples']) }} ملک مشابه</span>
    </div>
    @if(!$valuation['area'])
        <p>برای تخمین قیمت، متراژ معتبر لازم است.</p>
    @else
        <p>{{ $valuation['local'] ? 'مقایسه با املاک هم‌دسته در همین شهر، تا شعاع تقریبی ۵ کیلومتر.' : 'مختصات ثبت نشده؛ مقایسه در سطح شهر و همین دسته است، نه محله.' }}</p>
        @if($valuation['estimate'] !== null)
            <div class="grid sm:grid-cols-2 gap-3">
                <div class="rounded-xl bg-primary/10 p-4"><small>برآورد کل برای {{ $valuation['area'] }} متر مربع</small><strong class="block text-primary text-xl mt-2">{{ number_format($valuation['estimate']) }} تومان</strong></div>
                <div class="rounded-xl bg-base-200 p-4"><small>برآورد هر متر مربع</small><strong class="block text-lg mt-2">{{ number_format($valuation['unit']) }} تومان</strong></div>
            </div>
            @if($valuation['delta'] !== null)
                <p class="font-bold">قیمت پیشنهادی {{ $valuation['delta']==0?'برابر با برآورد است.':abs($valuation['delta']).'٪ '.($valuation['delta']>0?'بالاتر':'پایین‌تر').' از برآورد است.' }}</p>
            @endif
        @else
            <p class="notice">برای ارائه عدد، حداقل سه آگهی فروش قابل مقایسه لازم است. هنوز داده کافی نیست.</p>
        @endif
        @foreach($valuation['samples'] as $sample)
            <a class="flex flex-wrap justify-between gap-3 pt-3 border-t border-base-300" href="{{ route('advertisingShow',$sample['id']) }}">
                <div><b class="text-primary">{{ $sample['title'] }}</b><small class="block">{{ $sample['area'] }} متر مربع
                    @if($sample['distance'] !== null) · {{ $sample['distance']<0.5?'در همان محدوده':'حدود '.round($sample['distance'],1).' کیلومتر فاصله' }}@endif
                </small></div>
                <div>{{ number_format($sample['amount']) }} تومان<small class="block">متری {{ number_format($sample['unit']) }} تومان</small></div>
            </a>
        @endforeach
        <p class="fine">مدل نزدیک‌ترین همسایه‌ها (KNN) از قیمت پیشنهادی آگهی‌های فعال با حداکثر ۳۵٪ تفاوت متراژ استفاده می‌کند. این برآورد قیمت قطعی معامله یا کارشناسی رسمی نیست.</p>
    @endif
    @isset($ad)<a class="text-link" href="/valuation">تخمین قیمت ملک دیگر</a>@endisset
</section>
