@extends('layouts.app')
@section('title', 'Quiz Report')

@section('content')

<style>
    /* --- THEME FONTS & VARS --- */
    :root {
        --primary-color: #2ED0D4;
        --secondary-color: #FF8552;
        --dark-blue: #2c3e50;
        --bg-warm: #FFF9F4;
        --success-bg: #d1e7dd;
        --success-text: #0f5132;
        --danger-bg: #f8d7da;
        --danger-text: #842029;
        --card-radius: 16px;
    }
    
    .font-fredoka { font-family: 'Fredoka', sans-serif; }
    .font-baloo { font-family: 'Baloo Thambi 2', cursive; }

    /* --- PAGE BACKGROUND --- */
     body {
            /* Replace the URL below with your actual image path */
            background: url("{{ asset('/frontend/quiz-page2.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            background-color: var(--bg-warm); /* Fallback */
        }

    /* --- HEADER CARD --- */
    .report-header {
        background: linear-gradient(135deg, var(--primary-color) 0%, #22aeb1 100%);
        border-radius: 24px;
        padding: 40px;
        color: white;
        box-shadow: 0 20px 40px rgba(46, 208, 212, 0.25);
        position: relative;
        overflow: hidden;
        margin-bottom: 40px;
        border: 1px solid rgba(255,255,255,0.2);
    }

    /* Decorative circles */
    .report-header::before { content: ''; position: absolute; top: -50px; left: -50px; width: 150px; height: 150px; background: rgba(255,255,255,0.1); border-radius: 50%; }
    .report-header::after { content: ''; position: absolute; bottom: -30px; right: 20%; width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 50%; }

    /* --- SCORE BUBBLE --- */
    .score-bubble {
        background: white;
        width: 130px;
        height: 130px;
        border-radius: 50%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        border: 5px solid rgba(255,255,255,0.4);
    }
    .score-val { font-size: 3rem; font-weight: 800; line-height: 1; color: var(--dark-blue); }
    .score-total { font-size: 1rem; color: #888; font-weight: 600; margin-top: -5px; }

    /* --- QUESTION CARDS --- */
    .q-card {
        background: white;
        border-radius: var(--card-radius);
        border: 1px solid #f0f0f0;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        margin-bottom: 20px;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    .q-card:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0,0,0,0.06); }
    
    /* ACCORDION HEADER STYLING */
    .q-header {
        background-color: #fff;
        padding: 20px 25px;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .q-header:hover {
        background-color: #fcfcfc;
    }

    .q-badge {
        background: var(--primary-color);
        color: white;
        width: 32px; height: 32px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-family: 'Fredoka', sans-serif;
        font-size: 0.9rem;
        margin-right: 15px; flex-shrink: 0;
    }
    
    .q-title {
        font-family: 'Baloo Thambi 2', cursive; 
        font-weight: 700; 
        color: var(--dark-blue); 
        margin: 0; 
        line-height: 1.3;
        font-size: 1.1rem;
    }

    /* Status Icon Badge (The Check/X in header) */
    .status-badge {
        width: 40px; height: 40px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin-right: 10px;
        flex-shrink: 0;
    }
    .status-correct { background-color: var(--success-bg); color: var(--success-text); }
    .status-wrong { background-color: var(--danger-bg); color: var(--danger-text); }

    /* Accordion Arrow Animation */
    .accordion-arrow {
        transition: transform 0.3s ease;
        color: #bbb;
        font-size: 0.9rem;
    }
    .q-header[aria-expanded="true"] .accordion-arrow {
        transform: rotate(180deg);
        color: var(--primary-color);
    }

    /* --- OPTION STYLES --- */
    .option-box {
        border: 2px solid #eaeff2;
        background: #fff;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 12px;
        font-family: 'Baloo Thambi 2', cursive;
        font-weight: 500;
        color: #555;
        position: relative;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.2s;
    }
    
    /* Correct Answer Styling */
    .opt-correct {
        background-color: #ecf9f4;
        border-color: #28a745;
        color: #155724;
    }
    /* Wrong Answer Styling */
    .opt-wrong {
        background-color: #fff5f6;
        border-color: #dc3545;
        color: #842029;
    }
    /* Missed Correct Answer Styling */
    .opt-missed {
        background-color: #f8fffb;
        border-color: #28a745; /* Solid green border */
        color: #28a745;
        opacity: 0.8;
    }

    /* --- TEXT COMPARISON BOX --- */
    .text-feedback-box {
        background: #fdfdfd;
        border-radius: 16px;
        border: 1px solid #eee;
        overflow: hidden;
    }
    
    .text-feedback-header {
        padding: 10px 20px;
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        font-family: 'Fredoka', sans-serif;
        letter-spacing: 0.5px;
    }
    
    .text-feedback-body {
        padding: 15px 20px;
        font-size: 1.1rem;
        font-family: 'Baloo Thambi 2', cursive;
    }

    /* --- BUTTONS --- */
    .btn-print { border: 2px solid var(--primary-color); color: var(--primary-color); border-radius: 50px; font-weight: 600; padding: 10px 25px; transition: 0.3s; }
    .btn-print:hover { background: var(--primary-color); color: white; box-shadow: 0 5px 15px rgba(46, 208, 212, 0.3); }
    
    .btn-back { background: var(--secondary-color); color: white; border: none; border-radius: 50px; font-weight: 600; padding: 12px 35px; transition: 0.3s; }
    .btn-back:hover { background: #e07040; color: white; box-shadow: 0 5px 15px rgba(255, 133, 82, 0.3); transform: translateY(-2px); }

    /* --- PRINT MODE --- */
    @media print {
        .btn-print, .btn-back { display: none; }
        .report-header { box-shadow: none; border: 1px solid #ccc; background: white !important; color: black !important; }
        .score-bubble { border: 2px solid #000; color: black; }
        body { background: white; }
        .collapse { display: block !important; height: auto !important; } 
        .q-card { break-inside: avoid; border: 1px solid #ddd; box-shadow: none; }
    }
</style>

<div class="container py-5 mt-5">
    
    <!-- 1. Header Section -->
    <div class="mt-4 report-header animate__animated animate__fadeInDown">
        <div class="row align-items-center">
            <div class="col-md-8 text-center text-md-start">
                <h2 class="font-fredoka mb-2 fw-bold" style="letter-spacing: 0.5px;">{{ $quiz->quiz_title }}</h2>
                
                <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-start gap-3 font-baloo opacity-90 mt-2">
                    <span class="badge bg-white bg-opacity-25 fw-normal px-3 py-2 rounded-pill">
                        <!-- Date comes from Assignment table -->
                        <i class="fas fa-calendar-alt me-2"></i> {{ \Carbon\Carbon::parse($assignment->date)->format('d M Y') }}
                    </span>
                    <span class="badge bg-white bg-opacity-25 fw-normal px-3 py-2 rounded-pill">
                        <i class="fas fa-user me-2"></i> {{ Auth::guard('student')->user()->student_name }}
                    </span>
                </div>

                <div class="mt-4">
                    <span class="badge bg-white text-dark font-fredoka px-4 py-2 rounded-pill shadow-sm">
                        <!-- Performance comes from Pivot table (passed as $performance) -->
                        Performance: <span style="color: var(--secondary-color); font-weight: 800;">{{ $performance }}</span>
                    </span>
                </div>
            </div>
            
            <div class="col-md-4 mt-4 mt-md-0 d-flex justify-content-center justify-content-md-end">
                <div class="score-bubble animate__animated animate__zoomIn">
                    <!-- Score comes from Pivot table (passed as $score) -->
                    <span class="score-val font-fredoka">{{ $score }}</span>
                    <span class="score-total font-fredoka">/ {{ $quiz->questions->count() }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Questions List (Accordion) -->
    <div class="animate__animated animate__fadeInUp" id="quizAccordion">
        @foreach($quiz->questions as $index => $question)
            @php
                // Get saved answer from DB
                $saved = $savedAnswers[$question->id] ?? null;
                $userVal = null;
                $isCorrect = false;

                if ($saved) {
                    $isCorrect = $saved->is_correct;
                    $userVal = $saved->option_id; 
                }
            @endphp

            <div class="q-card">
                <!-- Accordion Header: Clickable -->
                <div class="q-header" data-bs-toggle="collapse" data-bs-target="#collapseQuestion{{ $index }}" aria-expanded="false" aria-controls="collapseQuestion{{ $index }}">
                    <div class="d-flex align-items-center flex-grow-1 overflow-hidden me-3">
                        <span class="q-badge">{{ $index + 1 }}</span>
                        <!-- Question Text -->
                        <h5 class="q-title text-truncate" style="max-width: 95%;">
                            {{ $question->question_text }}
                        </h5>
                    </div>
                    
                    <div class="d-flex align-items-center">
                        @if($isCorrect)
                            <div class="status-badge status-correct">
                                <i class="fas fa-check"></i>
                            </div>
                        @else
                            <div class="status-badge status-wrong">
                                <i class="fas fa-times"></i>
                            </div>
                        @endif
                        <!-- Arrow Icon for Accordion -->
                        <i class="fas fa-chevron-down accordion-arrow ms-2"></i>
                    </div>
                </div>

                <!-- Accordion Body: Collapsible -->
                <div id="collapseQuestion{{ $index }}" class="collapse" data-bs-parent="#quizAccordion">
                    <div class="p-4" style="background-color: #fafbfb;">
                        <!-- Media Check -->
                        @if($question->question_media_path)
                            <div class="text-center mb-4">
                                <img src="{{ asset('storage/'.$question->question_media_path) }}" class="img-fluid rounded shadow-sm" style="max-height: 250px; border: 4px solid white;">
                            </div>
                        @endif

                        <!-- LOGIC SWITCH: TEXT vs RADIO -->
                        @if(in_array($question->q_type, ['txtinput', 'imginput', 'audinput']))
                            
                            <!-- === TEXT ANSWER DISPLAY === -->
                             @php
                                 $correctText = $question->options->first()->option_text ?? 'N/A';
                                 $userText = $userVal; 
                             @endphp

                            <div class="row g-0 rounded-3 overflow-hidden shadow-sm" style="border: 1px solid #eee;">
                                <!-- User Answer Column -->
                                <div class="col-md-6 border-end bg-white">
                                    <div class="text-feedback-header {{ $isCorrect ? 'text-success bg-light' : 'text-danger bg-light' }}">
                                        Your Answer
                                    </div>
                                    <div class="text-feedback-body {{ $isCorrect ? 'text-success' : 'text-danger' }}">
                                        {{ $userText ?? '(No Answer Provided)' }}
                                    </div>
                                </div>
                                <!-- Correct Answer Column -->
                                <div class="col-md-6 bg-white">
                                    <div class="text-feedback-header text-success bg-light">
                                        Correct Answer
                                    </div>
                                    <div class="text-feedback-body text-success">
                                        {{ $correctText }}
                                    </div>
                                </div>
                            </div>

                        @else
                            
                            <!-- === RADIO OPTIONS DISPLAY === -->
                            <div class="row g-3">
                                @foreach($question->options as $option)
                                    @php
                                        $styleClass = '';
                                        $icon = '';

                                        // Logic for Coloring
                                        if ($userVal == $option->id) {
                                            // User picked this
                                            if ($option->is_correct) {
                                                $styleClass = 'opt-correct';
                                                $icon = '<i class="fas fa-check-circle text-success fs-5"></i>';
                                            } else {
                                                $styleClass = 'opt-wrong';
                                                $icon = '<i class="fas fa-times-circle text-danger fs-5"></i>';
                                            }
                                        } elseif ($option->is_correct) {
                                            // Missed correct answer
                                            $styleClass = 'opt-missed'; 
                                            $icon = '<small class="text-success fw-bold"><i class="fas fa-check me-1"></i> Correct</small>';
                                        }
                                    @endphp

                                    <div class="col-md-6">
                                        <div class="option-box {{ $styleClass }} h-100">
                                            <div class="d-flex align-items-center w-100">
                                                <div class="flex-grow-1">
                                                    <span>{{ $option->option_text }}</span>
                                                    @if($option->option_media_path)
                                                        <div class="mt-2">
                                                            <img src="{{ asset('storage/'.$option->option_media_path) }}" height="60" class="rounded border">
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="ms-3">
                                                    {!! $icon !!}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- 3. Footer Actions -->
    <div class="text-center mt-5 mb-5 d-print-none">
        <a href="{{ url()->previous() }}" class="btn btn-back shadow">
            <i class="fas fa-arrow-left me-2"></i> Go Back
        </a>
    </div>

</div>
@endsection