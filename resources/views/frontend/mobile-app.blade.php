@extends('layouts.app')

@section('content')
    <!-- Banner -->
    <div data-aos="fade-down">
        <section class="inner-banner text-center" style="--bg-image: url({{ asset('static-banner/page-header.jpg') }});">
            <div class="container" data-aos="fade-in">
                <h1 class="banner-title">மொபைல் செயலி</h1>
                <nav aria-label="breadcrumb" style="text-align: -webkit-center;">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="/">முகப்பு</a></li>
                        <li class="breadcrumb-item active" aria-current="page">மொபைல் செயலி
                        </li>
                    </ol>
                </nav>
            </div>
        </section>
    </div>

    <section class="app-section">
        <div class="container">
            <div data-aos="fade-up" class="text-center mb-4">
                <h2 class="unique-heading">மொபைல் செயலி பயன்பாட்டு மென்பொருள்</h2>
                <p class="text-muted">
                    உலகத்தமிழ்க் கல்விக்கழகத்தின் அன்பர்களுக்கும் நண்பர்களுக்கும் ஒரு நற்செய்தி...! தற்போது உலகத்தமிழ்க்
                    கல்விக்கழகத்தின் பயன்பாட்டினை மொபைல் செயலி (App) வாயிலாகவும் பெறலாம். அதற்கான சோதனை ஓட்டம் தற்போது
                    நடைபெறுகிறது. தாங்கள் இதை பதிவிறக்கம் செய்து பயன்படுத்தி தங்களுடைய பின்னூட்டங்களைத் (Feedback)
                    தெரிவிக்குமாறு கேட்டுக் கொள்கிறோம்.
                </p>
            </div>

            <!-- Tabs -->
            <div class="tab-buttons mb-4 text-center">
                <button class="tab-btn w-50 active" id="tab1" onclick="showTab(1)">
                    <i class="fas fa-globe me-1"></i> உலகத்தமிழ் கல்விக்கழகம்
                </button>
                <button class="tab-btn w-50" id="tab2" onclick="showTab(2)">
                    <i class="fas fa-lock me-1"></i> உள்நுழைய உலகத்தமிழ்க் கல்விக்கழகம்
                </button>
            </div>

            <!-- App Info -->
            <div class="app-box" data-aos="zoom-in">
                <div class="row align-items-center justify-content-center">
                    <!-- Smartphone Mockup -->
                    <div class="col-md-4 offset-md-1">
                        <div class="android_screen position-relative"
                            style="width: 280px; height: 485px; margin: 0 auto;max-height: none;">
                            <!-- Phone frame -->
                            <img src="{{ asset('images/mobile-frame.jpg') }}" alt="Phone Frame"
                                style="width: 100%; height: 100%; object-fit: contain;">

                            <!-- Carousel (Tab 1 Content) -->
                            <div id="tab1-content" class="position-absolute tab-content-box"
                                style="top: 50px; left: 30px; width:216px; overflow: hidden;">
                                <div id="myCarousel" class="carousel slide" data-bs-ride="carousel"
                                    style="max-height: 380px;">
                                    <div class="carousel-inner">
                                        @foreach (range(1, 10) as $i)
                                            <div class="carousel-item {{ $i == 1 ? 'active' : '' }}">
                                                <img src="{{ asset('images/app_screenshot/a' . $i . '.jpg') }}"
                                                    alt="application_screenshot"
                                                    style="width: 100%; height: 100%; object-fit: cover;">
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <!-- Login Screenshot (Tab 2 Content) -->
                            <div id="tab2-content" class="position-absolute tab-content-box d-none"
                                style="top: 50px; left: 30px; width:216px; height: 385px; overflow: hidden;">
                                <img src="{{ asset('images/app_screenshot/login.jpg') }}" alt="login_screenshot"
                                    style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        </div>
                    </div>

                    <!-- Download Links -->
                    <div class="col-md-7" style="text-align: center;">
                        <h5 class="fw-semibold mb-3">Application Download Links</h5>
                        <div class="download-links">
                            <a href="#"><i class="fab fa-android me-1"></i> Android</a>
                            <a href="#"><i class="fab fa-apple me-1"></i> iTunes</a>
                            <a href="#"><i class="fab fa-windows me-1"></i> Windows</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- JavaScript Tab Switch -->
            <script>
                function showTab(tabNum) {
                    // Toggle active button
                    document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
                    document.getElementById('tab' + tabNum).classList.add('active');

                    // Toggle tab content
                    document.getElementById('tab1-content').classList.add('d-none');
                    document.getElementById('tab2-content').classList.add('d-none');

                    document.getElementById('tab' + tabNum + '-content').classList.remove('d-none');
                }
            </script>



        </div>
    </section>

    <script>
        AOS.init();

        // Start carousel autoplay
        const carousel = new bootstrap.Carousel('#appCarousel', {
            interval: 3000,
            ride: 'carousel',
            pause: false
        });

        // Tab toggle effect
        document.getElementById("tab1").addEventListener("click", function() {
            this.classList.add("active");
            document.getElementById("tab2").classList.remove("active");
        });

        document.getElementById("tab2").addEventListener("click", function() {
            this.classList.add("active");
            document.getElementById("tab1").classList.remove("active");
        });
    </script>
    <script>
        const phoneCarousel = new bootstrap.Carousel('#myCarousel', {
            interval: 3000,
            ride: 'carousel',
            pause: false // don't pause on hover
        });
    </script>
@endsection
