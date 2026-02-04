@extends('layouts.admin')

@section('content')
    <script>
        window.updateStatusRoute = @json(route('students.updateStatus', ['student' => '__ID__']));
    </script>
    <script>
        window.DestroyRoute = @json(route('students.destroy', ['student' => '__ID__']));
    </script>

    <style>
        .ontrial-row {
            background-color: #d0e8fd !important;
            font-weight: 500;
        }
    </style>

    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Registered Students</h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="#"><i class="icon-home"></i></a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('students.registered') }}">View Registered Students </a></li>
            </ul>
        </div>

        <div class="page-category">
            <div class="container-fluid">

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
                                    <h4 class="card-title">View Registered Students</h4>
                                </div>

                                <div class="col-md-6 d-flex justify-content-end align-items-center gap-3">
                                    <label>Show Entries</label>
                                    <select id="entriesDropdown" class="form-control w-auto">
                                        @foreach ([10, 25, 50, 100] as $entry)
                                            <option value="{{ $entry }}"
                                                {{ session('student_entries', 10) == $entry ? 'selected' : '' }}>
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
                                                {{ session('student_name') == $name ? 'selected' : '' }}>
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
                                            <th>Registered Date & time</th>
                                            <th>Student Name</th>
                                            <th>Parent Name</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($students as $student)
                                            @php
                                                $updatedRecordId = session('student_updated_record_id', null);
                                                $isUpdated = $updatedRecordId == $student->id ? 'updated-row' : '';
                                                $isOntrial = $student->status === 'ontrial' ? 'ontrial-row' : '';
                                                $hasArimukaVakuppu = $student->trials->contains(
                                                    'class_type',
                                                    'அறிமுக வகுப்பு',
                                                );
                                            @endphp
                                            <tr class="text-center {{ $isUpdated }} " data-id="{{ $student->id }}">
                                                <td class="{{ $isOntrial }}">
                                                    {{ ($students->currentPage() - 1) * $students->perPage() + $loop->iteration }}
                                                </td>
                                                <td class="{{ $isOntrial }}">{{ $student->created_at }}</td>
                                                <td class="{{ $isOntrial }}">{{ $student->student_name }}</td>
                                                <td class="{{ $isOntrial }}">{{ $student->parent_name }}</td>

                                                <td class="{{ $isOntrial }}">
                                                    <x-status-badge :status="$student->status" />
                                                </td>



                                                <td class="{{ $isOntrial }}">
                                                    <div class="form-button-action">

                                                        <button type="button" class="btn btn-primary btn-sm me-2 view-btn"
                                                            data-bs-toggle="offcanvas" title="View Details"
                                                            data-bs-target="#viewOffcanvas"
                                                            data-url="{{ route('students.show', $student->id) }}">
                                                            <i class="fas fa-info-circle"></i>
                                                        </button>
                                                        @if (!$hasArimukaVakuppu)
                                                            <button type="button"
                                                                class="btn btn-info btn-sm me-2 trial-btn"
                                                                data-bs-toggle="modal" data-id="{{ $student->id }}"
                                                                data-bs-target="#trialModal" title="Schedule Trial Class">
                                                                <i class="fas fa-calendar-alt"></i>
                                                            </button>
                                                        @endif
                                                        <button type="button"
                                                            class="btn btn-success btn-sm me-2 status-btn"
                                                            data-id="{{ $student->id }}" data-status="activated"
                                                            title="Activate">
                                                            <i class="fas fa-thumbs-up"></i>
                                                        </button>

                                                        <button type="button"
                                                            class="btn btn-warning btn-sm me-2 delete-btn"
                                                            data-bs-toggle="modal" data-id="{{ $student->id }}"
                                                            data-bs-target="#deleteModal" title="Remove">
                                                            <i class="fas fa-trash-alt fa-lg"></i>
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

            <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-warning">
                            <h5 class="modal-title">Confirm Delete</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            Are you sure you want to delete this item?
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- trial model --}}

            <div class="modal fade" id="trialModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-info text-white">
                            <h5 class="modal-title">Schedule Trial Class</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <form id="trialForm">
                            @csrf
                            <div class="modal-body">
                                <input type="hidden" id="trial_student_id" name="student_id">

                                <div class="mb-3">
                                    <label for="trial_date" class="form-label">Trial Date</label>
                                    <input type="text" class="form-control" id="trial_date" name="trial_date"
                                        placeholder="Select Date" required>
                                </div>
                                <div class="mb-3">
                                    <label for="trial_time" class="form-label">Trial Time</label>
                                    {{-- input புலத்தை மாற்றுகிறோம் --}}
                                    <input type="text" class="form-control" id="trial_time" name="trial_time"
                                        placeholder="Select Trial Time" required> 
                                        {{-- readonly நீக்கப்பட்டுள்ளது --}}
                                </div>
                                <div class="mb-3">
                                    <label for="teacher_name" class="form-label">Assign Teacher</label>
                                    <select class="form-select" id="teacher_name" name="teacher_name" required>
                                        <option value="">Select Teacher</option>
                                        @foreach ($teachers as $teacher)
                                            <option value="{{ $teacher->name }}">{{ $teacher->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-info">Schedule</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Include the reusable offcanvas --}}
            @include('components.students.registered-details')

            <script>
                $(document).ready(function() {
                    $("#basic-datatables").DataTable({
                        paging: false,
                        searching: true,
                        ordering: true,
                        dom: '<"d-flex justify-content-end mb-3"<"search-box"f>>rt<"clear">',
                    });
                });

                $(document).ready(function() {
                    function applyFilters() {
                        let name = $('#studentNameDropdown').val();
                        let currentPage = '{{ request()->input('page', 1) }}';

                        $.post("{{ route('students.registered-filter') }}", {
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


                document.addEventListener('DOMContentLoaded', function() {
                    flatpickr("#trial_date", {
                        dateFormat: "d-m-Y",
                    });
                    flatpickr("#trial_time", {
                        enableTime: true,
                        noCalendar: true,
                        dateFormat: "h:i K",
                        // defaultDate: "10:00 AM"
                    });

                    // Trial பட்டனைக் கிளிக் செய்யும்போது மாணவர் ID-ஐ modal-இல் சேமிக்க
                    document.querySelectorAll('.trial-btn').forEach(button => {
                        button.addEventListener('click', function() {
                            const studentId = this.getAttribute('data-id');
                            // மாணவர் ID-ஐ modal-இல் உள்ள hidden input-இல் சேமிக்கிறோம்
                            document.getElementById('trial_student_id').value =
                            studentId; // <== இங்கே பிரச்சினை இருக்கலாம்
                        });
                    });


                    // Trial Form-ஐ submit செய்யும்போது
                    const trialForm = document.getElementById('trialForm');
                    trialForm.addEventListener('submit', function(e) {
                        e.preventDefault();
                        const formData = new FormData(trialForm);
                        const data = Object.fromEntries(formData.entries());

                        fetch("{{ route('students.scheduleTrial') }}", {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                        .getAttribute('content')
                                },
                                body: JSON.stringify(data)
                            })
                            .then(response => response.json())
                            .then(result => {
                                if (result.success) {
                                    const trialModalEl = document.getElementById('trialModal');
                                    const trialModal = bootstrap.Modal.getInstance(trialModalEl);
                                    if (trialModal) {
                                        trialModal.hide();
                                    }
                                    showToast(result.success, result.status);

                                    setTimeout(function() {
                                        window.location.href = "{{ route('students.registered') }}";
                                    }, 3000); 
                                } else {
                                    alert(result.error || 'An unknown error occurred.');
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                alert('An error occurred while scheduling the trial.');
                            });
                    });
                });
            </script>

        </div>
    </div>
@endsection
