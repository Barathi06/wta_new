@extends('layouts.app')

@section('content')
    <div data-aos="fade-down">
        <section class="inner-banner text-center" style="--bg-image: url({{ asset('static-banner/page-header.jpg') }});">
            <div class="container" data-aos="fade-in">
                <h1 class="banner-title">உலகத்தமிழ்க் கல்விக்கழக நூலகம்</h1>
                <nav aria-label="breadcrumb" style="text-align: -webkit-center;">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="/">முகப்பு</a></li>
                        <li class="breadcrumb-item active" aria-current="page">உலகத்தமிழ்க் கல்விக்கழக நூலகம்</li>
                    </ol>
                </nav>
            </div>
        </section>
    </div>


    <div class="container my-5">
        <!-- Back Button -->
        <div class="mb-4">
            <a href="{{ route('library') }}" class="btn btn-outline-secondary btn-sm">
                ← நூலகத்திற்கு திரும்பு
            </a>
        </div>

        <!-- Book Detail Container -->
        <div class="p-4 rounded-4 shadow" style="background-color: #fffaf4; border-left: 8px solid #2ED0D4;">
            <div class="row align-items-start g-4">
                <!-- Book Thumbnail -->
                <div class="col-md-4 text-center">
                    <img src="books/thumb_image/1750310797.jpg" alt="Book Thumbnail" class="img-fluid rounded-4 shadow-sm"
                        style="max-height: 350px;">
                    <div class="mt-3">
                        <span class="badge bg-info text-dark px-3 py-2 rounded-pill">PDF Preview Below ↓</span>
                    </div>
                </div>

                <!-- Book Info -->
                <div class="col-md-8">
                    <div class="text-start">
                        <div class="book-info">
                            <h3 class="fw-bold text-dark mb-3">
                                <i class="fas fa-book me-2 text-primary"></i> நிகழ்வுகள்
                            </h3>

                            <p class="mb-2 text-muted">
                                <i class="fas fa-user-edit me-2 text-secondary"></i>
                                <strong class="text-dark">நூலாசிரியர்:</strong>
                                <span class="ms-1">உலகத்தமிழ்க் கல்விக்கழக ஆசிரியர்கள்</span>
                            </p>

                            <p class="mb-2 text-muted">
                                <i class="fas fa-tags me-2 text-secondary"></i>
                                <strong class="text-dark">பிரிவுகள்:</strong>
                                <span class="ms-1">மாணவ நூலகம் | வாழ்வுப் பயிற்சி</span>
                            </p>

                            <p class="mb-0 text-muted">
                                <i class="fas fa-building me-2 text-secondary"></i>
                                <strong class="text-dark">பிரசுரம்:</strong>
                                <span class="ms-1">உலகத்தமிழ்க் கல்விக்கழகம்</span>
                            </p>
                        </div>

                        <hr>
                        <p class="text-secondary" style="text-align: justify;">
                            பரபரப்பான வாழ்க்கைக்கு நெறி, நம்மைச் சுற்றியுள்ள மன்னணச் சரி செய்கிறான்.
                            இந்தப் புத்தகம் ஒரு புதிய வழியைக் காட்டும். மேலும் ஒவ்வொரு நாளிலும் நடைபெறும்
                            அன்றாட நிகழ்வுகளின் வழி கற்றலை மேம்படுத்துகிறது.
                        </p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-4 d-flex flex-wrap gap-2">
                        <a href="#" class="btn btn-outline-danger">
                            <i class="fas fa-file-pdf me-1"></i> PDF
                        </a>
                        <a href="#" class="btn btn-outline-warning">
                            <i class="fas fa-file-powerpoint me-1"></i> PPT
                        </a>
                        <a href="#" class="btn btn-outline-success">
                            <i class="fas fa-book-open me-1"></i> Flipbook
                        </a>
                        <a href="#sample-preview" class="btn btn-primary">
                            <i class="fas fa-eye me-1"></i> மாதிரி காட்சி
                        </a>
                    </div>
                </div>
            </div>

            <!-- Sample Preview Section -->
            <div id="sample-preview" class="mt-5 d-flex justify-content-center">
                <div style="width: 75%;">
                    <h5 class="mb-3 fw-bold text-dark">
                        <i class="fas fa-file-pdf text-danger me-2"></i> மாதிரி பக்கம் (Sample View)
                    </h5>
                    <div class="rounded-4 shadow-sm border border-2 border-info overflow-hidden" style="height: 480px;">
                        <iframe src="books/sample_pdf/1750310797_sample.pdf" width="100%" height="100%"
                            style="border: none;"></iframe>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
