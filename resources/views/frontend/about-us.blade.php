@extends('layouts.app')

@section('content')

<style>
    /* =================================
       Professional "About Us" Page Styles
    ================================= */
    
    /* --- General Styling --- */
    .section-padding {
        padding: 100px 0;
    }

    .link-highlight {
        color: var(--primary-color);
        font-weight: bold;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    .link-highlight:hover {
        color: var(--secondary-color);
        text-decoration: underline;
    }

   

    /* --- Section Headings --- */
    .section-heading {
        margin-bottom: 40px;
        display: flex;
        align-items: center;
        gap: 20px;
    }
    .heading-icon {
        flex-shrink: 0;
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        border-radius: 50%;
        font-size: 1.8rem;
        box-shadow: 0 4px 15px rgba(26, 188, 156, 0.3);
    }
    .heading-text {
        color: var(--dark-blue);
        font-weight: 700;
        line-height: 1.3;
        font-size: clamp(1.8rem, 4vw, 2.5rem);
    }
    .heading-subtitle {
        font-size: 1.1rem;
        font-weight: 400;
        color: var(--text-muted);
        display: block;
        margin-top: 5px;
    }

    /* --- Feature List --- */
    .feature-list {
        list-style: none;
        padding-left: 0;
    }
    .feature-list li {
        position: relative;
        padding-left: 35px;
        margin-bottom: 20px;
        font-size: 1.1rem;
        color: #34495e; /* Slightly softer than pure dark blue */
        line-height: 1.7;
    }
    
    /* --- "Why Choose Us?" Section --- */
    .feature-card {
        background: white;
        padding: 40px 30px;
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.07);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
    }
    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
    }
    .card-icon {
        font-size: 3rem;
        color: var(--primary-color);
        margin-bottom: 20px;
    }
    .card-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--dark-blue);
        margin-bottom: 15px;
    }
    .card-text {
        color: var(--text-muted);
        line-height: 1.6;
    }

