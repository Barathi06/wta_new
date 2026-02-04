@if(!request()->ajax())
@extends('layouts.admin')

@section('content')
<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">View Scheduled Classes</h4>
        <ul class="breadcrumbs">
            <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('timetable.view') }}">View Timetable</a></li>
        </ul>
    </div>

    <div class="page-category">
        <div class="container-fluid">
            @if ($message = Session::get('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle fa-lg pe-3"></i> {{ $message }}
                <button type="button" class="btn btn-sm btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h4 class="card-title">Scheduled Classes List</h4>
                                    <p class="mb-0 text-muted small">Showing Regular, Trial, and Special Classes</p>
                                </div>
                            </div>

                            <div class="row align-items-end mt-3">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="studentFilter">Filter by Student</label>
                                        <select id="studentFilter" class="form-control ajax-filter">
                                            <option value="">All Students</option>
                                            @foreach ($students as $student)
                                            <option value="{{ $student->student_id }}">
                                                {{ $student->student_name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="classTypeFilter">Filter by Class Type</label>
                                        <select id="classTypeFilter" class="form-control ajax-filter">
                                            <option value="">All Types</option>
                                            @foreach ($classTypes as $type)
                                            <option value="{{ $type }}">{{ $type }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="monthFilter">Filter by Month</label>
                                        <input type="month" id="monthFilter" class="form-control ajax-filter">
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Show Entries</label>
                                        <select id="entriesDropdown" class="form-control ajax-filter">
                                            @foreach ([10, 25, 50, 100] as $entry)
                                            <option value="{{ $entry }}" {{ $perPage == $entry ? 'selected' : '' }}>
                                                {{ $entry }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <button type="button" id="resetFilters" class="btn btn-secondary">Reset</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive" id="timetableTableContainer">
@endif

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
                                        @php $examTypes = ['தேர்வு', 'ஆண்டுத் தேர்வு']; @endphp
                                        @forelse ($timetables as $timetable)
                                        <tr class="text-center">
                                            <td>{{ ($timetables->currentPage() - 1) * $timetables->perPage() + $loop->iteration }}</td>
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
                                                @if ($timetable->class_type === 'அறிமுக வகுப்பு')
                                                <span class="badge bg-warning">{{ $timetable->class_type }}</span>
                                                @elseif($timetable->class_type === 'மாற்று வகுப்பு')
                                                <span class="badge bg-info">{{ $timetable->class_type }}</span>
                                                @elseif(in_array($timetable->class_type, $examTypes))
                                                <span class="badge bg-danger text-white">{{ $timetable->class_type }}</span>
                                                @else
                                                <span class="badge bg-primary">{{ $timetable->class_type }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                {{ \Carbon\Carbon::parse($timetable->t_date)->format('d-M-Y') }}<br>
                                                <small class="text-muted">{{ $timetable->t_start_time }}</small>
                                            </td>
                                            <td>
                                                {{ \Carbon\Carbon::parse($timetable->date)->format('d-M-Y') }}<br>
                                                <small class="text-muted">{{ $timetable->start_time }}</small>
                                            </td>
                                            <td>{{ $timetable->teacher_name ?? 'Not Assigned' }}</td>
                                            <td>
                                                @if ($timetable->status === 'taken')
                                                <span class="badge bg-success text-white">Taken</span>
                                                @else
                                                @if ($timetable->status === 'rescheduled')
                                                <span class="badge bg-danger text-white">Rescheduled</span>
                                                @if ($timetable->rescheduled_date)
                                                <br><small class="text-muted">to {{ \Carbon\Carbon::parse($timetable->rescheduled_date)->format('d-M-Y') }}</small>
                                                @endif
                                                @else
                                                <span class="badge bg-warning text-white">Scheduled</span>
                                                @endif
                                                @endif
                                            </td>
                                            <td>
                                                <div class="form-button-action">
                                                    @if ($timetable->status !== 'taken' && $timetable->status !== 'rescheduled')
                                                    @if ($timetable->class_type == 'மாற்று வகுப்பு')
                                                    <button type="button" class="btn btn-secondary btn-sm me-2" title="Assign/Change Syllabus" data-bs-toggle="modal" data-bs-target="#rescheduleSyllabusModal" data-action="edit" data-timetable-id="{{ $timetable->id }}" data-student-id="{{ $timetable->studentRelation->student_id }}" data-is-edit="true">
                                                        <i class="fa fa-edit"></i>
                                                    </button>
                                                    @else
                                                    <button type="button" class="btn btn-secondary btn-sm me-2" title="Assign/Change Syllabus" data-bs-toggle="modal" data-bs-target="#assignSyllabusModal" data-timetable-id="{{ $timetable->id }}" data-student-id="{{ optional($timetable->studentRelation)->id }}" data-is-edit="true">
                                                        <i class="fa fa-edit"></i>
                                                    </button>
                                                    @endif
                                                    <button type="button" class="btn btn-info btn-sm me-2 reminder-btn" data-id="{{ $timetable->id }}" title="Send Reminder">
                                                        <i class="fa fa-bell"></i>
                                                    </button>
                                                    @endif

                                                    @if ($timetable->status === 'scheduled' || $timetable->status === 'assign')
                                                    <a href="{{ route('timetable.report.edit', $timetable->id) }}" class="btn btn-primary btn-sm" title="Submit Report">
                                                        <i class="fas fa-file-alt"></i>
                                                    </a>
                                                    @else
                                                    <div class="dropdown">
                                                        <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" id="actionsDropdown{{ $timetable->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                                            <i class="fas fa-cog"></i>
                                                        </button>
                                                        <ul class="dropdown-menu" aria-labelledby="actionsDropdown{{ $timetable->id }}">
                                                            <li>
                                                                <a class="dropdown-item" href="{{ route('timetable.report.edit', $timetable->id) }}">
                                                                    <i class="fas fa-edit fa-fw me-2"></i>Edit Report
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <button class="dropdown-item text-danger revert-btn" data-form-id="revert-form-{{ $timetable->id }}">
                                                                    <i class="fas fa-undo fa-fw me-2"></i>Revert Report
                                                                </button>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <form id="revert-form-{{ $timetable->id }}" action="{{ route('timetable.report.revert', $timetable->id) }}" method="POST" style="display: none;">
                                                        @csrf
                                                    </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="9" class="text-center text-muted p-5">No scheduled classes found.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                <div class="mt-3">
                                    {{ $timetables->links() }}
                                </div>

@if(!request()->ajax())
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

@push('scripts')
<script>
    $(document).ready(function() {
        function applyFilters(page = 1) {
            let studentId = $('#studentFilter').val();
            let classType = $('#classTypeFilter').val();
            let month = $('#monthFilter').val();
            let perPage = $('#entriesDropdown').val();

            $.ajax({
                url: "{{ route('timetable.view') }}",
                type: "GET",
                data: {
                    student_id: studentId,
                    class_type: classType,
                    month: month,
                    per_page: perPage,
                    page: page
                },
                beforeSend: function() {
                    $('#timetableTableContainer').css('opacity', '0.5');
                },
                success: function(response) {
                    $('#timetableTableContainer').html(response).css('opacity', '1');
                },
                error: function() {
                    $('#timetableTableContainer').css('opacity', '1');
                    alert('Something went wrong. Please try again.');
                }
            });
        }

        $(document).on('change', '.ajax-filter', function() {
            applyFilters();
        });

        $('#resetFilters').on('click', function() {
            $('#studentFilter').val('');
            $('#classTypeFilter').val('');
            $('#monthFilter').val('');
            applyFilters();
        });

        $(document).on('click', '.pagination a', function(e) {
            e.preventDefault();
            let page = $(this).attr('href').split('page=')[1];
            applyFilters(page);
        });

        $(document).on('click', '.revert-btn', function(e) {
            e.preventDefault();
            const formId = $(this).data('form-id');
            if (confirm('Are you sure you want to revert this report? This will delete existing report data and unlock the timetable.')) {
                $('#' + formId).submit();
            }
        });

        $(document).on('click', '.reminder-btn', function() {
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
    });
</script>
@endpush
@endsection
@endif