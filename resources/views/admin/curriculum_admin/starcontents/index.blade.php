@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Star Contents</h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="#"><i class="icon-home"></i></a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('starcontents.index') }}">View Star Contents</a></li>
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
                                    <h4 class="card-title">View Star Contents</h4>
                                </div>

                                <div class="col-md-6 d-flex justify-content-end align-items-center gap-3">
                                    <label>Show Entries</label>
                                    <select id="entriesDropdown" class="form-control w-auto">
                                        @foreach ([10, 25, 50, 100] as $entry)
                                            <option value="{{ $entry }}"
                                                {{ session('starcontent_entries', 10) == $entry ? 'selected' : '' }}>
                                                {{ $entry }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <a href="{{ route('starcontents.create') }}" class="btn btn-black btn-round">
                                        <i class="fa fa-plus"></i> Add
                                    </a>
                                    <a href="{{ route('starcontents.reorder') }}" class="btn btn-secondary btn-round">
                                        <i class="fa fa-sort"></i> Reorder
                                    </a>
                                </div>
                            </div>

                            <div class="row justify-content-start text-end mt-3">
                                <div class="col-md-3 col-sm-6">
                                    <select id="nameDropdown" class="form-select">
                                        <option value="">Select Name</option>
                                        @foreach ($uniqueNames as $name)
                                            <option value="{{ $name }}"
                                                {{ session('starcontent_name') == $name ? 'selected' : '' }}>
                                                {{ $name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>

                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <ul class="nav nav-pills nav-secondary nav-pills-no-bd" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link {{ session('starcontent_status', 'all') == 'all' ? 'active' : '' }}"
                                                href="javascript:void(0);" onclick="applyFilters('all')">
                                                All <span class="badge badge-count ms-2">{{ $counts['all'] }}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ session('starcontent_status') == 'pending' ? 'active' : '' }}"
                                                href="javascript:void(0);" onclick="applyFilters('pending')">
                                                Pending <span
                                                    class="badge badge-warning ms-2">{{ $counts['pending'] }}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ session('starcontent_status') == 'approved' ? 'active' : '' }}"
                                                href="javascript:void(0);" onclick="applyFilters('approved')">
                                                Approved <span
                                                    class="badge badge-success ms-2">{{ $counts['approved'] }}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ session('starcontent_status') == 'disapproved' ? 'active' : '' }}"
                                                href="javascript:void(0);" onclick="applyFilters('disapproved')">
                                                Disapproved <span
                                                    class="badge badge-danger ms-2">{{ $counts['disapproved'] }}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ session('starcontent_status') == 'delete_requested' ? 'active' : '' }}"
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
                                            <th>Name</th>
                                            <th>Youtube Link</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($starcontents as $content)
                                            @php
                                                $updatedRecordId = session('starcontent_updated_record_id', null);
                                                $isUpdated = $updatedRecordId == $content->id ? 'updated-row' : '';
                                            @endphp
                                            <tr class="text-center {{ $isUpdated }}" data-id="{{ $content->id }}">
                                                <td>{{ ($starcontents->currentPage() - 1) * $starcontents->perPage() + $loop->iteration }}
                                                </td>
                                                <td>{{ $content->name }}</td>
                                                <td>
                                                    @if ($content->youtube_link)
                                                        <a href="{{ $content->youtube_link }}" target="_blank"
                                                            class="text-danger" title="Watch Video">
                                                            <i class="fab fa-youtube fa-2x"></i>
                                                        </a>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center justify-content-center gap-2">

                                                        <!-- Badge -->
                                                        <x-status-badge :status="$content->status" />

                                                        <!-- Warning Icon (Only if Disapproved) -->
                                                        @if ($content->status == 'disapproved' && $content->reason)
                                                            <i class="fas fa-exclamation-circle text-danger icon-blink"
                                                                data-bs-toggle="tooltip" data-bs-placement="top"
                                                                title="Reason: {{ $content->reason }}"
                                                                style="cursor: pointer; font-size: 1.1rem;">
                                                            </i>
                                                        @endif

                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-button-action">

                                                        @if ($content->status != 'delete_requested')
                                                            <a class="btn btn-secondary btn-sm me-2 edit"
                                                                href="{{ route('starcontents.edit', $content->id) }}"
                                                                title="Edit">
                                                                <i class="fa fa-edit"></i>
                                                            </a>
                                                            <button type="button"
                                                                class="btn btn-danger btn-sm delete-request-btn"
                                                                data-url="{{ route('starcontents.request-delete', $content->id) }}"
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
                                {{ $starcontents->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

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
                            let link = $('#linkDropdown').val();
                            let entries = $('#entriesDropdown').val();
                            let currentStatus = status || "{{ session('starcontent_status', 'all') }}";
                            let page = status ? 1 : '{{ request()->input('page', 1) }}';

                            if (!name) {
                                $('#linkDropdown').html('<option value="">Select Youtube Link</option>');
                                link = '';
                            }

                            $.post("{{ route('starcontents.filter') }}", {
                                _token: "{{ csrf_token() }}",
                                entries: entries,
                                name: name,
                                youtube_link: link,
                                status: currentStatus,
                                page: page
                            }, function() {
                                location.reload();
                            });
                        }

                        $('#entriesDropdown').change(function() {
                            applyFilters();
                        });
                        $('#linkDropdown').change(function() {
                            applyFilters();
                        });

                        $('#nameDropdown').change(function() {
                            let name = $(this).val();
                            $('#linkDropdown').html('<option value="">Select Youtube Link</option>');

                            if (name) {
                                $.get("{{ route('starcontents.filter') }}", {
                                    name: name
                                }, function(response) {
                                    let options = '<option value="">Select Youtube Link</option>';
                                    response.links.forEach(link => options +=
                                        `<option value="${link}">${link}</option>`);
                                    $('#linkDropdown').html(options);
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
