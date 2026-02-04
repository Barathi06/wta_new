@extends('layouts.app')



@section('content')
    <style>
        /* உங்கள் custom.css கோப்பில் இதைச் சேர்க்கவும் */

        /* சிறிய திரைகளில் (மொபைல்) பதாகையின் தலைப்பு எழுத்துரு அளவை சற்று குறைத்தல் */
        @media (max-width: 576px) {
            .position-absolute h1.fs-4 {
                font-size: 1rem !important;
                /* Bootstrap இன் fs-4 வகுப்பின் இயல்புநிலை 1.5rem ஆகும் */
            }
        }
    </style>

    <div data-aos="fade-down">
        <section class="inner-banner text-center" style="--bg-image: url({{ asset('static-banner/page-header.jpg') }});">
            <div class="container" data-aos="fade-in">
                <h1 class="banner-title">கற்றல் நிலைகள்</h1>
                <nav aria-label="breadcrumb" style="text-align: -webkit-center;">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="/">முகப்பு</a></li>
                        <li class="breadcrumb-item active" aria-current="page">கற்றல் நிலைகள்
                        </li>
                    </ol>
                </nav>
            </div>
        </section>
    </div>

    <!-- Stage Section -->
    <div class="container syllabus-section">
        <div class="row g-5 justify-content-center">

            @forelse($stages as $stage)
                <div class="col-md-6 col-lg-3" data-aos="fade-up"> 
                    {{-- Pass the Stage ID to the route --}}
                    <a href="{{ route('stage-syllabuses', ['id' => $stage->id]) }}" class="text-decoration-none">
                        <div class="stage-card position-relative overflow-hidden text-center p-4 shadow rounded-4"
                            style="cursor: pointer;">
                            
                            {{-- Dynamic Image --}}
                            <img src="{{ asset($stage->image) }}" 
                                 alt="{{ $stage->name }}" 
                                 class="mb-3 rounded-circle shadow"
                                 style="width: 100px; height: 100px; object-fit: cover; border: 3px solid rgba(46, 208, 212, 1);">
                            
                            {{-- Dynamic Name --}}
                            <h6 class="fw-bold text-info mb-2">{{ $stage->name }}</h6>
                            
                            <div class="stage-description position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center text-white px-3 text-center"
                                style="font-size: 13px;">
                                {{ $stage->description }}
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p>No stages found.</p>
                </div>
            @endforelse

        </div>
    </div>
@endsection
