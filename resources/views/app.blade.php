<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{--        @PWA--}}

    <title inertia>{{ config('app.name') }}</title>
    <link rel='shortcut icon' type='image/x-icon' href="{{ setting_cash()['companyLogo'] ?? '/images/logo.png' }}">
    <link rel="canonical" href="{{url('/')}}" />
    <meta name="theme-color" content="#FFF">
    <link rel="manifest" href="/manifest.json">
    <!-- Windows Phone -->
    <meta name="msapplication-starturl" content="{{url('/')}}">
    <meta name="msapplication-TileColor" content="#FFF">
    <meta name="msapplication-TileImage" content="{{asset('images/fav/144x144.png')}}">
    <!-- iOS Safari -->
    <meta name="apple-mobile-web-app-title" content="{{ config('app.name') }}">
    <link rel="apple-touch-icon" sizes="57x57" href="{{asset('images/fav/57x57.png')}}">
    <link rel="apple-touch-icon" sizes="60x60" href="{{asset('images/fav/60x60.png')}}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{asset('images/fav/72x72.png')}}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{asset('images/fav/76x76.png')}}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{asset('images/fav/114x114.png')}}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{asset('images/fav/120x120.png')}}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{asset('images/fav/144x144.png')}}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{asset('images/fav/152x152.png')}}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{asset('images/fav/180x180.png')}}">
    <link rel="apple-touch-icon" href="{{asset('images/fav/192x192.png')}}">
    <link rel="apple-touch-startup-image" href="{{asset('images/fav/192x192.png')}}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <!-- Android -->
    <link rel="icon" sizes="192x192" href="{{asset('images/fav/192x192.png')}}">
    <link rel="icon" sizes="32x32" href="{{asset('images/fav/32x32.png')}}">
    <link rel="icon" sizes="96x96" href="{{asset('images/fav/96x96.png')}}">
    <link rel="icon" sizes="16x16" href="{{asset('images/fav/16x16.png')}}">
    <link rel='icon' href='{{asset('images/fav/192x192.png')}}'>
    <meta name="application-name" content="{{ config('app.name') }}">
    <meta name="mobile-web-app-capable" content="yes">
    <!-- Other -->
    <meta name="layoutmode" content="fitscreen/standard">
    <link rel="home" href="{{url('/')}}">
    <meta property="og:locale" content="fa_IR" />
    <meta property="og:url" content="{{url('/')}}" />
    <meta property="og:site_name" content="{{\App\Models\Setting::getDataByKey('companyName')}}" />
    <meta property="article:publisher" content="https://instagram.com/amlak_khatam" />
    <meta property="og:image" content="{{url('/')}}/images/logo.png">
    <meta property="og:image:secure_url" content="{{setting_cash()['companyLogo'] ?? '/images/logo.png' }}">
    <meta property="og:image:width" content="355">
    <meta property="og:image:height" content="347">
    <meta property="og:image:alt" content="لوگو {{ config('app.name') }}">
    <meta property="og:image:type" content="image/jpeg">
    <meta name="twitter:title" content="{{setting_cash()['companyName'] ?? config('app.name') }}">
    <meta name="twitter:description" content="{{setting_cash()['siteDescription']??''}}">


    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Icons">

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('estate/panel.css') }}">
    <link rel="stylesheet" href="{{ asset('estate/admin-spa.css') }}">

{{--        <script src='https://api.cedarmaps.com/cedarmaps.js/v1.8.0/cedarmaps.js'></script>--}}
{{--        <link href='https://api.cedarmaps.com/cedarmaps.js/v1.8.0/cedarmaps.css' rel='stylesheet' />--}}

{{--        <script src="https://cdn.tiny.cloud/1/m5utifnd9fxv2fbudmms35uprsgfxktyxiyyo99qwcyehl21/tinymce/5/tinymce.min.js"--}}
{{--                referrerpolicy="origin"></script>--}}

{{--        <script type="text/javascript">--}}
{{--            tinymce.init({--}}
{{--                selector: '#mytextarea'--}}
{{--            });--}}
{{--        </script>--}}
{{--    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css" integrity="sha384-zCbKRCUGaJDkqS1kPbPd7TveP5iyJE0EjAuZQTgFLD2ylzuqKfdKlfG/eSrtxUkn" crossorigin="anonymous">--}}
    <link rel="stylesheet" type="text/css" href="{{asset('slider/dist/css/slider-pro.min.css')}}" media="screen"/>
    <link rel="stylesheet" type="text/css" href="{{asset('slider/examples.css')}}" media="screen"/>



    <!-- Scripts -->
    @routes
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body class=" antialiased" dir="rtl" style="font-family:bakh,IRANSans-web!important">
@include('sweet::alert')
@auth
@if(auth()->user()->is_admin == 1)
<a href="{{ route('estate.seo') }}" style="position:fixed;bottom:20px;left:20px;z-index:9999;background:#176b58;color:white;padding:12px 20px;border-radius:12px">مدیریت سئو</a>
@endif
@endauth
@inertia

{{--<script src="https://js.pusher.com/beams/1.0/push-notifications-cdn.js"></script>--}}

{{--<script>--}}
{{--    const beamsClient = new PusherPushNotifications.Client({--}}
{{--        instanceId: 'bfa37e7a-6de5-4b2c-999a-9568505f10e5',--}}
{{--    });--}}

{{--    beamsClient.start()--}}
{{--        .then(() => beamsClient.addDeviceInterest('hello'))--}}
{{--        .then(() => console.log('Successfully registered and subscribed!'))--}}
{{--        .catch(console.error);--}}
{{--</script>--}}

<script type="text/javascript" src="{{asset('slider/libs/jquery-1.11.0.min.js')}}"></script>
<script type="text/javascript" src="{{asset('slider/dist/js/jquery.sliderPro.min.js')}}"></script>
<script type="text/javascript">

</script>
</body>
{{--    <script type="text/javascript" src="{{asset('slider/libs/jquery-1.11.0.min.js')}}"></script>--}}
{{--    <script type="text/javascript" src="{{asset('slider/dist/js/jquery.sliderPro.min.js')}}"></script>--}}

</html>
