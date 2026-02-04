<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Laravel') . ' - Admin')</title>

    <link rel="icon" href="{{ $schoolDtl->logo ?? asset('logo/logo.png') }}" type="image/x-icon" />

    <!-- Fonts and icons -->
    <script src="{{ asset('admin/js/plugin/webfont/webfont.min.js') }}"></script>
    <script>
        WebFont.load({
            google: {
                families: ["Public Sans:300,400,500,600,700"]
            },
            custom: {
                families: ["Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands",
                    "simple-line-icons"
                ],
                urls: ["{{ asset('admin/css/fonts.min.css') }}"],
            },
            active: function() {
                sessionStorage.fonts = true;
            },
        });
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('admin/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/css/scintroadmin.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/css/flatpickr.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/css/tex.min.css') }}" />
    <script src="{{ asset('admin/js/core/jquery-3.7.1.min.js') }}"></script>

    <!-- புதிய தொழில்முறை UI-க்கான Styles -->
    <style>
        .split-container {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        .login-image-side {
            background-image: linear-gradient(45deg, rgba(29, 38, 113, 0.8), rgba(19, 106, 138, 0.8)), url('{{ asset('admin/img/login-bg.jpg') }}');
            background-size: cover;
            background-position: center;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 3rem;
        }

        .login-image-side .brand-logo {
            width: 100px;
            height: 100px;
            margin-bottom: 1.5rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            padding: 10px;
            backdrop-filter: blur(5px);
        }

        .login-image-side h1 {
            font-weight: 700;
            font-size: 2.5rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .login-image-side p {
            font-size: 1.1rem;
            max-width: 400px;
            opacity: 0.9;
        }

        .login-form-side {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background-color: #ffffff;
            width: 50%;
        }

        .login-form-container {
            max-width: 450px;
            width: 50%;
        }

        .btn-primary {
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px -5px rgba(0, 123, 255, 0.6);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px -5px rgba(0, 123, 255, 0.8);
        }

        @media (max-width: 991.98px) {
            .login-image-side {
                display: none;
            }

            .login-form-side {
                width: 100%;
                padding: 0rem;
            }

            .login-form-container{
                width: 80%;
            }
        }
    </style>
</head>

<body class="font-sans antialiased">

    <div class="split-container">
        <!-- இடது பக்கம்: பிராண்டிங் & படம் -->
        <div class="col-lg-6 d-none d-lg-flex login-image-side">
            <div>
                <img src="{{ asset('Admin/brand/logo.png') }}" alt="Brand Logo" class="brand-logo">
                <h1 class="mb-3">Welcome Back!</h1>
                <p>Manage your school operations with ease and efficiency. Your all-in-one administrative portal.</p>
            </div>
        </div>

        <!-- வலது பக்கம்: Login படிவம் -->
        <div class="col-lg-6 col-12 login-form-side">
            <div class="login-form-container">
                {{ $slot }}
            </div>
        </div>
    </div>

    <script src="{{ asset('admin/js/core/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>
    <script src="{{ asset('admin/js/plugin/datatables/datatables.min.js') }}"></script>
    <script src="{{ asset('admin/js/kaiadmin.js') }}"></script>
    @stack('scripts')
</body>

</html>