</style>

    <!-- Banner Section -->
    <div data-aos="fade-down">
        <section class="inner-banner text-center" style="--bg-image: url({{ asset('static-banner/page-header.jpg') }});">
            <div class="container" data-aos="fade-in">
                <h1 class="banner-title">எங்களை பற்றி</h1>
                <nav aria-label="breadcrumb" style="text-align: -webkit-center;">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="/">முகப்பு</a></li>
                        <li class="breadcrumb-item active" aria-current="page">எங்களை பற்றி</li>
                    </ol>
                </nav>
            </div>
        </section>
    </div>

    <!-- Section 1: Introduction -->
    <section class="section-padding">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <img src="{{ asset('images/abtimg-new.png') }}" alt="தமிழ் கற்பித்தல்" class="img-fluid content-image">
                </div>
                <div class="col-lg-6" data-aos-delay="100" data-aos="fade-left">
                    <div class="section-heading">
                        <div class="heading-icon"><i class="fas fa-globe-asia"></i></div>
                        <div>
                            <h2 class="heading-text">இணையம் வழியா..!</h2>
                            <span class="heading-subtitle">இனிய தமிழ் கற்போம்! இல்லத்தில் இருந்தே..!</span>
                        </div>
                    </div>
                    <p class="lead" style="color: #34495e; margin-bottom: 25px;">
                        உலகம் முழுவதிலும் உள்ள தமிழ் ஆர்வலர்களுக்குத் தமிழ் மொழியைத் திறம்படக் கொண்டு செல்வதே <a href="#" class="link-highlight">உலகத்தமிழ்க் கல்விக்கழகத்தின்</a> முக்கிய நோக்கம்.
                    </p>
                    <ul class="feature-list">
                        <li><i class="fas fa-check-double me-2"></i>ஒரு மாணவருக்கு ஒரு ஆசிரியர் என்ற முறையில், டீம்ஸ் (Teams) மென்பொருள் உதவியுடன் தமிழ் கற்பித்து வருகிறோம்.</li>
                        <li><i class="fas fa-check-double me-2"></i>தற்போது இணையத் தலைமுறையினருக்கான, குறிப்பாக குழந்தைகளுக்கான தமிழ் வகுப்புகள் சிறப்பாக நடைபெற்று வருகின்றன.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 2: Our System -->
    <section class="section-padding" style="background-color: var(--light-gray-bg);">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 order-lg-2" data-aos="fade-left">
                    <img src="{{ asset('images/stagess.png') }}" alt="கல்வி முறை நிலைகள்" class="img-fluid content-image">
                </div>
                <div class="col-lg-6 order-lg-1" data-aos-delay="100" data-aos="fade-right">
                    <div class="section-heading">
                        <div class="heading-icon"><i class="fas fa-book-open"></i></div>
                        <div>
                            <h2 class="heading-text">எங்கள் கல்வி முறை</h2>
                            <span class="heading-subtitle">ஒரு கட்டமைக்கப்பட்ட கற்றல் பாதை</span>
                        </div>
                    </div>
                    <ul class="feature-list">
                        <li><i class="fas fa-check-double me-2"></i>பாடத்திட்டங்கள் மழலை நிலை முதல் ஏழாம் நிலை வரை எட்டு நிலைகளாகப் பிரிக்கப்பட்டுள்ளன.</li>
                        <li><i class="fas fa-check-double me-2"></i>காணொளிப் பாடங்கள், பயிற்சித் தாள்கள், மற்றும் இணையவழித் தேர்வுகள் என அனைத்தும் கற்பித்தலுக்குத் துணைபுரிகின்றன.</li>
                        <li><i class="fas fa-check-double me-2"></i>மாணவர்களின் தமிழ் திறனை மேம்படுத்த, துறைசார் பேராசிரியர்களைக் கொண்டு சிறப்பு வகுப்புகளும் நடத்தப்படுகின்றன.</li>
                        <li><i class="fas fa-check-double me-2"></i>மாதாந்திரத் தேர்வுகள் மற்றும் ஆண்டுத் தேர்வுகள் நடத்தி, <a href="#" class="link-highlight">சான்றிதழ்கள்</a> வழங்கப்படும்.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 3: Why Choose Us? (New Section) -->
    <section class="section-padding">
        <div class="container">
            <!-- Section Title -->
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-8" data-aos="fade-up">
                    <h2 class="heading-text">ஏன் எங்களைத் தேர்ந்தெடுக்க வேண்டும்?</h2>
                    <p class="lead" style="color: var(--text-muted);">
                        தரமான மற்றும் நம்பகமான தமிழ் வழிக்கல்வியை உங்கள் பிள்ளைகளுக்கு வழங்க நாங்கள் கடமைப்பட்டுள்ளோம்.
                    </p>
                </div>
            </div>
            <!-- Feature Cards -->
            <div class="row g-4">
                <div class="col-lg-4 d-flex align-items-stretch" data-aos-delay="100" data-aos="fade-up">
                    <div class="feature-card">
                        <div class="card-icon"><i class="fas fa-user-tie"></i></div>
                        <h3 class="card-title">அனுபவமிக்க ஆசிரியர்கள்</h3>
                        <p class="card-text">
                            குழந்தைகளுக்கு கற்பிப்பதில் பல வருட அனுபவம் வாய்ந்த, சான்றளிக்கப்பட்ட ஆசிரியர்களைக் கொண்டு வகுப்புகள் நடத்தப்படுகின்றன.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 d-flex align-items-stretch" data-aos-delay="200" data-aos="fade-up">
                    <div class="feature-card">
                        <div class="card-icon"><i class="fas fa-clock"></i></div>
                        <h3 class="card-title">நெகிழ்வான நேரங்கள்</h3>
                        <p class="card-text">
                            உங்கள் இருப்பிட நேரத்திற்கு ஏற்ப வகுப்புகளைத் திட்டமிடும் வசதி. உங்கள் பிள்ளைகளின் மற்ற கல்விச் செயல்பாடுகளுக்கு இடையூறு இருக்காது.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 d-flex align-items-stretch" data-aos-delay="300" data-aos="fade-up">
                    <div class="feature-card">
                        <div class="card-icon"><i class="fas fa-certificate"></i></div>
                        <h3 class="card-title">அங்கீகரிக்கப்பட்ட பாடத்திட்டம்</h3>
                        <p class="card-text">
                            எங்கள் பாடத்திட்டம் கட்டமைக்கப்பட்டது மற்றும் ஒவ்வொரு நிலையிலும் மாணவர்களின் திறனை சோதித்து சான்றிதழ்கள் வழங்கப்படுகின்றன.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection