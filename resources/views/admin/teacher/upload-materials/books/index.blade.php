@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Uploaded Books</h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="#"><i class="icon-home"></i></a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('books.index') }}">View Uploaded Books</a></li>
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
                                    <h4 class="card-title">View Uploaded Books</h4>
                                </div>

                                <div class="col-md-6 d-flex justify-content-end align-items-center gap-3">
                                    <label>Show Entries</label>
                                    <select id="entriesDropdown" class="form-control w-auto">
                                        @foreach ([10, 25, 50, 100] as $entry)
                                            <option value="{{ $entry }}"
                                                {{ session('books_entries', 10) == $entry ? 'selected' : '' }}>
                                                {{ $entry }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <a href="{{ route('books.create') }}" class="btn btn-black btn-round">
                                        <i class="fa fa-plus"></i> Upload Book
                                    </a>
                                    <a href="{{ route('books.reorder') }}" class="btn btn-secondary btn-round">
                                        <i class="fa fa-sort"></i> Reorder Books
                                    </a>
                                </div>
                            </div>

                            <div class="row mt-3 align-items-center">
                                <!-- Book Type Dropdown -->
                                <div class="col-md-3 col-sm-6">
                                    <select id="bookTypeDropdown" class="form-select">
                                        <option value="">Select Book Type</option>
                                        @foreach ($uniqueType as $type)
                                            <option value="{{ $type }}"
                                                {{ session('books_type') == $type ? 'selected' : '' }}>
                                                {{ $type }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Book Category Dropdown -->
                                <div class="col-md-3 col-sm-6">
                                    <select id="bookCategoryDropdown" class="form-select">
                                        <option value="">Select Book Category</option>
                                        @foreach ($uniqueCategory as $category)
                                            <option value="{{ $category }}"
                                                {{ session('books_category') == $category ? 'selected' : '' }}>
                                                {{ $category }}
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
                                            <th>பகுதி</th>
                                            <th>பிரிவு</th>
                                            <th>புத்தகத்தின் பெயர்</th>
                                            <th>காட்சி படம்</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($uploadBooks as $uploadBook)
                                            @php
                                                $updatedRecordId = session('books_updated_record_id', null);
                                                $isUpdated = $updatedRecordId == $uploadBook->id ? 'updated-row' : '';
                                            @endphp
                                            <tr class="text-center {{ $isUpdated }}" data-id="{{ $uploadBook->id }}">
                                                <td>{{ ($uploadBooks->currentPage() - 1) * $uploadBooks->perPage() + $loop->iteration }}
                                                </td>
                                                <td>{{ $uploadBook->type }}</td>
                                                <td>{{ $uploadBook->category }}</td>
                                                <td>{{ $uploadBook->book_name }}</td>
                                                <td><img class="img-fluid w-28" width="50px" height="50px"
                                                        src="{{ asset($uploadBook->thumb_image) }}" alt="Thumb Image">
                                                </td>

                                                <td>
                                                    @if ($uploadBook->status == 'disapproved' && $uploadBook->reason)
                                                        <x-status-badge :status="$uploadBook->status" />
                                                        <i class="fas fa-info-circle text-primary ms-1"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Reason: {{ $uploadBook->reason }}">
                                                        </i>
                                                    @else
                                                        <x-status-badge :status="$uploadBook->status" />
                                                    @endif
                                                </td>

                                                <td>
                                                    <div class="form-button-action">
                                                        <button type="button" class="btn btn-primary btn-sm me-2 view-btn"
                                                            data-bs-toggle="offcanvas" data-bs-target="#viewOffcanvas"
                                                            data-url="{{ route('books.show', $uploadBook->id) }}"
                                                            title="View Details">
                                                            <i class="fas fa-info-circle"></i>
                                                        </button>
                                                        @if (!in_array($uploadBook->status, ['delete_requested']))
                                                            <a class="btn btn-secondary btn-sm me-2 edit"
                                                                href="{{ route('books.edit', $uploadBook->id) }}"
                                                                title="Edit">
                                                                <i class="fa fa-edit fa-lg"></i>
                                                            </a>
                                                        @endif
                                                        @if ($uploadBook->status != 'delete_requested')
                                                            <button type="button"
                                                                class="btn btn-danger btn-sm delete-request-btn"
                                                                data-url="{{ route('books.request-delete', $uploadBook->id) }}"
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
                                {{ $uploadBooks->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Include the reusable offcanvas --}}
            @include('components.upload-materials.book-details')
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
                        function applyFilters() {
                            let type = $('#bookTypeDropdown').val();
                            let category = $('#bookCategoryDropdown').val();
                            let currentPage = '{{ request()->input('page', 1) }}'; // Get current page number

                            $.post("{{ route('books.filter') }}", {
                                _token: "{{ csrf_token() }}",
                                entries: $('#entriesDropdown').val(),
                                type: type,
                                category: category,
                                page: currentPage
                            }, function() {
                                location.reload();
                            });
                        }

                        $('#entriesDropdown').change(applyFilters);
                        $('#bookTypeDropdown').change(applyFilters);
                        $('#bookCategoryDropdown').change(applyFilters);
                    });
                </script>
            @endpush
        </div>
    </div>
@endsection
