@extends('layouts.app')

@section('content')
    <!-- Banner -->
    <div data-aos="fade-down">
        <section class="inner-banner text-center" style="--bg-image: url({{ asset('static-banner/page-header.jpg') }});">
            <div class="container" data-aos="fade-in">
                <h1 class="banner-title">வகுப்பை பற்றி</h1>
                <nav aria-label="breadcrumb" style="text-align: -webkit-center;">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="/">முகப்பு</a></li>
                        <li class="breadcrumb-item active" aria-current="page">வகுப்பை பற்றி</li>
                    </ol>
                </nav>
            </div>
        </section>
    </div>

    <style>
        .section-title {
            color: #2ED0D4;
            font-weight: 700;
            margin-bottom: 30px;
        }

        .icon-box i {
            color: #2ED0D4;
            margin-right: 10px;
        }

        .highlight {
            color: #FF8552;
            font-weight: 600;
        }

        .info-box {
            background: #f9f9f9;
            border-left: 4px solid #2ED0D4;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .btn-custom {
            border: 2px solid #2ED0D4;
            color: #2ED0D4;
            font-weight: bold;
            border-radius: 25px;
            padding: 6px 20px;
            transition: all 0.3s ease-in-out;
        }

        .btn-custom:hover {
            background-color: #2ED0D4;
            color: white;
        }

        .img-fluid {
            max-height: 300px;
            object-fit: contain;
        }

        hr {
            border-top: 2px dashed #FF8552;
            opacity: 0.3;
        }
    </style>
    </head>

    <body>

        <div class="container">
            <h2 class="text-center unique-heading" data-aos="fade-right">
                <i class="fas fa-chalkboard-teacher"></i> தமிழ் வகுப்புகளுக்கான வழிமுறைகள்
            </h2>

            <div class="row align-items-center">
                <div class="col-md-7" data-aos="fade-right">
                    <p style="line-height: 2;">இணையவழி தமிழ் வகுப்பு <strong>Microsoft Teams</strong> ( <i
                            class="fas fa-users mx-1"></i> ) என்ற மென்பொருள் வழியாக நடத்தப்படுகின்றது. இது இலவச
                        மென்பொருளாகும். ஆசிரியர்கள் தமிழ் வகுப்பிற்குரிய நேரத்தில் மாணவனை <strong>Microsoft Teams</strong> (
                        <i class="fas fa-users mx-1"></i> ) வழியாக அழைப்பார்கள். மாணவன் அழைப்பினை ஏற்காத போது தொலைபேசி,
                        கைபேசி அல்லது கட்செவியின் ( <i class="fab fa-whatsapp"></i> ) மூலம் பெற்றோருக்குத்
                        தெரியப்படுத்துவார்கள். <strong>Microsoft Teams</strong> ( <i class="fas fa-users mx-1"></i> )
                        மென்பொருள் செயல்படாத நாடுகளில் மாற்று வழிகள் மேற்கொள்ளப்படும்.
                    </p>
                    <div class="info-box">
                        <p><i class="fas fa-laptop-code"></i> <strong>தேவையான மென்பொருட்கள்:</strong> <i
                                class="fas fa-file-pdf mx-2"></i> Adobe Acrobat, <i class="fas fa-video mx-2"></i> Webex</p>
                    </div>
                </div>
                <div class="col-md-5 text-center" data-aos="fade-left">
                    <img src="{{ asset('images/online_teaching.png') }}" class="img-fluid" alt="Online Tamil Class">
                </div>
            </div>

            <hr class="my-5">

            <h4 class="section-title" data-aos="fade-up"><i class="fas fa-book-open"></i> கற்பிக்கும் முறைகள்</h4>
            <p data-aos="fade-up" style="line-height: 2;">பெற்றோர்கள் அல்லது மாணவர்கள் தேர்ந்தெடுக்கும் நாளில், வாரம் ஒரு
                வகுப்பு நடைபெறும். ஐம்பது நிமிடங்கள் கொண்டது ஒரு வகுப்பாகும். ஐம்பது நிமிடங்களில் மூன்று படிநிலைகளாகத் தமிழ்
                வகுப்பு நடைபெறும்.</p>

            <div class="row mt-4">
                <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="info-box">
                        <h6 class="highlight"><i class="fas fa-flag"></i> முதல் பத்து நிமிடங்கள்:</h6>
                        <p style="line-height: 2;">மாணவர்களை உற்சாகப்படுத்துதல், வீட்டுப்பாடங்களைச் சரிபார்த்தல், சென்ற
                            வகுப்புப் பாடங்களை மீள்பார்வை செய்தல்.</p>
                    </div>
                </div>
                <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="info-box">
                        <h6 class="highlight"><i class="fas fa-rocket"></i> முப்பது நிமிடங்கள்:</h6>
                        <p style="line-height: 2;">புதிய பாடங்களை செம்மையாக நடத்துதல், மாணவர்களின் எழுத்திலும்
                            உச்சரிப்பிலும் வாசித்தலிலும் கவனம் செலுத்துதல். நடத்தப்பட்ட பாடங்களில் வினா எழுப்புதல், மாணவனின்
                            ஐயங்களைப் போக்குதல்.</p>
                    </div>
                </div>
                <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="info-box">
                        <h6 class="highlight"><i class="fas fa-brain"></i> இறுதி பத்து நிமிடங்கள்:</h6>
                        <p style="line-height: 2;">மாணவர்களின் தனித்திறன் மற்றும் வாழ்வியல் பாடங்களில் கவனம் செலுத்துதல்.
                            கதைகள், பாடல்களுடன் பழமொழி, விடுகதை, போன்றவற்றையும் கற்றுத்தருதல்.</p>
                    </div>
                </div>
            </div>

            <div class="row justify-content-between m-5">
                <!-- Left Side -->
                <div class="col-md-6 text-center" data-aos="zoom-in">
                    <p class="mb-3">புதிய இணையவழி தமிழ் வகுப்புகள் பற்றி மேலும் அறிய...</p>
                    <a href="{{ route('student.register') }}" class="btn btn-info">
                        <i class="fas fa-info-circle me-2"></i> தொடரவும்
                    </a>
                </div>

                <!-- Right Side -->
                <div class="col-md-6 text-center" data-aos="zoom-in">
                    <p class="mb-3">நேரடி இணையவழி வகுப்புக்கான கட்டண விபரங்கள் பற்றி அறிய...</p>
                    <a href="{{ route('fee-details') }}" class="btn btn-info">
                        <i class="fas fa-info-circle me-2"></i> தொடரவும்
                    </a>
                </div>
            </div>

        </div>
        <script>
            AOS.init();
        </script>
    @endsection
