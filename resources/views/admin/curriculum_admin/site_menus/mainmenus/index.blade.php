@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Main Menus</h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="#"><i class="icon-home"></i></a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('mainmenus.index') }}">View Main Menus</a></li>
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
                                    <h4 class="card-title">View Main Menus</h4>
                                </div>

                                <div class="col-md-6 d-flex justify-content-end align-items-center gap-3">
                                    <label>Show Entries</label>
                                    <select id="entriesDropdown" class="form-control w-auto">
                                        @foreach ([10, 25, 50, 100] as $entry)
                                            <option value="{{ $entry }}"
                                                {{ session('mainmenu_entries', 10) == $entry ? 'selected' : '' }}>
                                                {{ $entry }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <a href="{{ route('mainmenus.create') }}" class="btn btn-black btn-round">
                                        <i class="fa fa-plus"></i> Add
                                    </a>
                                    <a href="{{ route('mainmenus.reorder') }}" class="btn btn-secondary btn-round">
                                        <i class="fa fa-sort"></i> Reorder
                                    </a>
                                </div>
                            </div>

                            <div class="row justify-content-start text-end mt-3">
                                <div class="col-md-3 col-sm-6">
                                    <select id="mainmenuNameDropdown" class="form-select">
                                        <option value="">Select Mainmenu Name</option>
                                        @foreach ($uniquePageNames as $name)
                                            <option value="{{ $name }}"
                                                {{ session('mainmenu_name') == $name ? 'selected' : '' }}>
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
                                            <a class="nav-link {{ session('mainmenu_status', 'all') == 'all' ? 'active' : '' }}"
                                                href="javascript:void(0);" onclick="applyFilters('all')">
                                                All <span class="badge badge-count ms-2">{{ $counts['all'] }}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ session('mainmenu_status') == 'pending' ? 'active' : '' }}"
                                                href="javascript:void(0);" onclick="applyFilters('pending')">
                                                Pending <span
                                                    class="badge badge-warning ms-2">{{ $counts['pending'] }}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ session('mainmenu_status') == 'approved' ? 'active' : '' }}"
                                                href="javascript:void(0);" onclick="applyFilters('approved')">
                                                Approved <span
                                                    class="badge badge-success ms-2">{{ $counts['approved'] }}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ session('mainmenu_status') == 'disapproved' ? 'active' : '' }}"
                                                href="javascript:void(0);" onclick="applyFilters('disapproved')">
                                                Disapproved <span
                                                    class="badge badge-danger ms-2">{{ $counts['disapproved'] }}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ session('mainmenu_status') == 'delete_requested' ? 'active' : '' }}"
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
                                            <th>Main Menu Name</th>
                                            <th>Image</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($mainmenus as $mainmenu)
                                            @php
                                                $updatedRecordId = session('mainmenu_updated_record_id', null);
                                                $isUpdated = $updatedRecordId == $mainmenu->id ? 'updated-row' : '';
                                            @endphp
                                            <tr class="text-center {{ $isUpdated }}" data-id="{{ $mainmenu->id }}">
                                                <td>{{ ($mainmenus->currentPage() - 1) * $mainmenus->perPage() + $loop->iteration }}
                                                </td>
                                                <td>{{ $mainmenu->name }}</td>
                                                <td><img class="img-fluid w-28" src="{{ asset($mainmenu->image) }}"
                                                        alt="Menu Image"></td>

                                                <td>
                                                    <div class="d-flex align-items-center justify-content-center gap-2">

                                                        <!-- Badge -->
                                                        <x-status-badge :status="$mainmenu->status" />

                                                        <!-- Warning Icon (Only if Disapproved) -->
                                                        @if ($mainmenu->status == 'disapproved' && $mainmenu->reason)
                                                            <i class="fas fa-exclamation-circle text-danger icon-blink"
                                                                data-bs-toggle="tooltip" data-bs-placement="top"
                                                                title="Reason: {{ $mainmenu->reason }}"
                                                                style="cursor: pointer; font-size: 1.1rem;">
                                                            </i>
                                                        @endif

                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-button-action">
                                                        <button type="button" class="btn btn-primary btn-sm me-2 view-btn"
                                                            data-bs-toggle="offcanvas" data-bs-target="#viewOffcanvas"
                                                            data-url="{{ route('mainmenus.show', $mainmenu->id) }}"
                                                            title="View Details">
                                                            <i class="fas fa-info-circle"></i>
                                                        </button>
                                                        @if ($mainmenu->status != 'delete_requested')
                                                            <a class="btn btn-secondary me-2 btn-sm edit"
                                                                href="{{ route('mainmenus.edit', $mainmenu->id) }}"
                                                                title="Edit">
                                                                <i class="fa fa-edit fa-lg"></i>
                                                            </a>
                                                            <button type="button"
                                                                class="btn btn-danger btn-sm delete-request-btn"
                                                                data-url="{{ route('mainmenus.request-delete', $mainmenu->id) }}"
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
                                {{ $mainmenus->links() }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Include the reusable offcanvas --}}
                @include('components.site_menus.mainmenu-details')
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
                                let entries = $('#entriesDropdown').val();
                                let mainmenuName = $('#mainmenuNameDropdown').val();
                                let currentStatus = status || "{{ session('mainmenu_status', 'all') }}";

                                let page = status ? 1 : '{{ request()->input('page', 1) }}';

                                $.post("{{ route('mainmenus.filter') }}", {
                                    _token: "{{ csrf_token() }}",
                                    entries: entries,
                                    name: mainmenuName,
                                    status: currentStatus,
                                    page: page
                                }, function() {
                                    location.reload();
                                });
                            }

                            $('#entriesDropdown').change(function() {
                                applyFilters();
                            });

                            $('#mainmenuNameDropdown').change(function() {
                                applyFilters();
                            });
                        });
                    </script>
                @endpush
            </div>
        </div>
    @endsection
