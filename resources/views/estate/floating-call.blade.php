@php($phone = \App\Models\Setting::where('key','ESTATE_PUBLIC_PHONE')->value('value') ?: '09120723513')
{{-- Keep the call button independent of cached theme styles and external SVG sprites. --}}
<style>{!! file_get_contents(public_path('estate/call.css')) !!}</style>
<a class="floating-call" href="tel:{{ $phone }}" aria-label="تماس با {{ $phone }}" dir="ltr">
    <span aria-hidden="true">{!! file_get_contents(public_path('estate/phone.svg')) !!}</span>
    <bdi dir="ltr">{{ $phone }}</bdi>
</a>
