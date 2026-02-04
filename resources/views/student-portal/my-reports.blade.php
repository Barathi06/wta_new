@extends('layouts.app')
@section('title', 'My Reports')

@section('content')

    <style>
        :root {
            --bg-gray: #f8f9fa;
            --text-muted: #6c757d;
            --primary-gradient: linear-gradient(135deg, var(--icon-bg-yellow) 0%, #d1d348 100%);
            --header-main-title: #3E2723;
            /* Dark Chocolate Brown */
            --header-sub-title: #E65100;
            /* Dark Orange */
        }

        .assignment-main-icon {
            color: var(--icon-bg-yellow);
        }

        .profile-avatar-wrapper img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #fff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .report-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            background: #fff;
            overflow: hidden;
        }

        .card-header-custom {
            display: flex;
            align-items: center;
            color: var(--dark-blue) !important;
            font-weight: 600;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f0f0f0;
            margin-bottom: 1.5rem;
        }

        .filter-bar {
            background-color: #fff;
            padding: 10px;
            border-radius: 10px;
            border: 1px solid #e9ecef;
        }

        .search-input-group .form-control {
            border-top-left-radius: 20px;
            border-bottom-left-radius: 20px;
            border: 1px solid #ced4da;
            padding-left: 1.2rem;
        }

        .search-input-group .btn {
            border-top-right-radius: 20px;
            border-bottom-right-radius: 20px;
            padding-left: 1.5rem;
            padding-right: 1.5rem;
        }

        .class-list-item {
            background-color: #ffffff;
            border-radius: 12px;
            margin-bottom: 1rem;
            border: 1px solid #e9ecef;
            border-left: 5px solid var(--primary-color);
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            padding: 1.25rem;
            position: relative;
        }

        .class-list-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            border-left-color: var(--secondary-color);
        }

        .date-box {
            min-width: 90px;
            text-align: center;
            padding-right: 1.5rem;
            border-right: 1px solid #eee;
            margin-right: 1.5rem;
        }

        .date-box .day {
            font-size: 1.1rem;
            font-weight: 700;
            color: #333;
            line-height: 1.2;
        }

        .date-box .time {
            font-size: 0.8rem;
            color: var(--primary-color);
            font-weight: 600;
            margin-top: 4px;
            display: block;
        }

        .content-box h6 {
            color: #495057;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .action-icon-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #f8f9fa;
            transition: all 0.2s;
            margin-left: 0.5rem;
            text-decoration: none;
        }

        .action-icon-btn:hover {
            background-color: #e9ecef;
            transform: scale(1.1);
        }

        @media (max-width: 768px) {
            .class-list-item {
                flex-direction: column;
                align-items: flex-start !important;
            }

            .date-box {
                display: flex;
                align-items: center;
                justify-content: space-between;
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #eee;
                margin-right: 0;
                padding-right: 0;
                padding-bottom: 0.75rem;
                margin-bottom: 0.75rem;
                text-align: left;
            }

            .date-box .time {
                margin-top: 0;
            }

            .actions-wrapper {
                margin-top: 1rem;
                width: 100%;
                display: flex;
                justify-content: space-between;
                align-items: center;
                border-top: 1px dashed #eee;
                padding-top: 1rem;
            }

            .badges-container {
                margin-bottom: 0.5rem;
            }

        }
    </style>

    <div class="hero-header mb-5">
        <!-- Floating icons updated to fit the Assignment theme (Book, Clock, Pencil) -->
        <i class="fas fa-file-alt floating-shape" style="top: 15%; left: 8%; font-size: 80px;"></i>
        <i class="fas fa-chart-line floating-shape"
            style="bottom: 20%; right: 15%; font-size: 40px; animation-delay: 1s;"></i>
        <i class="fas fa-graduation-cap floating-shape"
            style="top: 20%; right: 40%; font-size: 50px; animation-delay: 2s;"></i>

        <div class="header-content">
            <div class="header-text-box">
                <a href="{{ route('dashboard') }}" class="back-btn">
                    <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                </a>
                <div class="title-wrapper">
                    <div class="assignment-main-icon">
                        <!-- Icon updated to Clipboard List -->
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div>
                        <!-- Title and Subtitle updated -->
                        <h5 class="main-title">Academic Progress</h5>
                        <p class="sub-title">Track your class history, grades, and milestones.</p>
                    </div>
                </div>
            </div>

            <div class="mascot-area">
                <div class="chat-bubble">
                    <!-- Mascot Message updated -->
                    <h6 style="color:#23a6d5; font-weight:800; margin-bottom:5px;">Great work! 🌟</h6>
                    <p style="margin:0; font-size:0.9rem; color:#555;">
                        Way to go, <b>{{ Auth::user()->student_name }}</b>! Look through your reports below to see how much
                        you've grown.
                    </p>
                </div>
                <img src="{{ asset('student-portal/demo.png') }}" alt="Mascot" class="mascot-image">
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <section class="card report-card fade-left mx-5">
        <div class="card-body p-4">

            <div class="card-header-custom">
                <i class="fas fa-history me-2 fs-4"></i>
                <h4 class="m-0">Previous Class Details</h4>
            </div>

            <!-- Filter Bar -->
            <div class="row align-items-center mb-4 filter-bar mx-1">
                <div class="col-md-5 col-lg-4 mb-3 mb-md-0">
                    <form action="{{ url('/student/my-reports') }}" method="GET" class="d-flex align-items-center">
                        <label for="perPage"
                            class="form-label me-2 mb-0 fw-bold text-muted small text-uppercase">Show:</label>
                        <select name="perPage" id="perPage" class="form-select form-select-sm me-2 shadow-sm"
                            style="width: 80px;" onchange="this.form.submit()">
                            <option value="10" {{ request('perPage', 10) == 10 ? 'selected' : '' }}>10</option>
                            <option value="25" {{ request('perPage') == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ request('perPage') == 50 ? 'selected' : '' }}>50</option>
                        </select>
                        <span class="text-muted small">entries</span>
                    </form>
                </div>
                <div class="col-md-7 col-lg-8">
                    <form action="{{ url('/student/my-reports') }}" method="GET" class="d-flex justify-content-md-end">
                        <div class="input-group search-input-group" style="max-width: 350px; width:100%;">
                            <input type="text" name="search" class="form-control shadow-sm"
                                placeholder="Search by teacher name..." value="{{ request('search') }}">
                            <button class="btn btn-primary shadow-sm" type="submit"><i class="fas fa-search"></i></button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- List of Classes -->
            <div class="list-group list-group-flush mt-2">
                @forelse ($previousClasses as $class)
                    <div class="class-list-item d-flex justify-content-between align-items-center">

                        <div class="date-box">
                            <div class="day">{{ \Carbon\Carbon::parse($class->date)->format('d M Y') }}</div>
                            <small class="time">
                                {{ \Carbon\Carbon::parse($class->start_time)->format('h:i A') }} -
                                {{ \Carbon\Carbon::parse($class->end_time)->format('h:i A') }}
                            </small>
                        </div>

                        <div class="content-box flex-grow-1">
                            <h6 class="mb-2"><span class="text-muted fw-light">Teacher:</span>
                                {{ $class->teacher_name }}</h6>
                            <div class="badges-container">
                                <span
                                    class="badge rounded-pill me-1 text-capitalize
                                            @if ($class->status == 'taken') bg-success-subtle text-success-emphasis
                                            @elseif($class->status == 'rescheduled') bg-warning-subtle text-warning-emphasis
                                            @elseif($class->status == 'cancelled') bg-danger-subtle text-danger-emphasis
                                            @else bg-secondary-subtle text-secondary-emphasis @endif">
                                    {{ $class->status }}
                                </span>
                                <span
                                    class="badge bg-info-subtle text-info-emphasis rounded-pill">{{ $class->class_type ?? 'Regular' }}</span>
                            </div>
                        </div>

                        <div class="actions-wrapper d-flex align-items-center">
                            <!-- Class Details Icon -->
                            <a href="#" class="action-icon-btn details-modal-trigger" data-bs-toggle="modal"
                                data-bs-target="#detailsModal" data-modal-title="Class Details"
                                data-status="{{ $class->status }}" data-class-type="{{ $class->class_type }}"
                                data-student-id="{{ $class->student_id }}"
                                data-student-name="{{ Auth::user()->student_name }}"
                                data-class-date="{{ \Carbon\Carbon::parse($class->date)->format('l, d-m-Y') }}"
                                data-staff-name="{{ $class->teacher_name }}"
                                data-slot-time="{{ \Carbon\Carbon::parse($class->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($class->end_time)->format('h:i A') }}"
                                data-subject="{{ $class->title ?? 'N/A' }}"
                                @php $isTakenRegularClass = ($class->status === 'taken' && !in_array($class->class_type, ['தேர்வு', 'ஆண்டுத் தேர்வு', 'மாற்று தேர்வு', 'மாற்று ஆண்டுத் தேர்வு'])); @endphp
                                data-api-endpoint="{{ $isTakenRegularClass ? url('/api/syllabus-data/syllabus-report/timetable/' . $class->id . '/details') : url('/api/syllabus-data/timetable/' . $class->id . '/details') }}"
                                data-class-held-status="{{ $class->class_held_status ?? 'N/A' }}"
                                data-reason-not-held="{{ $class->reason_not_held ?? '' }}"
                                data-rescheduled-date="{{ $class->rescheduled_date ?? '' }}"
                                data-homework-status="{{ $class->homework_status ?? 'No' }}"
                                data-quiz-status="{{ $class->quiz_status ?? 'No' }}"
                                data-rating="{{ $class->rating ?? 0 }}"
                                @if ($class->examDetail) data-question-paper-path="{{ asset('storage/' . $class->examDetail->question_paper_path) }}"
                                            data-answersheet-path="{{ asset('storage/' . $class->examDetail->answersheet_path) }}"
                                            data-exam-valuation-teacher="{{ $class->examDetail->exam_valuation_teacher }}"
                                            data-performance="{{ $class->examDetail->performance }}"
                                            data-exam-rating="{{ $class->examDetail->rating }}" @endif
                                data-bs-toggle="tooltip" title="View Class Details">
                                <i class="fas fa-info-circle fs-5" style="color: var(--dark-blue);"></i>
                            </a>

                            @php
                                $hideHomeworkTypes = [
                                    'தேர்வு',
                                    'ஆண்டுத் தேர்வு',
                                    'மாற்றுத் தேர்வு',
                                    'மாற்று ஆண்டுத் தேர்வு',
                                ];
                                $shouldHideHomework = in_array($class->class_type, $hideHomeworkTypes);
                                $hwStatus = $class->homework_status;
                                $notAssignedReason = $class->homework_reason;
                                $homework = $class->homework;
                                $instructions = $homework ? $homework->custom_instructions : '';
                                $isCompleted = $homework ? $homework->is_completed : 0;
                                $rating = $homework ? $homework->rating : 0;
                                $performance = $homework ? $homework->performance : '';
                                $studentReason = $homework ? $homework->reason_for_incomplete : '';
                                $teacherNotes = $homework ? $homework->notes : '';
                                $materialsJson = $class->homework_materials_json ?? '[]';

                                $classDateObj = \Carbon\Carbon::parse($class->date);
                                $dueDateObj = $classDateObj->copy()->addWeeks(2);
                                $reminderDateObj = $dueDateObj->copy()->subDays(2);
                                $displayClassDate = $classDateObj->format('d M Y');
                                $displayDueDate = $dueDateObj->format('d M Y');
                                $displayReminderDate = $reminderDateObj->format('d M Y');
                            @endphp

                            @if (!$shouldHideHomework)
                                <a href="#" class="action-icon-btn homework-modal-trigger" data-bs-toggle="modal"
                                    data-bs-target="#homeworkModal" data-hw-status="{{ $hwStatus }}"
                                    data-class-date="{{ $displayClassDate }}"
                                    data-not-assigned-reason="{{ $notAssignedReason }}"
                                    data-instructions="{{ $instructions }}" data-due-date="{{ $displayDueDate }}"
                                    data-reminder-date="{{ $displayReminderDate }}"
                                    data-materials='{{ $materialsJson }}' data-is-completed="{{ $isCompleted }}"
                                    data-upload-url="{{ $class->homework ? route('student.homework.upload', $class->homework->id) : '#' }}"
                                    data-rating="{{ $rating }}" data-performance="{{ $performance }}"
                                    data-student-reason="{{ $studentReason }}" data-teacher-notes="{{ $teacherNotes }}"
                                    data-corrected-image="{{ $class->corrected_image_url }}" data-bs-toggle="tooltip"
                                    title="View Homework">
                                    @if ($hwStatus == 'yes' || $class->status == 'pending_assignment')
                                        <i class="fas fa-book-open fs-5" style="color: var(--secondary-color);"></i>
                                    @else
                                        <i class="fas fa-times-circle fs-5" style="color: #ccc;"></i>
                                    @endif
                                </a>
                            @endif

                            <!-- QUIZ LOGIC -->
                            @php
                                $hideQuizTypes = [
                                    'தேர்வு',
                                    'ஆண்டுத் தேர்வு',
                                    'மாற்றுத் தேர்வு',
                                    'மாற்று ஆண்டுத் தேர்வு',
                                ];
                                $shouldHideQuiz = in_array($class->class_type, $hideQuizTypes);

                                // Update JSON to include reminder_date if not present (though usually handled in controller, we force it here)
                                $quizRaw = $class->quiz_json ?? json_encode(['has_quiz' => false]);
                                $quizObj = json_decode($quizRaw, true);

                                if (isset($quizObj['has_quiz']) && $quizObj['has_quiz']) {
                                    $quizObj['reminder_date'] = $reminderDateObj->format('d M, Y'); // Add reminder date
                                    $quizObj['due_date'] = $dueDateObj->format('d M, Y');
                                    $quizObj['date'] = $displayClassDate;
                                }
                                $finalQuizJson = json_encode($quizObj);
                            @endphp

                            @if (!$shouldHideQuiz)
                                <a href="#" class="action-icon-btn quiz-modal-trigger ms-2" data-bs-toggle="modal"
                                    data-bs-target="#quizModal" data-quiz-details='{{ $finalQuizJson }}'
                                    data-bs-toggle="tooltip" title="View Quiz Details">
                                    @if ($quizObj['has_quiz'] ?? false)
                                        @if (($quizObj['status'] ?? '') == 'submitted' || ($quizObj['status'] ?? '') == 'graded')
                                            <i class="fas fa-clipboard-check fs-5"
                                                style="color: var(--primary-color);"></i>
                                        @else
                                            <i class="fas fa-clipboard-list fs-5"
                                                style="color: var(--primary-color);"></i>
                                        @endif
                                    @else
                                        <i class="fas fa-times-circle fs-5" style="color: #ccc;"></i>
                                    @endif
                                </a>
                            @endif

                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="fas fa-folder-open fa-3x text-muted mb-3 opacity-50"></i>
                        <p class="text-muted fw-bold mb-0">No class records found matching your criteria.</p>
                        <a href="{{ url('/student/my-reports') }}" class="btn btn-link btn-sm">Clear Filters</a>
                    </div>
                @endforelse
            </div>

            <div class="mt-4">
                @include('layouts.partials.site-pagination')
            </div>
        </div>
    </section>


    @include('layouts.partials.class-details-modal')
    @include('layouts.partials.homework-modal')
    <!-- This now points to our shared file -->
    @include('layouts.partials.quiz-modal')

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })

            const detailsModal = document.getElementById('detailsModal');
            if (detailsModal) {
                detailsModal.addEventListener('show.bs.modal', function(event) {
                    const trigger = event.relatedTarget;
                    const data = trigger.dataset;
                    const rescheduleContainer = detailsModal.querySelector('#modalRescheduleReason');
                    const rescheduleText = detailsModal.querySelector('#rescheduleReasonText');
                    if (rescheduleContainer && rescheduleText) {
                        rescheduleContainer.style.display = 'none';
                        rescheduleText.textContent = '';
                        if (data.status && data.status.toLowerCase() === 'rescheduled' && data
                            .rescheduleReason) {
                            rescheduleText.textContent = data.rescheduleReason;
                            rescheduleContainer.style.display = 'block';
                        }
                    }
                });
            }
        });
    </script>
@endpush
