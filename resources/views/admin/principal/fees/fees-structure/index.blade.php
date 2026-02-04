@extends('layouts.admin')

@section('content')
    <script>
        window.DestroyRoute = @json(route('fees-structure.destroy', ['fees_structure' => '__ID__']));
    </script>
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Fees Structure</h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="#"><i class="icon-home"></i></a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('fees-structure.index') }}">View Fees Structure</a></li>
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
                            <div class="row">
                                <div class="col-md-6">
                                    <h4 class="card-title">View Fees Structure</h4>
                                </div>

                                <div class="col-md-6 d-flex justify-content-end align-items-center gap-3">
                                    <label>Show Entries</label>
                                    <select id="entriesDropdown" class="form-control w-auto">
                                        @foreach ([10, 25, 50, 100] as $entry)
                                            <option value="{{ $entry }}"
                                                {{ session('fees_structure_entries', 10) == $entry ? 'selected' : '' }}>
                                                {{ $entry }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <a href="{{ route('fees-structure.create') }}" class="btn btn-black btn-round">
                                        <i class="fa fa-plus"></i> Add New
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="basic-datatables" class="table table-striped table-hover">
                                    <thead class="table-dark text-white">
                                        <tr class="text-center">
                                            <th>#</th>
                                            <th>Class Type</th>
                                            <th>Student Type</th>
                                            <th>Duration</th>
                                            <th>USD</th>
                                            <th>INR</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($feesStructures as $feesStructure)
                                            @php
                                                $updatedRecordId = session('fees_structure_updated_record_id', null);
                                                $isUpdated =
                                                    $updatedRecordId == $feesStructure->id ? 'updated-row' : '';
                                            @endphp
                                            <tr class="text-center {{ $isUpdated }}" data-id="{{ $feesStructure->id }}">
                                                <td>{{ ($feesStructures->currentPage() - 1) * $feesStructures->perPage() + $loop->iteration }}
                                                </td>
                                                <td>{{ $feesStructure->class_type }}</td>
                                                <td>{{ $feesStructure->stud_type }}</td>
                                                <td>{{ $feesStructure->duration }}</td>
                                                <td>{{ $feesStructure->m_usd }}</td>

                                                <td>{{ $feesStructure->m_inr }}</td>
                                                <td>
                                                    <div class="form-button-action">
                                                        <a class="btn btn-secondary btn-sm edit me-2"
                                                            href="{{ route('fees-structure.edit', $feesStructure->id) }}"
                                                            title="Edit">
                                                            <i class="fa fa-edit fa-lg"></i>
                                                        </a>

                                                        <button type="button"
                                                            class="btn btn-warning btn-sm me-2 delete-btn"
                                                            data-bs-toggle="modal" data-id="{{ $feesStructure->id }}"
                                                            data-bs-target="#deleteModal" title="Remove">
                                                            <i class="fas fa-trash-alt fa-lg"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>

                                </table>
                                {{ $feesStructures->links() }}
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
                        let currentPage = '{{ request()->input('page', 1) }}';

                        $.post("{{ route('fees-structure.filter') }}", {
                            _token: "{{ csrf_token() }}",
                            entries: $('#entriesDropdown').val(),
                            page: currentPage
                        }, function() {
                            location.reload();
                        });
                    }

                    $('#entriesDropdown').change(applyFilters);
                });
            </script>
        </div>
    </div>
@endsection
