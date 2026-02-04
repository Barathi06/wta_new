@extends('layouts.app')

@section('content')
    <!-- Banner Section -->
    <div data-aos="fade-down">
        <section class="inner-banner text-center" style="--bg-image: url({{ asset('static-banner/page-header.jpg') }});">
            <div class="container" data-aos="fade-in">
                <h1 class="banner-title">வழிமுறைகள்</h1>
                <nav aria-label="breadcrumb" style="text-align: -webkit-center;">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="/">முகப்பு</a></li>
                        <li class="breadcrumb-item active" aria-current="page">வழிமுறைகள்
                        </li>
                    </ol>
                </nav>
            </div>
        </section>
    </div>



    <!-- Main Content -->
    <div class="container pb-5">
        <div data-aos="fade-right">
            <h2 class="text-center mb-4 unique-heading">வழிமுறைகள்</h2>
        </div>
        <!-- Accordion Section -->
        <div class="accordion" id="instructionsAccordion">
            <!-- Parents -->
            <div class="accordion-item" data-aos="zoom-in-up">
                <h2 class="accordion-header" id="headingOne">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne"
                        aria-expanded="true" aria-controls="collapseOne">
                        பெற்றோருக்கான வழிமுறைகள்
                    </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                    data-bs-parent="#instructionsAccordion">
                    <div class="accordion-body">
                        <div class="row align-items-center">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <div id="carouselParents" class="carousel slide" data-bs-ride="carousel">
                                    <div class="carousel-inner rounded">
                                        <div class="carousel-item active">
                                            <img src="{{ asset('images/instructions-1.jpg') }}" class="d-block w-100"
                                                alt="Parent Guide 1">
                                        </div>
                                        <div class="carousel-item">
                                            <img src="{{ asset('images/instructions-2.jpg') }}" class="d-block w-100"
                                                alt="Parent Guide 2">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <ul>
                                    <li>ஆசிரியர்கள் அனுப்பும் நிலை மின்னஞ்சல்களைப் பார்த்துவிட்டு மாணவர்களைப் பங்கேற்கச்
                                        செய்யவும்.</li>
                                    <li>வகுப்பு நடைபெறும் முன் இணையத் தொடர்பு மற்றும் வேகம் சரிபார்க்கவும்.</li>
                                    <li>குழப்பங்கள் இருந்தால் மின்னஞ்சல் மூலம் தெரிவிக்கவும்.</li>
                                    <li>வீட்டுப்பாடங்களை தயாரிக்க மாணவருக்கு உதவவும்.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Students -->
            <div class="accordion-item" data-aos="zoom-in-up">
                <h2 class="accordion-header" id="headingTwo">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                        மாணவர்களுக்கான வழிமுறைகள்
                    </button>
                </h2>
                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                    data-bs-parent="#instructionsAccordion">
                    <div class="accordion-body">
                        <div class="row align-items-center">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <div id="carouselStudents" class="carousel slide" data-bs-ride="carousel">
                                    <div class="carousel-inner rounded">
                                        <div class="carousel-item active">
                                            <img src="{{ asset('images/instructions-2.jpg') }}" class="d-block w-100"
                                                alt="Student Guide 1">
                                        </div>
                                        <div class="carousel-item">
                                            <img src="{{ asset('images/instructions-3.jpg') }}" class="d-block w-100"
                                                alt="Student Guide 2">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <ul>
                                    <li>வகுப்பில் நேரத்திற்கு முன்பே இணைய வேண்டும்.</li>
                                    <li>ஆசிரியர் கேள்விகளுக்கு பதிலளிக்க முயற்சிக்க வேண்டும்.</li>
                                    <li>வீட்டுப்பாடங்களை நேரத்தில் சமர்ப்பிக்க வேண்டும்.</li>
                                    <li>மற்ற மாணவர்களுடன் மரியாதையாக பழக வேண்டும்.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Teachers -->
            <div class="accordion-item" data-aos="zoom-in-up">
                <h2 class="accordion-header" id="headingThree">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                        ஆசிரியர்களுக்கான வழிமுறைகள்
                    </button>
                </h2>
                <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                    data-bs-parent="#instructionsAccordion">
                    <div class="accordion-body">
                        <div class="row align-items-center">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <div id="carouselTeachers" class="carousel slide" data-bs-ride="carousel">
                                    <div class="carousel-inner rounded">
                                        <div class="carousel-item active">
                                            <img src="{{ asset('images/instructions-3.jpg') }}" class="d-block w-100"
                                                alt="Teacher Guide 1">
                                        </div>
                                        <div class="carousel-item">
                                            <img src="{{ asset('images/instructions-1.jpg') }}" class="d-block w-100"
                                                alt="Teacher Guide 2">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <ul>
                                    <li>வகுப்பு தொடங்குவதற்கு முன் தொழில்நுட்ப வசதிகளை சோதிக்க வேண்டும்.</li>
                                    <li>மாணவர் பங்கேற்பை உறுதி செய்ய வேண்டும்.</li>
                                    <li>வீட்டுப்பாடங்களை சரியாக வழங்க வேண்டும்.</li>
                                    <li>பெற்றோர்களுடன் தேவைப்படும் தருணங்களில் தொடர்பில் இருக்க வேண்டும்.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            AOS.init({
                duration: 800,
                once: true
            });

            // Bootstrap Carousel Auto-slide (optional)
            const carousels = document.querySelectorAll('.carousel');
            carousels.forEach(carousel => {
                new bootstrap.Carousel(carousel, {
                    interval: 1000, // 3 seconds
                    ride: 'carousel',
                    pause: false // don't pause on hover
                });
            });
        </script>
    </div>
@endsection
