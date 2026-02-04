@extends('layouts.app')
@section('title', 'My Assignments')

@section('content')
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, var(--icon-bg-red) 0%, #f284d6 100%);
             --header-main-title: #880E4F; /* Deep Maroon/Brown */
              --header-sub-title:  #FFFFFF; /* White */
        }

        .assignment-main-icon {
            color: var(--icon-bg-red);
        }

        .fade-in-up {
            animation: fadeInUp 0.5s ease-out forwards;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .filter-section {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
        }

        .nav-pills .nav-link {
            color: var(--dark-blue);
            font-weight: 600;
            padding: 10px 25px;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .nav-pills .nav-link.active {
            background-color: var(--dark-blue);
            box-shadow: 0 4px 12px rgba(0, 51, 102, 0.3);
        }

        .task-card {
            background: white;
            border: none;
            border-radius: 20px;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            height: 100%;
            display: flex;
            flex-direction: column;
            border-top: 5px solid #dee2e6;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
        }

        .task-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .card-pending {
            border-top-color: var(--secondary-color);
        }

        .card-rejected {
            border-top-color: #dc3545;
        }

        .card-completed {
            border-top-color: #10b981;
        }

        .card-info {
            border-top-color: #0dcaf0;
        }

        .card-label {
            font-size: 0.7rem;
            font-weight: 800;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .card-value {
            font-size: 0.95rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 1rem;
        }

        .instruction-text {
            background: #f8fafc;
            border-radius: 12px;
            padding: 12px;
            font-size: 0.85rem;
            border-left: 3px solid #cbd5e1;
            margin-bottom: 1rem;
        }

        .material-img {
            width: 45px;
            height: 45px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .badge-date {
            background: var(--bg-soft);
            color: var(--dark-blue);
            font-size: 0.75rem;
            padding: 5px 12px;
            border-radius: 8px;
            font-weight: 700;
        }

        .accordion-btn {
            background-color: #f1f5f9;
            color: #334155;
            font-size: 0.85rem;
            font-weight: 600;
            width: 100%;
            text-align: left;
            padding: 8px 15px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            transition: all 0.2s;
            margin-bottom: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .accordion-btn:hover,
        .accordion-btn[aria-expanded="true"] {
            background-color: #e2e8f0;
            color: #0f172a;
        }

        .accordion-btn i {
            transition: transform 0.3s;
        }

        .accordion-btn[aria-expanded="true"] i {
            transform: rotate(180deg);
        }

        .syllabus-list {
            margin-bottom: 1rem;
        }

        .syllabus-row {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #ff7e35;
            border-radius: 4px;
            padding: 8px 12px;
            margin-bottom: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #333;
        }

        .reason-box {
            background-color: #fff5f5;
            border: 1px solid #fed7d7;
            color: #c53030;
            padding: 10px;
            border-radius: 8px;
            font-size: 0.85rem;
            margin-top: 10px;
            margin-bottom: 15px;
        }

        .quiz-progress {
            height: 6px;
            border-radius: 3px;
            background-color: #e9ecef;
            overflow: hidden;
            margin-top: 5px;
        }

        .quiz-progress-bar {
            height: 100%;
            background-color: #0dcaf0;
        }

        .stat-badge {
            font-size: 0.75rem;
            padding: 4px 8px;
            border-radius: 6px;
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            font-weight: 600;
            display: inline-block;
            margin-right: 5px;
        }

        .assignments-header-container {
            background: linear-gradient(135deg, var(--icon-bg-red), #f69ee3);
        }
    </style>

    {{-- <div class="container-fluid"> --}}

    <div class="hero-header mb-5">
        <!-- Floating icons updated to fit the Assignment theme (Book, Clock, Pencil) -->
        <i class="fas fa-book floating-shape" style="top: 15%; left: 8%; font-size: 80px;"></i>
        <i class="fas fa-clock floating-shape" style="bottom: 20%; right: 15%; font-size: 40px; animation-delay: 1s;"></i>
        <i class="fas fa-pencil-alt floating-shape" style="top: 20%; right: 40%; font-size: 50px; animation-delay: 2s;"></i>

        <div class="header-content">
            <div class="header-text-box">
                <a href="{{ route('dashboard') }}" class="back-btn">
                    <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                </a>
                <div class="title-wrapper">
                    <div class="assignment-main-icon">
                        <!-- Icon updated to Clipboard List -->
                        <i class="fas fa-tasks"></i>
                    </div>
                    <div>
                        <!-- Title and Subtitle updated -->
                        <h5 class="main-title">Pending Tasks</h5>
                        <p class="sub-title">Your homework and quizzes are waiting. Let's get to work!</p>
                    </div>
                </div>
            </div>

            <div class="mascot-area">
                <div class="chat-bubble">
                    <!-- Mascot Message updated -->
                    <h6 style="color:#23a6d5; font-weight:800; margin-bottom:5px;">Time to Focus! 🧠</h6>
                    <p style="margin:0; font-size:0.9rem; color:#555;">
                        You can do it, <b>{{ Auth::user()->student_name ?? 'Friend' }}</b>! Let's finish these tasks and
                        learn something new.
                    </p>
                </div>
                <img src="{{ asset('student-portal/demo.png') }}" alt="Mascot" class="mascot-image">
            </div>
        </div>
    </div>

    <div class="filter-section fade-in-up mx-5">
        <div class="row align-items-center">
            <div class="col-md-6">
                <ul class="nav nav-pills" id="assignmentTabs" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#homework-pane"><i
                                class="fas fa-book-open me-2"></i>Homework</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#quiz-pane"><i
                                class="fas fa-vial me-2"></i>Quizzes</button>
                    </li>
                </ul>
            </div>
            <div class="col-md-6 mt-3 mt-md-0">
                <form action="{{ route('student.assignments') }}" method="GET"
                    class="d-flex gap-2 justify-content-md-end">
                    <input type="date" name="date_filter" class="form-control form-control-sm border-0 shadow-sm"
                        value="{{ request('date_filter') }}" style="max-width: 200px;">
                    <button type="submit" class="btn btn-primary btn-sm px-4 rounded-pill">Filter</button>
                    @if (request('date_filter'))
                        <a href="{{ route('student.assignments') }}" class="btn btn-light btn-sm rounded-pill">Reset</a>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <div class="tab-content px-5" id="assignmentTabsContent">
        <div class="tab-pane fade show active" id="homework-pane">
            @if ($pendingHomeworks->count() > 0)
                <h5 class="mb-3 fw-bold text-warning"><i class="fas fa-exclamation-circle me-2"></i>Pending Homework
                </h5>
                <div class="row g-4 mb-5">
                    @foreach ($pendingHomeworks as $hw)
                        @php
                            $allMaterials = collect();
                            if ($hw->stageContents) {
                                $allMaterials = $allMaterials->merge($hw->stageContents);
                            }
                            if ($hw->books) {
                                $allMaterials = $allMaterials->merge($hw->books);
                            }
                            if ($hw->samacheerMaterials) {
                                $allMaterials = $allMaterials->merge($hw->samacheerMaterials);
                            }
                            if ($hw->soblMaterials) {
                                $allMaterials = $allMaterials->merge($hw->soblMaterials);
                            }

                            $materialsData = [];
                            foreach ($allMaterials as $material) {
                                $heading =
                                    $material->heading_ta ??
                                    ($material->book_name ?? ($material->heading_en ?? 'Study Material'));
                                $filePath = $material->pdf ?? ($material->audio_ppt ?? '');
                                $fileUrl = !empty($filePath) ? asset('/' . $filePath) : '#';
                                $thumbPath = $material->thumb_image ?? ($material->image ?? null);
                                $thumbUrl = !empty($thumbPath)
                                    ? asset('/' . $thumbPath)
                                    : asset('assets/images/pdf-placeholder.png');
                                $materialsData[] = [
                                    'heading' => $heading,
                                    'url' => $fileUrl,
                                    'thumb' => $thumbUrl,
                                    'type' => class_basename($material),
                                ];
                            }

                            $materialsJson = json_encode($materialsData);
                            $assignedDate = \Carbon\Carbon::parse($hw->timetable->date);
                            $dueDate = $assignedDate->copy()->addWeeks(2);

                            $syllabusItems = [];
                            if ($hw->timetable->stage) {
                                foreach ($hw->timetable->stage as $s) {
                                    $syllabusItems[] =
                                        'Stage: ' . ($s->stage_name ?? '') . ' » ' . ($s->syllabus_name ?? '');
                                }
                            }
                            if ($hw->timetable->samacheer) {
                                foreach ($hw->timetable->samacheer as $s) {
                                    $syllabusItems[] =
                                        'Samacheer: ' .
                                        ($s->class_name ?? '') .
                                        ' ' .
                                        ($s->subject_name ?? '') .
                                        ' » ' .
                                        ($s->syllabus_name ?? '');
                                }
                            }
                            if ($hw->timetable->sobl) {
                                foreach ($hw->timetable->sobl as $s) {
                                    $syllabusItems[] =
                                        'SOBL: ' . ($s->stage_name ?? '') . ' » ' . ($s->syllabus_name ?? '');
                                }
                            }
                            if ($hw->timetable->book) {
                                foreach ($hw->timetable->book as $b) {
                                    $syllabusItems[] = 'Book: ' . ($b->book_name ?? '');
                                }
                            }
                            $accordionId = 'syllabus-pend-' . $hw->id;
                            $isRejected = $hw->status == 'submitted' && $hw->is_completed == 0;
                            $cardClass = $isRejected ? 'card-rejected' : 'card-pending';
                        @endphp
                        <div class="col-xl-4 col-md-6 fade-in-up">
                            <div class="card task-card {{ $cardClass }} p-4">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <span class="badge-date">{{ $assignedDate->format('d M Y') }}</span>
                                    @if ($isRejected)
                                        <span class="badge bg-danger-subtle text-danger rounded-pill px-3">Not
                                            Completed</span>
                                    @else
                                        <span class="badge bg-warning-subtle text-warning rounded-pill px-3">Pending</span>
                                    @endif
                                </div>

                                <label class="card-label">Topic / Class</label>
                                @if (count($syllabusItems) > 0)
                                    <button class="accordion-btn" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#{{ $accordionId }}">
                                        <span>View Class Syllabus</span><i class="fas fa-chevron-down"></i>
                                    </button>
                                    <div class="collapse syllabus-list" id="{{ $accordionId }}">
                                        @foreach ($syllabusItems as $item)
                                            <div class="syllabus-row">{{ $item }}</div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="card-value">{{ $hw->timetable->title ?? 'Regular Homework' }}</div>
                                @endif

                                <label class="card-label">Instructions</label>
                                <div class="instruction-text">
                                    {{ Str::limit($hw->custom_instructions ?? 'No specific instructions provided.', 100) }}
                                </div>

                                <label class="card-label">Study Materials ({{ count($materialsData) }})</label>
                                <div class="d-flex gap-2 mb-4 overflow-auto">
                                    @foreach ($allMaterials as $mat)
                                        <img src="{{ !empty($mat->thumb_image) || !empty($mat->image) ? asset($mat->thumb_image ?? $mat->image) : asset('assets/images/pdf-placeholder.png') }}"
                                            class="material-img" data-bs-toggle="tooltip"
                                            title="{{ $mat->heading_ta ?? $mat->book_name }}">
                                    @endforeach
                                </div>

                                @if ($isRejected && $hw->reason_for_incomplete)
                                    <div class="reason-box"><i class="fas fa-info-circle me-1"></i>
                                        <strong>Reason:</strong> {{ $hw->reason_for_incomplete }}
                                    </div>
                                @endif

                                <div class="mt-auto d-flex justify-content-between align-items-center">
                                    <span class="text-danger small fw-bold">Due: {{ $dueDate->format('d M') }}</span>
                                    <button class="btn btn-info btn-sm rounded-pill px-4" type="button"
                                        data-bs-toggle="modal" data-bs-target="#homeworkModal" data-hw-status="yes"
                                        data-class-date="{{ $assignedDate->format('d M, Y') }}"
                                        data-due-date="{{ $dueDate->format('d M, Y') }}"
                                        data-reminder-date="{{ $dueDate->copy()->subDays(2)->format('d M, Y') }}"
                                        data-instructions="{{ $hw->custom_instructions }}"
                                        data-materials="{{ $materialsJson }}" data-is-completed="0"
                                        data-student-reason="{{ $hw->reason_for_incomplete }}"
                                        data-upload-url="{{ route('student.homework.upload', $hw->id) }}">
                                        <i class="fas fa-file-upload me-2"></i>View & Submit
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <h5 class="mb-3 fw-bold text-success"><i class="fas fa-check-double me-2"></i>Homework History</h5>
            <div class="row g-4">
                @forelse($completedHomeworks as $task)
                    @php
                        $hw = $task->homework;
                        $allMaterials = collect();
                        if ($hw->stageContents) {
                            $allMaterials = $allMaterials->merge($hw->stageContents);
                        }
                        if ($hw->books) {
                            $allMaterials = $allMaterials->merge($hw->books);
                        }
                        if ($hw->samacheerMaterials) {
                            $allMaterials = $allMaterials->merge($hw->samacheerMaterials);
                        }
                        if ($hw->soblMaterials) {
                            $allMaterials = $allMaterials->merge($hw->soblMaterials);
                        }

                        $materialsData = [];
                        foreach ($allMaterials as $material) {
                            $thumbPath = $material->thumb_image ?? ($material->image ?? null);
                            $materialsData[] = [
                                'heading' => $material->heading_en ?? 'Material',
                                'url' => '#',
                                'thumb' => !empty($thumbPath)
                                    ? asset($thumbPath)
                                    : asset('assets/images/pdf-placeholder.png'),
                            ];
                        }
                        $materialsJson = json_encode($materialsData);
                        $assignedDate = \Carbon\Carbon::parse($task->date);

                        $syllabusItems = [];
                        if ($task->stage) {
                            foreach ($task->stage as $s) {
                                $syllabusItems[] = 'Stage: ' . $s->stage_name . ' » ' . $s->syllabus_name;
                            }
                        }
                        if ($task->samacheer) {
                            foreach ($task->samacheer as $s) {
                                $syllabusItems[] =
                                    'Samacheer: ' . $s->class_name . ' ' . $s->subject_name . ' » ' . $s->syllabus_name;
                            }
                        }
                        if ($task->sobl) {
                            foreach ($task->sobl as $s) {
                                $syllabusItems[] =
                                    'SOBL: ' . ($s->stage_name ?? '') . ' » ' . ($s->syllabus_name ?? '');
                            }
                        }
                        if ($task->book) {
                            foreach ($task->book as $b) {
                                $syllabusItems[] = 'Book: ' . ($b->book_name ?? '');
                            }
                        }
                        $accordionId = 'syllabus-comp-' . $task->id;
                    @endphp
                    <div class="col-xl-4 col-md-6 fade-in-up">
                        <div class="card task-card card-completed p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="badge-date">{{ $assignedDate->format('d M Y') }}</span>
                                <span class="badge bg-success-subtle text-success rounded-pill px-3">Completed</span>
                            </div>

                            <label class="card-label">Subject</label>
                            @if (count($syllabusItems) > 0)
                                <button class="accordion-btn" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#{{ $accordionId }}">
                                    <span>View Class Syllabus</span><i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="collapse syllabus-list" id="{{ $accordionId }}">
                                    @foreach ($syllabusItems as $item)
                                        <div class="syllabus-row">{{ $item }}</div>
                                    @endforeach
                                </div>
                            @else
                                <div class="card-value">{{ $task->title ?? 'Class Details' }}</div>
                            @endif

                            <div class="row mb-3">
                                <div class="col-6">
                                    <label class="card-label">Rating</label>
                                    <div class="text-warning">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="{{ $i <= $hw->rating ? 'fas' : 'far' }} fa-star fa-xs"></i>
                                        @endfor
                                    </div>
                                </div>
                                <div class="col-6">
                                    <label class="card-label">Grade</label>
                                    <div class="fw-bold text-primary">{{ strtoupper($hw->performance ?? 'B') }}</div>
                                </div>
                            </div>
                            <button class="btn btn-info btn-sm rounded-pill w-50 mt-2" type="button"
                                data-bs-toggle="modal" data-bs-target="#homeworkModal" data-hw-status="yes"
                                data-class-date="{{ $assignedDate->format('d M, Y') }}"
                                data-due-date="{{ $assignedDate->addWeeks(2)->format('d M, Y') }}"
                                data-materials="{{ $materialsJson }}" data-is-completed="1"
                                data-rating="{{ $hw->rating }}" data-performance="{{ $hw->performance }}"
                                data-teacher-notes="{{ $hw->notes }}"
                                data-corrected-image="{{ $hw->corrected_image ? asset('storage/' . $hw->corrected_image) : '' }}">
                                <i class="fas fa-file-download me-2"></i>View
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted">No homework history found.</p>
                    </div>
                @endforelse
                <div class="d-flex justify-content-center mt-4">
                    {{ $completedHomeworks->appends(['quiz_page' => request('quiz_page')])->links() }}</div>
            </div>
        </div>

        <div class="tab-pane fade" id="quiz-pane">
            @if ($activeQuizzes->count() > 0)
                <h5 class="mb-3 fw-bold text-primary"><i class="fas fa-hourglass-start me-2"></i>Active Class Quizzes
                </h5>
                <div class="row g-4 mb-5">
                    @foreach ($activeQuizzes as $assign)
                        @php
                            $stats = $assign->stats;
                            $assignedDate = \Carbon\Carbon::parse($assign->timetable->date);
                            $dueDate = $assignedDate->copy()->addWeeks(2);
                            $reminderDate = $dueDate->copy()->subDays(2);
                            $quizList = [];
                            $hasRejected = $stats['rejected'] > 0;

                            foreach ($assign->quizzes as $q) {
                                $link = $q->is_actually_completed
                                    ? route('student.quiz.report', [
                                        'assignmentId' => $assign->id,
                                        'quizId' => $q->id,
                                    ])
                                    : route('student.quiz.show', [
                                        'quizId' => $q->id,
                                        'assignment_id' => $assign->id,
                                    ]);
                                $status = $q->is_actually_completed ? 'completed' : 'pending';
                                $quizList[] = [
                                    'id' => $q->id,
                                    'title' => $q->quiz_title,
                                    'thumb' => $q->thumb_image
                                        ? asset('storage/' . $q->thumb_image)
                                        : asset('assets/images/default-quiz.png'),
                                    'total' => $q->calculated_total,
                                    'score' => $q->calculated_score,
                                    'status' => $status,
                                    'reason' => $q->pivot->reason_for_incomplete ?? null,
                                    'link' => $link,
                                ];
                            }

                            $quizJson = json_encode([
                                'has_quiz' => true,
                                'date' => $assignedDate->format('d M, Y'),
                                'due_date' => $dueDate->format('d M, Y'),
                                'reminder_date' => $reminderDate->format('d M, Y'),
                                'quizzes' => $quizList,
                            ]);
                            $badge = $hasRejected
                                ? '<span class="badge bg-danger-subtle text-danger rounded-pill px-3">Action Needed</span>'
                                : '<span class="badge bg-primary-subtle text-primary rounded-pill px-3">In Progress</span>';
                            $cardClass = $hasRejected ? 'card-rejected' : 'card-info';

                            $syllabusItems = [];
                            if ($assign->timetable->stage) {
                                foreach ($assign->timetable->stage as $s) {
                                    $syllabusItems[] =
                                        'Stage: ' . ($s->stage_name ?? '') . ' » ' . ($s->syllabus_name ?? '');
                                }
                            }
                            if ($assign->timetable->samacheer) {
                                foreach ($assign->timetable->samacheer as $s) {
                                    $syllabusItems[] =
                                        'Samacheer: ' .
                                        ($s->class_name ?? '') .
                                        ' ' .
                                        ($s->subject_name ?? '') .
                                        ' » ' .
                                        ($s->syllabus_name ?? '');
                                }
                            }
                            if ($assign->timetable->sobl) {
                                foreach ($assign->timetable->sobl as $s) {
                                    $syllabusItems[] =
                                        'SOBL: ' . ($s->stage_name ?? '') . ' » ' . ($s->syllabus_name ?? '');
                                }
                            }
                            if ($assign->timetable->book) {
                                foreach ($assign->timetable->book as $b) {
                                    $syllabusItems[] = 'Book: ' . ($b->book_name ?? '');
                                }
                            }
                            $accordionId = 'syllabus-quiz-active-' . $assign->id;
                        @endphp

                        <div class="col-xl-4 col-md-6 fade-in-up">
                            <div class="card task-card {{ $cardClass }} p-4">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <span class="badge-date">{{ $assignedDate->format('d M Y') }}</span>
                                    {!! $badge !!}
                                </div>

                                <label class="card-label">Topic / Class</label>
                                @if (count($syllabusItems) > 0)
                                    <button class="accordion-btn" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#{{ $accordionId }}">
                                        <span>View Class Syllabus</span><i class="fas fa-chevron-down"></i>
                                    </button>
                                    <div class="collapse syllabus-list" id="{{ $accordionId }}">
                                        @foreach ($syllabusItems as $item)
                                            <div class="syllabus-row">{{ $item }}</div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="card-value">{{ $assign->timetable->title ?? 'General Knowledge' }}
                                    </div>
                                @endif

                                <div class="bg-light p-3 rounded-3 mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="small text-muted fw-bold">Quiz Progress</span>
                                        <span
                                            class="small fw-bold text-dark">{{ $stats['completed'] }}/{{ $stats['total'] }}
                                            Done</span>
                                    </div>
                                    <div class="quiz-progress">
                                        <div class="quiz-progress-bar"
                                            style="width: {{ $stats['total'] > 0 ? ($stats['completed'] / $stats['total']) * 100 : 0 }}%">
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        @if ($stats['completed'] > 0)
                                            <span class="stat-badge text-success"><i
                                                    class="fas fa-check me-1"></i>{{ $stats['completed'] }}
                                                Done</span>
                                        @endif
                                        @if ($stats['pending'] > 0)
                                            <span class="stat-badge text-warning"><i
                                                    class="fas fa-clock me-1"></i>{{ $stats['pending'] }} Left</span>
                                        @endif
                                        @if ($stats['rejected'] > 0)
                                            <span class="stat-badge text-danger"><i
                                                    class="fas fa-redo me-1"></i>{{ $stats['rejected'] }} Retry</span>
                                        @endif
                                    </div>
                                </div>

                                @if ($hasRejected)
                                    <div class="reason-box py-2 px-3 mb-3 small">
                                        <i class="fas fa-exclamation-triangle me-1"></i> Some quizzes require
                                        attention.
                                    </div>
                                @endif

                                <button type="button" class="btn btn-info rounded-pill w-100 mt-auto"
                                    data-bs-toggle="modal" data-bs-target="#quizModal"
                                    data-quiz-details="{{ $quizJson }}">
                                    {{ $hasRejected ? 'View & Retry' : 'Continue Quizzes' }} <i
                                        class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <h5 class="mb-3 fw-bold text-info"><i class="fas fa-history me-2"></i>Quiz History</h5>
            <div class="row g-4">
                @forelse($paginatedQuizHistory as $assign)
                    @php
                        $stats = $assign->stats;
                        $assignedDate = \Carbon\Carbon::parse($assign->timetable->date);
                        $dueDate = $assignedDate->copy()->addWeeks(2);
                        $reminderDate = $dueDate->copy()->subDays(2);
                        $quizList = [];
                        foreach ($assign->quizzes as $q) {
                            $quizList[] = [
                                'id' => $q->id,
                                'title' => $q->quiz_title,
                                'thumb' => $q->thumb_image
                                    ? asset('storage/' . $q->thumb_image)
                                    : asset('assets/images/default-quiz.png'),
                                'total' => $q->calculated_total,
                                'score' => $q->calculated_score,
                                'status' => 'completed',
                                'reason' => null,
                                'link' => route('student.quiz.report', [
                                    'assignmentId' => $assign->id,
                                    'quizId' => $q->id,
                                ]),
                            ];
                        }
                        $quizJson = json_encode([
                            'has_quiz' => true,
                            'date' => $assignedDate->format('d M, Y'),
                            'due_date' => $dueDate->format('d M, Y'),
                            'reminder_date' => $reminderDate->format('d M, Y'),
                            'quizzes' => $quizList,
                        ]);
                        $syllabusItems = [];
                        if ($assign->timetable->stage) {
                            foreach ($assign->timetable->stage as $s) {
                                $syllabusItems[] =
                                    'Stage: ' . ($s->stage_name ?? '') . ' » ' . ($s->syllabus_name ?? '');
                            }
                        }
                        if ($assign->timetable->samacheer) {
                            foreach ($assign->timetable->samacheer as $s) {
                                $syllabusItems[] =
                                    'Samacheer: ' .
                                    ($s->class_name ?? '') .
                                    ' ' .
                                    ($s->subject_name ?? '') .
                                    ' » ' .
                                    ($s->syllabus_name ?? '');
                            }
                        }
                        if ($assign->timetable->sobl) {
                            foreach ($assign->timetable->sobl as $s) {
                                $syllabusItems[] =
                                    'SOBL: ' . ($s->stage_name ?? '') . ' » ' . ($s->syllabus_name ?? '');
                            }
                        }
                        if ($assign->timetable->book) {
                            foreach ($assign->timetable->book as $b) {
                                $syllabusItems[] = 'Book: ' . ($b->book_name ?? '');
                            }
                        }
                        $accordionId = 'syllabus-quiz-hist-' . $assign->id;
                    @endphp

                    <div class="col-xl-4 col-md-6 fade-in-up">
                        <div class="card task-card card-completed p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="badge-date">{{ $assignedDate->format('d M Y') }}</span>
                                <span class="badge bg-success-subtle text-success rounded-pill px-3">All
                                    Completed</span>
                            </div>

                            <label class="card-label">Topic / Class</label>
                            @if (count($syllabusItems) > 0)
                                <button class="accordion-btn" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#{{ $accordionId }}">
                                    <span>View Class Syllabus</span><i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="collapse syllabus-list" id="{{ $accordionId }}">
                                    @foreach ($syllabusItems as $item)
                                        <div class="syllabus-row">{{ $item }}</div>
                                    @endforeach
                                </div>
                            @else
                                <div class="card-value">{{ $assign->timetable->title ?? 'Session' }}</div>
                            @endif

                            <div class="text-center py-3 bg-light rounded-3 mb-3">
                                <div class="fs-4 fw-bold text-success">{{ $stats['avg_score'] }}%</div>
                                <div class="small text-muted">Average Score</div>
                                <div class="small fw-bold mt-1 text-dark">{{ $stats['total'] }} Quizzes Completed
                                </div>
                            </div>

                            <button type="button" class="btn btn-info rounded-pill w-100 mt-auto" data-bs-toggle="modal"
                                data-bs-target="#quizModal" data-quiz-details="{{ $quizJson }}">
                                View Results
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted">No completed quiz history found.</p>
                    </div>
                @endforelse
                <div class="d-flex justify-content-center mt-4">
                    {{ $paginatedQuizHistory->appends(['hw_page' => request('hw_page')])->links() }}</div>
            </div>
        </div>
    </div>
    {{-- </div> --}}

    @include('layouts.partials.homework-modal')
    @include('layouts.partials.quiz-modal')
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            tooltipTriggerList.map(function(el) {
                return new bootstrap.Tooltip(el)
            });
        });
    </script>
@endpush
