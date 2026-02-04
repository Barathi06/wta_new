@extends('layouts.app')

@section('content')
    <!-- Inner Page Banner -->
    <div data-aos="fade-down">
        <section class="inner-banner text-center" style="--bg-image: url({{ asset('static-banner/page-header.jpg') }});">
            <div class="container" data-aos="fade-in">
                <!-- Dynamic Stage Name -->
                <h1 class="banner-title">{{ $stage->name }}</h1>
                <nav aria-label="breadcrumb" style="text-align: -webkit-center;">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="/">முகப்பு</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('stages') }}">கற்றல் நிலைகள்</a></li>
                        <!-- Dynamic Active Breadcrumb -->
                        <li class="breadcrumb-item active" aria-current="page">{{ $stage->name }}</li>
                    </ol>
                </nav>
            </div>
        </section>
    </div>

    <!-- Syllabus Section -->
    <div class="container syllabus-section">
        <div class="row g-5 justify-content-center">

            @forelse($syllabuses as $syllabus)
                <!-- Dynamic Card Item -->
                <div class="col-md-6 col-lg-3 mb-3" data-aos="fade-up">
                    <div class="syllabus-card">
                        <!-- Syllabus Image -->
                        <img src="{{ asset($syllabus->thumb_image) }}" alt="{{ $syllabus->syllabus_name }}">

                        <!-- Syllabus Name -->
                        <h4 class="syllabus-heading">{{ $syllabus->syllabus_name }}</h4>

                        <p class="syllabus-desc">சிறுவர்களுக்கான அடிப்படை கற்றல் பயிற்சிகள்.</p>

                        <!-- FORM START: Hidden inputs to pass data without URL -->
                        <form action="{{ route('materials.show') }}" method="POST" id="material-form-{{ $loop->index }}">
                            @csrf
                            <!-- Pass the stage name (from the parent variable) -->
                            <input type="hidden" name="stage_name" value="{{ $stage->name }}">
                            <!-- Pass the syllabus name (from the loop variable) -->
                            <input type="hidden" name="syllabus_name" value="{{ $syllabus->syllabus_name }}">

                            <!-- Clickable Div triggers the form submit -->
                            <div class="circle-arrow" style="cursor: pointer;"
                                onclick="document.getElementById('material-form-{{ $loop->index }}').submit();">
                                <i class="fas fa-arrow-circle-right"></i>
                            </div>
                        </form>
                        <!-- FORM END -->

                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5 my-5" data-aos="fade-up">
                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" alt="Empty"
                        style="width: 100px; opacity: 0.6;" class="mb-3">
                    <h4 class="text-dark fw-bold">No Syllabuses Available</h4>
                    <p class="text-muted">We are working on adding new content to this section.</p>
                </div>
            @endforelse

        </div>
    </div>
@endsection
