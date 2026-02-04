@extends('layouts.app')

@section('content')
    <div data-aos="fade-down">
        <section class="inner-banner text-center" style="--bg-image: url({{ asset('static-banner/page-header.jpg') }});">
            <div class="container" data-aos="fade-in">
                <h1 class="banner-title">பாராட்டுப் புள்ளிகள்</h1>
                <nav aria-label="breadcrumb" style="text-align: -webkit-center;">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="/">முகப்பு</a></li>
                        <li class="breadcrumb-item active" aria-current="page">பாராட்டுப் புள்ளிகள்
                        </li>
                    </ol>
                </nav>
            </div>
        </section>
    </div>

    <div class="container">

        <!-- Intro Section -->
        <section class="intro-section text-center">
            <div class="intro-text" data-aos="fade-down">
                <h2>உலகத்தமிழ் கல்விக்கழகம்</h2>
                <p>
                    இணையவழி வகுப்புகள் வெளிநாடுகளில் வாழும் தமிழ் குழந்தைகள் மற்றும் தமிழ் ஆர்வமுள்ள குழந்தைகளுக்கு தமிழை
                    கற்றுக்கொடுக்கும் நோக்குடன் நூலகம்
                    (<a href="https://www.noolagam.com" target="_blank">www.noolagam.com</a>) இணையதளத்துடன் இணைந்து
                    நடத்தப்படுகிறது.
                    ஒவ்வொரு வகுப்புக்கும் ஒரு ஆசிரியர் என்ற முறையில் மேற்கொள்ளப்படுகிறது.
                </p>
            </div>
        </section>

        <!-- Points & Image -->
        <section class="row points-card mt-5 align-items-justify" style="line-height: 3;" data-aos="fade-up">
            <div class="col-lg-7 mb-3 mb-lg-0">
                <h4><i class="fas fa-star text-warning me-2 "></i> <span class="unique-heading">பாராட்டுப் புள்ளிகள்</span>
                </h4>
                <ul>
                    <li><i class="fas fa-check me-2"></i> மாணவர்கள் வகுப்பில் பங்கேற்பதற்கும் ஆர்வத்திற்கும் வழங்கப்படும்
                        ஊக்கப்புள்ளிகள்.</li>
                    <li><i class="fas fa-check me-2"></i> ஒவ்வொரு மாணவருக்கும் வகுப்பில் பங்கேற்புக்கு 10 புள்ளிகள்,
                        வீட்டுப் பாடங்கள் 10 புள்ளிகள், வகுப்பில்
                        மனதூக்கமான பங்களிப்பு 5 புள்ளிகள்.</li>
                    <li><i class="fas fa-check me-2"></i> மொத்தமாக ஒரு வகுப்பிற்கு அதிகபட்சம் 25 புள்ளிகள் வழங்கப்படும்.
                    </li>
                    <li><i class="fas fa-check me-2"></i> இந்தப் புள்ளிகளைப் பயன்படுத்தி மாணவர்கள் பொம்மைகளை பெறலாம்.</li>
                </ul>
            </div>
            <div class="col-lg-5 text-center">
                <img src="{{ asset('images/congrats.png') }}" class="points-image" alt="Reward Image">
            </div>
        </section>

        <!-- Toy Section -->
        <section class="toy-section" data-aos="fade-up">
            <div class="text-center" data-aos="fade-right">
                <h4 class="toy-level-title">நூறு புள்ளிகள்</h4>
            </div>
            <div class="toy-grid">
                <img src="{{ asset('images/toys/1-removebg.png') }}" alt="Jump Rope">
                <img src="{{ asset('images/toys/2-removebg.png') }}" alt="Ring Toy">
                <img src="{{ asset('images/toys/3-removebg.png') }}" alt="Spinning Top1">
                <img src="{{ asset('images/toys/4-removebg.png') }}" alt="Spinning Top 2">
            </div>

            <div class="text-center" data-aos="fade-right">
                <h4 class="toy-level-title">இருநூறு புள்ளிகள்</h4>
            </div>
            <div class="toy-grid">
                <img src="{{ asset('images/toys/5-removebg.png') }}" alt="Green Top">
                <img src="{{ asset('images/toys/6-removebg.png') }}" alt="Pallanguzhi1">
                <img src="{{ asset('images/toys/7-removebg.png') }}" alt="Traditional Toy1">
                <img src="{{ asset('images/toys/8-removebg.png') }}" alt="Pallanguzhi2">
            </div>

            <div class="text-center" data-aos="fade-right">
                <h4 class="toy-level-title">ஐந்நூறு புள்ளிகள்</h4>
            </div>

            <div class="toy-grid">
                <img src="{{ asset('images/toys/9-removebg.png') }}" alt="Wood Top1">
                <img src="{{ asset('images/toys/10-removebg.png') }}" alt="Wood Top2">
                <img src="{{ asset('images/toys/11-removebg.png') }}" alt="Wooden Game Board">
                <img src="{{ asset('images/toys/12-removebg.png') }}" alt="Wooden Game Board">
            </div>

            <div class="col-md-8 mx-auto points-conclusion m-4" data-aos="fade-right">
                <p class="fw-semibold text-dark mb-1">
                    ஒவ்வொரு நிலையை வெற்றிகரமாக முடித்த பின்பும் மாணவருக்கு கூடுதலாக 50 புள்ளிகள் வழங்கப்படும்.
                </p>
                <p class="text-muted">
                    மாணவர்கள் வகுப்பில் சிறப்பாக பங்கேற்று அதிக அளவில் பாராட்டுப் புள்ளிகளைப் பெற்றுப் பரிசுகளை அள்ள
                    வாழ்த்துக்கள்...
                </p>
            </div>


        </section>

    </div>

    <script>
        AOS.init({
            once: true
        });
    </script>
@endsection
