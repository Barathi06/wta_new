@php
    /** @var \Illuminate\Pagination\LengthAwarePaginator $testimonials */
@endphp
@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Testimonials</h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="#"><i class="icon-home"></i></a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('testimonials.index') }}">View Testimonials </a></li>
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
                                    <h4 class="card-title">View Testimonials</h4>
                                </div>

                                <div class="col-md-6 d-flex justify-content-end align-items-center gap-3">
                                    <label>Show Entries</label>
                                    <select id="entriesDropdown" class="form-control w-auto">
                                        @foreach ([10, 25, 50, 100] as $entry)
                                            <option value="{{ $entry }}"
                                                {{ session('testimonial_entries', 10) == $entry ? 'selected' : '' }}>
                                                {{ $entry }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <a href="{{ route('testimonials.create') }}" class="btn btn-black btn-round">
                                        <i class="fa fa-plus"></i> Add
                                    </a>
                                    <a href="{{ route('testimonials.reorder') }}" class="btn btn-secondary btn-round">
                                        <i class="fa fa-sort"></i> Reorder
                                    </a>
                                </div>
                            </div>

                            <div class="row justify-content-start text-end mt-3">
                                <div class="col-md-3 col-sm-6">
                                    <select id="nameDropdown" class="form-select">
                                        <option value="">Select Name</option>
                                        @foreach ($uniquename as $name)
                                            <option value="{{ $name }}"
                                                {{ session('testimonial_name') == $name ? 'selected' : '' }}>
                                                {{ $name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <select id="studentNameDropdown" class="form-select">
                                        <option value="">Select Student Name</option>
                                        @foreach ($uniquestudentName as $studentName)
                                            <option value="{{ $studentName }}"
                                                {{ session('testimonial_studentName') == $studentName ? 'selected' : '' }}>
                                                {{ $studentName }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <select id="countryDropdown" class="form-select">
                                        <option value="">Select Country</option>
                                        @foreach ($uniquecountry as $country)
                                            <option value="{{ $country }}"
                                                {{ session('testimonial_country') == $country ? 'selected' : '' }}>
                                                {{ $country }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <ul class="nav nav-pills nav-secondary nav-pills-no-bd" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link {{ session('testimonial_status', 'all') == 'all' ? 'active' : '' }}"
                                                href="javascript:void(0);" onclick="applyFilters('all')">
                                                All <span class="badge badge-count ms-2">{{ $counts['all'] }}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ session('testimonial_status') == 'pending' ? 'active' : '' }}"
                                                href="javascript:void(0);" onclick="applyFilters('pending')">
                                                Pending <span
                                                    class="badge badge-warning ms-2">{{ $counts['pending'] }}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ session('testimonial_status') == 'approved' ? 'active' : '' }}"
                                                href="javascript:void(0);" onclick="applyFilters('approved')">
                                                Approved <span
                                                    class="badge badge-success ms-2">{{ $counts['approved'] }}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ session('testimonial_status') == 'disapproved' ? 'active' : '' }}"
                                                href="javascript:void(0);" onclick="applyFilters('disapproved')">
                                                Disapproved <span
                                                    class="badge badge-danger ms-2">{{ $counts['disapproved'] }}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ session('testimonial_status') == 'delete_requested' ? 'active' : '' }}"
                                                href="javascript:void(0);" onclick="applyFilters('delete_requested')">
                                                Delete Requested <span
                                                    class="badge badge-danger ms-2">{{ $counts['delete_requested'] }}</span>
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
                                            <th>Profile</th>
                                            <th>Date</th>
                                            <th>Name</th>
                                            <th>Student Name</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($testimonials as $testimonial)
                                            @php
                                                $updatedRecordId = session('testimonial_updated_record_id', null);
                                                $isUpdated = $updatedRecordId == $testimonial->id ? 'updated-row' : '';
                                            @endphp
                                            <tr class="text-center {{ $isUpdated }}" data-id="{{ $testimonial->id }}">
                                                <td>{{ ($testimonials->currentPage() - 1) * $testimonials->perPage() + $loop->iteration }}
                                                </td>
                                                <td><img class="img-fluid w-28" width="50px" height="50px"
                                                        src="{{ asset($testimonial->profile) }}" alt="Image"></td>
                                                <td>{{ $testimonial->date }}</td>
                                                <td>{{ $testimonial->name }}</td>
                                                <td>{{ $testimonial->student_name }}</td>
                                                <td>
                                                    <div class="d-flex align-items-center justify-content-center gap-2">

                                                        <!-- Badge -->
                                                        <x-status-badge :status="$testimonial->status" />

                                                        <!-- Warning Icon (Only if Disapproved) -->
                                                        @if ($testimonial->status == 'disapproved' && $testimonial->reason)
                                                            <i class="fas fa-exclamation-circle text-danger icon-blink"
                                                                data-bs-toggle="tooltip" data-bs-placement="top"
                                                                title="Reason: {{ $testimonial->reason }}"
                                                                style="cursor: pointer; font-size: 1.1rem;">
                                                            </i>
                                                        @endif

                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-button-action">
                                                        <button type="button" class="btn btn-primary btn-sm me-2 view-btn"
                                                            data-bs-toggle="offcanvas" data-bs-target="#viewOffcanvas"
                                                            data-url="{{ route('testimonials.show', $testimonial->id) }}"
                                                            title="View Details">
                                                            <i class="fas fa-info-circle"></i>
                                                        </button>
                                                        @if ($testimonial->status != 'delete_requested')
                                                            <a class="btn btn-secondary btn-sm me-2 edit"
                                                                href="{{ route('testimonials.edit', $testimonial->id) }}"
                                                                title="Edit">
                                                                <i class="fa fa-edit fa-lg"></i>
                                                            </a>
                                                            <button type="button"
                                                                class="btn btn-danger btn-sm delete-request-btn"
                                                                data-url="{{ route('testimonials.request-delete', $testimonial->id) }}"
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
                                {{ $testimonials->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Include the reusable offcanvas --}}
            @include('components.site_menus.testimonial-details')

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
                            let name = $('#nameDropdown').val();
                            let studentName = $('#studentNameDropdown').val();
                            let country = $('#countryDropdown').val();
                            let entries = $('#entriesDropdown').val();
                            let currentStatus = status || "{{ session('testimonial_status', 'all') }}";
                            let page = status ? 1 : '{{ request()->input('page', 1) }}';

                            $.post("{{ route('testimonials.filter') }}", {
                                _token: "{{ csrf_token() }}",
                                entries: entries,
                                name: name,
                                studentName: studentName,
                                country: country,
                                status: currentStatus,
                                page: page
                            }, function() {
                                location.reload();
                            });
                        }

                        $('#entriesDropdown').change(function() {
                            applyFilters();
                        });
                        $('#nameDropdown').change(function() {
                            applyFilters();
                        });
                        $('#studentNameDropdown').change(function() {
                            applyFilters();
                        });
                        $('#countryDropdown').change(function() {
                            applyFilters();
                        });
                    });
                </script>
            @endpush
        </div>
    </div>
@endsection
