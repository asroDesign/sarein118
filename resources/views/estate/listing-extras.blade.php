@if($history->isNotEmpty())
<section class="panel"><h2>تاریخچه قیمت پیشنهادی</h2>
    @php($peak=$history->max('amount'))
    @foreach($history as $price)<div class="flex justify-between gap-3"><time>{{ \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($price->created_at))->format('j F Y، H:i') }}</time><b>{{ $price->amount?number_format($price->amount).' تومان':'توافقی' }}</b></div>
        @if($peak && $price->amount)<progress class="ui-progress ui-progress-primary w-full" value="{{ $price->amount }}" max="{{ $peak }}" aria-label="قیمت نسبت به بیشترین قیمت ثبت‌شده"></progress>@endif
    @endforeach
</section>
@endif
<section class="panel"><h2>اشتراک و چاپ شناسنامه ملک</h2>
    <div class="flex flex-wrap gap-3 items-center">
        <div data-qr="{{ route('advertisingShow',$ad->id) }}" aria-label="کد دسترسی به ملک"></div>
        <a class="outline" href="https://wa.me/?text={{ rawurlencode($ad->title.' '.route('advertisingShow',$ad->id)) }}" rel="noopener noreferrer" target="_blank">واتساپ</a>
        <a class="outline" href="https://t.me/share/url?url={{ rawurlencode(route('advertisingShow',$ad->id)) }}&amp;text={{ rawurlencode($ad->title) }}" target="_blank" rel="noopener noreferrer">تلگرام</a>
        <button class="outline" type="button" data-print>چاپ / ذخیره PDF</button>
    </div>
</section>
<dialog id="lightbox" class="rounded-xl m-auto bg-neutral text-white p-4">
    <div class="flex items-center justify-between gap-4 pb-3"><button type="button" data-prev>قبلی</button><button type="button" data-zoom>بزرگ‌نمایی</button><button type="button" data-next>بعدی</button><button type="button" data-close>بستن</button></div>
    <div class="overflow-auto"><img alt="{{ $ad->title }}"></div>
</dialog>
