<style>
    /* Sticky Header */
    .sticky-header {
        position: fixed;
        top: 0;
        z-index: 1050;
        width: 100%;
        background: white;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        font-size: 12px !important;
        font-weight: bold !important;
    }

    .mega-dropdown {
        position: fixed;
        top: 48px;
        left: 50%;
        transform: translateX(-50%);
        width: 100%;
        border-radius: 0 0 1rem 1rem;
        z-index: 2000;
        display: none;
    }

    .dropdown-hover:hover .mega-dropdown {
        display: block !important;
    }

    .navbar-nav>.nav-item {
        position: static !important;
    }

    .mega-dropdown>li {
        width: 22%;
        min-width: 200px;
    }

    @media (max-width: 991.98px) {
        .mega-dropdown {
            position: static;
            transform: none;
            width: 100%;
            top: auto;
        }
    }

    .logo-img {
        transition: all 0.3s ease;
        width: 50px;
        height: 50px;
        position: absolute;
        top: 0%;
        left: 50%;
    }

    .logo-img:hover {
        width: 100px;
        height: 100px;
        transform: translateX(-50%) rotate(360deg);
    }

    .site-title {
        gap: 6rem !important;
    }

    .english-title {
        display: block;
    }

    @media screen and (max-width: 768px) {
        .site-title {
            gap: 2rem !important;
        }

        .logo-img {
            left: 5%;
        }

        .english-title {
            display: none;
        }
    }

    /* Keyframes for the orbital animation */
    @keyframes orbit {
        from {
            transform: rotate(0deg) translateX(21px) rotate(0deg);
        }

        to {
            transform: rotate(360deg) translateX(21px) rotate(-360deg);
        }
    }

    /* Side Nav Aurora */
    .scroll-nav-aurora {
        position: fixed;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        z-index: 1000;
    }

    .scroll-nav-aurora ul {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 16px;
    }

    .scroll-nav-aurora ul li a {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        position: relative;
        text-decoration: none;
        border-radius: 50%;
        background-color: var(--dark-blue);
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.25);
    }

    .scroll-nav-aurora ul li a::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        margin: -2.5px 0 0 -2.5px;
        width: 5px;
        height: 5px;
        background: var(--secondary-color);
        border-radius: 50%;
        box-shadow: 0 0 7px var(--secondary-color);
        z-index: 3;
        opacity: 0;
        transition: opacity 0.4s ease;
        animation: orbit 2.5s linear infinite;
        animation-play-state: paused;
    }

    .scroll-nav-aurora ul li a:hover::before {
        opacity: 1;
        animation-play-state: running;
    }

    .scroll-nav-aurora ul li a i {
        font-size: 15px;
        color: #f8f9fa;
        position: relative;
        z-index: 2;
        transition: transform 0.4s ease, color 0.3s ease;
    }

    .scroll-nav-aurora ul li a:hover i {
        transform: scale(1.1);
        color: var(--primary-color);
    }

    .scroll-nav-aurora ul li a::after {
        content: attr(data-tooltip-aurora);
        position: absolute;
        left: 100%;
        top: 50%;
        transform: translateY(-50%) translateX(10px);
        margin-left: 15px;
        background-color: var(--dark-blue);
        color: var(--primary-color);
        border: 1px solid var(--primary-color);
        padding: 6px 14px;
        border-radius: 6px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        font-size: 14px;
        font-weight: 500;
        white-space: nowrap;
        z-index: 1001;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.3s 0.1s ease, transform 0.3s 0.1s ease;
    }

    .scroll-nav-aurora ul li a:hover::after {
        opacity: 1;
        visibility: visible;
        transform: translateY(-50%) translateX(0);
    }
</style>

<!-- ======================================= -->
<div class="scroll-nav-aurora">
    <ul>
        <li><a href="{{ route('stages') }}" data-tooltip-aurora="கற்றல் நிலைகள்" data-tooltip-en="Stages"><i
                    class="fas fa-layer-group"></i></a></li>
        <li><a href="{{ route('about-class') }}" data-tooltip-aurora="வகுப்பை பற்றி" data-tooltip-en="About Class"><i
                    class="fas fa-chalkboard-teacher"></i></a></li>
        <li><a href="{{ url('student-register') }}" data-tooltip-aurora="வகுப்பில் சேர" data-tooltip-en="Register"><i
                    class="fas fa-user-plus"></i></a></li>
        <li><a href="{{ route('login') }}" data-tooltip-aurora="உள்நுழைய" data-tooltip-en="Login"><i
                    class="fas fa-sign-in-alt"></i></a></li>
        <li><a href="{{ route('sitemap') }}" data-tooltip-aurora="தள வரைபடம்" data-tooltip-en="Sitemap"><i
                    class="fas fa-sitemap"></i></a></li>
    </ul>
</div>
<!-- ======================================= -->

