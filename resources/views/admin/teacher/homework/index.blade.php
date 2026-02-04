@extends('layouts.admin')
<style>
    @keyframes jumpShade {
        0% { background-color: rgba(0, 0, 0, 0); }
        25% { background-color: rgba(0, 0, 0, 0.2); } 
        50% { background-color: rgba(0, 0, 0, 0.1); }
        100% { background-color: rgba(0, 0, 0, 0.05); } 
    }

    @keyframes iconJump {
        0%, 100% { transform: translateX(0); }
        50% { transform: translateX(-8px); }
    }

    tr.interactive-highlight {
        animation: jumpShade 1s ease-out forwards;
        background-color: rgba(0, 0, 0, 0.05) !important; 
        border-left: 4px solid #333 !important; 
        position: relative;
    }

    tr.interactive-highlight td:first-child {
        position: relative;
        overflow: visible;
    }

    tr.interactive-highlight td:first-child::before {
        content: '\f0a4'; 
        font-family: "Font Awesome 5 Free";
        font-weight: 900;
        position: absolute;
        left: -35px;
        top: 30%;
        font-size: 20px;
        color: #333; 
        animation: iconJump 1s infinite;
    }
</style>

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">View Homework</h4>
            <ul class="breadcrumbs">
                <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('homeworks.index') }}">View Homework</a></li>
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
                            <h4 class="card-title">Homework List</h4>
                            {{-- Filter Form --}}
                            <form action="{{ route('homeworks.index') }}" method="POST" class="mt-3">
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

                                    {{-- Teacher Filter --}}
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="teacherFilter">Filter by Teacher</label>
                                            <select id="teacherFilter" name="teacher_name" class="form-control">
                                                <option value="">All Teachers</option>
                                                @foreach ($teachers as $teacher)
                                                    <option value="{{ $teacher->teacher_name }}"
                                                        {{ request('teacher_name') == $teacher->teacher_name ? 'selected' : '' }}>
                                                        {{ $teacher->teacher_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    {{-- Status Filter --}}
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="statusFilter">Filter by Status</label>
                                            <select id="statusFilter" name="status" class="form-control">
                                                <option value="">All Statuses</option>
                                                @foreach (['Pending Assignment', 'Assigned', 'Submitted', 'Graded'] as $status)
                                                    <option value="{{ $status }}"
                                                        {{ request('status') == $status ? 'selected' : '' }}>
                                                        {{ $status }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    {{-- Entries Dropdown & Action Buttons --}}
                                    <div class="col-md-4 d-flex align-items-end">
                                        <div class="form-group flex-grow-1 me-2">
                                            <label>Show Entries</label>
                                            <select name="per_page" class="form-control" onchange="this.form.submit()">
                                                @foreach ([10, 25, 50, 100] as $entry)
                                                    <option value="{{ $entry }}"
                                                        {{ $perPage == $entry ? 'selected' : '' }}>
                                                        {{ $entry }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-primary">Apply Filter</button>
                                            <a href="{{ route('homeworks.index') }}" class="btn btn-secondary">Reset</a>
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
                                        @forelse ($homeworks as $homework)
                                            <tr class="text-center" id="record-{{ $homework->id }}">
                                                <td>{{ ($homeworks->currentPage() - 1) * $homeworks->perPage() + $loop->iteration }}
                                                </td>
                                                <td>{{ $homework->student->student_name ?? 'N/A' }}</td>
                                                <td>{{ $homework->teacher_name ?? 'N/A' }}</td>
                                                <td>{{ $homework->t_date ? \Carbon\Carbon::parse($homework->t_date)->format('d-M-Y') : 'N/A' }}
                                                </td>
                                                <td>{{ $homework->date ? \Carbon\Carbon::parse($homework->date)->format('d-M-Y') : 'N/A' }}
                                                </td>
                                                <td>
                                                    @if ($homework->status === 'graded')
                                                        <span class="badge bg-success text-white">Graded</span>
                                                    @elseif($homework->status === 'submitted')
                                                        <span class="badge bg-info text-white">Submitted</span>
                                                    @elseif($homework->status === 'assigned')
                                                        <span class="badge bg-primary text-white">Assigned</span>
                                                    @else
                                                        <span class="badge bg-warning text-white">Pending Assignment</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    {{-- Assign / Edit Button --}}
                                                    @if ($homework->status !== 'graded')
                                                        <a href="{{ route('homeworks.edit', $homework->id) }}"
                                                            class="btn btn-info btn-sm" title="Assign or Edit Homework">
                                                            <i class="fas fa-clipboard-list"></i>
                                                        </a>
                                                    @endif

                                                    {{-- Conditional Grading / Status Buttons --}}
                                                    @if (in_array($homework->status, ['assigned', 'submitted']))
                                                        <a href="{{ route('homeworks.grade', $homework->id) }}"
                                                            class="btn btn-warning btn-sm"
                                                            title="Due date reached! Please grade now.">
                                                            <i class="fas fa-marker"></i>
                                                        </a>
                                                    @elseif ($homework->status === 'graded')
                                                        {{-- If already graded, show a dropdown menu --}}
                                                        <div class="btn-group">
                                                            <button type="button"
                                                                class="btn btn-success btn-sm dropdown-toggle"
                                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                                <i class="fas fa-check-double"></i>
                                                            </button>
                                                            <ul class="dropdown-menu">
                                                                {{-- Edit Grade Link --}}
                                                                <li>
                                                                    <a class="dropdown-item"
                                                                        href="{{ route('homeworks.grade', $homework->id) }}">
                                                                        <i class="fas fa-edit me-2"></i> Edit Grade
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <hr class="dropdown-divider">
                                                                </li>
                                                                {{-- Revert Grade Form --}}
                                                                <li>
                                                                    <form
                                                                        action="{{ route('homeworks.revertGrade', $homework->id) }}"
                                                                        method="POST"
                                                                        onsubmit="return confirm('Are you sure you want to revert this grade? This action cannot be undone.');">
                                                                        @csrf
                                                                        <button type="submit"
                                                                            class="dropdown-item text-danger">
                                                                            <i class="fas fa-history me-2"></i> Revert
                                                                            Grade
                                                                        </button>
                                                                    </form>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-muted p-5">No homework records
                                                    found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                <div class="mt-3">{{ $homeworks->links() }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Initialize Bootstrap 5 Tooltips
            document.addEventListener('DOMContentLoaded', function() {
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
                var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl)
                })
            });
 document.addEventListener("DOMContentLoaded", function() {
        const urlParams = new URLSearchParams(window.location.search);
        const highlightId = urlParams.get('highlight');
        
        if (highlightId) {
            const row = document.getElementById('record-' + highlightId);
            
            if (row) {
                setTimeout(() => {
                    row.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    row.classList.add('interactive-highlight');
                }, 500);
            }
        }
    });
        </script>
    @endpush
@endsection
