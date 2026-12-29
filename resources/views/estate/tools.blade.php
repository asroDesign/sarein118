@extends('estate.layout')
@section('content')
<section class="wrap py-10 space-y-6">
    <div class="section-heading"><h1>ماشین‌حساب املاک</h1><a class="text-primary" href="/#listings">جستجوی ملک</a></div>
    <a class="button" href="/valuation">تخمین هوشمند قیمت فروش</a>
    <p>مبالغ به تومان است. نرخ‌ها و تعرفه‌ها را براساس قرارداد خود وارد کنید. نتایج تقریبی و بدون هزینه‌های جانبی هستند.</p>
    @php
        $tools = [
            'loan'=>['اقساط مساوی وام',['مبلغ وام','سود سالانه (درصد)','تعداد اقساط ماهانه'],'قسط ماهانه'],
            'fee'=>['کمیسیون یک طرف معامله',['مبلغ معامله','تعرفه (درصد)','مالیات روی کمیسیون (درصد)'],'کمیسیون با مالیات'],
            'meter'=>['قیمت هر متر مربع',['قیمت کل','مساحت (متر مربع)'],'قیمت هر متر'],
            'build'=>['برآورد هزینه ساخت',['زیربنا (متر مربع)','هزینه ساخت هر متر','هزینه‌های ثابت'],'مجموع هزینه ساخت'],
            'power'=>['توان خرید',['نقدینگی','وام قابل دریافت','هزینه جانبی خرید'],'حداکثر قیمت خرید'],
        ];
    @endphp
    <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-5">
        @foreach($tools as $key=>[$title,$fields,$label])
        <form class="panel" data-calc="{{ $key }}"><h2>{{ $title }}</h2>
            @foreach($fields as $field)<label>{{ $field }}<input required type="number" min="0" step="any" dir="ltr"></label>@endforeach
            <button class="button" type="submit">محاسبه</button>
            <div class="notice">{{ $label }}: <output aria-live="polite">—</output></div>
        </form>
        @endforeach
    </div>
</section>
@endsection
