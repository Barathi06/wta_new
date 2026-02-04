@extends('layouts.admin')

@section('content')
<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">
            @if($selectedQuiz)
                Quiz Result: {{ $selectedQuiz->quiz_title }}
            @else
                Manage Quiz Assignment
            @endif
        </h4>
        <ul class="breadcrumbs">
            <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('quiz-assignments.index') }}">Assignments</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            @if($selectedQuiz)
                <li class="nav-item"><a href="{{ route('quiz-assignments.showResult', $quizAssignment->id) }}">Quiz List</a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item">Result Detail</li>
            @else
                <li class="nav-item">Dashboard</li>
            @endif
        </ul>
    </div>

    <div class="container-fluid">
        
        {{-- Common Header --}}
        <div class="card mb-4 border-0 shadow-sm">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <small class="text-muted text-uppercase fw-bold">Student Name</small>
                        <p class="fw-bold fs-5 mb-0">{{ $quizAssignment->student->student_name ?? 'N/A' }}</p>
                        <small class="text-muted">{{ $quizAssignment->student->student_id ?? '' }}</small>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted text-uppercase fw-bold">Assigned Date</small>
                        <p class="fw-bold fs-5 mb-0">{{ \Carbon\Carbon::parse($quizAssignment->date)->format('d M Y') }}</p>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted text-uppercase fw-bold">Progress</small><br>
                        @php
                            // Calculate simple progress based on pivot statuses
                            $total = $quizAssignment->quizzes->count();
                            $completed = $quizAssignment->quizzes->where('pivot.status', 'graded')->count();
                            $incomplete = $quizAssignment->quizzes->where('pivot.status', 'incomplete')->count();
                        @endphp
                        
                        @if($total == ($completed + $incomplete) && $total > 0)
                            <span class="badge bg-success">Completed</span>
                        @else
                            <span class="badge bg-warning text-dark">In Progress ({{ $completed }}/{{ $total }})</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- ========================================================= --}}
        {{-- SCREEN 2: INDIVIDUAL QUIZ RESULT DETAIL (If Selected)     --}}
        {{-- ========================================================= --}}
        @if($selectedQuiz)
            
            <div class="d-flex justify-content-between mb-3">
                <a href="{{ route('quiz-assignments.showResult', $quizAssignment->id) }}" class="btn btn-outline-secondary rounded-pill">
                    <i class="fas fa-arrow-left me-2"></i> Back to Quiz List
                </a>
            </div>

            <!-- SCORE CARD FOR THIS QUIZ -->
            <div class="card shadow-sm border-left-primary mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h3 class="fw-bold text-dark mb-0">{{ $selectedQuiz->quiz_title }}</h3>
                            <p class="text-muted mb-0">Total Questions: {{ $totalQuestions }}</p>
                        </div>
                        <div class="col-md-4 text-end">
                            {{-- Get Score from PIVOT, passed via Controller or accessed via Relation --}}
                            @php
                                // Ensure we get the score from the pivot table for this specific quiz
                                $pivotData = $quizAssignment->quizzes->find($selectedQuiz->id)->pivot;
                            @endphp
                            
                            <h1 class="display-4 fw-bold {{ $pivotData->score >= ($totalQuestions/2) ? 'text-success' : 'text-danger' }} mb-0">
                                {{ $pivotData->score ?? 0 }} <span class="fs-4 text-muted">/ {{ $totalQuestions }}</span>
                            </h1>
                            <span class="badge {{ $pivotData->score >= ($totalQuestions/2) ? 'bg-success' : 'bg-danger' }} fs-6 mt-2">
                                {{ $pivotData->performance ?? 'Graded' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- QUESTIONS LIST -->
            <div class="row">
                <div class="col-12">
                    @foreach($selectedQuiz->questions as $index => $question)
                        @php
                            $saved = $studentAnswers[$question->id] ?? null; 
                            $userOptId = $saved ? $saved->option_id : null;
                            $userTextAns = null; // For text inputs if you have them
                        @endphp

                        <div class="card mb-3 shadow-sm border-0">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 fw-bold text-secondary">Q{{ $index + 1 }}. {{ $question->question_text }}</h5>
                                
                                @if($saved && $saved->is_correct)
                                    <span class="badge bg-success"><i class="fas fa-check"></i> Correct</span>
                                @elseif($saved && !$saved->is_correct)
                                    <span class="badge bg-danger"><i class="fas fa-times"></i> Wrong</span>
                                @else
                                    <span class="badge bg-secondary">Skipped</span>
                                @endif
                            </div>

                            <div class="card-body">
                                @if($question->question_media_path)
                                    <div class="mb-3 text-center">
                                        <img src="{{ asset('storage/' . $question->question_media_path) }}" 
                                             class="img-fluid rounded border shadow-sm" style="max-height: 200px;">
                                    </div>
                                @endif

                                <div class="row g-2">
                                    @foreach($question->options as $option)
                                        @php
                                            $cardClass = 'bg-white border'; 
                                            $icon = '';
                                            $textColor = 'text-dark';

                                            // Logic for highlighting
                                            if($option->is_correct) {
                                                $cardClass = 'bg-success-subtle border-success'; // Bootstrap 5.3 helper or custom CSS
                                                if(!str_contains($cardClass, 'subtle')) $cardClass = 'bg-success text-white'; // Fallback
                                                $textColor = 'text-success-emphasis';
                                                $icon = '<i class="fas fa-check-circle float-end text-success"></i>';
                                            }
                                            
                                            if($userOptId == $option->id) {
                                                if($option->is_correct) {
                                                    $icon = '<i class="fas fa-check-circle float-end"></i> <span class="badge bg-success float-end me-2">Student</span>';
                                                    $cardClass = 'bg-success text-white'; 
                                                    $textColor = 'text-white';
                                                } else {
                                                    $cardClass = 'bg-danger text-white';
                                                    $textColor = 'text-white';
                                                    $icon = '<i class="fas fa-times-circle float-end"></i> <span class="badge bg-light text-danger float-end me-2">Student</span>';
                                                }
                                            }
                                        @endphp
                                        <div class="col-md-6">
                                            <div class="p-3 rounded {{ $cardClass }}">
                                                <div class="{{ $textColor }}">
                                                    {!! $icon !!}
                                                    <strong>{{ $option->option_text }}</strong>
                                                </div>
                                                @if($option->option_media_path)
                                                    <div class="mt-2 bg-white p-1 rounded d-inline-block">
                                                        <img src="{{ asset('storage/' . $option->option_media_path) }}" style="height: 60px; object-fit:contain;">
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        {{-- ========================================================= --}}
        {{-- SCREEN 1: LIST OF QUIZZES (Dashboard)                     --}}
        {{-- ========================================================= --}}
        @else

            <h4 class="mb-3 fw-bold text-secondary">Included Quizzes</h4>
            <div class="row">
                @foreach($quizAssignment->quizzes as $quiz)
                    @php
                        // Access Pivot Data directly
                        $status = $quiz->pivot->status; // graded, incomplete, pending
                        $score = $quiz->pivot->score;
                        $questionsCount = $quiz->questions->count();
                        $reason = $quiz->pivot->reason_for_incomplete;
                    @endphp

                    <div class="col-md-4 mb-4">
                        <div class="card card-stats card-round h-100 shadow-sm 
                            {{ $status == 'graded' ? 'border-success' : ($status == 'incomplete' ? 'border-danger' : 'border-warning') }}" 
                            style="border-top-width: 4px;">
                            
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-icon">
                                        <div class="icon-big text-center 
                                            {{ $status == 'graded' ? 'icon-success' : ($status == 'incomplete' ? 'icon-danger' : 'icon-warning') }} bubble-shadow-small">
                                            @if($quiz->thumb_image)
                                                <img src="{{ asset('storage/' . $quiz->thumb_image) }}" class="rounded-circle" style="width:50px; height:50px; object-fit:cover;">
                                            @else
                                                <i class="fas fa-book-open"></i>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col col-stats ms-3 ms-sm-0">
                                        <div class="numbers">
                                            <p class="card-category text-truncate" title="{{ $quiz->quiz_title }}">{{ $quiz->quiz_title }}</p>
                                            
                                            {{-- CASE 1: GRADED --}}
                                            @if($status == 'graded')
                                                <h4 class="card-title text-success">
                                                    {{ $score }} / {{ $questionsCount }}
                                                </h4>
                                                <a href="{{ route('quiz-assignments.showResult', ['id' => $quizAssignment->id, 'quiz_id' => $quiz->id]) }}" 
                                                   class="btn btn-sm btn-outline-success mt-2">
                                                   View Result <i class="fas fa-arrow-right ms-1"></i>
                                                </a>

                                            {{-- CASE 2: INCOMPLETE --}}
                                            @elseif($status == 'incomplete')
                                                <h4 class="card-title text-danger">Incomplete</h4>
                                                <div class="alert alert-danger p-2 mt-2 mb-0" style="font-size: 0.8rem;">
                                                    <i class="fas fa-info-circle"></i> 
                                                    {{ Str::limit($reason, 40) }}
                                                </div>
                                                {{-- Optional: Allow editing reason again --}}
                                                <button class="btn btn-link btn-xs text-danger p-0 mt-1" 
                                                        onclick="openIncompleteModal({{ $quizAssignment->id }}, {{ $quiz->id }}, '{{ addslashes($reason) }}')">
                                                    Edit Reason
                                                </button>

                                            {{-- CASE 3: PENDING --}}
                                            @else
                                                <h4 class="card-title text-warning">Pending</h4>
                                                <p class="text-muted small mb-2">Not attempted yet</p>
                                                
                                                <button type="button" class="btn btn-sm btn-danger w-100" 
                                                        onclick="openIncompleteModal({{ $quizAssignment->id }}, {{ $quiz->id }})">
                                                    <i class="fas fa-user-times me-1"></i> Mark Incomplete
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        @endif

    </div>
</div>

{{-- MODAL FOR MARKING INCOMPLETE --}}
<div class="modal fade" id="incompleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        {{-- Make sure this route exists in your web.php --}}
        <form action="{{ route('quiz-assignments.mark_incomplete') }}" method="POST">
            @csrf
            <input type="hidden" name="assignment_id" id="modal_assign_id">
            <input type="hidden" name="quiz_id" id="modal_quiz_id">
            
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="fas fa-exclamation-triangle me-2"></i> Mark Quiz as Incomplete</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted">Since the student has not attempted this quiz, you can mark it as incomplete. Please provide a reason.</p>
                    
                    <div class="form-group p-0">
                        <label class="form-label fw-bold">Reason <span class="text-danger">*</span></label>
                        <textarea name="reason" id="modal_reason" class="form-control" rows="3" required placeholder="e.g. Absent, Technical Issue, Left Early..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Save Status</button>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openIncompleteModal(assignId, quizId, existingReason = '') {
        // Set hidden inputs
        document.getElementById('modal_assign_id').value = assignId;
        document.getElementById('modal_quiz_id').value = quizId;
        
        // If editing, pre-fill reason
        document.getElementById('modal_reason').value = existingReason;

        // Show Modal
        var myModal = new bootstrap.Modal(document.getElementById('incompleteModal'));
        myModal.show();
    }
</script>
@endpush

@endsection