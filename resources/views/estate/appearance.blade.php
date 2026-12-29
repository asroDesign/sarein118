@php($accent=preg_match('/^#[a-fA-F0-9]{6}$/D',$appearance['ESTATE_COLOR']??'')?$appearance['ESTATE_COLOR']:'#696cff')
<meta name="theme-color" content="{{ $accent }}">
<style>
html[data-theme=estate] { --fallback-p: {{ $accent }}; }
html[data-theme=estate] :is(.estate-panel,.estate-site) :is(.button,.s118-btn-primary) { background-color:{{ $accent }};border-color:{{ $accent }}; }
html[data-theme=estate] :is(.estate-panel,.estate-site) :is(.text-primary,.text-link,.s118-text-link) {color:{{ $accent }};}
@if(in_array($appearance['ESTATE_FONT']??'', ['Tahoma','Arial'],true))
body.estate-site,body.estate-panel {font-family:{{ $appearance['ESTATE_FONT'] }},sans-serif;}
@endif
</style>
