@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Sobl Syllabuses</h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="#"><i class="icon-home"></i></a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('sobl_syllabuses.index') }}">View Sobl Syllabuses</a></li>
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
                                    <h4 class="card-title">View Sobl Syllabuses</h4>
                                </div>

                                <div class="col-md-6 d-flex justify-content-end align-items-center gap-3">
                                    <label>Show Entries</label>
                                    <select id="entriesDropdown" class="form-control w-auto">
                                        @foreach ([10, 25, 50, 100] as $entry)
                                            <option value="{{ $entry }}"
                                                {{ session('sobl_syllabus_entries', 10) == $entry ? 'selected' : '' }}>
                                                {{ $entry }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <a href="{{ route('sobl_syllabuses.create') }}" class="btn btn-black btn-round">
                                        <i class="fa fa-plus"></i> Add
                                    </a>
                                    <a href="{{ route('sobl_syllabuses.reorder') }}" class="btn btn-secondary btn-round">
                                        <i class="fa fa-sort"></i> Reorder
                                    </a>
                                </div>
                            </div>

                            <div class="row justify-content-start text-end mt-3">
                                <div class="col-md-3 col-sm-6">
                                    <select id="StageDropdown" class="form-select">
                                        <option value="">Select Stage Name</option>
                                        @foreach ($uniqueStages as $stage_name)
                                            <option value="{{ $stage_name }}"
                                                {{ session('sobl_syllabus_stage_name') == $stage_name ? 'selected' : '' }}>
                                                {{ $stage_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <ul class="nav nav-pills nav-secondary nav-pills-no-bd" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link {{ session('sobl_syllabus_status', 'all') == 'all' ? 'active' : '' }}"
                                                href="javascript:void(0);" onclick="applyFilters('all')">
                                                All <span class="badge badge-count ms-2">{{ $counts['all'] }}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ session('sobl_syllabus_status') == 'pending' ? 'active' : '' }}"
                                                href="javascript:void(0);" onclick="applyFilters('pending')">
                                                Pending <span
                                                    class="badge badge-warning ms-2">{{ $counts['pending'] }}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ session('sobl_syllabus_status') == 'approved' ? 'active' : '' }}"
                                                href="javascript:void(0);" onclick="applyFilters('approved')">
                                                Approved <span
                                                    class="badge badge-success ms-2">{{ $counts['approved'] }}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ session('sobl_syllabus_status') == 'disapproved' ? 'active' : '' }}"
                                                href="javascript:void(0);" onclick="applyFilters('disapproved')">
                                                Disapproved <span
                                                    class="badge badge-danger ms-2">{{ $counts['disapproved'] }}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ session('sobl_syllabus_status') == 'delete_requested' ? 'active' : '' }}"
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
                                            <th>Stage Name</th>
                                            <th>Syllabus Name</th>
                                            <th>Thumb Image</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($soblSyllabuses as $soblSyllabus)
                                            @php
                                                $updatedRecordId = session('sobl_syllabus_updated_record_id', null);
                                                $isUpdated = $updatedRecordId == $soblSyllabus->id ? 'updated-row' : '';
                                            @endphp
                                            <tr class="text-center {{ $isUpdated }}" data-id="{{ $soblSyllabus->id }}">
                                                <td>{{ ($soblSyllabuses->currentPage() - 1) * $soblSyllabuses->perPage() + $loop->iteration }}
                                                </td>
                                                <td>{{ $soblSyllabus->stage_name }}</td>
                                                <td>{{ $soblSyllabus->syllabus_name }}</td>
                                                <td><img class="img-fluid w-28" width="50px" height="50px"
                                                        src="{{ asset($soblSyllabus->thumb_image) }}" alt="Thumb Image">
                                                </td>

                                                <td>
                                                    <div class="d-flex align-items-center justify-content-center gap-2">

                                                        <!-- Badge -->
                                                        <x-status-badge :status="$soblSyllabus->status" />

                                                        <!-- Warning Icon (Only if Disapproved) -->
                                                        @if ($soblSyllabus->status == 'disapproved' && $soblSyllabus->reason)
                                                            <i class="fas fa-exclamation-circle text-danger icon-blink"
                                                                data-bs-toggle="tooltip" data-bs-placement="top"
                                                                title="Reason: {{ $soblSyllabus->reason }}"
                                                                style="cursor: pointer; font-size: 1.1rem;">
                                                            </i>
                                                        @endif

                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-button-action">
                                                        <button type="button" class="btn btn-primary btn-sm me-2 view-btn"
                                                            data-bs-toggle="offcanvas" data-bs-target="#viewOffcanvas"
                                                            data-url="{{ route('sobl_syllabuses.show', $soblSyllabus->id) }}"
                                                            title="View Details">
                                                            <i class="fas fa-info-circle"></i>
                                                        </button>
                                                        @if ($soblSyllabus->status != 'delete_requested')
                                                            <a class="btn btn-secondary btn-sm me-2 edit"
                                                                href="{{ route('sobl_syllabuses.edit', $soblSyllabus->id) }}"
                                                                title="Edit">
                                                                <i class="fa fa-edit fa-lg"></i>
                                                            </a>
                                                            <button type="button"
                                                                class="btn btn-danger btn-sm delete-request-btn"
                                                                data-url="{{ route('sobl_syllabuses.request-delete', $soblSyllabus->id) }}"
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
                                {{ $soblSyllabuses->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Include the reusable offcanvas --}}
            @include('components.learning_categories.sobl-syllabus-details')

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
                            let stage_name = $('#StageDropdown').val();
                            let entries = $('#entriesDropdown').val();
                            let currentStatus = status || "{{ session('sobl_syllabus_status', 'all') }}";
                            let page = status ? 1 : '{{ request()->input('page', 1) }}';

                            $.post("{{ route('sobl_syllabuses.filter') }}", {
                                _token: "{{ csrf_token() }}",
                                entries: entries,
                                stage_name: stage_name,
                                status: currentStatus,
                                page: page
                            }, function() {
                                location.reload();
                            });
                        }

                        $('#entriesDropdown').change(function() {
                            applyFilters();
                        });
                        $('#StageDropdown').change(function() {
                            applyFilters();
                        });
                    });
                </script>
            @endpush
        </div>
    </div>
@endsection
