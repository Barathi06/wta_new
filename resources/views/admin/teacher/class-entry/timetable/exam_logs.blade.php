@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">View Exam Logs</h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="#"><i class="icon-home"></i></a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('timetable.exam_logs') }}">View Exam Logs</a></li>
            </ul>
        </div>

        <div class="page-category">
            <div class="container-fluid">
                @if ($message = Session::get('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle fa-lg pe-3"></i> {{ $message }}
                        <button type="button" class="btn btn-sm btn-close" data-bs-dismiss="alert"
                            aria-label="Close"></button>
                    </div>
                @endif

                <div class="row">
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h4 class="card-title">Exam Logs List</h4>
                                            <p class="mb-0 text-muted small">Showing All Exam-Related Classes</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Filter Form --}}
                            <form action="{{ route('timetable.exam_logs') }}" method="POST" class="mt-3">
                                @csrf
                                <div class="row align-items-end">
                                    {{-- Student Filter --}}
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="studentFilter">Filter by Student</label>
                                            <select id="studentFilter" name="student_id" class="form-control">
                                                <option value="">All Students</option>
                                                @foreach ($students as $student)
                                                    <option value="{{ $student->student_id }}"
                                                        {{ request('student_id') == $student->student_id ? 'selected' : '' }}>
                                                        {{ $student->student_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    {{-- Class Type Filter --}}
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="classTypeFilter">Filter by Class Type</label>
                                            <select id="classTypeFilter" name="class_type" class="form-control">
                                                <option value="">All Types</option>
                                                @foreach ($classTypes as $type)
                                                    <option value="{{ $type }}"
                                                        {{ request('class_type') == $type ? 'selected' : '' }}>
                                                        {{ $type }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    {{-- Month Filter --}}
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="monthFilter">Filter by Month</label>
                                            <input type="month" id="monthFilter" name="month" class="form-control"
                                                value="{{ request('month') }}">
                                        </div>
                                    </div>

                                    {{-- Entries Dropdown --}}
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Show Entries</label>
                                            <select name="per_page" class="form-control">
                                                @foreach ([10, 25, 50, 100] as $entry)
                                                    <option value="{{ $entry }}"
                                                        {{ $perPage == $entry ? 'selected' : '' }}>
                                                        {{ $entry }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-primary">Apply Filter</button>
                                            <a href="{{ route('timetable.exam_logs') }}" class="btn btn-secondary">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="basic-datatables" class="table table-striped table-hover">
                                    <thead class="table-dark text-white">
                                        <tr class="text-center">
                                            <th>#</th>
                                            <th>Class Held Status</th>
                                            <th>Student Name</th>
                                            <th>Class Type</th>
                                            <th>Date & Time ( Teacher )</th>
                                            <th>Date & Time ( Student ) </th>
                                            <th>Assigned Teacher</th>
                                            <th>Class Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $examTypes = ['தேர்வு', 'ஆண்டுத் தேர்வு'];
                                        @endphp
                                        @forelse ($timetables as $timetable)
                                            <tr class="text-center">
                                                <td>{{ ($timetables->currentPage() - 1) * $timetables->perPage() + $loop->iteration }}
                                                </td>
                                                <td class="text-center">
                                                    @if ($timetable->class_held_status === 'held')
                                                        <i class="fas fa-check-circle text-success" style="font-size: 1.2rem;" data-bs-toggle="tooltip" title="Held"></i>
                                                    @elseif ($timetable->class_held_status === 'not_held')
                                                        <i class="fas fa-times-circle text-danger" style="font-size: 1.2rem;" data-bs-toggle="tooltip" title="Not Held"></i>
                                                    @else
                                                        <i class="fas fa-clock text-warning" style="font-size: 1.2rem;" data-bs-toggle="tooltip" title="Pending"></i>
                                                    @endif
                                                </td>
                                                <td>{{ $timetable->studentRelation->student_name ?? 'N/A' }}</td>
                                                <td> 
                                                    @if (in_array($timetable->class_type,['தேர்வு','ஆண்டுத் தேர்வு']))
                                                        <span class="badge bg-primary">{{ $timetable->class_type }}</span>
                                                    @elseif(in_array($timetable->class_type,['மாற்றுத் தேர்வு','மாற்று ஆண்டுத் தேர்வு']))
                                                        <span class="badge bg-warning">{{ $timetable->class_type }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    {{ \Carbon\Carbon::parse($timetable->t_date)->format('d-M-Y') }}
                                                    <br>
                                                    <small class="text-muted">{{ $timetable->t_start_time }}</small>
                                                </td>
                                                <td>
                                                    {{ \Carbon\Carbon::parse($timetable->date)->format('d-M-Y') }}
                                                    <br>
                                                    <small class="text-muted">{{ $timetable->start_time }}</small>
                                                </td>
                                                <td>{{ $timetable->teacher_name ?? 'Not Assigned' }}</td>
                                                <td>
                                                    @if ($timetable->status === 'taken')
                                                        <span class="badge bg-success text-white">Taken</span>
                                                    @else
                                                        @if ($timetable->status === 'rescheduled')
                                                            <span class="badge bg-danger text-white">Rescheduled</span>
                                                            @if($timetable->rescheduled_date)
                                                                <br>
                                                                <small class="text-muted">to {{ \Carbon\Carbon::parse($timetable->rescheduled_date)->format('d-M-Y') }}</small>
                                                            @endif
                                                        @else
                                                            <span class="badge bg-warning text-white">Scheduled</span>
                                                        @endif
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="form-button-action">
                                                        {{-- MODIFIED: Check if it's NOT an exam class for these buttons --}}
                                                        @if ($timetable->status !== 'taken' && $timetable->status !== 'rescheduled')
                                                            @if(in_array($timetable->class_type, ['மாற்றுத் தேர்வு', 'மாற்று ஆண்டுத் தேர்வு']))
                                                                <button type="button" class="btn btn-secondary btn-sm me-2"
                                                                    title="Assign/Change Syllabus" data-bs-toggle="modal"
                                                                    data-bs-target="#rescheduleSyllabusModal"
                                                                    data-timetable-id="{{ $timetable->id }}"
                                                                    data-student-id="{{ $timetable->studentRelation->student_id }}"
                                                                    data-action="edit">
                                                                    <i class="fa fa-edit"></i>
                                                                </button>
                                                            @else
                                                                <button type="button"
                                                                    class="btn btn-secondary btn-sm me-2"
                                                                    title="Assign/Change Syllabus" data-bs-toggle="modal"
                                                                    data-bs-target="#assignSyllabusModal"
                                                                    data-timetable-id="{{ $timetable->id }}"
                                                                    data-student-id="{{ $timetable->studentRelation->id }}"
                                                                    data-is-edit="true">
                                                                    <i class="fa fa-edit"></i>
                                                                </button>
                                                            @endif
                                                            <button type="button"
                                                                class="btn btn-info btn-sm me-2 reminder-btn"
                                                                data-id="{{ $timetable->id }}" title="Send Reminder">
                                                                <i class="fa fa-bell"></i>
                                                            </button>
                                                        @endif
                                                        
                                                        {{-- MODIFIED: Central logic for Submit/Edit/Revert Report --}}
                                                        @if ($timetable->status === 'scheduled' || $timetable->status === 'assign')
                                                            <a href="{{ route('timetable.report.edit', $timetable->id) }}"
                                                                class="btn btn-primary btn-sm" title="Submit Report">
                                                                <i class="fas fa-file-alt"></i>
                                                            </a>
                                                        @else
                                                            @if (!$timetable->hide_actions)
                                                                <div class="dropdown">
                                                                    <button
                                                                        class="btn btn-secondary btn-sm dropdown-toggle"
                                                                        type="button"
                                                                        id="actionsDropdown{{ $timetable->id }}"
                                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                                        <i class="fas fa-cog"></i>
                                                                    </button>
                                                                    <ul class="dropdown-menu"
                                                                        aria-labelledby="actionsDropdown{{ $timetable->id }}">
                                                                        <li>
                                                                            <a class="dropdown-item"
                                                                                href="{{ route('timetable.report.edit', $timetable->id) }}">
                                                                                <i class="fas fa-edit fa-fw me-2"></i>Edit Report
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <button
                                                                                class="dropdown-item text-danger revert-btn"
                                                                                data-form-id="revert-form-{{ $timetable->id }}">
                                                                                <i class="fas fa-undo fa-fw me-2"></i>Revert Report
                                                                            </button>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                                <form id="revert-form-{{ $timetable->id }}"
                                                                    action="{{ route('timetable.report.revert', $timetable->id) }}"
                                                                    method="POST" style="display: none;">
                                                                    @csrf
                                                                </form>
                                                            @else
                                                                <span class="text-muted me-4">No actions</span>
                                                            @endif
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="9" class="text-center text-muted p-5">No scheduled classes
                                                    found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                <div class="mt-3">
                                    {{ $timetables->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.partials._assign-syllabus-modal')
    @include('layouts.partials._reschedule-syllabus-modal')

    <script>
        $(document).ready(function() {
            $('.delete-btn').on('click', function() {
                let formAction = $(this).data('form-action');
                $('#deleteForm').attr('action', formAction);
            });

            $('.reminder-btn').on('click', function() {
                let button = $(this);
                let classId = button.data('id');
                let url = "{{ route('timetable.sendReminder', ['id' => '__ID__']) }}".replace('__ID__', classId);

                button.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        button.removeClass('btn-info').addClass('btn-success').html('<i class="fa fa-check"></i> Sent');
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.success,
                            timer: 2000,
                            showConfirmButton: false
                        });
                    },
                    error: function(xhr) {
                        let errorMsg = xhr.responseJSON?.error || 'An unknown error occurred.';
                        button.prop('disabled', false).html('<i class="fa fa-bell"></i>');
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: errorMsg
                        });
                    }
                });
            });

            $('.revert-btn').on('click', function(e) {
                e.preventDefault();
                const formId = $(this).data('form-id');
                if (confirm('Are you sure you want to revert this report? This will delete existing report data and unlock the timetable.')) {
                    $('#' + formId).submit();
                }
            });
        });
    </script>
@endsection