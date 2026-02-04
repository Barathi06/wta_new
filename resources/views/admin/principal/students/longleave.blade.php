@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Long Leave Students</h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="#"><i class="icon-home"></i></a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="#">Long Leave Students</a></li>
            </ul>
        </div>

        <div class="page-category">
            <div class="container-fluid">
                @if ($message = Session::get('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Success!</strong> {{ $message }}
                        <button type="button" class="btn-sm btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if ($message = Session::get('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Error!</strong> {{ $message }}
                        <button type="button" class="btn-sm btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="row">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">List of Students on Long Leave</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark text-white">
                                        <tr class="text-center">
                                            <th>#</th>
                                            <th>Student Name</th>
                                            <th>Student ID</th>
                                            <th>Leave Date</th>
                                            <th>Reason</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($students as $student)
                                            <tr class="text-center">
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $student->student_name }}</td>
                                                <td>{{ $student->student_id }}</td>
                                                <td>{{ $student->long_leave_date }}</td>
                                                <td>{{ $student->long_leave_reason }}</td>
                                                <td>
                                                    <button type="button" class="btn btn-success btn-sm rejoin-btn"
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#rejoinModal"
                                                        data-id="{{ $student->id }}"
                                                        data-name="{{ $student->student_name }}">
                                                        <i class="fas fa-sign-in-alt"></i> Rejoin
                                                    </button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center">No students found in Long Leave.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                {{ $students->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="modal fade" id="rejoinModal" tabindex="-1" aria-labelledby="rejoinModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="rejoinForm" method="POST" action="">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="rejoinModalLabel">Rejoin Student</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Rejoin Student: <strong id="rejoinStudentName"></strong></p>
                        
                        <div class="mb-3">
                            <label for="rejoin_date" class="form-label">Rejoin Date (Start Classes From)</label>
                            <input type="date" class="form-control" id="rejoin_date" name="rejoin_date" required>
                            <small class="text-info">2 upcoming classes will be scheduled starting from this date.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success">Rejoin & Schedule</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('.rejoin-btn').click(function() {
                var studentId = $(this).data('id');
                var studentName = $(this).data('name');
                var actionUrl = "{{ route('students.rejoinStudent', ':id') }}";
                actionUrl = actionUrl.replace(':id', studentId);
                
                $('#rejoinForm').attr('action', actionUrl);
                $('#rejoinStudentName').text(studentName);
            });
        });
    </script>
@endsection