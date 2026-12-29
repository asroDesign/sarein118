{{-- Keep the call button independent of cached theme styles and external SVG sprites. --}}
<style>{!! file_get_contents(public_path('estate/call.css')) !!}</style>
<a class="floating-call" href="tel:09120723513" aria-label="تماس با 09120723513" dir="ltr">
    <span aria-hidden="true">{!! file_get_contents(public_path('estate/phone.svg')) !!}</span>
    <bdi dir="ltr">09120723513</bdi>
</a>
