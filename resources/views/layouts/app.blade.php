<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title')</title>

    <link rel="icon"
        href="{{ $schoolDtl && $schoolDtl->logo ? asset($schoolDtl->logo) : asset('admin/img/scintroadmin/scintro_logo.png') }}"
        type="image/x-icon" />

    @php
        $bgColor = $settings->bg_color ?? '#56f4f8';
        $fontColor = $settings->font_color ?? '#56f4f8';
    @endphp

    <style>
        :root {
            --site-bg-color: {{ $bgColor }};
            --site-font-color: {{ $fontColor }};
        }
    </style>
    <script src="{{ asset('admin/js/plugin/webfont/webfont.min.js') }}"></script>
    <script>
        WebFont.load({
            google: {
                families: ["Public Sans:300,400,500,600,700"]
            },
            custom: {
                families: [
                    "Font Awesome 5 Solid",
                    "Font Awesome 5 Regular",
                    "Font Awesome 5 Brands",
                    "simple-line-icons",
                ],
                urls: ["{!! asset('admin/css/fonts.min.css') !!}"],
            },
            active: function() {
                sessionStorage.fonts = true;
            },
        });
    </script>

    <link rel="stylesheet" href="{{ asset('admin/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/css/owl.carousel.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/css/owl.theme.default.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/css/sitestyle.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/css/site-login-style.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/css/flatpickr.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/css/tex.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/css/aos.css') }}" />

    <script src="{{ asset('admin/js/core/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('admin/js/core/owl.carousel.js') }}"></script>
</head>

<body>

    <div class="wrapper">

        

        @if (Request::is('student/dashboard'))
        @elseif(Request::is('student/*'))
            @include('layouts.partials.student-navbar')
        @else
            @include('layouts.partials.site-header')
        @endif

        <div class="main-panel" style="width: 100% !important;">
            @yield('content')
        </div>

        @include('layouts.footer')

    </div>

    <script src="{{ asset('admin/js/core/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>
    <script src="{{ asset('admin/js/plugin/datatables/datatables.min.js') }}"></script>

    <script src="{{ asset('admin/js/kaiadmin.js') }}"></script>
    <script src="{{ asset('admin/js/kaiadmin.min.js') }}"></script>
    <script src="{{ asset('admin/js/core/flatpickr.js') }}"></script>
    <script src="{{ asset('admin/js/core/tex.min.js') }}"></script>
    <script src="{{ asset('admin/js/core/aos.js') }}"></script>

    <script>
        AOS.init({
            duration: 2000,
            once: true
        });
    </script>
    @stack('scripts')

</body>

</html>
