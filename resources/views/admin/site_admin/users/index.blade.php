@extends('layouts.admin')

@section('content')
    <script>
        window.DestroyRoute = @json(route('users.destroy', ['user' => '__ID__']));
    </script>
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Users</h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="#"><i class="icon-home"></i></a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('users.index') }}">View Users </a></li>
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
                                    <h4 class="card-title">View Users</h4>
                                </div>

                                <div class="col-md-6 d-flex justify-content-end align-items-center gap-3">
                                    <label>Show Entries</label>
                                    <select id="entriesDropdown" class="form-control w-auto">
                                        @foreach ([10, 25, 50, 100] as $entry)
                                            <option value="{{ $entry }}"
                                                {{ session('user_entries', 10) == $entry ? 'selected' : '' }}>
                                                {{ $entry }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <a href="{{ route('users.create') }}" class="btn btn-black btn-round">
                                        <i class="fa fa-plus"></i> Add New
                                    </a>
                                </div>
                            </div>

                            <div class="row justify-content-start text-end mt-3">
                                <div class="col-md-3 col-sm-6">
                                    <select id="staffNameDropdown" class="form-select">
                                        <option value="">Select Staff Name</option>
                                        @foreach ($uniqueStaffName as $name)
                                            <option value="{{ $name }}"
                                                {{ session('user_name') == $name ? 'selected' : '' }}>
                                                {{ $name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <select id="roleDropdown" class="form-select">
                                        <option value="">Select Role</option>
                                        <option value="curriculum_admin"
                                            {{ old('role', session('users_role')) == 'curriculum_admin' ? 'selected' : '' }}>
                                            Curriculum Admin</option>
                                        <option value="site_admin"
                                            {{ old('role', session('users_role')) == 'site_admin' ? 'selected' : '' }}>
                                            Site Admin</option>
                                        <option value="principal"
                                            {{ old('role', session('users_role')) == 'principal' ? 'selected' : '' }}>
                                            Principal</option>
                                        <option value="hod"
                                            {{ old('role', session('users_role')) == 'hod' ? 'selected' : '' }}>
                                            HOD</option>
                                        <option value="teacher"
                                            {{ old('role', session('users_role')) == 'teacher' ? 'selected' : '' }}>
                                            Teacher</option>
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
                                            <th></th>
                                            <th>Profile</th>
                                            <th>Staff Name</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($users as $user)
                                            @php
                                                $updatedRecordId = session('user_updated_record_id', null);
                                                $isUpdated = $updatedRecordId == $user->id ? 'updated-row' : '';
                                            @endphp
                                            <tr class="text-center {{ $isUpdated }}" data-id="{{ $user->id }}">
                                                <td>{{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}
                                                </td>
                                                <td>
                                                    <a class="toggle-status-btn" style="cursor: pointer;"
                                                        data-id="{{ $user->id }}"
                                                        data-url="{{ route('users.updateStatus') }}" title="Toggle Status">
                                                        @if ($user->status === 'active')
                                                            <i class="fas fa-toggle-on text-success fs-4"></i>
                                                        @else
                                                            <i class="fas fa-toggle-on text-danger fs-4"></i>
                                                        @endif
                                                    </a>
                                                </td>
                                                <td><img class="img-fluid w-28" width="50px" height="50px"
                                                        src="{{ asset($user->profile) }}" alt="Image"></td>
                                                <td>{{ $user->name }}</td>
                                                <td>{{ $user->email }}</td>
                                                <td>{{ $user->role }}</td>
                                                <td>
                                                    <x-status-badge :status="$user->status" />
                                                </td>



                                                <td>
                                                    <div class="form-button-action">
                                                        <button type="button" class="btn btn-primary btn-sm me-2 view-btn"
                                                            data-bs-toggle="offcanvas" data-bs-target="#viewOffcanvas"
                                                            data-url="{{ route('users.show', $user->id) }}" title="View Details">
                                                            <i class="fas fa-info-circle"></i>
                                                        </button>
                                                        <a class="btn btn-secondary btn-sm me-2 edit"
                                                            href="{{ route('users.edit', $user->id) }}" title="Edit">
                                                            <i class="fa fa-edit fa-lg"></i>
                                                        </a>

                                                        <button type="button"
                                                            class="btn btn-warning btn-sm me-2 delete-btn"
                                                            data-bs-toggle="modal" data-id="{{ $user->id }}"
                                                            data-bs-target="#deleteModal" title="Remove">
                                                            <i class="fas fa-trash-alt fa-lg"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>

                                </table>
                                {{ $users->links() }}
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
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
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

            {{-- Include the reusable offcanvas --}}
            @include('components.user-details')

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
                        let name = $('#staffNameDropdown').val();
                        let role = $('#roleDropdown').val();
                        let currentPage = '{{ request()->input('page', 1) }}';

                        $.post("{{ route('users.filter') }}", {
                            _token: "{{ csrf_token() }}",
                            entries: $('#entriesDropdown').val(),
                            name: name,
                            role: role,
                            page: currentPage
                        }, function() {
                            location.reload();
                        });
                    }

                    $('#entriesDropdown').change(applyFilters);
                    $('#staffNameDropdown').change(applyFilters);
                    $('#roleDropdown').change(applyFilters);
                });
            </script>

        </div>
    </div>
@endsection
