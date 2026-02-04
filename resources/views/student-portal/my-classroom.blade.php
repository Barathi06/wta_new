@extends('layouts.app')
@section('title', 'My Classroom')
@section('content')
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, var(--icon-bg-teal) 0%, #48d389 100%);
            --header-main-title: #FFFFFF; /* White */
            --header-sub-title:  #E0F2F1; /* Very Light Teal */
        }

        .assignment-main-icon {
            color: var(--icon-bg-teal);
        }

        /* Dashboard Stat Cards */
        .dashboard-stat-card {
            background: #ffffff;
            border-radius: 18px !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
            /* Very soft shadow */
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .dashboard-stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
        }

        /* Icon Containers */
        .icon-box {
            width: 60px;
            height: 60px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        /* Color Themes */
        .bg-soft-teal {
            background-color: #e6f7f4;
            color: #10b981;
        }

        .bg-soft-orange {
            background-color: #fff7ed;
            color: #f97316;
        }

        .bg-soft-indigo {
            background-color: #eef2ff;
            color: #6366f1;
        }

        .bg-teal {
            background-color: #10b981;
        }

        .bg-orange {
            background-color: #f97316;
        }

        .bg-indigo {
            background-color: #6366f1;
        }

        /* Typography */
        .stat-label {
            font-size: 0.85rem;
            font-weight: 700;
            color: #64748b;
            /* Cool slate gray */
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .stat-value {
            font-size: 2.2rem;
            font-weight: 800;
            color: #1e293b;
        }

        .stat-unit {
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* Indicator Bar at the bottom */
        .status-bar {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 4px;
            opacity: 0.6;
        }
    </style>

    <div class="hero-header mb-5">
        <!-- Floating icons updated to fit the Assignment theme (Book, Clock, Pencil) -->
        <i class="fas fa-apple-alt floating-shape" style="top: 15%; left: 8%; font-size: 80px;"></i>
        <i class="fas fa-book-reader floating-shape"
            style="bottom: 20%; right: 15%; font-size: 40px; animation-delay: 1s;"></i>
        <i class="fas fa-chalkboard floating-shape"
            style="top: 20%; right: 40%; font-size: 50px; animation-delay: 2s;"></i>

        <div class="header-content">
            <div class="header-text-box">
                <a href="{{ route('dashboard') }}" class="back-btn">
                    <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                </a>
                <div class="title-wrapper">
                    <div class="assignment-main-icon">
                        <!-- Icon updated to Clipboard List -->
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <div>
                        <!-- Title and Subtitle updated -->
                        <h5 class="main-title">My Classroom</h5>
                        <p class="sub-title">Your central hub for learning, lessons, and growth.</p>
                    </div>
                </div>
            </div>

            <div class="mascot-area">
                <div class="chat-bubble">
                    <!-- Mascot Message updated -->
                    <h6 style="color:#23a6d5; font-weight:800; margin-bottom:5px;">Welcome back! 🎓</h6>
                    <p style="margin:0; font-size:0.9rem; color:#555;">
                        Hello <b>{{ Auth::user()->student_name }}</b>! Your schedule and tasks are all set for a great day.
                    </p>
                </div>
                <img src="{{ asset('student-portal/demo.png') }}" alt="Mascot" class="mascot-image">
            </div>
        </div>
    </div>

    <section class="row mb-5 mx-5 px-lg-5">
        <!-- Today's Classes -->
        <div class="col-md-4 mb-4">
            <div class="card dashboard-stat-card h-100 border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box bg-soft-teal">
                        <i class="fas fa-calendar"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="stat-label">Today's Classes</h6>
                        <div class="d-flex align-items-baseline">
                            <h2 class="stat-value mb-0">{{ $todaysClasses->count() }}</h2>
                            <span class="stat-unit ms-2 text-muted">Sessions</span>
                        </div>
                    </div>
                </div>
                <div class="status-bar bg-teal"></div>
            </div>
        </div>

        <!-- Pending Homework -->
        <div class="col-md-4 mb-4">
            <div class="card dashboard-stat-card h-100 border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box bg-soft-orange">
                        <i class="fas fa-pencil-alt"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="stat-label">Pending Homework</h6>
                        <div class="d-flex align-items-baseline">
                            <h2 class="stat-value mb-0">{{ $pendingHomeworks->count() }}</h2>
                            <span class="stat-unit ms-2 text-muted">Tasks</span>
                        </div>
                    </div>
                </div>
                <div class="status-bar bg-orange"></div>
            </div>
        </div>

        <!-- Pending Quizzes -->
        <div class="col-md-4 mb-4">
            <div class="card dashboard-stat-card h-100 border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box bg-soft-indigo">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="stat-label">Pending Quizzes</h6>
                        <div class="d-flex align-items-baseline">
                            <h2 class="stat-value mb-0">{{ $pendingQuizzes->count() }}</h2>
                            <span class="stat-unit ms-2 text-muted">Quizzes</span>
                        </div>
                    </div>
                </div>
                <div class="status-bar bg-indigo"></div>
            </div>
        </div>
    </section>
    <!-- Main Content Grid -->
    <section class="row mx-5 navigation-cards-grid">
        <!-- Left Column: Today's & Upcoming Classes -->
        <div class="col-lg-7 col-12">
            <h3 class="section-header"><i class="fas fa-clock me-2"></i>Today's Schedule</h3>
            @forelse ($todaysClasses as $class)
                <div
                    class="class-card d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center p-3 gap-3 mb-3">
                    <div>
                        <div class="class-time">
                            {{ \Carbon\Carbon::parse($class->start_time)->format('h:i A') }} -
                            {{ \Carbon\Carbon::parse($class->end_time)->format('h:i A') }}
                        </div>
                        <div class="teacher-name">{{ $class->teacher_name }}</div>
                    </div>
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <span
                            class="badge bg-info-subtle border border-info-subtle text-info-emphasis rounded-pill text-capitalize">
                            {{ $class->status }}
                        </span>

                        <span
                            class="badge bg-secondary-subtle border border-secondary-subtle text-secondary-emphasis rounded-pill">
                            {{ $class->class_type ?? 'Regular' }}
                        </span>

                        <a href="#" class="details-modal-trigger ms-2" data-bs-toggle="modal"
                            data-bs-target="#detailsModal" data-modal-title="Past Class Details"
                            data-status="{{ $class->status }}" data-class-type="{{ $class->class_type }}"
                            data-student-id="{{ $class->student_id }}"
                            data-student-name="{{ Auth::user()->student_name }}"
                            data-class-date="{{ \Carbon\Carbon::parse($class->date)->format('l, d-m-Y') }}"
                            data-staff-name="{{ $class->teacher_name }}"
                            data-slot-time="{{ \Carbon\Carbon::parse($class->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($class->end_time)->format('h:i A') }}"
                            data-subject="{{ $class->title ?? 'N/A' }}"
                            @php
$isTakenRegularClass = ($class->status === 'taken' && !in_array($class->class_type, ['தேர்வு', 'ஆண்டுத் தேர்வு', 'மாற்று தேர்வு', 'மாற்று ஆண்டுத் தேர்வு'])); @endphp
                            data-api-endpoint="{{ $isTakenRegularClass ? url('/api/syllabus-data/syllabus-report/timetable/' . $class->id . '/details') : url('/api/syllabus-data/timetable/' . $class->id . '/details') }}"
                            data-class-held-status="{{ $class->class_held_status ?? 'N/A' }}"
                            data-reason-not-held="{{ $class->reason_not_held ?? '' }}"
                            data-rescheduled-date="{{ $class->rescheduled_date ?? '' }}"
                            data-homework-status="{{ $class->homework_status ?? 'No' }}"
                            data-quiz-status="{{ $class->quiz_status ?? 'No' }}" data-rating="{{ $class->rating ?? 0 }}"
                            @if ($class->examDetail) data-question-paper-path="{{ asset('storage/' . $class->examDetail->question_paper_path) }}"
                        data-answersheet-path="{{ asset('storage/' . $class->examDetail->answersheet_path) }}"
                        data-exam-valuation-teacher="{{ $class->examDetail->exam_valuation_teacher }}"
                        data-performance="{{ $class->examDetail->performance }}"
                        data-exam-rating="{{ $class->examDetail->rating }}" @endif
                            data-bs-toggle="tooltip" title="View Details">
                            <i class="fas fa-info-circle fs-5" style="color: var(--primary-color);"></i>
                        </a>
                    </div>
                </div>
            @empty
                <p class="text-white">No classes scheduled for today.</p>
            @endforelse

            <hr class="my-5">
            <h3 class="section-header"><i class="fas fa-calendar-alt me-2"></i>Upcoming Classes</h3>
            <ul class="list-group list-group-flush mb-5">
                @forelse ($upcomingClasses as $class)
                    <li
                        class="list-group-item d-flex flex-column flex-md-row justify-content-between align-items-center p-3 gap-3">

                        {{-- 1. Date and Time Section --}}
                        {{-- FIX: Added 'flex-shrink-0' and a min-width style to stop the text from stacking vertically --}}
                        <div class="d-flex flex-column flex-shrink-0 text-start"
                            style="min-width: 140px; color: var(--secondary-color) !important;">
                            <div class="fw-bold">
                                {{ \Carbon\Carbon::parse($class->date)->format('d M Y') }}
                            </div>
                            <small class="text-muted" style="color: var(--primary-color) !important;">
                                {{ \Carbon\Carbon::parse($class->start_time)->format('h:i A') }} -
                                {{ \Carbon\Carbon::parse($class->end_time)->format('h:i A') }}
                            </small>
                        </div>

                        {{-- 2. Teacher Name Section --}}
                        {{-- FIX: Added 'text-md-start' and width-100 to align correctly --}}
                        <div class="flex-grow-1 w-100 text-center text-md-start">
                            <h6 class="text-muted mb-0">Teacher: {{ $class->teacher_name }}</h6>
                        </div>

                        {{-- 3. Badges and Action Icon Section --}}
                        {{-- FIX: flex-nowrap keeps them in one line, ms-auto pushes them to the right on desktop --}}
                        <div
                            class="d-flex align-items-center justify-content-center justify-content-md-end flex-nowrap gap-2 flex-shrink-0">
                            <span
                                class="badge bg-info-subtle border border-info-subtle text-info-emphasis rounded-pill text-capitalize">
                                {{ $class->status }}
                            </span>

                            <span
                                class="badge bg-secondary-subtle border border-secondary-subtle text-secondary-emphasis rounded-pill">
                                {{ $class->class_type ?? 'Regular' }}
                            </span>

                            <a href="#" class="details-modal-trigger ms-2" data-bs-toggle="modal"
                                data-bs-target="#detailsModal" data-modal-title="Past Class Details"
                                data-status="{{ $class->status }}" data-class-type="{{ $class->class_type }}"
                                data-student-id="{{ $class->student_id }}"
                                data-student-name="{{ Auth::user()->student_name }}"
                                data-class-date="{{ \Carbon\Carbon::parse($class->date)->format('l, d-m-Y') }}"
                                data-staff-name="{{ $class->teacher_name }}"
                                data-slot-time="{{ \Carbon\Carbon::parse($class->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($class->end_time)->format('h:i A') }}"
                                data-subject="{{ $class->title ?? 'N/A' }}"
                                @php
$isTakenRegularClass = ($class->status === 'taken' && !in_array($class->class_type, ['தேர்வு', 'ஆண்டுத் தேர்வு', 'மாற்று தேர்வு', 'மாற்று ஆண்டுத் தேர்வு'])); @endphp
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
                                data-bs-toggle="tooltip" title="View Details">
                                <i class="fas fa-info-circle fs-5" style="color: var(--primary-color);"></i>
                            </a>
                        </div>
                    </li>
                @empty
                    <p class="text-white mb-0">No upcoming classes scheduled.</p>
                @endforelse
            </ul>
        </div>

        <!-- Right Column: Tasks & Reports (Content remains the same) -->
        <div class="col-lg-5 col-12">
            <style>
                /* Main Container Styling */
                .tasks-main-card {
                    border: none;
                    border-radius: 20px;
                    background: #ffffff;
                    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
                    overflow: hidden;
                    height: fit-content;
                }

                .section-header-area {
                    padding: 20px 25px;
                    background: #fff;
                    border-bottom: 1px solid #f1f5f9;
                }

                /* Custom Accordion Button */
                .custom-accordion .accordion-button {
                    padding: 15px 20px;
                    font-weight: 700;
                    color: #334155;
                    background-color: #f8fafc;
                    border: none;
                    box-shadow: none !important;
                }

                .custom-accordion .accordion-button:not(.collapsed) {
                    background-color: #fff;
                    color: var(--primary-color, var(--secondary-color));
                    border-bottom: 1px solid #f1f5f9;
                }

                .custom-accordion .accordion-item {
                    border: 1px solid #f1f5f9;
                    margin-bottom: 10px;
                    border-radius: 12px !important;
                    overflow: hidden;
                }

                /* Scrollable Area - Content உயரம் அதிகமானால் scroll தோன்றும் */
                .scrollable-task-list {
                    max-height: 450px;
                    overflow-y: auto;
                    padding-right: 10px;
                    padding-bottom: 10px;
                }

                /* Custom Scrollbar */
                .scrollable-task-list::-webkit-scrollbar {
                    width: 5px;
                }

                .scrollable-task-list::-webkit-scrollbar-track {
                    background: #f1f1f1;
                    border-radius: 10px;
                }

                .scrollable-task-list::-webkit-scrollbar-thumb {
                    background: #cbd5e1;
                    border-radius: 10px;
                }

                /* Timeline Gap Reduction (இடது பக்க இடைவெளி குறைப்பு) */
                .tasks-timeline {
                    position: relative;
                    padding-left: 20px;
                    /* Reduced gap */
                    margin-left: 10px;
                    padding-top: 10px;
                }

                .tasks-timeline::before {
                    content: '';
                    position: absolute;
                    left: 0;
                    top: 10px;
                    bottom: 10px;
                    width: 2px;
                    background: #e2e8f0;
                }

                /* Timeline Individual Items */
                .timeline-item {
                    position: relative;
                    background: #fff;
                    border: 1px solid #f1f5f9;
                    border-radius: 12px;
                    padding: 12px 15px;
                    margin-bottom: 12px;
                    transition: all 0.2s ease;
                }

                .timeline-item:hover {
                    transform: translateX(5px);
                    border-color: #cbd5e1;
                    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
                }

                /* Timeline Dots */
                .timeline-item::before {
                    content: '';
                    position: absolute;
                    left: -24px;
                    /* Perfectly aligned with the line */
                    top: 20px;
                    width: 8px;
                    height: 8px;
                    background: #fff;
                    border: 2px solid var(--secondary-color);
                    border-radius: 50%;
                    z-index: 2;
                }

                .homework-dot::before {
                    border-color: var(--secondary-color);
                }

                .quiz-dot::before {
                    border-color: var(--secondary-color);
                }

                /* Small Text & Badges */
                .date-text {
                    font-size: 0.75rem;
                    color: #64748b;
                    font-weight: 500;
                }

                .due-badge-alt {
                    background: #fff1f2;
                    color: #e11d48;
                    padding: 3px 8px;
                    border-radius: 6px;
                    font-size: 0.7rem;
                    font-weight: 700;
                }

                .thumb-img-new {
                    width: 60px;
                    height: 60px;
                    object-fit: cover;
                    border-radius: 8px;
                    border: 1px solid #e2e8f0;
                    transition: transform 0.2s;
                }

                .thumb-img-new:hover {
                    transform: scale(1.1);
                }
            </style>

            <div class="card tasks-main-card">
                <!-- Section Header -->
                <div class="section-header-area">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3 text-white">
                            <i class="fas fa-tasks fs-4"></i>
                        </div>
                        <div>
                            <h4 class="mb-0 fw-bold" style="color: #1e293b;">Tasks & Reports</h4>
                            <small class="text-muted">Manage your daily academic tasks</small>
                        </div>
                    </div>
                </div>

                <div class="card-body p-3">
                    <div class="accordion custom-accordion" id="tasksAccordion">

                        {{-- 1. PENDING HOMEWORK SECTION --}}
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseHomework">
                                    <i class="fas fa-book-reader me-2 text-warning"></i> Pending Homework
                                    <span class="ms-auto badge rounded-pill bg-warning text-dark px-2 py-1"
                                        style="position: relative;right: -4rem;">
                                        {{ count($pendingHomeworks) }}
                                    </span>
                                </button>
                            </h2>
                            <div id="collapseHomework" class="accordion-collapse collapse show"
                                data-bs-parent="#tasksAccordion">
                                <div class="accordion-body p-2">
                                    <div class="scrollable-task-list">
                                        <div class="tasks-timeline">
                                            @forelse ($pendingHomeworks as $homework)
                                                <div class="timeline-item homework-dot">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <span class="date-text">
                                                            <i class="far fa-calendar-alt me-1"></i>
                                                            {{ \Carbon\Carbon::parse($homework->date)->format('d M Y') }}
                                                        </span>
                                                        <span class="due-badge-alt">
                                                            Due:
                                                            {{ \Carbon\Carbon::parse($homework->date)->addWeeks(2)->format('d M') }}
                                                        </span>
                                                    </div>

                                                    @if (!empty($homework->custom_instructions))
                                                        <p class="mt-2 mb-2 small fw-bold text-dark">
                                                            {{ $homework->custom_instructions }}</p>
                                                    @endif

                                                    <div class="d-flex flex-wrap gap-2">
                                                        @foreach ($homework->all_materials as $material)
                                                            <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                data-bs-target="#materialModal"
                                                                data-material-title="{{ $material->heading_ta ?? 'Material' }}"
                                                                data-pdf-url="{{ '../' . $material->pdf }}"
                                                                data-ppt-url="{{ '../' . $material->audio_ppt }}">
                                                                <img src="{{ '../' . $material->thumb_image }}"
                                                                    class="thumb-img-new" data-bs-toggle="tooltip"
                                                                    title="{{ $material->heading_ta ?? $material->book_name }}">
                                                            </a>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @empty
                                                <p class="text-center text-muted py-4 small">No pending homework
                                                    found.</p>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 2. PENDING QUIZZES SECTION --}}
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseQuizzes">
                                    <i class="fas fa-vial me-2 text-primary"></i> Pending Quizzes
                                    <span class="badge rounded-pill bg-primary text-white px-2 py-1 ms-auto"
                                        style="position: relative;right: -4rem;">
                                        {{ count($pendingQuizzes) }}
                                    </span>
                                </button>
                            </h2>
                            <div id="collapseQuizzes" class="accordion-collapse collapse"
                                data-bs-parent="#tasksAccordion">
                                <div class="accordion-body p-2">
                                    <div class="scrollable-task-list">
                                        <div class="tasks-timeline">
                                            @forelse ($pendingQuizzes as $assignment)
                                                @if ($assignment->quizzes->isNotEmpty())
                                                    <div class="timeline-item quiz-dot">
                                                        <div class="d-flex justify-content-between">
                                                            <span
                                                                class="date-text">{{ \Carbon\Carbon::parse($assignment->date)->format('d M Y') }}</span>
                                                            <span class="due-badge-alt text-danger"
                                                                style="background: #eff6ff;">
                                                                Due:
                                                                {{ \Carbon\Carbon::parse($assignment->t_date)->addWeeks(2)->format('d M') }}
                                                            </span>
                                                        </div>

                                                        @if ($assignment->remarks)
                                                            <p class="small text-muted mt-1 mb-2">
                                                                <em>"{{ $assignment->remarks }}"</em>
                                                            </p>
                                                        @endif

                                                        <div class="d-flex flex-wrap gap-2">
                                                            @foreach ($assignment->quizzes as $quizItem)
                                                                <a href="#">
                                                                    @if ($quizItem->thumb_image)
                                                                        <img src="{{ Storage::url($quizItem->thumb_image) }}"
                                                                            class="thumb-img-new" data-bs-toggle="tooltip"
                                                                            title="{{ $quizItem->quiz_title }}">
                                                                    @else
                                                                        <div
                                                                            class="thumb-img-new bg-light d-flex align-items-center justify-content-center">
                                                                            <i class="fas fa-question text-muted"></i>
                                                                        </div>
                                                                    @endif
                                                                </a>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endif
                                            @empty
                                                <p class="text-center text-muted py-4 small">No quizzes pending.
                                                </p>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 3. REPORTS SECTION --}}
                        <div class="accordion-item border-0">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed rounded-bottom" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapseReports">
                                    <i class="fas fa-chart-line me-2 text-info"></i> Performance Reports
                                </button>
                            </h2>
                            <div id="collapseReports" class="accordion-collapse collapse"
                                data-bs-parent="#tasksAccordion">
                                <div class="accordion-body text-center py-4 bg-light bg-opacity-25">
                                    <p class="text-muted small">View your detailed history and performance charts.
                                    </p>
                                    <a href="{{ route('student.my-reports') }}"
                                        class="btn bg-info-subtle btn-sm rounded-pill px-4">
                                        View Full Reports <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </section>

    {{-- material model --}}
    <div class="modal fade" id="materialModal" tabindex="-1" aria-labelledby="materialModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="materialModalLabel">Loading...</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="height: 75vh;">
                    <div id="material-viewer" class="w-100 h-100">
                        {{-- Content (PDF/PPT) will be injected here by JavaScript --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.partials.class-details-modal')

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var materialModal = document.getElementById('materialModal');
            materialModal.addEventListener('show.bs.modal', function(event) {
                // Button that triggered the modal
                var button = event.relatedTarget;

                // Extract info from data-* attributes
                var title = button.getAttribute('data-material-title');
                var pdfUrl = button.getAttribute('data-pdf-url');
                var pptUrl = button.getAttribute('data-ppt-url');

                var modalTitle = materialModal.querySelector('.modal-title');
                var viewer = materialModal.querySelector('#material-viewer');
                viewer.innerHTML = ''; // Clear previous content

                modalTitle.textContent = title;
                console.log(pdfUrl);
                console.log(pptUrl);

                // Check if PDF URL exists
                if (pdfUrl) {
                    console.log(1);
                    // Embed PDF using an iframe
                    viewer.innerHTML =
                        `<iframe src="${pdfUrl}" width="100%" height="100%" frameborder="0"></iframe>`;
                }
                // Else, check if PPT URL exists
                else if (pptUrl) {

                    console.log(2);
                    // For PPT, we use an online viewer like Google Docs Viewer.
                    // IMPORTANT: The PPT file must be publicly accessible on the internet for this to work.
                    let googleViewerUrl =
                        `https://docs.google.com/gview?url=${encodeURIComponent(window.location.origin + pptUrl)}&embedded=true`;
                    viewer.innerHTML =
                        `<iframe src="${googleViewerUrl}" width="100%" height="100%" frameborder="0"></iframe>`;
                }
                // If neither exists
                else {
                    viewer.innerHTML =
                        '<p class="text-center text-muted mt-5">No preview available for this material.</p>';
                }
            });
        });
    </script>
@endpush
