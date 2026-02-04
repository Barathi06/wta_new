@extends('layouts.app')

@section('content')

    <div data-aos="fade-down">
        <section class="inner-banner text-center" style="--bg-image: url({{ asset('static-banner/page-header.jpg') }});">
            <div class="container" data-aos="fade-in">
                <h1 class="banner-title">சர்வதேச பெண்கள் தினம் - 2025</h1>
                <nav aria-label="breadcrumb" style="text-align: -webkit-center;">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="/">முகப்பு</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('events') }}">கல்விக்கழக நிகழ்வுகள்</a></li>
                        <li class="breadcrumb-item active" aria-current="page">சர்வதேச பெண்கள் தினம் - 2025</li>
                    </ol>
                </nav>
            </div>
        </section>
    </div>

    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="event-wrapper">
                    <div class="unique-heading" data-aos="fade-right">
                        உலகத் தமிழ்க் கல்விக்கழகம் நடத்தும் மகளிர் தின விழா
                    </div>

                    <div class="event-meta">
                        <div class="meta-card" data-aos="fade-right">
                            <div class="meta-icon">
                                <i class="fas fa-calendar"></i>
                            </div>
                            <div class="meta-text">
                                08 மார்ச் 2025
                                <strong>நாள்</strong>
                            </div>
                        </div>

                        <div class="meta-card" data-aos="fade-right">
                            <div class="meta-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="meta-text">
                                காலை 9.00 மணி
                                <strong>நேரம்</strong>
                            </div>
                        </div>

                        <div class="meta-card" data-aos="fade-left">
                            <div class="meta-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="meta-text">
                                WTA, சிதூராஜபுரம், சிவகாசி
                                <strong>இடம்</strong>
                            </div>
                        </div>

                        <div class="meta-card" data-aos="fade-left">
                            <div class="meta-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="meta-text">
                                ஆசிரியர்கள், மாணவர்கள், நண்பர்கள்
                                <strong>பங்கேற்பாளர்கள்</strong>
                            </div>
                        </div>
                    </div>

                    <div class="event-content" data-aos="fade-up">
                        மகளிர் தினமானது மார்ச் - 8 அன்று, பண்டிகையாகவும், மகிழ்ச்சியாகவும் பல்வேறு நிகழ்வுகளுடன் சிறப்பாக
                        நடைபெற்றது. <br><br>

                        நிகழ்ச்சி காலை 9 மணிக்கு தொடங்கி மத்தியான் 12.30 மணி வரை சிறப்பாக நடைபெற்றது. <br><br>

                        தொடக்க உரையுடன் நிகழ்வுகள் தொடங்க, மகளிரின் சாதனைகள் பேசப்பட்டன. பின்னர் கலைநிகழ்ச்சிகள், கவிதை
                        வாசிப்பு, உரையாடல் ஆகியவை இடம்பெற்றன. <br><br>

                        இடையிலான சிறு இடைவெளியில் இனிப்புகள் வழங்கப்பட்டன. <br><br>

                        நிகழ்ச்சி இறுதியில் பரிசளிப்பு மற்றும் சிறப்பு பரிசுகள் வழங்கி இனிதே நிறைவுற்றது.
                    </div>

                    <h5 class="section-title">Gallery</h5>
                    <div class="row gallery row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
                        <div class="col">
                            <div class="card border-info border-4 shadow-sm rounded-4 overflow-hidden h-100"
                                data-aos="fade-up" data-aos-delay="0">
                                <img src="{{ asset('events/175247266468749c58cc22f.png') }}" class="img-fluid"
                                    alt="Event Image">
                            </div>
                        </div>

                        <div class="col">
                            <div class="card border-info border-4 shadow-sm rounded-4 overflow-hidden h-100"
                                data-aos="fade-up" data-aos-delay="250">
                                <img src="{{ asset('events/175247266468749c58cc22f.png') }}" class="img-fluid"
                                    alt="Event Image">
                            </div>
                        </div>

                        <div class="col">
                            <div class="card border-info border-4 shadow-sm rounded-4 overflow-hidden h-100"
                                data-aos="fade-up" data-aos-delay="500">
                                <img src="{{ asset('events/175247266468749c58cc22f.png') }}" class="img-fluid"
                                    alt="Event Image">
                            </div>
                        </div>

                         <div class="col">
                            <div class="card border-info border-4 shadow-sm rounded-4 overflow-hidden h-100"
                                data-aos="fade-up" data-aos-delay="750">
                                <img src="{{ asset('events/175247266468749c58cc22f.png') }}" class="img-fluid"
                                    alt="Event Image">
                            </div>
                        </div>

                        <!-- Add more with increasing delay -->
                    </div>


                </div>
            </div>
        </div>
    </div>
@endsection
