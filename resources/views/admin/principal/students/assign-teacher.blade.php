@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Assign Teacher</h4>
            <ul class="breadcrumbs">
                <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('students.activated') }}">Activated Students</a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="#">Assign Teacher</a></li>
            </ul>
        </div>

        <div class="page-category">
            <div class="container">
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
                            <h4 class="card-title">Assign Preferred & Substitute Teacher</h4>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('students.assignTeacher') }}" method="POST">
                                @csrf

                                <div class="row">
                                    <!-- Student Dropdown -->
                                    <div class="col-md-4 mb-3">
                                        <label class="col-form-label">Student <span class="text-danger">*</span></label>
                                        <select name="student_id" id="studentDropdown"
                                            class="form-control @error('student_id') is-invalid @enderror">
                                            <option value="">Select Student</option>
                                            @foreach ($students as $student)
                                                <option value="{{ $student->student_id }}"
                                                    data-preferred="{{ $student->preferred_teacher }}"
                                                    data-substitute="{{ $student->substitute_teacher }}"
                                                    {{ old('student_id') == $student->student_id ? 'selected' : '' }}>
                                                    {{ $student->student_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('student_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Preferred Teacher Dropdown -->
                                    <div class="col-md-4 mb-3">
                                        <label class="col-form-label">Preferred Teacher <span
                                                class="text-danger">*</span></label>
                                        <select name="preferred_teacher" id="preferredTeacherDropdown"
                                            class="form-control @error('preferred_teacher') is-invalid @enderror">
                                            <option value="">Select Teacher</option>
                                            @foreach ($teachers as $teacher)
                                                <option value="{{ $teacher->name }}">
                                                    {{ $teacher->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('preferred_teacher')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Substitute Teacher Dropdown -->
                                    <div class="col-md-4 mb-3">
                                        <label class="col-form-label">Substitute Teacher <span
                                                class="text-danger">*</span></label>
                                        <select name="substitute_teacher" id="substituteTeacherDropdown"
                                            class="form-control @error('substitute_teacher') is-invalid @enderror">
                                            <option value="">Select Teacher</option>
                                            @foreach ($teachers as $teacher)
                                                <option value="{{ $teacher->name }}">
                                                    {{ $teacher->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('substitute_teacher')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3 text-end">
                                    <button type="submit" class="btn btn-secondary">Assign</button>
                                </div>
                            </form>

                        </div>
                    </div>
                    <!-- Assigned Teachers Table -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h4 class="card-title">Assigned Teachers Overview</h4>
                        </div>
                        <div class="card-body">
                            @if ($students->isEmpty())
                                <div class="alert alert-info">No teacher assignments found for active students.</div>
                            @else
                                <div class="table-responsive">
                                    <table id="basic-datatables" class="table table-striped table-hover">
                                        <thead class="table-dark text-white">
                                            <tr class="text-center">
                                                <th>#</th>
                                                <th>Student Name</th>
                                                <th>Preferred Teacher</th>
                                                <th>Substitute Teacher</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($students as $index => $student)
                                                <tr class="text-center">
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $student->student_name }} (ID: {{ $student->student_id }})</td>
                                                    <td>{{ $student->preferred_teacher ?? '-' }}</td>
                                                    <td>{{ $student->substitute_teacher ?? '-' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#basic-datatables').DataTable({
                paging: true, // Enable pagination
                ordering: true, // Enable column sorting
                searching: true, // Enable search box
                lengthChange: true, // Enable "Show entries"
                pageLength: 10, // Default rows per page
                dom: '<"row mb-3"' +
                    '<"col-md-6"l>' + // "Show entries"
                    '<"col-md-6 text-end"f>' + // Search box right-aligned
                    '>rt' +
                    '<"row mt-3"' +
                    '<"col-md-6"i>' + // Table info
                    '<"col-md-6 text-end"p>' + // Pagination
                    '>',
            });
        });
    </script>

    <script>
        const studentDropdown = document.getElementById('studentDropdown');
        const preferredDropdown = document.getElementById('preferredTeacherDropdown');
        const substituteDropdown = document.getElementById('substituteTeacherDropdown');

        const allTeachers = [...preferredDropdown.options].map(opt => opt.value).filter(name => name);

        studentDropdown.addEventListener('change', () => {
            const selectedOption = studentDropdown.options[studentDropdown.selectedIndex];
            const preferredTeacher = selectedOption.getAttribute('data-preferred') || '';
            const substituteTeacher = selectedOption.getAttribute('data-substitute') || '';

            // Set preferred teacher
            preferredDropdown.value = preferredTeacher;

            // Rebuild substitute dropdown excluding preferred teacher
            substituteDropdown.innerHTML = `<option value="">Select Teacher</option>`;
            allTeachers.forEach(name => {
                if (name !== preferredTeacher) {
                    const opt = document.createElement('option');
                    opt.value = name;
                    opt.textContent = name;
                    if (name === substituteTeacher) opt.selected = true;
                    substituteDropdown.appendChild(opt);
                }
            });
        });

        // Trigger change on page load if old input or editing
        document.addEventListener('DOMContentLoaded', () => {
            if (studentDropdown.value) {
                studentDropdown.dispatchEvent(new Event('change'));
            }
        });
    </script>


@endsection
