@if($districtPrices->isNotEmpty())
<section class="s118-container py-8">
    <div class="panel">
        <h2>میانه قیمت پیشنهادی فروش هر متر مربع</h2>
        <p>از میان حداکثر ۵۰۰ آگهی فروش فعال با آخرین تغییرات، فقط محله‌هایی با دست‌کم سه ملک هم‌دسته و متراژ مشخص نمایش داده می‌شوند. این ارقام قیمت قطعی معامله نیستند.</p>
        @foreach($districtPrices as $label=>$row)
            <div class="space-y-2">
                <div class="flex flex-wrap justify-between gap-2"><span>{{ $label }} ({{ $row['count'] }} ملک)</span><strong>{{ number_format($row['median']) }} تومان</strong></div>
                <progress class="ui-progress ui-progress-primary w-full" aria-label="{{ $label }}" value="{{ $row['median'] }}" max="{{ $districtPrices->max('median') }}"></progress>
            </div>
        @endforeach
    </div>
</section>
@endif
