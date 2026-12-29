@extends('estate.panel.layout')
@section('panel-content')
<div class="page-title"><div><a class="text-primary" href="/dashboard/property-requests">مشتریان و درخواست‌ها</a><h1>{{ $lead->name ?: 'پرونده مشتری' }} · {{ $lead->id }}</h1></div>
<a class="button" dir="ltr" href="tel:{{ $lead->mobile }}">{{ $lead->mobile }}</a></div>
<div class="grid lg:grid-cols-2 gap-5 items-start">
    <section class="panel"><h2>{{ $lead->category }} · {{ $lead->city }} {{ $lead->district }}</h2>
        @if($lead->listing_id)<a class="text-primary" href="/dashboard/ads/edit/{{ $lead->listing_id }}">آگهی شماره {{ $lead->listing_id }}</a>@endif
        <p class="whitespace-pre-wrap break-words">{{ $lead->requirements }}</p>
        <dl class="grid grid-cols-2 gap-3">
        @foreach(['type'=>'نوع معامله','rooms'=>'اتاق','min_budget'=>'حداقل بودجه (تومان)','max_budget'=>'حداکثر بودجه (تومان)','max_deposit'=>'سقف ودیعه','max_rent'=>'سقف اجاره ماهانه','min_area'=>'حداقل متراژ','max_area'=>'حداکثر متراژ'] as $key=>$label)
            <div><dt class="text-slate-500">{{ $label }}</dt><dd>{{ is_numeric($lead->$key)?number_format($lead->$key):($lead->$key ?? '—') }}</dd></div>
        @endforeach
        </dl><p>امکانات: {{ $amenities ?: '—' }}</p>
        <form method="post" action="{{ route('dashboard.requests.contacted',$lead->id) }}">@csrf @method('PATCH')<button class="outline" name="contacted" value="1">ثبت تماس جدید</button></form>
    </section>
    <form class="panel" method="post" action="{{ route('dashboard.requests.contacted',$lead->id) }}">@csrf @method('PATCH')
        <h2>پیگیری و نتیجه</h2>
        <div class="grid sm:grid-cols-2 gap-3">
            <label>مرحله<select name="stage">@foreach($stages as $key=>$label)<option value="{{ $key }}" {{ old('stage',$lead->stage)===$key?'selected':'' }}>{{ $label }}</option>@endforeach</select></label>
            <label>مشاور<select name="advisor_id"><option value="">بدون مشاور</option>@foreach($advisors as $a)<option value="{{ $a->id }}" {{ old('advisor_id',$lead->advisor_id)==$a->id?'selected':'' }}>{{ $a->first_name }} {{ $a->last_name }}</option>@endforeach</select></label>
            <label>پیگیری بعدی (تهران)<jalali-picker><input type="datetime-local" name="follow_at" value="{{ old('follow_at',$lead->follow_at?\Carbon\Carbon::parse($lead->follow_at)->format('Y-m-d\TH:i'):'') }}"></jalali-picker></label>
            <label>کمیسیون معامله موفق (تومان)<input type="number" min="0" name="commission" value="{{ old('commission',$lead->commission) }}"></label>
        </div>
        <label>یادداشت خصوصی<textarea name="note" maxlength="2000">{{ old('note') }}</textarea></label><button class="button">ذخیره پیگیری</button>
    </form>
</div>
<section class="panel"><h2>تطبیق هوشمند مشتری و ملک</h2><p>فقط املاک متناسب با نوع درخواست، شهر و دسته بررسی می‌شوند. امتیاز بر اساس بودجه، متراژ، اتاق، محله، امکانات و کلیدواژه‌های توضیحات است. اطلاعات فرم بر متن اولویت دارد.</p>
    @forelse($matches as $match)
        @php($ad=$match['ad'])
        <div class="flex flex-wrap gap-3 items-center border-t pt-4"><b class="text-primary">{{ $match['score'] }}٪</b><a href="{{ route('advertisingShow',$ad->id) }}">{{ $ad->title }}</a>
        <span>{{ \App\Support\HousingPrice::label($ad) }}</span>
        <small class="text-emerald-600">مطابق: {{ implode('، ',$match['matched']) }}</small>
        @if($match['missing'])<small>نامنطبق یا نامشخص: {{ implode('، ',$match['missing']) }}</small>@endif
        <a class="outline mr-auto" href="https://wa.me/98{{ substr($lead->mobile,1) }}?text={{ rawurlencode($ad->title.' '.route('advertisingShow',$ad->id)) }}" target="_blank" rel="noopener noreferrer">ارسال با واتساپ</a></div>
    @empty<p>هنوز آگهی فعالی در این شهر و دسته نیست.</p>@endforelse
</section>
<section class="panel"><h2>تاریخچه پیگیری</h2>
    @forelse($events as $event)<div class="border-t pt-3"><b>{{ $stages[$event->stage] }}</b> · {{ $event->first_name }} {{ $event->last_name }} · {{ \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($event->created_at))->format('j F Y، H:i') }}<p class="break-words whitespace-pre-wrap">{{ $event->note }}</p></div>
    @empty<p>پیگیری ثبت نشده است.</p>@endforelse
    @include('estate.pagination',['paginator'=>$events])
</section>
@endsection
