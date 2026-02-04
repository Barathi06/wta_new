@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Samacheer Syllabuses</h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="#"><i class="icon-home"></i></a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('samacheer_syllabuses.index') }}">View Samacheer Syllabuses</a></li>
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
                                <div class="col-md-6">
                                    <h4 class="card-title">View Samacheer Syllabuses</h4>
                                </div>

                                <div class="col-md-6 d-flex justify-content-end align-items-center gap-3">
                                    <label>Show Entries</label>
                                    <select id="entriesDropdown" class="form-control w-auto">
                                        @foreach ([10, 25, 50, 100] as $entry)
                                            <option value="{{ $entry }}"
                                                {{ session('samacheer_syllabus_entries', 10) == $entry ? 'selected' : '' }}>
                                                {{ $entry }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <a href="{{ route('samacheer_syllabuses.create') }}" class="btn btn-black btn-round">
                                        <i class="fa fa-plus"></i> Add
                                    </a>
                                    <a href="{{ route('samacheer_syllabuses.reorder') }}"
                                        class="btn btn-secondary btn-round">
                                        <i class="fa fa-sort"></i> Reorder
                                    </a>
                                </div>
                            </div>

                            <div class="row justify-content-start text-end mt-3">
                                <div class="col-md-3 col-sm-6">
                                    <select id="classNameDropdown" class="form-select">
                                        <option value="">Select Class Name</option>
                                        @foreach ($uniqueClassNames as $class_name)
                                            <option value="{{ $class_name }}"
                                                {{ session('samacheer_syllabus_class_name') == $class_name ? 'selected' : '' }}>
                                                {{ $class_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3 col-sm-6">
                                    <select id="subjectNameDropdown" class="form-select">
                                        <option value="">Select Subject Name</option>
                                        @if (session('samacheer_syllabus_class_name'))
                                            @foreach (App\Models\Admin\LearningCategory\SamacheerSubject::where('class_name', session('samacheer_syllabus_class_name'))->where('status', 'approved')->pluck('subject_name') as $subject_name)
                                                <option value="{{ $subject_name }}"
                                                    {{ session('samacheer_syllabus_subject_name') == $subject_name ? 'selected' : '' }}>
                                                    {{ $subject_name }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <ul class="nav nav-pills nav-secondary nav-pills-no-bd" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link {{ session('samacheer_syllabus_status', 'all') == 'all' ? 'active' : '' }}"
                                                href="javascript:void(0);" onclick="applyFilters('all')">
                                                All <span class="badge badge-count ms-2">{{ $counts['all'] }}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ session('samacheer_syllabus_status') == 'pending' ? 'active' : '' }}"
                                                href="javascript:void(0);" onclick="applyFilters('pending')">
                                                Pending <span
                                                    class="badge badge-warning ms-2">{{ $counts['pending'] }}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ session('samacheer_syllabus_status') == 'approved' ? 'active' : '' }}"
                                                href="javascript:void(0);" onclick="applyFilters('approved')">
                                                Approved <span
                                                    class="badge badge-success ms-2">{{ $counts['approved'] }}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ session('samacheer_syllabus_status') == 'disapproved' ? 'active' : '' }}"
                                                href="javascript:void(0);" onclick="applyFilters('disapproved')">
                                                Disapproved <span
                                                    class="badge badge-danger ms-2">{{ $counts['disapproved'] }}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ session('samacheer_syllabus_status') == 'delete_requested' ? 'active' : '' }}"
                                                href="javascript:void(0);" onclick="applyFilters('delete_requested')">
                                                Delete Requested <span
                                                    class="badge bg-dark ms-2">{{ $counts['delete_requested'] }}</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="basic-datatables" class="table table-striped table-hover">
                                    <thead class="table-dark text-white">
                                        <tr class="text-center">
                                            <th>#</th>
                                            <th>Class Name</th>
                                            <th>Subject Name</th>
                                            <th>Syllabus Name</th>
                                            <th>Thumb Image</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($samacheerSyllabuses as $samacheerSyllabus)
                                            @php
                                                $updatedRecordId = session(
                                                    'samacheer_syllabus_updated_record_id',
                                                    null,
                                                );
                                                $isUpdated =
                                                    $updatedRecordId == $samacheerSyllabus->id ? 'updated-row' : '';
                                            @endphp
                                            <tr class="text-center {{ $isUpdated }}"
                                                data-id="{{ $samacheerSyllabus->id }}">
                                                <td>{{ ($samacheerSyllabuses->currentPage() - 1) * $samacheerSyllabuses->perPage() + $loop->iteration }}
                                                </td>
                                                <td>{{ $samacheerSyllabus->class_name }}</td>
                                                <td>{{ $samacheerSyllabus->subject_name }}</td>
                                                <td>{{ $samacheerSyllabus->syllabus_name }}</td>
                                                <td><img class="img-fluid w-28" width="50px" height="50px"
                                                        src="{{ asset($samacheerSyllabus->thumb_image) }}"
                                                        alt="Thumb Image"></td>

                                                <td>
                                                    <div class="d-flex align-items-center justify-content-center gap-2">

                                                        <!-- Badge -->
                                                        <x-status-badge :status="$samacheerSyllabus->status" />

                                                        <!-- Warning Icon (Only if Disapproved) -->
                                                        @if ($samacheerSyllabus->status == 'disapproved' && $samacheerSyllabus->reason)
                                                            <i class="fas fa-exclamation-circle text-danger icon-blink"
                                                                data-bs-toggle="tooltip" data-bs-placement="top"
                                                                title="Reason: {{ $samacheerSyllabus->reason }}"
                                                                style="cursor: pointer; font-size: 1.1rem;">
                                                            </i>
                                                        @endif

                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-button-action">
                                                        <button type="button" class="btn btn-primary btn-sm me-2 view-btn"
                                                            data-bs-toggle="offcanvas" data-bs-target="#viewOffcanvas"
                                                            data-url="{{ route('samacheer_syllabuses.show', $samacheerSyllabus->id) }}"
                                                            title="View Details">
                                                            <i class="fas fa-info-circle"></i>
                                                        </button>
                                                        @if ($samacheerSyllabus->status != 'delete_requested')
                                                            <a class="btn btn-secondary btn-sm me-2 edit"
                                                                href="{{ route('samacheer_syllabuses.edit', $samacheerSyllabus->id) }}"
                                                                title="Edit">
                                                                <i class="fa fa-edit fa-lg"></i>
                                                            </a>
                                                            <button type="button"
                                                                class="btn btn-danger btn-sm delete-request-btn"
                                                                data-url="{{ route('samacheer_syllabuses.request-delete', $samacheerSyllabus->id) }}"
                                                                title="Request Delete">
                                                                <i class="fas fa-trash-alt"></i>
                                                            </button>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>

                                </table>
                                {{ $samacheerSyllabuses->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Include the reusable offcanvas --}}
            @include('components.learning_categories.samacheer-syllabus-details')

            @include('layouts.partials.deleteReasonModal')
            @push('scripts')
                @include('layouts.partials.delete-request-script')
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
                        window.applyFilters = function(status = null) {
                            let className = $('#classNameDropdown').val();
                            let subjectName = $('#subjectNameDropdown').val();
                            let entries = $('#entriesDropdown').val();
                            let currentStatus = status || "{{ session('samacheer_syllabus_status', 'all') }}";
                            let page = status ? 1 : '{{ request()->input('page', 1) }}';

                            if (!className) {
                                $('#subjectNameDropdown').html('<option value="">Select Subject Name</option>');
                                subjectName = '';
                            }

                            $.post("{{ route('samacheer_syllabuses.filter') }}", {
                                _token: "{{ csrf_token() }}",
                                entries: entries,
                                class_name: className,
                                subject_name: subjectName,
                                status: currentStatus,
                                page: page
                            }, function() {
                                location.reload();
                            });
                        }

                        $('#entriesDropdown').change(function() {
                            applyFilters();
                        });
                        $('#subjectNameDropdown').change(function() {
                            applyFilters();
                        });

                        $('#classNameDropdown').change(function() {
                            let className = $(this).val();
                            $('#subjectNameDropdown').html('<option value="">Select Subject Name</option>');

                            if (className) {
                                $.get("{{ route('samacheer_syllabuses.filter') }}", {
                                    class_name: className
                                }, function(response) {
                                    let options = '<option value="">Select Subject Name</option>';
                                    if (response.subjectNames) {
                                        response.subjectNames.forEach(subjectName => options +=
                                            `<option value="${subjectName}">${subjectName}</option>`);
                                    }
                                    $('#subjectNameDropdown').html(options);
                                });
                            }
                            applyFilters();
                        });
                    });
                </script>
            @endpush
        </div>
    </div>
@endsection
