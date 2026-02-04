@extends('layouts.admin')

@section('content')

    <style>
        :root {
            --primary: #4361ee;
            --primary-light: #4361ee15;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef476f;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --card-bg: #f8fafc;
            --border-color: #e2e8f0;
        }

        .page-header-title {
            font-weight: 700;
            color: var(--text-main);
            font-size: 1.5rem;
        }

        .nav-pills-modern {
            background: #fff;
            padding: 6px;
            border-radius: 12px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
            display: inline-flex;
            border: 1px solid var(--border-color);
        }

        .nav-pills-modern .nav-link {
            color: var(--text-muted);
            font-weight: 600;
            border-radius: 8px;
            padding: 8px 20px;
            transition: all 0.3s ease;
        }

        .nav-pills-modern .nav-link.active {
            background: var(--primary);
            color: white;
        }

        .student-section {
            background: #fff;
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 30px;
            border: 1px solid var(--border-color);
        }

        .student-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 40px;
        }

        .student-avatar {
            width: 45px;
            height: 45px;
            background: var(--primary);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1.2rem;
        }

        .student-name {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--text-main);
        }

        .horizontal-timeline {
            display: flex;
            overflow-x: auto;
            padding: 20px 0 40px 0;
            position: relative;
            scrollbar-width: thin;
        }

        .timeline-track {
            display: flex;
            position: relative;
            align-items: stretch;
        }

        .timeline-track::before {
            content: '';
            position: absolute;
            top: 25px;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--border-color);
            z-index: 1;
        }

        .timeline-node {
            position: relative;
            min-width: 320px;
            padding: 0 15px;
            z-index: 2;
            display: flex;
            flex-direction: column;
        }

        .node-date-wrapper {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
            height: 50px;
        }

        .node-date-circle {
            width: 55px;
            height: 55px;
            background: #fff;
            border: 2px solid var(--primary);
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 3;
            box-shadow: 0 0 0 8px #fff;
        }

        .node-date-circle .month {
            font-size: 0.65rem;
            font-weight: 800;
            color: var(--danger);
            text-transform: uppercase;
            line-height: 1;
        }

        .node-date-circle .day {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-main);
            line-height: 1;
        }

        .node-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 18px;
            padding: 25px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            transition: 0.3s;
        }

        .status-pill {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 15px;
            width: fit-content;
        }

        .pill-passed {
            background: #fee2e2;
            color: var(--danger);
        }

        .pill-today {
            background: #e0e7ff;
            color: var(--primary);
        }

        .pill-upcoming {
            background: #dcfce7;
            color: var(--success);
        }

        .node-time {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 10px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.75rem;
            font-weight: 500;
            padding: 4px 12px;
            border-radius: 999px;
            width: fit-content;
            white-space: nowrap;
        }

        /* Recorrect – subtle blue */
        .badge-type {
            background: #fffbeb;
            color: #d97706;
            border: 1px solid #d97706;
        }



        .node-syllabus {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px dashed var(--border-color);
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .btn-assign-node {
            width: 100%;
            background: var(--primary);
            color: #fff;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.9rem;
            margin-top: 15px;
            transition: 0.3s;
        }

        .btn-assign-node:hover {
            background: #3651d1;
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
        }

        #success-alert {
            display: none;
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
            }

            to {
                transform: translateX(0);
            }
        }
    </style>

    <div id="success-alert" class="alert alert-success alert-dismissible fade show" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-check-circle me-2 fa-lg"></i>
            <div><strong>Success!</strong> Extra class has been scheduled successfully.</div>
        </div>
        <button type="button" class="btn-close"
            onclick="document.getElementById('success-alert').style.display='none'"></button>
    </div>

    <div class="page-inner">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-5">
            <div>
                <h4 class="page-header-title">Class Schedule</h4>
                <p class="text-muted mb-0 small">Manage your classes with synchronized card heights.</p>
            </div>
            <button class="btn btn-primary px-4 py-2 shadow-sm" style="border-radius: 10px; font-weight: 600;"
                data-bs-toggle="modal" data-bs-target="#assignExtraClassModal">
                <i class="fas fa-plus me-2"></i>Schedule Extra Class
            </button>
        </div>

        <div class="mb-4">
            <ul class="nav nav-pills-modern" id="pills-tab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="pills-preferred-tab" data-bs-toggle="pill" href="#pills-preferred">
                        Preferred Students ({{ $preferredStudentClasses->count() }})
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="pills-substitute-tab" data-bs-toggle="pill" href="#pills-substitute">
                        Substitutes ({{ $substituteStudentClasses->count() }})
                    </a>
                </li>
            </ul>
        </div>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="pills-preferred">
                @forelse ($preferredStudentClasses->groupBy('studentRelation.student_name') as $studentName => $classes)
                    <div class="student-section shadow-sm">
                        <div class="student-header">
                            <div class="student-avatar">{{ substr($studentName, 0, 1) }}</div>
                            <div class="student-name">{{ $studentName }}</div>
                        </div>

                        <div class="horizontal-timeline">
                            <div class="timeline-track">
                                @foreach ($classes as $class)
                                    @if ($class->status !== 'taken')
                                        @php
                                            $date = \Carbon\Carbon::parse($class->t_date);
                                            $today = \Carbon\Carbon::today();
                                            $hasSyllabus = !empty($class->lesson_category);

                                            if ($date->isSameDay($today)) {
                                                $lbl = 'Today';
                                                $pClass = 'pill-today';
                                            } elseif ($date->lessThan($today)) {
                                                $lbl = 'Passed';
                                                $pClass = 'pill-passed';
                                            } else {
                                                $lbl = 'Upcoming';
                                                $pClass = 'pill-upcoming';
                                            }
                                        @endphp
                                        <div class="timeline-node">
                                            <div class="node-date-wrapper">
                                                <div class="node-date-circle">
                                                    <span class="month">{{ $date->format('M') }}</span>
                                                    <span class="day">{{ $date->format('d') }}</span>
                                                </div>
                                            </div>
                                            <div class="node-card">
                                                <span class="status-pill {{ $pClass }}">{{ $lbl }}</span>
                                                <span class="node-time">{{ $class->t_start_time }} -
                                                    {{ $class->t_end_time }}</span>
                                                {!! !empty($class->class_type)
                                                    ? '<span class="badge badge-type"><i class="fa-solid fa-layer-group"></i>' . $class->class_type . '</span>'
                                                    : '' !!}


                                                <div class="node-syllabus">
                                                    @if ($hasSyllabus)
                                                        <div class="d-flex align-items-center text-dark fw-500 mb-2">
                                                            <i class="fas fa-book-open text-primary me-2"></i> Syllabus
                                                        </div>
                                                        {{ \Illuminate\Support\Str::limit($class->lesson_category, 100) }}
                                                    @else
                                                        <button type="button" class="btn-assign-node"
                                                            data-bs-toggle="modal" data-bs-target="#assignSyllabusModal"
                                                            data-timetable-id="{{ $class->id }}"
                                                            data-student-id="{{ $class->studentRelation->id }}"
                                                            data-class-type="{{ $class->class_type }}">
                                                            Assign Syllabus
                                                        </button>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center p-5 bg-white rounded-4 border">
                        <p class="text-muted mb-0">No preferred classes found.</p>
                    </div>
                @endforelse
            </div>

            <div class="tab-pane fade" id="pills-substitute">
                @forelse ($substituteStudentClasses->groupBy('studentRelation.student_name') as $studentName => $classes)
                    <div class="student-section shadow-sm">
                        <div class="student-header">
                            <div class="student-avatar" style="background:#6366f1">{{ substr($studentName, 0, 1) }}</div>
                            <div class="student-name">{{ $studentName }}</div>
                        </div>
                        <div class="horizontal-timeline">
                            <div class="timeline-track">
                                @foreach ($classes as $class)
                                    @php
                                        $date = \Carbon\Carbon::parse($class->t_date);
                                        $today = \Carbon\Carbon::today();
                                        $hasSyllabus = !empty($class->lesson_category);

                                        if ($date->isSameDay($today)) {
                                            $lbl = 'Today';
                                            $pClass = 'pill-today';
                                        } elseif ($date->lessThan($today)) {
                                            $lbl = 'Passed';
                                            $pClass = 'pill-passed';
                                        } else {
                                            $lbl = 'Upcoming';
                                            $pClass = 'pill-upcoming';
                                        }
                                    @endphp
                                    <div class="timeline-node">
                                        <div class="node-date-wrapper">
                                            <div class="node-date-circle">
                                                <span class="month">{{ $date->format('M') }}</span>
                                                <span class="day">{{ $date->format('d') }}</span>
                                            </div>
                                        </div>
                                        <div class="node-card">
                                            <span class="status-pill {{ $pClass }}">{{ $lbl }}</span>
                                            <span class="node-time">{{ $class->t_start_time }}</span>
                                            {!! !empty($class->class_type)
                                                ? '<span class="badge badge-type"><i class="fa-solid fa-layer-group"></i>' . $class->class_type . '</span>'
                                                : '' !!}

                                            <div class="node-syllabus">
                                                @if (!$hasSyllabus)
                                                    <button type="button" class="btn-assign-node" data-bs-toggle="modal"
                                                        data-bs-target="#assignSyllabusModal"
                                                        data-timetable-id="{{ $class->id }}"
                                                        data-student-id="{{ $class->studentRelation->id }}">
                                                        Assign Syllabus
                                                    </button>
                                                @else
                                                    <div class="text-success fw-bold"><i
                                                            class="fas fa-check-circle me-2"></i>Syllabus Assigned</div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center p-5 bg-white rounded-4 border">
                        <p class="text-muted mb-0">No substitute classes found.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    @include('layouts.partials._assign-syllabus-modal')

    <div class="modal fade" id="assignExtraClassModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <h5 class="fw-bold text-dark">Schedule New Extra Class</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="assignExtraClassForm" action="{{ route('timetable.store-extra-class') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">SELECT STUDENT</label>
                            <select class="form-select border-light bg-light" name="student_id" required
                                style="padding: 12px; border-radius: 12px;">
                                @foreach ($allAssociatedStudents as $student)
                                    <option value="{{ $student->student_id }}">{{ $student->student_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">CLASS DATE</label>
                            <input type="date" class="form-control border-light bg-light" name="t_date" required
                                style="padding: 12px; border-radius: 12px;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">START TIME</label>
                            <input type="text" class="form-control border-light bg-light" id="extraClassTime"
                                name="t_start_time" required style="padding: 12px; border-radius: 12px;">
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0">
                        <button type="button" class="btn btn-light fw-bold px-4 py-2" data-bs-dismiss="modal"
                            style="border-radius: 12px;">Cancel</button>
                        <button type="submit" class="btn btn-primary fw-bold px-4 py-2"
                            style="border-radius: 12px;">Save Class</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr("#extraClassTime", {
                enableTime: true,
                noCalendar: true,
                dateFormat: "h:i K",
            });

            document.getElementById('assignExtraClassForm').addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                const btn = this.querySelector('button[type="submit"]');
                const modal = bootstrap.Modal.getInstance(document.getElementById('assignExtraClassModal'));

                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';

                fetch(this.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content')
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            modal.hide();
                            document.getElementById('success-alert').style.display = 'block';

                            setTimeout(() => {
                                location.reload();
                            }, 2000);
                        } else {
                            alert('Error scheduling class');
                            btn.disabled = false;
                            btn.innerText = 'Save Class';
                        }
                    })
                    .catch(err => {
                        btn.disabled = false;
                        btn.innerText = 'Save Class';
                    });
            });
        });
    </script>
@endpush
