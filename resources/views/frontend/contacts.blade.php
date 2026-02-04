@extends('layouts.app')

@section('content')
    {{-- Banner Section with a fade-down animation --}}
    <div data-aos="fade-down">
        <section class="inner-banner text-center" style="--bg-image: url({{ asset('static-banner/page-header.jpg') }});">
            <div class="container" data-aos="fade-in">
                <h1 class="banner-title">தொடர்பு கொள்ள</h1>
                <nav aria-label="breadcrumb" class="d-flex justify-content-center">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="/">முகப்பு</a></li>
                        <li class="breadcrumb-item active" aria-current="page">தொடர்பு கொள்ள</li>
                    </ol>
                </nav>
            </div>
        </section>
    </div>

    <!-- ===== Main Content Section ===== -->
    <div class="container py-5">

        <!-- Page Heading -->
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="unique-heading">தொடர்புக்கு</h2>
            <p class="text-muted fw-bold">எங்களை தொடர்புகொள்ள கீழுள்ள விவரங்களைப் பயன்படுத்தவும் அல்லது கேள்விகளை அனுப்பவும்.</p>
        </div>

        <!-- Intro Content Card -->
        <div class="mb-5" data-aos="zoom-in-up">
            <div class="card border-0 shadow-lg rounded-4 p-4 bg-white" style="position: relative; overflow: hidden;">
                <div class="position-absolute top-0 end-0 p-3" data-aos="fade-left" data-aos-delay="500">
                    <i class="fas fa-globe-asia fa-3x text-info opacity-25"></i>
                </div>
                <div class="row align-items-center">
                    <div class="col-md-12 text-center">
                        <h4 class="fw-bold mb-3" style="color: #2ED0D4;" data-aos="fade-down" data-aos-delay="200">
                            இணைந்திருப்போம் தமிழுடன்
                        </h4>
                        <p class="text-muted mb-0 px-md-2" style="font-size: 1.05rem; line-height: 1.9;" data-aos="fade-up" data-aos-delay="300">
                            தமிழ்மொழியினைப் பாரெங்கும் பறைசாற்றுவதில் <span class="fw-semibold text-dark">உலகத்தமிழ்க் கல்விக்கழகம்</span> பெருமையும் பேரானந்தமும் கொள்கிறது.
                            <br>
                            <span class="text-dark fw-semibold">தலைமை அலுவலகம்</span> அமெரிக்காவின் <strong>மிச்சிகன்</strong> மாகாணத்திலும்,
                            <span class="text-dark fw-semibold">இணைய வழி தமிழ் வகுப்புகள்</span>
                            <strong>விருதுநகர்</strong> மாவட்டத்தின் <strong>சிவகாசி</strong>யிலும் இருந்து செயற்படுகிறது.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Information Cards Section -->
        <div class="mb-5">
            <div class="row g-4 justify-content-center">
                <!-- Phone Card -->
                <div class="col-md-6 col-lg-5" data-aos="fade-right" data-aos-delay="200">
                    <div class="contact-card text-center h-100 card-color-1">
                        <div class="mb-3 circle-icon-wrapper icon-bg-1">
                            <i class="fas fa-phone contact-icon text-white"></i>
                        </div>
                        <h5 class="fw-bold">தொலைபேசி</h5>
                        <p class="text-muted mb-0">+91 98765 43210</p>
                    </div>
                </div>
                <!-- Email Card -->
                <div class="col-md-6 col-lg-5" data-aos="fade-left" data-aos-delay="300">
                    <div class="contact-card text-center h-100 card-color-2">
                        <div class="mb-3 circle-icon-wrapper icon-bg-2">
                            <i class="fas fa-envelope contact-icon text-white"></i>
                        </div>
                        <h5 class="fw-bold">மின்னஞ்சல்</h5>
                        <p class="text-muted mb-0">contact@kidstamilschool.com</p>
                    </div>
                </div>
                <!-- Microsoft Teams Card -->
                <div class="col-md-6 col-lg-5" data-aos="fade-right" data-aos-delay="400">
                    <div class="contact-card text-center h-100 card-color-3">
                        <div class="mb-3 circle-icon-wrapper icon-bg-3">
                            <i class="fab fa-microsoft contact-icon text-white"></i>
                        </div>
                        <h5 class="fw-bold">Microsoft Teams ID</h5>
                        <p class="text-muted mb-0">live:kidsteam123</p>
                    </div>
                </div>
                <!-- Social Media Card -->
                <div class="col-md-6 col-lg-5" data-aos="fade-left" data-aos-delay="500">
                    <div class="contact-card text-center h-100 card-color-4">
                        <div class="mb-3 circle-icon-wrapper icon-bg-4">
                            <i class="fas fa-share-alt contact-icon text-white"></i>
                        </div>
                        <h5 class="fw-bold">சமூக ஊடகம்</h5>
                        <div>
                            <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
                            <a href="#" class="social-icon"><i class="fab fa-whatsapp"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enquiry Form Section -->
        <div class="row justify-content-center" data-aos="fade-up" data-aos-duration="800">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 rounded-4 p-4">
                    <h5 class="fw-bold mb-4 text-center" style="color: #2ED0D4;" data-aos="flip-up" data-aos-delay="200">வினா கேள் படிவம்</h5>
                    <form method="POST" action="#" class="needs-validation" novalidate>
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6" data-aos="zoom-in" data-aos-delay="300">
                                <input type="text" class="form-control" name="name" placeholder="பெயர்" required>
                                <div class="invalid-feedback">பெயரை உள்ளிடவும்.</div>
                            </div>
                            <div class="col-md-6" data-aos="zoom-in" data-aos-delay="400">
                                <input type="email" class="form-control" name="email" placeholder="மின்னஞ்சல்" required>
                                <div class="invalid-feedback">சரியான மின்னஞ்சலை உள்ளிடவும்.</div>
                            </div>
                            <div class="col-md-6" data-aos="zoom-in" data-aos-delay="500">
                                <input type="text" class="form-control" name="phone" placeholder="தொலைபேசி எண்" required pattern="[0-9]{10}">
                                <div class="invalid-feedback">சரியான தொலைபேசி எண்ணை உள்ளிடவும்.</div>
                            </div>
                            <div class="col-md-6" data-aos="zoom-in" data-aos-delay="600">
                                <input type="text" class="form-control" name="subject" placeholder="தலைப்பு" required>
                                <div class="invalid-feedback">தலைப்பை உள்ளிடவும்.</div>
                            </div>
                            <div class="col-12" data-aos="zoom-in" data-aos-delay="700">
                                <textarea class="form-control" name="message" rows="4" placeholder="உங்கள் செய்தியை எழுதுங்கள்..." required></textarea>
                                <div class="invalid-feedback">செய்தியை உள்ளிடவும்.</div>
                            </div>
                            <div class="col-12 text-end" data-aos="fade-up" data-aos-delay="300">
                                <button type="submit" class="btn btn-info text-white px-4 py-2 rounded-3">அனுப்பவும்</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Standard Bootstrap 5 form validation script.
        // Self-invoking function to avoid polluting the global scope.
        (function() {
            'use strict'
            // Select all forms that have the 'needs-validation' class
            const forms = document.querySelectorAll('.needs-validation')
            // Loop over them and add a submit event listener
            Array.from(forms).forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    // If the form is not valid according to HTML5 constraints
                    if (!form.checkValidity()) {
                        event.preventDefault() // Prevent form submission
                        event.stopPropagation() // Stop the event from bubbling up
                    }
                    // Add the 'was-validated' class to show feedback messages
                    form.classList.add('was-validated')
                }, false)
            })
        })()
    </script>
@endsection