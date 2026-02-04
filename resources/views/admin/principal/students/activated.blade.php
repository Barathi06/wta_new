@extends('layouts.admin')

@section('content')
    <script>
        window.updateStatusRoute = @json(route('students.updateStatus', ['student' => '__ID__']));
    </script>
    <script>
        window.DestroyRoute = @json(route('students.destroy', ['student' => '__ID__']));
    </script>

    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Activated Students</h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="#"><i class="icon-home"></i></a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('students.activated') }}">View Activated Students </a></li>
            </ul>
        </div>

        <div class="page-category">
            <div class="container-fluid">
                
                @if ($message = Session::get('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle fa-lg pe-3"></i> 
                        <strong>Error!</strong> {{ $message }}
                        <button type="button" class="btn-sm btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                
                @if ($message = Session::get('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle fa-lg pe-3"></i>
                        <strong>Success!</strong> {{ $message }}
                        <button type="button" class="btn-sm btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="row">
                    <div class="card">
                        <div class="card-header">
                            <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055">
                                <div id="toast-success" class="toast align-items-center border-0" role="alert"
                                    aria-live="assertive" aria-atomic="true">
                                    <div class="d-flex">
                                        <div class="toast-body d-flex align-items-center">
                                            <i id="toast-icon" class="fas fa-check-circle fa-lg me-2"></i>
                                            <span id="toast-success-message">Success</span>
                                        </div>
                                        <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast"
                                            aria-label="Close"></button>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <h4 class="card-title">View Activated Students</h4>
                                </div>

                                <div class="col-md-6 d-flex justify-content-end align-items-center gap-3">
                                    <label>Show Entries</label>
                                    <select id="entriesDropdown" class="form-control w-auto">
                                        @foreach ([10, 25, 50, 100] as $entry)
                                            <option value="{{ $entry }}"
                                                {{ session('student_activated_entries', 10) == $entry ? 'selected' : '' }}>
                                                {{ $entry }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="row justify-content-start text-end mt-3">
                                <div class="col-md-3 col-sm-6">
                                    <select id="studentNameDropdown" class="form-select">
                                        <option value="">Select Student Name</option>
                                        @foreach ($uniqueStudentName as $name)
                                            <option value="{{ $name }}"
                                                {{ session('student_activated_name') == $name ? 'selected' : '' }}>
                                                {{ $name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="basic-datatables" class="table table-striped table-hover">
                                    <thead class="table-dark text-white">
                                        <tr class="text-center">
                                            <th>#</th>
                                            <th>Activated Date & time</th>
                                            <th>Student Id</th>
                                            <th>Student Name</th>
                                            <th>Parent Name</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($students as $student)
                                            @php
                                                $updatedRecordId = session('student_activated_updated_record_id', null);
                                                $isUpdated = $updatedRecordId == $student->id ? 'updated-row' : '';
                                            @endphp
                                            <tr class="text-center {{ $isUpdated }}" data-id="{{ $student->id }}">
                                                <td>{{ ($students->currentPage() - 1) * $students->perPage() + $loop->iteration }}
                                                </td>
                                                <td>{{ $student->activated_at }}</td>
                                                <td>{{ $student->student_id }}</td>
                                                <td>{{ $student->student_name }}</td>
                                                <td>{{ $student->parent_name }}</td>

                                                <td>
                                                    <x-status-badge :status="$student->status" />
                                                </td>

                                                <td>
                                                    <div class="form-button-action">
                                                        <a class="btn btn-secondary btn-sm me-2 edit"
                                                            href="{{ route('students.edit', $student->id) }}"
                                                            title="Add Details">
                                                            <i class="fas fa-plus fa-lg"></i>
                                                        </a>

                                                        <button type="button" class="btn btn-primary btn-sm me-2 view-btn"
                                                            data-bs-toggle="offcanvas" title="View Details"
                                                            data-bs-target="#viewOffcanvas"
                                                            data-url="{{ route('students.show', $student->id) }}">
                                                            <i class="fas fa-info-circle"></i>
                                                        </button>

                                                        
                                                        <button type="button" class="btn btn-warning btn-sm me-2 long-leave-btn"
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#longLeaveModal"
                                                            data-id="{{ $student->id }}"
                                                            data-name="{{ $student->student_name }}"
                                                            title="Long Leave">
                                                            <i class="fas fa-suitcase"></i>
                                                        </button>

                                                        <button type="button" class="btn btn-danger btn-sm me-2 status-btn"
                                                            data-id="{{ $student->id }}" data-status="deactivated"
                                                            title="Deactivate">
                                                            <i class="fas fa-thumbs-down"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>

                                </table>
                                {{ $students->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @include('components.students.activated-details')

            
            <div class="modal fade" id="longLeaveModal" tabindex="-1" aria-labelledby="longLeaveModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <form id="longLeaveForm" method="POST" action="">
                        @csrf
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="longLeaveModalLabel">Set Long Leave</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <p>Set Long Leave for: <strong id="longLeaveStudentName"></strong></p>
                                
                                <div class="mb-3">
                                    <label for="leave_date" class="form-label">From Date (Teacher's Date)</label>
                                    <input type="date" class="form-control" id="leave_date" name="leave_date" required>
                                    <small class="text-danger">Classes from this date onwards will be removed.</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="reason" class="form-label">Reason</label>
                                    <textarea class="form-control" id="reason" name="reason" rows="3" required></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-warning">Submit Long Leave</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <script>
                $(document).ready(function() {
                    $("#basic-datatables").DataTable({
                        paging: false,
                        searching: true,
                        ordering: true,
                        dom: '<"d-flex justify-content-end mb-3"<"search-box"f>>rt<"clear">',
                    });

                    // Script to handle Long Leave Modal Data
                    $('.long-leave-btn').click(function() {
                        var studentId = $(this).data('id');
                        var studentName = $(this).data('name');
                        var actionUrl = "{{ route('students.submitLongLeave', ':id') }}";
                        actionUrl = actionUrl.replace(':id', studentId);
                        
                        $('#longLeaveForm').attr('action', actionUrl);
                        $('#longLeaveStudentName').text(studentName);
                    });
                });

                $(document).ready(function() {
                    function applyFilters() {
                        let name = $('#studentNameDropdown').val();
                        let currentPage = '{{ request()->input('page', 1) }}';

                        $.post("{{ route('students.activated-filter') }}", {
                            _token: "{{ csrf_token() }}",
                            entries: $('#entriesDropdown').val(),
                            name: name,
                            page: currentPage
                        }, function() {
                            location.reload();
                        });
                    }

                    $('#entriesDropdown').change(applyFilters);
                    $('#studentNameDropdown').change(applyFilters);
                });
            </script>

        </div>
    </div>
@endsection