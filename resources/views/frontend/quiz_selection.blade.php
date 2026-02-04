@extends('layouts.app')

@section('content')

<!-- Internal Styles -->
<style>
   .bg-video {
    position: fixed;
    right: 0;
    bottom: 0;
    min-width: 100%;
    min-height: 100%;
    width: 100vw;
    height: 100vh;
    z-index: -1; /* Puts video behind other content */
    object-fit: cover; /* This performs the "background-size: cover" logic */
}

/* Optional: overlay to darken video so text is readable */
body::after {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.4); /* 40% black overlay */
    z-index: -1;
}
    .selection-card {
        background: #ffffff;
        border-radius: 25px;
        box-shadow: 0 10px 30px rgba(46, 208, 212, 0.15);
        border: none;
        overflow: hidden;
        /* Ensure card doesn't get too tall on huge lists */
        max-height: 90vh; 
        display: flex;
        flex-direction: column;
    }
    .selection-header {
        background: linear-gradient(135deg, #2ED0D4 0%, #26a69a 100%);
        padding: 25px;
        border-bottom-left-radius: 30px;
        border-bottom-right-radius: 30px;
        flex-shrink: 0;
    }
    .card-body-scrollable {
        padding: 30px;
        overflow-y: auto; /* Adds scroll inside the card if needed */
        scrollbar-width: thin; /* Firefox */
        scrollbar-color: #2ED0D4 #f1f1f1;
    }
    /* Webkit scrollbar styling */
    .card-body-scrollable::-webkit-scrollbar {
        width: 8px;
    }
    .card-body-scrollable::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    .card-body-scrollable::-webkit-scrollbar-thumb {
        background: #2ED0D4;
        border-radius: 10px;
    }

    /* GRID ITEM STYLING */
    .assignment-grid-card {
        background: #f8fcfc;
        border: 2px solid #eefbfb;
        border-radius: 15px;
        transition: all 0.3s ease;
        text-decoration: none;
        color: #2c3e50;
        padding: 15px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        position: relative;
    }
    .assignment-grid-card:hover {
        transform: translateY(-3px);
        border-color: #2ED0D4;
        box-shadow: 0 5px 15px rgba(46, 208, 212, 0.1);
        background: #ffffff;
    }
    
    .assignment-date {
        font-family: 'Fredoka', sans-serif;
        font-size: 1.1rem;
        color: var(--dark-blue);
        margin-bottom: 8px;
    }

    .badge-custom-success {
        background-color: #d1e7dd;
        color: #0f5132;
        padding: 5px 12px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.8rem;
        margin-bottom: 10px;
        display: inline-block;
    }
    .badge-custom-warning {
        background-color: #fff3cd;
        color: #856404;
        padding: 5px 12px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.8rem;
        margin-bottom: 10px;
        display: inline-block;
    }
    .btn-action {
        background-color: #FF8552;
        color: white;
        border-radius: 50px;
        padding: 6px 20px;
        font-family: 'Fredoka', sans-serif;
        font-weight: 500;
        border: none;
        transition: transform 0.2s;
        font-size: 0.9rem;
        width: 100%; /* Full width button in grid */
        display: block;
        text-align: center;
        text-decoration: none;
    }
    .btn-action:hover {
        background-color: #ff6b2b;
        color: white;
        transform: scale(1.05);
    }
    .practice-section {
        background-color: #FFF9F4;
        border: 2px dashed #FF8552;
        border-radius: 20px;
        margin-top: 20px;
        flex-shrink: 0; /* Prevents shrinking */
    }
    .btn-practice {
        color: #2c3e50;
        border: 2px solid #2c3e50;
        border-radius: 50px;
        padding: 8px 25px;
        font-weight: 600;
        transition: all 0.3s;
    }
    .btn-practice:hover {
        background-color: #2c3e50;
        color: white;
    }
</style>

<video autoplay muted loop playsinline class="bg-video">
    <source src="{{ asset('/frontend/quiz.mp4') }}" type="video/mp4">
    Your browser does not support HTML5 video.
</video>

<div class="container py-4 mt-5"> <!-- Reduced vertical padding slightly -->
    <div class="row justify-content-center mt-5 py-4">
        <div class="col-md-9 col-lg-7"> <!-- Increased width slightly to accommodate grid -->
            
            <div class="selection-card animate__animated animate__fadeInUp">
                <!-- Header -->
                <div class="selection-header text-center text-white">
                    <div class="mb-2">
                        <i class="fas fa-shapes fa-3x text-white opacity-75"></i>
                    </div>
                    <h2 class="font-fredoka mb-1 text-white">Select Quiz Mode</h2>
                    <p class="font-baloo mb-0 opacity-75" style="color: #e0f7fa;">Let's start learning!</p>
                </div>

                <div class="card-body-scrollable">
                    
                    <!-- Quiz Title -->
                    <div class="text-center mb-4">
                        <h3 class="font-fredoka" style="color: var(--dark-blue);">{{ $quiz->quiz_title }}</h3>
                        <p class="text-muted font-baloo small">
                            Select a class date to get graded.
                        </p>
                    </div>
                    
                    <!-- Assignments Grid -->
                    <h6 class="font-fredoka text-uppercase text-muted small fw-bold ls-1 mb-3">
                        <i class="fas fa-calendar-alt me-1" style="color: var(--primary-color)"></i> Your Assignments
                    </h6>

                    <div class="row g-3"> <!-- Bootstrap Grid Row with Gap -->
                        @foreach($assignments as $assign)
                            @php
                                $currentQuizQuestionIds = $quiz->questions->pluck('id');
                                $isThisQuizCompleted = \App\Models\Admin\Quiz\StudentQuizAnswer::where('quiz_assignment_id', $assign->id)
                                    ->whereIn('question_id', $currentQuizQuestionIds)
                                    ->exists();
                            @endphp

                            <!-- Grid Column: 6 (2 items per row on mobile/tablet/desktop) -->
                            <div class="col-6 col-sm-6"> 
                                <div class="assignment-grid-card">
                                    
                                    <!-- Date -->
                                    <div class="assignment-date">
                                        {{ \Carbon\Carbon::parse($assign->date)->format('d M, Y') }}
                                    </div>

                                    <!-- Status Badge -->
                                    <div>
                                        @if($isThisQuizCompleted)
                                            <span class="badge-custom-success font-baloo">
                                                <i class="fas fa-check-circle me-1"></i> Done
                                            </span>
                                        @else
                                            <span class="badge-custom-warning font-baloo">
                                                <i class="fas fa-clock me-1"></i> Pending
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Action Button -->
                                    <a href="{{ route('student.quiz.show', ['quizId' => $quiz->id, 'assignment_id' => $assign->id]) }}" 
                                       class="btn-action shadow-sm mt-2">
                                        @if($isThisQuizCompleted)
                                            View Result
                                        @else
                                            Start <i class="fas fa-play ms-1"></i>
                                        @endif
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Practice Mode Section -->
                    <div class="practice-section p-3 text-center">
                        <h5 class="font-fredoka h6" style="color: var(--secondary-color);">
                            <i class="fas fa-gamepad me-2"></i>Practice Mode
                        </h5>
                        <p class="text-muted font-baloo small mb-2">
                            Want to improve your skills without grading?
                        </p>
                        <a href="{{ route('student.quiz.show', ['quizId' => $quiz->id, 'mode' => 'practice']) }}" 
                           class="btn btn-practice btn-sm font-fredoka">
                            Start Practice
                        </a>
                    </div>

                </div> <!-- End Scrollable Body -->
            </div>

        </div>
    </div>
</div>
@endsection