@extends('layouts.app')

@section('styles')

@endsection

@section('content')
<style>
    /* =================================
       Accurate Styles to Match the Image
    ================================= */
    :root {
        --primary-color: #2ED0D4;
        --secondary-color: #FF8552;
        --card-bg: #ffffff;
        --section-bg: #f7f7f7; /* Light background for the content area */
        --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    /* The main banner with the cartoon background */
    .learn-tamil-banner {
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        padding: 40px 0 200px 0; /* Creates space at the bottom for cards to overlap */
        position: relative; /* Needed for z-indexing */
        z-index: 1;
    }
    
    .learn-tamil-banner .banner-title {
        color: var(--primary-color);
        font-weight: bold;
    }

    /* The container for the cards, pulled up over the banner */
    .syllabus-section {
        position: relative;
        z-index: 2; /* Ensures cards are on top of the banner */
        margin-top: -150px; /* Pulls the entire section up */
    }

    /* Wrapper for each individual card and its top icon */
    .syllabus-item-wrapper {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-decoration: none;
    }

    /* === 1. The Top Circular Icon === */
    .card-icon-header {
        position: relative;
        width: 140px;
        height: 140px;
        z-index: 3;
    }
    
    .card-icon-header .icon-image {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        border: 4px solid var(--primary-color);
        background-color: #e7fcff; /* The yellow background */
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .card-icon-header .icon-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    /* === 2. The White Content Card === */
    .syllabus-card {
        background: var(--card-bg);
        width: 100%;
        border-radius: 25px;
        box-shadow: var(--card-shadow);
        padding: 85px 20px 20px 20px; /* Top padding makes space for the icon */
        margin-top: -70px; /* Pulls card up to overlap with the icon base */
        text-align: center;
        transition: all 0.3s ease;
    }

    .syllabus-item-wrapper:hover .syllabus-card {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
    }
    
    .syllabus-title {
        color: var(--primary-color);
        margin-bottom: 15px;
    }
    
    .syllabus-title span {
        display: block;
        font-weight: bold;
        line-height: 1.4;
    }
    
    .syllabus-title .tamil-title {
        font-size: 1.4rem;
    }

    .syllabus-title .english-title {
        font-size: 1rem;
        color: #6c757d; /* A soft gray for the English text */
        font-weight: normal;
    }

    .card-arrow {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 45px;
        height: 45px;
        background-color: #e9ecef; /* Light gray background */
        color: var(--primary-color);
        border-radius: 50%;
        font-size: 1.3rem;
        transition: all 0.3s ease;
    }
    
    .syllabus-item-wrapper:hover .card-arrow {
        background-color: var(--primary-color);
        color: white;
    }

</style>
    <div data-aos="fade-down">
        <section class="inner-banner text-center" style="--bg-image: url({{ asset('static-banner/page-header.jpg') }});">
            <div class="container" data-aos="fade-in">
                <h1 class="banner-title">தமிழ் கற்க</h1>
                <nav aria-label="breadcrumb" style="text-align: -webkit-center;">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="/">முகப்பு</a></li>
                        <li class="breadcrumb-item active" aria-current="page">தமிழ் கற்க
                        </li>
                    </ol>
                </nav>
            </div>
        </section>
    </div>

    <!-- Overlapping Syllabus Cards Section -->
    <section class="syllabus-section mt-2">
        <div class="container">
            <div class="row g-5 justify-content-center">

                <!-- Card 1 -->
                <div class="col-md-6 col-lg-3" data-aos="fade-up">
                    <a href="#" class="syllabus-item-wrapper">
                        <div class="card-icon-header">
                            <div class="icon-image">
                                <img src="{{ asset('samacheer_syllabuses/1743763540.png') }}" alt="பழங்கள்">
                            </div>
                        </div>
                        <div class="syllabus-card">
                            <div class="syllabus-title my-3">
                                <span class="tamil-title">பழங்கள் - I</span>
                                <span class="english-title">Fruits - I</span>
                            </div>
                            <div class="card-arrow"><i class="fas fa-arrow-right"></i></div>
                        </div>
                    </a>
                </div>

                <!-- Card 2 -->
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="150">
                    <a href="#" class="syllabus-item-wrapper">
                        <div class="card-icon-header">
                            <div class="icon-image">
                                <img src="{{ asset('samacheer_syllabuses/1743763540.png') }}" alt="காய்கறிகள்">
                            </div>
                        </div>
                        <div class="syllabus-card">
                            <div class="syllabus-title my-3">
                                <span class="tamil-title">காய்கறிகள் - I</span>
                                <span class="english-title">Vegetables - I</span>
                            </div>
                            <div class="card-arrow"><i class="fas fa-arrow-right"></i></div>
                        </div>
                    </a>
                </div>

                <!-- Card 3 -->
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                    <a href="#" class="syllabus-item-wrapper">
                         <div class="card-icon-header">
                            <div class="icon-image">
                                <img src="{{ asset('samacheer_syllabuses/1743763540.png') }}" alt="எண்கள்">
                            </div>
                        </div>
                        <div class="syllabus-card">
                            <div class="syllabus-title my-3">
                                <span class="tamil-title">எண்கள் - I</span>
                                <span class="english-title">Numbers - I</span>
                            </div>
                            <div class="card-arrow"><i class="fas fa-arrow-right"></i></div>
                        </div>
                    </a>
                </div>

                <!-- Card 4 -->
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="450">
                    <a href="#" class="syllabus-item-wrapper">
                         <div class="card-icon-header">
                            <div class="icon-image">
                                <img src="{{ asset('samacheer_syllabuses/1743763540.png') }}" alt="நிறங்கள்">
                            </div>
                        </div>
                        <div class="syllabus-card">
                            <div class="syllabus-title my-3">
                                <span class="tamil-title">நிறங்கள்</span>
                                <span class="english-title">Colors</span>
                            </div>
                            <div class="card-arrow"><i class="fas fa-arrow-right"></i></div>
                        </div>
                    </a>
                </div>

                <!-- Add more cards as needed -->
            </div>
        </div>
    </section>
@endsection