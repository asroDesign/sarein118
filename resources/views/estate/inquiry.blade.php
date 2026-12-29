<section class="panel" id="inquiry" data-listing="{{ $ad->id }}">
    <h2>درخواست تماس یا بازدید</h2>
    @if(session('inquiry'))<p class="notice" role="status">{{ session('inquiry') }}</p>@endif
    @if($errors->any())<div class="notice form-errors" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    <form method="post" action="/advertising/{{ $ad->id }}/inquiry" class="submission-fields">@csrf
        <label>نام و نام خانوادگی<input name="name" value="{{ old('name') }}" autocomplete="name" required maxlength="100"></label>
        <label>شماره موبایل<input name="mobile" type="tel" dir="ltr" value="{{ old('mobile') }}" autocomplete="tel-national" required maxlength="11"></label>
        @if($slots->isNotEmpty())
        <label class="span-all">زمان بازدید به وقت تهران<select name="slot"><option value="">برای بازدید یک ساعت آزاد انتخاب کنید</option>
            @foreach($slots as $slot)<option value="{{ $slot->id }}">{{ \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($slot->starts_at))->format('l j F Y، ساعت H:i') }} · مشاور {{ $slot->advisor_id }}</option>@endforeach
        </select></label>
        @if(config('estate.sms_key'))<label class="span-all"><input type="checkbox" name="sms_consent" value="1">ارسال پیامک تأیید، لغو و یادآوری همین بازدید را می‌پذیرم.</label>@endif
        <button class="button" name="intent" value="visit">درخواست بازدید</button>
        @else<p class="fine span-all">زمان آزادی برای رزرو نیست. برای هماهنگی درخواست تماس بدهید.</p>@endif
        <button name="intent" value="call" class="outline">با من تماس بگیرید</button>
    </form>
    <details><summary class="cursor-pointer text-error">گزارش تخلف یا اطلاعات اشتباه</summary>
        <form method="post" class="space-y-3 mt-3" action="/advertising/{{ $ad->id }}/report">@csrf
            <label>علت گزارش<textarea name="reason" required maxlength="500">{{ old('reason') }}</textarea></label>
            <button class="outline">ارسال برای بررسی</button>
        </form>
    </details>
</section>
