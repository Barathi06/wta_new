@extends('layouts.app')

@section('content')
    <!-- Banner -->
    <div data-aos="fade-down">
        <section class="inner-banner text-center" style="--bg-image: url({{ asset('static-banner/page-header.jpg') }});">
            <div class="container" data-aos="fade-in">
                <h1 class="banner-title">நற்சான்றுகள்</h1>
                <nav aria-label="breadcrumb" style="text-align: -webkit-center;">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="/">முகப்பு</a></li>
                        <li class="breadcrumb-item active" aria-current="page">நற்சான்றுகள்
                        </li>
                    </ol>
                </nav>
            </div>
        </section>
    </div>

    <!-- Heading -->
    <div class="text-center mt-5 mb-4" data-aos="fade-right">
        <h2 class="fw-bold unique-heading" style="color: #2ED0D4;">தமிழ் கல்வி குறித்து பெற்றோர் மற்றும் மாணவர்கள்
            கருத்துகள்</h2>
        <p class="text-muted fw-bold">எங்கள் ஆன்லைன் தமிழ் வகுப்புகள் எப்படி பயனுள்ளதாக உள்ளன என்பதை பெற்றோர் மற்றும்
            மாணவர்கள் பகிர்ந்துள்ளனர்.</p>
    </div>




    <!-- Testimonials Section -->
    <div class="container pb-5" data-aos="fade-up">
        @php
            $testimonials = [
                [
                    'name' => 'சுதா',
                    'role' => 'பெற்றோர்',
                    'message' =>
                        'என் குழந்தை உலகத்தமிழ் கல்விக்கழகத்தில் படிப்பதால் மிகுந்த சந்தோஷமாக இருக்கிறேன். ஆசிரியர்கள் அற்புதமானவர்கள்! என் குழந்தை உலகத்தமிழ் கல்விக்கழகத்தில் படிப்பதால் மிகுந்த சந்தோஷமாக இருக்கிறேன்.என் குழந்தை உலகத்தமிழ் கல்விக்கழகத்தில் படிப்பதால் மிகுந்த சந்தோஷமாக இருக்கிறேன். ஆசிரியர்கள் அற்புதமானவர்கள்! என் குழந்தை உலகத்தமிழ் கல்விக்கழகத்தில் படிப்பதால் மிகுந்த சந்தோஷமாக இருக்கிறேன்.என் குழந்தை உலகத்தமிழ் கல்விக்கழகத்தில் படிப்பதால் மிகுந்த சந்தோஷமாக இருக்கிறேன். ஆசிரியர்கள் அற்புதமானவர்கள்! என் குழந்தை உலகத்தமிழ் கல்விக்கழகத்தில் படிப்பதால் மிகுந்த சந்தோஷமாக இருக்கிறேன்.என் குழந்தை உலகத்தமிழ் கல்விக்கழகத்தில் படிப்பதால் மிகுந்த சந்தோஷமாக இருக்கிறேன். ஆசிரியர்கள் அற்புதமானவர்கள்!',
                    'image' => asset('testimonials/profile/174357835867ece4f687101.png'),
                ],
                [
                    'name' => 'அருண்',
                    'role' => 'மாணவர்',
                    'message' =>
                        'எனக்கு தமிழ் கற்றது இங்கு மிகவும் பயனுள்ளதாக இருந்தது. விளக்கம் மிக எளிமையாக இருந்தது.',
                    'image' => asset('testimonials/profile/174357835867ece4f687101.png'),
                ],
                [
                    'name' => 'லீலா',
                    'role' => 'பெற்றோர்',
                    'message' =>
                        'எங்கள் வீட்டில் தமிழுக்கு முக்கியத்துவம் அளிக்க இது பெரிய பங்களிப்பு செய்திருக்கிறது. நன்றி.',
                    'image' => asset('testimonials/profile/174357835867ece4f687101.png'),
                ],
                // More testimonials as needed...
            ];

            $colors = [
                '#A9ECEE',
                '#FFD4C2',
                '#D5C1E8',
                '#BDF0DC',
                '#FFD8D0',
                '#CFE3FC',
                '#FAD4B3',
                '#FFCAD4',
                '#D6D4FA',
                '#B7EBF9',
            ];
        @endphp

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="scroll-container" style="max-height: 600px; overflow-y: auto; padding: 0 2rem;">
                    @foreach ($testimonials as $index => $testimonial)
                        @php $bgColor = $colors[$index % count($colors)]; @endphp
                        <div class="card mb-4 border-0 rounded-4 shadow-sm position-relative testimonial-card"
                            style="background-color: {{ $bgColor }};">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-start">
                                    <img src="{{ $testimonial['image'] }}" alt="{{ $testimonial['name'] }}"
                                        class="rounded-circle me-4" width="60" height="60"
                                        style="object-fit: cover;">
                                    <div class="me-3 mt-1">
                                        <i class="fas fa-quote-left fa-1x" style="color: #FF8552;"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <p class="testimonial-text text-muted mb-2 position-relative"
                                            style="font-size: 1rem;">
                                            {{ $testimonial['message'] }}
                                        </p>
                                        <button class="toggle-btn p-0 d-none">
                                            மேலும் படிக்க
                                            <i class="fas fa-chevron-down"></i>
                                        </button>
                                        <h6 class="mb-0 fw-bold mt-3" style="color: #2ED0D4;">{{ $testimonial['name'] }}
                                        </h6>
                                        <small class="text-secondary">{{ $testimonial['role'] }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    </div>

    <div class="container w-50 pb-5" data-aos="fade-up">
        <div class="card shadow-sm border-0 rounded-4 p-4">
            <h5 class="fw-bold mb-4" style="color: #2ED0D4;">மாணவர் பாராட்டுக் கருத்து பதிவு</h5>

            <form class="needs-validation" novalidate>
                <div class="mb-3">
                    <label class="form-label">தேதி*</label>
                    <input type="date" class="form-control" required>
                    <div class="invalid-feedback">தேதி தேர்வு செய்யவும்.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Profile படத்தை பதிவேற்றவும்*</label>
                    <input type="file" class="form-control" accept="image/*" required>
                    <div class="note">Upload an image of exactly <a href="#">110x110 pixels</a>.</div>
                    <div class="invalid-feedback">படத்தை பதிவேற்றவும்.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">பெயர்*</label>
                    <input type="text" class="form-control" required>
                    <div class="invalid-feedback">பெயரை உள்ளிடவும்.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">மாணவர் பெயர்*</label>
                    <input type="text" class="form-control" required>
                    <div class="invalid-feedback">மாணவர் பெயரை உள்ளிடவும்.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">நாடு*</label>
                    <select class="form-select" required>
                        <option value="">Select Country</option>
                        <option>India</option>
                        <option>Singapore</option>
                        <option>USA</option>
                        <option>UK</option>
                    </select>
                    <div class="invalid-feedback">நாட்டை தேர்வு செய்யவும்.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">உள்ளடக்கம்*</label>
                    <textarea class="form-control" rows="4" required></textarea>
                    <div class="invalid-feedback">உங்கள் கருத்தை உள்ளிடவும்.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">படம் (பாராட்டு சான்று)*</label>
                    <input type="file" class="form-control" required>
                    <div class="invalid-feedback">சான்று படத்தை சேர்க்கவும்.</div>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-info"><i
                            class="fas fa-paper-plane me-2"></i>சமர்ப்பிக்கவும்</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.querySelectorAll('.testimonial-card').forEach(function(card) {
            const text = card.querySelector('.testimonial-text');
            const btn = card.querySelector('.toggle-btn');
            const icon = btn.querySelector('i');

            // Temporarily expand to measure true height
            text.classList.add('expanded');
            const fullHeight = text.scrollHeight;
            text.classList.remove('expanded');
            const shortHeight = text.clientHeight;

            if (fullHeight > shortHeight + 5) {
                btn.classList.remove('d-none'); // Show button if more than 2 lines
            }

            btn.addEventListener('click', function() {
                text.classList.toggle('expanded');
                icon.classList.toggle('rotate');
                btn.innerHTML = text.classList.contains('expanded') ?
                    'சுருக்கவும் <i class="fas fa-chevron-down rotate"></i>' :
                    'மேலும் படிக்க <i class="fas fa-chevron-down"></i>';
            });
        });
    </script>

    <script>
        // Bootstrap validation
        (() => {
            'use strict';
            const forms = document.querySelectorAll('.needs-validation');
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();
    </script>
@endsection
