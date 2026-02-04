@extends('layouts.admin')

@section('content')
    <style>
        @keyframes highlight {
            0% { background-color: #fff3cd; }
            50% { background-color: #ffe69c; }
            100% { background-color: transparent; }
        }
        .highlight-row {
            animation: highlight 3s ease-out;
            border-left: 4px solid #ffc107 !important;
        }
        .animate-arrow {
            animation: bounce 1s infinite;
        }
        @keyframes bounce {
            0%, 100% { transform: translateX(0); }
            50% { transform: translateX(-5px); }
        }
    </style>

    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Quiz Assignments</h4>
            <ul class="breadcrumbs">
                <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('quiz-assignments.index') }}">Quiz Assignments</a></li>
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
                            <h4 class="card-title">Quiz Assignment List</h4>
                            <form action="{{ route('quiz-assignments.index') }}" method="POST" class="mt-3">
                                @csrf
                                <div class="row align-items-end">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Filter by Student</label>
                                            <select name="student_id" class="form-control">
                                                <option value="">All Students</option>
                                                @foreach ($students as $student)
                                                    <option value="{{ $student->student_id }}"
                                                        {{ (session('quiz_assignment_filters.student_id') ?? '') == $student->student_id ? 'selected' : '' }}>
                                                        {{ $student->student_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Filter by Teacher</label>
                                            <select name="teacher_name" class="form-control">
                                                <option value="">All Teachers</option>
                                                @foreach ($teachers as $teacher)
                                                    <option value="{{ $teacher->teacher_name }}"
                                                        {{ (session('quiz_assignment_filters.teacher_name') ?? '') == $teacher->teacher_name ? 'selected' : '' }}>
                                                        {{ $teacher->teacher_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Filter by Status</label>
                                            <select name="status" class="form-control">
                                                <option value="">All Statuses</option>
                                                @foreach ($statuses as $status)
                                                    <option value="{{ $status }}"
                                                        {{ (session('quiz_assignment_filters.status') ?? '') == $status ? 'selected' : '' }}>
                                                        {{ $status }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4 d-flex align-items-end">
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-primary">Apply Filter</button>
                                            <a href="{{ route('quiz-assignments.index') }}"
                                                class="btn btn-secondary">Reset</a>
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
                                            <th>Student Name</th>
                                            <th>Teacher Name</th>
                                            <th>Teacher Date</th>
                                            <th>Student Date</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($quizAssignments as $quizAssignment)
                                            <tr class="text-center {{ request('highlight') == $quizAssignment->id ? 'highlight-row' : '' }}">
                                                <td>
                                                    @if(request('highlight') == $quizAssignment->id)
                                                        <i class="fas fa-arrow-right text-warning animate-arrow me-1"></i>
                                                    @endif
                                                    {{ ($quizAssignments->currentPage() - 1) * $quizAssignments->perPage() + $loop->iteration }}
                                                </td>
                                                <td>{{ $quizAssignment->student->student_name ?? 'N/A' }}</td>
                                                <td>{{ $quizAssignment->teacher_name ?? 'N/A' }}</td>
                                                <td>{{ $quizAssignment->t_date ? \Carbon\Carbon::parse($quizAssignment->t_date)->format('d-M-Y') : 'N/A' }}
                                                </td>
                                                <td>{{ $quizAssignment->date ? \Carbon\Carbon::parse($quizAssignment->date)->format('d-M-Y') : 'N/A' }}
                                                </td>
                                                <td>
                                                    @if ($quizAssignment->status === 'graded')
                                                        <span class="badge bg-success text-white">Graded</span>
                                                    @elseif($quizAssignment->status === 'submitted')
                                                        <span class="badge bg-info text-white">Submitted</span>
                                                    @elseif($quizAssignment->status === 'assigned')
                                                        <span class="badge bg-primary text-white">Assigned</span>
                                                    @else
                                                        <span class="badge bg-warning text-white">Pending</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if ($quizAssignment->status !== 'graded')
                                                        <a href="{{ route('quiz-assignments.edit', $quizAssignment->id) }}"
                                                            class="btn btn-info btn-sm" data-bs-toggle="tooltip"
                                                            title="Assign or Edit Quiz Details">
                                                            <i class="fas fa-clipboard-list"></i>
                                                        </a>
                                                    @endif

                                                    @if (in_array($quizAssignment->status, ['assigned', 'submitted', 'graded']))
                                                        <a href="{{ route('quiz-assignments.result', $quizAssignment->id) }}"
                                                            class="btn btn-warning btn-sm" data-bs-toggle="tooltip"
                                                            title="Ready to Grade / Update Status">
                                                            <i class="fas fa-marker"></i>
                                                        </a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center text-muted p-5">No quiz assignment
                                                    records found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                <div class="mt-3">{{ $quizAssignments->links() }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
                var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl)
                })
            });
        </script>
    @endpush
@endsection