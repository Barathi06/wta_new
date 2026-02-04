@extends('layouts.admin')

@section('content')
    <script>
        window.DestroyRoute = @json(route('fees-entry.destroy', ['fees_entry' => '__ID__']));
    </script>

    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">View Fees Entry</h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="#"><i class="icon-home"></i></a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('fees-entry.index') }}">View Fees Entry </a></li>
            </ul>
        </div>

        <div class="page-category">
            <div class="container-fluid">
                <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055">
                    <div id="toast-success" class="toast align-items-center border-0" role="alert" aria-live="assertive"
                        aria-atomic="true">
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
                                <div class="col-12 col-md-6 mb-2 mb-md-0">
                                    <h4 class="card-title">View Fees Entry</h4>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div
                                        class="d-flex flex-column flex-md-row justify-content-md-end align-items-start align-items-md-center gap-2 gap-md-3">
                                        <div class="d-flex align-items-center gap-2 w-100 w-md-auto">
                                            <label class="mb-0">Show Entries</label>
                                            <select id="entriesDropdown" class="form-control w-auto">
                                                @foreach ([10, 25, 50, 100] as $entry)
                                                    <option value="{{ $entry }}"
                                                        {{ session('fees_entry_entries', 10) == $entry ? 'selected' : '' }}>
                                                        {{ $entry }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <a href="{{ route('fees-entry.create') }}"
                                            class="btn btn-black btn-round w-100 w-md-auto">
                                            <i class="fa fa-plus"></i>&nbsp; Add Fees Entry
                                        </a>

                                        <a href="{{ route('fees-entry.payment-update') }}"
                                            class="btn btn-success btn-round w-100 w-md-auto">
                                            <i class="fas fa-rupee-sign"></i>&nbsp; Update Fees Entry
                                        </a>
                                    </div>
                                </div>
                            </div>


                            <div class="row justify-content-start text-end mt-3">
                                <div class="col-md-3 col-sm-6">
                                    <select id="parentEmailDropdown" class="form-select">
                                        <option value="">Select Parent Email</option>
                                        @foreach ($groupedParents as $email => $students)
                                            <option value="{{ $email }}"
                                                {{ session('fees_entry_email') == $email ? 'selected' : '' }}>
                                                {{ $students->pluck('student_name')->join(', ') }}
                                                ({{ $students->first()->parent_name }})
                                            </option>
                                        @endforeach
                                    </select>

                                </div>
                            </div>

                        </div>



                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="basic-datatables" class="table table-hover">
                                    <thead class="table-dark text-white">
                                        <tr class="text-center">
                                            <th>#</th>
                                            <th>Notification Date</th>
                                            <th>Fee for</th>
                                            <th>Parent Email</th>
                                            <th>Student Name</th>
                                            <th>Parent Name</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($fees_entries as $fees_entry)
                                            @php
                                                $updatedRecordId = session('fees_entry_updated_record_id', null);
                                                $isUpdated = $updatedRecordId == $fees_entry->id ? 'updated-row' : '';

                                                // Determine row color class based on status
                                                $statusClass = '';
                                                switch (strtolower($fees_entry->status)) {
                                                    case 'pending':
                                                        $statusClass = 'bg-warning-subtle'; // yellow-ish
                                                        break;
                                                    case 'partially paid':
                                                        $statusClass = 'bg-info-subtle'; // blue-ish
                                                        break;
                                                    case 'paid':
                                                        $statusClass = 'bg-success-subtle'; // green-ish
                                                        break;
                                                }
                                            @endphp
                                            <tr class="text-center {{ $isUpdated }} " data-id="{{ $fees_entry->id }}">

                                                <td class="{{ $statusClass }}">
                                                    {{ ($fees_entries->currentPage() - 1) * $fees_entries->perPage() + $loop->iteration }}
                                                </td>
                                                <td class="{{ $statusClass }}">{{ $fees_entry->notification_dt }}</td>
                                                <td class="{{ $statusClass }}">{{ $fees_entry->fee_for_month }}</td>
                                                <td class="{{ $statusClass }}">{{ $fees_entry->parent_email }}</td>
                                                <td class="{{ $statusClass }}">
                                                    {{ \App\Models\Admin\Student\Student::where('email', $fees_entry->parent_email)->pluck('student_name')->join(', ') }}
                                                </td>

                                                <td class="{{ $statusClass }}">{{ $fees_entry->parent_name }}</td>
                                                <td class="{{ $statusClass }}">
                                                    <x-status-badge :status="$fees_entry->status" />
                                                </td>



                                                <td class="{{ $statusClass }}">

                                                    <div class="form-button-action">
                                                        <button type="button" class="btn btn-primary btn-sm me-2 view-btn"
                                                            data-bs-toggle="offcanvas" title="View Details"
                                                            data-bs-target="#viewOffcanvas"
                                                            data-url="{{ route('fees-entry.show', $fees_entry->id) }}">
                                                            <i class="fas fa-info-circle"></i>
                                                        </button>
                                                        @if (strtolower($fees_entry->status) !== 'paid')
                                                            <a class="btn btn-secondary btn-sm me-2 edit"
                                                                href="{{ route('fees-entry.edit', $fees_entry->id) }}"
                                                                title="Edit">
                                                                <i class="fas fa-edit fa-lg"></i>
                                                            </a>
                                                            <button type="button"
                                                                class="btn btn-warning btn-sm me-2 delete-btn"
                                                                data-bs-toggle="modal" data-id="{{ $fees_entry->id }}"
                                                                data-bs-target="#deleteModal" title="Remove">
                                                                <i class="fas fa-trash-alt fa-lg"></i>
                                                            </button>
                                                        @else
                                                            <button type="button"
                                                                class="btn  btn-sm me-2 delete-btn " style=" background-color:#6c757d !important; border: 0;"
                                                                title="Edit" disabled>
                                                                <i class="fas fa-lock fa-lg text-dark"></i>
                                                            </button>

                                                            <button type="button"
                                                                class="btn  btn-sm me-2 delete-btn" style=" background-color:#6c757d !important; border: 0;"
                                                                title="Remove" disabled>
                                                                <i class="fas fa-lock fa-lg text-dark"></i>
                                                            </button>
                                                        @endif
                                                    </div>
                                                </td>

                                            </tr>
                                        @endforeach
                                    </tbody>

                                </table>
                                {{ $fees_entries->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Include the reusable offcanvas --}}
            @include('components.fees.fees-entry-details')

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
                        let email = $('#parentEmailDropdown').val();
                        let currentPage = '{{ request()->input('page', 1) }}';

                        $.post("{{ route('fees-entry.filter') }}", {
                            _token: "{{ csrf_token() }}",
                            entries: $('#entriesDropdown').val(),
                            email: email,
                            page: currentPage
                        }, function() {
                            location.reload();
                        });
                    }


                    $('#entriesDropdown').change(applyFilters);
                    $('#parentEmailDropdown').change(applyFilters);
                });
            </script>

        </div>
    </div>
@endsection
