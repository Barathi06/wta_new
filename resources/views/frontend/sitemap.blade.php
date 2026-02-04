@extends('layouts.app')

@section('content')
    <style>
        /* =================================
           Final Sitemap Styles
        ================================= */
        :root {
            --primary-color: #2ED0D4;
            --secondary-color: #FF8552;
            /* Accent Orange */
            --line-color: #D3D3D3;
            --text-color: #333;
            --pill-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            --icon-shadow: 0 2px 5px rgba(0, 0, 0, 0.15);
        }

        .sitemap-section {
            background-color: #f9f9f9;
            padding: 50px 0;
            overflow-x: hidden; /* Prevents horizontal scrollbars from AOS animations */
        }

        .sitemap-col {
            padding: 0 15px;
        }

        /* === 1. UNIFIED PARENT PILL STYLING === */
        /* This class is now used with Bootstrap's .btn and .btn-info for consistency */
        .sitemap-parent {
            display: flex;
            /* Ensures icon and text align */
            align-items: center;
            text-align: left;
            /* Override Bootstrap's default button text-align */
            padding: 10px 13px !important;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .sitemap-parent:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(46, 208, 212, 0.3);
        }

        .sitemap-parent .icon {
            flex-shrink: 0;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }

        .sitemap-parent .icon img {
            width: 40px;
            /* Adjusted for better padding inside the circle */
            height: auto;
        }

        /* === 2. PARENT PILL TEXT LAYOUT & COLOR === */
        /* This handles the English/Tamil text inside the main pills */
        .sitemap-parent .text-content {
            line-height: 1.3;
        }

        .sitemap-parent .text-content span {
            display: block;
            /* This makes them stack vertically */
            font-weight: bold;
        }

        .sitemap-parent .text-content .english {
            font-size: 0.8rem;
            color: white;
            /* Both lines are white for best contrast on the button */
            line-height: 2;
        }

        .sitemap-parent .text-content .tamil {
            font-size: 0.7rem;
            color: black;
            opacity: 0.9;
            /* Makes Tamil text slightly less prominent */
        }

        /* === 3. SUBMENU STYLING & COLORS === */
        .sitemap-children {
            list-style: none;
            padding-left: 20px;
            position: relative;
        }

        /* Vertical connector line */
        .sitemap-children::before {
            content: '';
            position: absolute;
            top: -10px;
            bottom: 20px;
            left: 20px;
            width: 2px;
            background: var(--line-color);
            z-index: 1;
        }

        .sitemap-children li {
            position: relative;
            padding-left: 50px;
            margin-bottom: 15px;
        }

        /* Horizontal connector line */
        .sitemap-children li::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 20px;
            width: 30px;
            height: 2px;
            background: var(--line-color);
            z-index: 1;
        }

        .sitemap-child {
            display: flex;
            align-items: center;
            text-decoration: none;
        }

        .sitemap-child .icon {
            position: relative;
            z-index: 2;
            flex-shrink: 0;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            box-shadow: var(--icon-shadow);
            border: 2px solid var(--line-color);
        }

        .sitemap-child .icon img {
            width: 40px;
            height: auto;
        }

        .sitemap-child .text-content {
            line-height: 1.3;
        }

        .sitemap-child .text-content span {
            display: block;
        }

        .sitemap-child .text-content .english {
            font-size: 0.9rem;
            color: var(--secondary-color);
            /* ACCENT ORANGE */
        }

        .sitemap-child .text-content .tamil {
            font-size: 0.85rem;
            font-weight: bold;
            color: #000000;
            /* BLACK */
        }

        .sitemap-standalone .sitemap-parent {
            margin-bottom: 20px;
        }
    </style>
    <!-- Banner Start -->
    <div data-aos="fade-down">
        <section class="inner-banner text-center" style="--bg-image: url({{ asset('static-banner/page-header.jpg') }});">
            <div class="container" data-aos="fade-in">
                <h1 class="banner-title">தள வரைபடம்</h1>
                <nav aria-label="breadcrumb" style="text-align: -webkit-center;">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="/">முகப்பு</a></li>
                        <li class="breadcrumb-item active" aria-current="page">தள வரைபடம்
                        </li>
                    </ol>
                </nav>
            </div>
        </section>
    </div>
    <!-- Banner End -->

    <section class="sitemap-section" data-aos="fade-up">
        <div class="container">
            <!-- Top Row of Pills -->
            <div class="row mb-5">
                <div class="col-lg-3 col-md-6 mb-3" data-aos="fade-up" data-aos-delay="100">
                    <a class="sitemap-parent btn btn-info rounded-pill" href="{{ url('/') }}">
                        <span class="icon"><img src="{{ asset('main_menus/1743148464.png') }}" alt=""></span>
                        <span class="text-content"><span class="english">Tamil Home</span><span class="tamil">தமிழ்
                                முகப்பு</span></span>
                    </a>
                </div>
                <div class="col-lg-3 col-md-6 mb-3" data-aos="fade-up" data-aos-delay="200">
                    <a class="sitemap-parent btn btn-info rounded-pill" href="{{ route('student.register') }}">
                        <span class="icon"><img src="{{ asset('main_menus/1743148464.png') }}" alt=""></span>
                        <span class="text-content"><span class="english">Registration</span><span class="tamil">புதிதாக
                                இணைய</span></span>
                    </a>
                </div>
                <div class="col-lg-3 col-md-6 mb-3" data-aos="fade-up" data-aos-delay="300">
                    <a class="sitemap-parent btn btn-info rounded-pill" href="{{ route('login') }}">
                        <span class="icon"><img src="{{ asset('main_menus/1743148464.png') }}" alt=""></span>
                        <span class="text-content"><span class="english">Login</span><span
                                class="tamil">உள்நுழைய</span></span>
                    </a>
                </div>
                <div class="col-lg-3 col-md-6 mb-3" data-aos="fade-up" data-aos-delay="400">
                    <a class="sitemap-parent btn btn-info rounded-pill" href="{{ route('student.register') }}">
                        <span class="icon"><img src="{{ asset('main_menus/1743148464.png') }}" alt=""></span>
                        <span class="text-content"><span class="english">Free Trial Class</span><span
                                class="tamil">கட்டணமில்லா அறிமுக வகுப்பு</span></span>
                    </a>
                </div>
            </div>

            <!-- Main Sitemap with Children -->
            <div class="row">
                <!-- Column 1: Learning Stages -->
                <div class="col-lg-3 col-md-6 sitemap-standalone mb-5" data-aos="zoom-in-up" data-aos-delay="200">
                    <a class="sitemap-parent btn btn-info rounded-pill" href="{{ route('stages') }}">
                        <span class="icon"><img src="{{ asset('main_menus/1743148464.png') }}" alt=""></span>
                        <span class="text-content"><span class="english">Learning Stages</span><span class="tamil">கற்றல்
                                நிலைகள்</span></span>
                    </a>
                    <ul class="sitemap-children" data-aos="fade-in" data-aos-delay="400">
                        <li data-aos="fade-right"><a class="sitemap-child" href="{{ route('stage-syllabuses', ['stage' => 1]) }}"><span
                                    class="icon"><img src="{{ asset('sub_menus/1743226786.png') }}"
                                        alt=""></span> <span class="text-content"><span class="english">Kindergarten
                                        Stage</span><span class="tamil">மழலைக் கல்வி</span></span></a></li>
                        <li data-aos="fade-right" data-aos-delay="50"><a class="sitemap-child" href="{{ route('stage-syllabuses', ['stage' => 2]) }}"><span
                                    class="icon"><img src="{{ asset('sub_menus/1743226786.png') }}"
                                        alt=""></span> <span class="text-content"><span class="english">First
                                        Stage</span><span class="tamil">முதலாம் நிலை</span></span></a></li>
                        <li data-aos="fade-right" data-aos-delay="100"><a class="sitemap-child" href="{{ route('stage-syllabuses', ['stage' => 3]) }}"><span
                                    class="icon"><img src="{{ asset('sub_menus/1743226786.png') }}"
                                        alt=""></span> <span class="text-content"><span class="english">Second
                                        Stage</span><span class="tamil">இரண்டாம் நிலை</span></span></a></li>
                        <li data-aos="fade-right" data-aos-delay="150"><a class="sitemap-child" href="{{ route('stage-syllabuses', ['stage' => 4]) }}"><span
                                    class="icon"><img src="{{ asset('sub_menus/1743226786.png') }}"
                                        alt=""></span> <span class="text-content"><span class="english">Third
                                        Stage</span><span class="tamil">மூன்றாம் நிலை</span></span></a></li>
                        <li data-aos="fade-right" data-aos-delay="200"><a class="sitemap-child" href="{{ route('stage-syllabuses', ['stage' => 5]) }}"><span
                                    class="icon"><img src="{{ asset('sub_menus/1743226786.png') }}"
                                        alt=""></span> <span class="text-content"><span class="english">Fourth
                                        Stage</span><span class="tamil">நான்காம் நிலை</span></span></a></li>
                        <li data-aos="fade-right" data-aos-delay="250"><a class="sitemap-child" href="{{ route('stage-syllabuses', ['stage' => 6]) }}"><span
                                    class="icon"><img src="{{ asset('sub_menus/1743226786.png') }}"
                                        alt=""></span> <span class="text-content"><span class="english">Fifth
                                        Stage</span><span class="tamil">ஐந்தாம் நிலை</span></span></a></li>
                        <li data-aos="fade-right" data-aos-delay="300"><a class="sitemap-child" href="{{ route('stage-syllabuses', ['stage' => 7]) }}"><span
                                    class="icon"><img src="{{ asset('sub_menus/1743226786.png') }}"
                                        alt=""></span> <span class="text-content"><span class="english">Sixth
                                        Stage</span><span class="tamil">ஆறாம் நிலை</span></span></a></li>
                        <li data-aos="fade-right" data-aos-delay="350"><a class="sitemap-child" href="{{ route('stage-syllabuses', ['stage' => 8]) }}"><span
                                    class="icon"><img src="{{ asset('sub_menus/1743226786.png') }}"
                                        alt=""></span> <span class="text-content"><span class="english">Seventh
                                        Stage</span><span class="tamil">ஏழாம் நிலை</span></span></a></li>
                        <li data-aos="fade-right" data-aos-delay="400"><a class="sitemap-child" href="{{ route('stage-syllabuses', ['stage' => 9]) }}"><span
                                    class="icon"><img src="{{ asset('sub_menus/1743226786.png') }}"
                                        alt=""></span> <span class="text-content"><span class="english">Special
                                        Tamil</span><span class="tamil">சிறப்புத் தமிழ்</span></span></a></li>
                        <li data-aos="fade-right" data-aos-delay="450"><a class="sitemap-child" href="{{ route('stage-syllabuses', ['stage' => 10]) }}"><span
                                    class="icon"><img src="{{ asset('sub_menus/1743226786.png') }}"
                                        alt=""></span> <span class="text-content"><span class="english">Singapore
                                        Tamil</span><span class="tamil">சிங்கப்பூர் தமிழ்</span></span></a></li>
                        <li data-aos="fade-right" data-aos-delay="500"><a class="sitemap-child" href="{{ route('stage-syllabuses', ['stage' => 11]) }}"><span
                                    class="icon"><img src="{{ asset('sub_menus/1743226786.png') }}"
                                        alt=""></span> <span class="text-content"><span class="english">Malaysia
                                        Tamil</span><span class="tamil">மலேசியா தமிழ்</span></span></a></li>
                        <li data-aos="fade-right" data-aos-delay="550"><a class="sitemap-child" href="{{ route('stage-syllabuses', ['stage' => 12]) }}"><span
                                    class="icon"><img src="{{ asset('sub_menus/1743226786.png') }}"
                                        alt=""></span> <span class="text-content"><span class="english">Tamil
                                        Nadu - Uniform Education</span><span class="tamil">தமிழ்நாடு - சமச்சீர்
                                        கல்வி</span></span></a></li>
                        <li data-aos="fade-right" data-aos-delay="600"><a class="sitemap-child" href="{{ route('stage-syllabuses', ['stage' => 13]) }}"><span
                                    class="icon"><img src="{{ asset('sub_menus/1743226786.png') }}"
                                        alt=""></span> <span class="text-content"><span class="english">Common
                                        Subjects</span><span class="tamil">பொதுப்பாடங்கள்</span></span></a></li>
                        <li data-aos="fade-right" data-aos-delay="650"><a class="sitemap-child" href="{{ route('stage-syllabuses', ['stage' => 14]) }}"><span
                                    class="icon"><img src="{{ asset('sub_menus/1743226786.png') }}"
                                        alt=""></span> <span class="text-content"><span class="english"> Seal of
                                        Bilingual Education</span><span class="tamil">இருமொழிக் கல்வி
                                        முத்திரை</span></span></a></li>
                    </ul>
                </div>

                <!-- Column 2: Online Class -->
                <div class="col-lg-3 col-md-6 sitemap-standalone mb-5" data-aos="zoom-in-up" data-aos-delay="300">
                    <a class="sitemap-parent btn btn-info rounded-pill" href="{{ route('liveclass') }}">
                        <span class="icon"><img src="{{ asset('main_menus/1743148464.png') }}" alt=""></span>
                        <span class="text-content"><span class="english">Online Class</span><span class="tamil">இணைய
                                வகுப்பு</span></span>
                    </a>
                    <ul class="sitemap-children" data-aos="fade-in" data-aos-delay="500">
                        <li data-aos="fade-right"><a class="sitemap-child" href="{{ route('about-class') }}"><span class="icon"><img
                                        src="{{ asset('sub_menus/1743226786.png') }}" alt=""></span> <span
                                    class="text-content"><span class="english">About Class</span><span
                                        class="tamil">வகுப்பைப் பற்றி</span></span></a></li>
                        <li data-aos="fade-right" data-aos-delay="50"><a class="sitemap-child" href="#"><span class="icon"><img
                                        src="{{ asset('sub_menus/1743226786.png') }}" alt=""></span> <span
                                    class="text-content"><span class="english">Class Timings</span><span
                                        class="tamil">வகுப்பு நேரங்கள்</span></span></a></li>
                        <!-- Add the rest of the online class links here -->
                    </ul>
                </div>

                <!-- Column 3: Library, About, etc. -->
                <div class="col-lg-3 col-md-6 sitemap-standalone mb-5" data-aos="zoom-in-up" data-aos-delay="400">
                    <div data-aos="fade-up"><a class="sitemap-parent btn btn-info rounded-pill" href="{{ route('library') }}">
                        <span class="icon"><img src="{{ asset('main_menus/1743148464.png') }}" alt=""></span>
                        <span class="text-content"><span class="english">Tamil Library</span><span class="tamil">தமிழ்
                                நூலகம்</span></span>
                    </a></div>
                    <div data-aos="fade-up" data-aos-delay="50"><a class="sitemap-parent btn btn-info rounded-pill" href="#">
                        <span class="icon"><img src="{{ asset('main_menus/1743148464.png') }}" alt=""></span>
                        <span class="text-content"><span class="english">Tamil Titbits</span><span class="tamil">தமிழ்
                                துணுக்குகள்</span></span>
                    </a></div>
                    <div data-aos="fade-up" data-aos-delay="100"><a class="sitemap-parent btn btn-info rounded-pill" href="{{ route('about-us') }}">
                        <span class="icon"><img src="{{ asset('main_menus/1743148464.png') }}" alt=""></span>
                        <span class="text-content"><span class="english">About Us</span><span class="tamil">எங்களை
                                பற்றி</span></span>
                    </a></div>
                    <ul class="sitemap-children" data-aos="fade-in" data-aos-delay="300">
                        <li data-aos="fade-right"><a class="sitemap-child" href="{{ route('teachers') }}"><span class="icon"><img
                                        src="{{ asset('sub_menus/1743226786.png') }}" alt=""></span> <span
                                    class="text-content"><span class="english">About Teachers</span><span
                                        class="tamil">ஆசிரியர்களைப் பற்றி</span></span></a></li>
                        <li data-aos="fade-right" data-aos-delay="50"><a class="sitemap-child" href="{{ route('our-testimonials') }}"><span class="icon"><img
                                        src="{{ asset('sub_menus/1743226786.png') }}" alt=""></span> <span
                                    class="text-content"><span class="english">Testimonials</span><span
                                        class="tamil">நற்சான்றுகள்</span></span></a></li>
                        <!-- Add other "About Us" links -->
                    </ul>
                </div>

                <!-- Column 4: Student & Parent Home -->
                <div class="col-lg-3 col-md-6 sitemap-standalone mb-5" data-aos="zoom-in-up" data-aos-delay="500">
                    <div data-aos="fade-up"><a class="sitemap-parent btn btn-info rounded-pill" href="#">
                        <span class="icon"><img src="{{ asset('main_menus/1743148464.png') }}" alt=""></span>
                        <span class="text-content"><span class="english">Student Home</span><span class="tamil">மாணவர்
                                முகப்பு</span></span>
                    </a></div>
                    <ul class="sitemap-children mb-5" data-aos="fade-in" data-aos-delay="200">
                        <li data-aos="fade-right"><a class="sitemap-child" href="#"><span class="icon"><img
                                        src="{{ asset('sub_menus/1743226786.png') }}" alt=""></span> <span
                                    class="text-content"><span class="english">My Class Room</span><span
                                        class="tamil">எனது வகுப்பறை</span></span></a></li>
                        <!-- Add other student links -->
                    </ul>
                    <div data-aos="fade-up" data-aos-delay="300"><a class="sitemap-parent btn btn-info rounded-pill" href="#">
                        <span class="icon"><img src="{{ asset('main_menus/1743148464.png') }}" alt=""></span>
                        <span class="text-content"><span class="english">Parents Home</span><span class="tamil">பெற்றோர்
                                முகப்பு</span></span>
                    </a></div>
                    <ul class="sitemap-children" data-aos="fade-in" data-aos-delay="500">
                        <li data-aos="fade-right"><a class="sitemap-child" href="#"><span class="icon"><img
                                        src="{{ asset('sub_menus/1743226786.png') }}" alt=""></span> <span
                                    class="text-content"><span class="english">My Class Room</span><span
                                        class="tamil">எனது வகுப்பறை</span></span></a></li>
                        <!-- Add other parent links -->
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endsection