<div class="container d-flex justify-content-center">
    <header class="sticky-header w-75 border border-info"
        style="border-bottom-left-radius: 33px; border-bottom-right-radius: 33px;">

        <!-- Top Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light mt-0 pt-0">
            <div class="container-fluid d-flex justify-content-between align-items-center flex-wrap">

                <!-- Left Buttons -->
                <!-- Left Buttons -->
                <div class="d-flex align-items-center gap-2 mt-2 order-2 order-lg-1">
                    <a href="{{ route('student.register') }}" class="btn btn-info fw-bold text-dark"
                        style="font-size: 0.7rem;">வகுப்பில் சேர</a>

                    @if (Auth::guard('student')->check() || Auth::guard('parent')->check())
                        @php
                            $user = Auth::guard('student')->user() ?? Auth::guard('parent')->user();
                        @endphp

                        <!-- Modified Section Start -->
                        <div class="d-flex align-items-center gap-1">
                            <!-- 1. User Name Link: Goes to Dashboard -->
                            <a href="{{ url('student/dashboard') }}" class="btn btn-info fw-bold text-dark"
                                style="font-size: 0.7rem;">
                                Welcome, {{ $user->student_name ?? 'User' }}
                            </a>

                            <!-- 2. Logout Icon Link: Triggers Logout -->
                            <a href="{{ route('logout') }}" class="btn btn-info fw-bold text-dark px-2"
                                style="font-size: 0.7rem;"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                title="Logout">
                                <i class="fas fa-sign-out-alt"></i>
                            </a>

                            <!-- Hidden Logout Form -->
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                        <!-- Modified Section End -->
                    @else
                        <a href="{{ route('login') }}" class="btn btn-info fw-bold text-dark"
                            style="font-size: 0.7rem;">உள்நுழைய</a>
                    @endif
                </div>

                <!-- Site Title -->
                <div class="site-title d-flex justify-content-center align-items-center bg-info px-5 py-2 order-1 mx-auto flex-wrap"
                    style="border-radius: 33px;">
                    <span class="fw-bold text-white w-20">உலகத் தமிழ் கல்விக்கழகம்</span>
                    <span class="fw-bold text-dark w-30 english-title" style="font-size: 0.9rem;">
                        World Tamil Academy &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                    </span>
                </div>

                <!-- Right Buttons -->
                <div class="d-flex align-items-center gap-2 mt-2 order-3">
                    <a href="#" class="btn btn-info fw-bold text-dark" style="font-size: 0.8rem;">English</a>
                    <a href="{{ route('sitemap') }}" class="btn btn-info fw-bold text-dark"
                        style="font-size: 0.8rem;">Sitemap</a>
                </div>
            </div>
        </nav>

        <!-- Logo -->
        <img class="logo-img"
            src="{{ isset($schoolDtl) && $schoolDtl->logo ? asset($schoolDtl->logo) : asset('logo/logo.png') }}"
            alt="Logo" width="50" height="50">

        <!-- Bottom Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light py-0">
            <div class="container-fluid">

                <!-- Mobile Toggler -->
                <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse"
                    data-bs-target="#bottomNavbar">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Main Menu -->
                <div class="collapse navbar-collapse justify-content-center" id="bottomNavbar">
                    <ul class="navbar-nav flex-row flex-wrap justify-content-center w-100">

                        {{-- 
                           DATA COMES FROM APPSERVICEPROVIDER: $navigationMenu 
                           No need to hardcode the array here anymore.
                        --}}

                        @foreach ($navigationMenu as $menuItem)
                            @php
                                $hasSubmenu = !empty($menuItem['submenu']);
                            @endphp

                            <li
                                class="nav-item {{ $hasSubmenu ? 'dropdown dropdown-hover' : '' }} position-relative text-center rounded me-3 p-1">
                                <div class="d-flex align-items-center justify-content-center">
                                    {{-- Icon --}}
                                    <img src="{{ $menuItem['icon'] }}" alt="" width="40" height="40"
                                        class="me-1">

                                    {{-- Main Menu Link --}}
                                    <a class="nav-link text-dark p-0" style="font-size: 10px;"
                                        href="{{ $menuItem['link'] }}">
                                        {{ $menuItem['title'] }}
                                    </a>

                                    {{-- Dropdown Arrow --}}
                                    @if ($hasSubmenu)
                                        <span class="dropdown-toggle ms-2" data-bs-toggle="dropdown" role="button"
                                            aria-expanded="false" style="cursor: pointer;">
                                        </span>
                                    @endif
                                </div>

                                {{-- Submenu Dropdown --}}
                                @if ($hasSubmenu)
                                    <ul class="dropdown-menu mega-dropdown bg-info shadow"
                                        style="display: none; border-radius: 5px; padding: 0; margin: 0;">
                                        <div class="d-flex flex-wrap">
                                            @foreach ($menuItem['submenu'] as $subMenuItem)
                                                <li
                                                    style="width: 25%; float: left; border-right: 1px solid lightgrey; border-bottom: 1px solid lightgrey; font-size: 11px; margin: 0; padding: 8px;">
                                                    <div class="d-flex align-items-center">
                                                        <img src="{{ $subMenuItem['icon'] }}"
                                                            alt="{{ $subMenuItem['title'] }}" width="40"
                                                            height="40" style="flex-shrink: 0;">
                                                        <a href="{{ $subMenuItem['link'] }}"
                                                            class="ms-4 text-dark fw-bold text-decoration-none">
                                                            {{ $subMenuItem['title'] }}
                                                        </a>
                                                    </div>
                                                </li>
                                            @endforeach
                                        </div>
                                    </ul>
                                @endif
                            </li>
                        @endforeach

                    </ul>
                </div>

            </div>
        </nav>

    </header>
</div>
