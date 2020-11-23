<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <meta name="description" content="{{ Cache::get('meta.descriptions', '') }}">
    <meta name="keywords" content="{{ Cache::get('meta.keywords', '') }}">
    <meta name="author" content="{{ Cache::get('meta.author', '') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- INJECT PAGE TITLE -->
    @if(View::getSection('title') != '')
        <title>@yield('title') &mdash; {{ Cache::get('app.name', '') }}</title>
    @else
        <title>{{ config('app.name') }}</title>
    @endif

    <!-- GENERAL CSS FILES -->
    <link rel="stylesheet" href="{{ mix('/assets/frontend/css/main.css') }}">
    <link rel="stylesheet" href="{{ mix('/assets/frontend/css/custom.css') }}">
    <link rel="stylesheet" href="{{ frontend('css/bg.css') }}">
    <link rel="stylesheet" href="{{ frontend('css/font-awesome.min.css') }}">

    <!-- FAVICON -->
    <link rel="shortcut icon" href="{{ asset('assets/img/logo.png') }}">

    <!-- INJECT CSS HERE -->
    @yield('css')

    <!-- GENERAL JS -->
    <script>
        let IDH = '{{ url()->current() }}';
    </script>
</head>
<body class="main-body font-sans">

    @include('front.layouts.nav')

    <!-- INJECT CONTENT HERE -->
    @yield('content')

    <div class="backdrop-modal flex flex-col justify-center items-center fixed bg-gray-800 bg-opacity-80 z-40 inset-0 invisible"></div>
    @yield('modal')

    @include('front.layouts.footer')

    <!-- General JS Scripts -->
    <script crossorigin="anonymous" src="https://polyfill.io/v3/polyfill.min.js?features=smoothscroll"></script>
    <script src="{{ mix('/assets/frontend/js/app.js') }}"></script>

    <!-- Global site tag (gtag.js) - Google Analytics -->
    {{-- <script async src="https://www.googletagmanager.com/gtag/js?id=UA-179026075-1"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'UA-179026075-1');
    </script> --}}

    @include('front.layouts.scripts')

    <!-- Inject JS -->
    @yield('js')
</body>
</html>