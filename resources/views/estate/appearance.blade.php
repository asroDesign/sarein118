@php($accent=preg_match('/^#[a-fA-F0-9]{6}$/D',$appearance['ESTATE_COLOR']??'')?$appearance['ESTATE_COLOR']:'#696cff')
<meta name="theme-color" content="{{ $accent }}">
<style>
html[data-theme=estate] { --estate-action: {{ \App\Support\EstateSeo::actionColor($accent) }}; }
@if(in_array($appearance['ESTATE_FONT']??'', ['Tahoma','Arial'],true))
body.estate-site,body.estate-panel {font-family:{{ $appearance['ESTATE_FONT'] }},sans-serif;}
@endif
</style>
