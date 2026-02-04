@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Sub Menus</h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="#"><i class="icon-home"></i></a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('submenus.index') }}">View Sub Menus</a></li>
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
                                    <h4 class="card-title">View Sub Menus</h4>
                                </div>

                                <div class="col-md-6 d-flex justify-content-end align-items-center gap-3">
                                    <label>Show Entries</label>
                                    <select id="entriesDropdown" class="form-control w-auto">
                                        @foreach ([10, 25, 50, 100] as $entry)
                                            <option value="{{ $entry }}"
                                                {{ session('submenu_entries', 10) == $entry ? 'selected' : '' }}>
                                                {{ $entry }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <a href="{{ route('submenus.create') }}" class="btn btn-black btn-round">
                                        <i class="fa fa-plus"></i> Add
                                    </a>
                                    <a href="{{ route('submenus.reorder') }}" class="btn btn-secondary btn-round">
                                        <i class="fa fa-sort"></i> Reorder
                                    </a>
                                </div>
                            </div>

                            <div class="row justify-content-start mt-3 gap-2">
                                <div class="col-md-3">
                                    <select id="mainmenuNameDropdown" class="form-select">
                                        <option value="">Select Main Menu Name</option>
                                        @foreach ($uniqueMainmenuNames as $name)
                                            <option value="{{ $name }}"
                                                {{ session('submenu_mainmenu_name') == $name ? 'selected' : '' }}>
                                                {{ $name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select id="submenuNameDropdown" class="form-select">
                                        <option value="">Select Submenu Name</option>
                                        @foreach ($uniquePageNames as $name)
                                            <option value="{{ $name }}"
                                                {{ session('submenu_name') == $name ? 'selected' : '' }}>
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
                                            <a class="nav-link {{ session('submenu_status', 'all') == 'all' ? 'active' : '' }}"
                                                href="javascript:void(0);" onclick="applyFilters('all')">
                                                All <span class="badge badge-count ms-2">{{ $counts['all'] }}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ session('submenu_status') == 'pending' ? 'active' : '' }}"
                                                href="javascript:void(0);" onclick="applyFilters('pending')">
                                                Pending <span
                                                    class="badge badge-warning ms-2">{{ $counts['pending'] }}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ session('submenu_status') == 'approved' ? 'active' : '' }}"
                                                href="javascript:void(0);" onclick="applyFilters('approved')">
                                                Approved <span
                                                    class="badge badge-success ms-2">{{ $counts['approved'] }}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ session('submenu_status') == 'disapproved' ? 'active' : '' }}"
                                                href="javascript:void(0);" onclick="applyFilters('disapproved')">
                                                Disapproved <span
                                                    class="badge badge-danger ms-2">{{ $counts['disapproved'] }}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{ session('submenu_status') == 'delete_requested' ? 'active' : '' }}"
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
                                            <th>Sub Menu Name</th>
                                            <th>Image</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($submenus as $submenu)
                                            @php
                                                $updatedRecordId = session('submenu_updated_record_id', null);
                                                $isUpdated = $updatedRecordId == $submenu->id ? 'updated-row' : '';
                                            @endphp
                                            <tr class="text-center {{ $isUpdated }}" data-id="{{ $submenu->id }}">
                                                <td>{{ ($submenus->currentPage() - 1) * $submenus->perPage() + $loop->iteration }}
                                                </td>
                                                <td>{{ $submenu->mainmenu_name }}</td>
                                                <td>{{ $submenu->name }}</td>
                                                <td><img class="img-fluid w-28" src="{{ asset($submenu->image) }}"
                                                        alt="Menu Image" style="width: 50px;"></td>

                                                <td>
                                                    <div class="d-flex align-items-center justify-content-center gap-2">

                                                        <!-- Badge -->
                                                        <x-status-badge :status="$submenu->status" />

                                                        <!-- Warning Icon (Only if Disapproved) -->
                                                        @if ($submenu->status == 'disapproved' && $submenu->reason)
                                                            <i class="fas fa-exclamation-circle text-danger icon-blink"
                                                                data-bs-toggle="tooltip" data-bs-placement="top"
                                                                title="Reason: {{ $submenu->reason }}"
                                                                style="cursor: pointer; font-size: 1.1rem;">
                                                            </i>
                                                        @endif

                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-button-action">
                                                        <button type="button" class="btn btn-primary btn-sm me-2 view-btn"
                                                            data-bs-toggle="offcanvas" data-bs-target="#viewOffcanvas"
                                                            data-url="{{ route('submenus.show', $submenu->id) }}"
                                                            title="View Details">
                                                            <i class="fas fa-info-circle"></i>
                                                        </button>
                                                        @if ($submenu->status != 'delete_requested')
                                                            <a class="btn btn-secondary btn-sm me-2 edit"
                                                                href="{{ route('submenus.edit', $submenu->id) }}"
                                                                title="Edit">
                                                                <i class="fa fa-edit fa-lg"></i>
                                                            </a>
                                                            <button type="button"
                                                                class="btn btn-danger btn-sm delete-request-btn"
                                                                data-url="{{ route('submenus.request-delete', $submenu->id) }}"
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
                                {{ $submenus->links() }}
                            </div>
                        </div>
                    </div>
                </div>

                @include('components.site_menus.submenu-details')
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

                            window.applyFilters = function(status = null) {
                                let entries = $('#entriesDropdown').val();
                                let submenuName = $('#submenuNameDropdown').val();
                                let mainmenuName = $('#mainmenuNameDropdown').val();
                                let currentStatus = status || "{{ session('submenu_status', 'all') }}";
                                let page = status ? 1 : '{{ request()->input('page', 1) }}';

                                $.post("{{ route('submenus.filter') }}", {
                                    _token: "{{ csrf_token() }}",
                                    entries: entries,
                                    name: submenuName,
                                    mainmenu_name: mainmenuName,
                                    status: currentStatus,
                                    page: page
                                }, function() {
                                    location.reload();
                                });
                            }

                            $('#entriesDropdown, #submenuNameDropdown, #mainmenuNameDropdown').change(function() {
                                applyFilters();
                            });
                        });
                    </script>
                @endpush
            </div>
        </div>
    @endsection
