@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Uploaded Stage Contents</h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="#"><i class="icon-home"></i></a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('stage-contents.index') }}">View Uploaded Stage Contents</a></li>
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
                                    <h4 class="card-title">View Uploaded Stage Contents</h4>
                                </div>
                                <div class="col-md-6 d-flex justify-content-end align-items-center gap-3">
                                    <label>Show Entries</label>
                                    <select id="entriesDropdown" class="form-control w-auto">
                                        @foreach ([10, 25, 50, 100] as $entry)
                                            <option value="{{ $entry }}"
                                                {{ session('stage_contents_entries', 10) == $entry ? 'selected' : '' }}>
                                                {{ $entry }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <a href="{{ route('stage-contents.create') }}" class="btn btn-black btn-round">
                                        <i class="fa fa-plus"></i> Upload Material
                                    </a>
                                    <a href="{{ route('stage-contents.reorder') }}" class="btn btn-secondary btn-round">
                                        <i class="fa fa-sort"></i> Reorder Materials
                                    </a>
                                </div>
                            </div>
                            <div class="row justify-content-start text-end mt-3 align-items-center">
                                <div class="col-md-3 col-sm-6">
                                    <select id="categoryDropdown" class="form-select">
                                        <option value="">Select Category</option>
                                        <option value="பாடங்கள்"
                                            {{ session('stage_contents_category') == 'பாடங்கள்' ? 'selected' : '' }}>
                                            பாடங்கள்</option>
                                        <option value="அச்சிட"
                                            {{ session('stage_contents_category') == 'அச்சிட' ? 'selected' : '' }}>அச்சிட
                                        </option>
                                        <option value="பணித்தாள்கள்"
                                            {{ session('stage_contents_category') == 'பணித்தாள்கள்' ? 'selected' : '' }}>
                                            பணித்தாள்கள்</option>
                                        <option value="வினாக்கள்"
                                            {{ session('stage_contents_category') == 'வினாக்கள்' ? 'selected' : '' }}>
                                            வினாக்கள்</option>
                                        <option value="கற்பித்தல் தளவாடங்கள்"
                                            {{ session('stage_contents_category') == 'கற்பித்தல் தளவாடங்கள்' ? 'selected' : '' }}>
                                            கற்பித்தல் தளவாடங்கள்</option>
                                        <option value="திறன் அறியும் தளவாடங்கள்"
                                            {{ session('stage_contents_category') == 'திறன் அறியும் தளவாடங்கள்' ? 'selected' : '' }}>
                                            திறன் அறியும் தளவாடங்கள்</option>
                                    </select>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <select id="stageNameDropdown" class="form-select">
                                        <option value="">Select Stage Name</option>
                                        @foreach ($uniqueStageNames as $stage_name)
                                            <option value="{{ $stage_name }}"
                                                {{ session('stage_contents_stage_name') == $stage_name ? 'selected' : '' }}>
                                                {{ $stage_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <select id="syllabusNameDropdown" class="form-select">
                                        <option value="">Select Syllabus Name</option>
                                        @if (session('stage_contents_stage_name'))
                                            @foreach (App\Models\Admin\LearningCategory\OurSyllabus::where('stage_name', session('stage_contents_stage_name'))->where('status', 'approved')->pluck('syllabus_name') as $syllabus_name)
                                                <option value="{{ $syllabus_name }}"
                                                    {{ session('stage_contents_syllabus_name') == $syllabus_name ? 'selected' : '' }}>
                                                    {{ $syllabus_name }}
                                                </option>
                                            @endforeach
                                        @endif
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
                                            <th>பாடநிலை</th>
                                            <th>பாடத்திட்டம்</th>
                                            <th>தலைப்பு</th>
                                            <th>காட்சி படம்</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($uploadstageContents as $uploadstageContent)
                                            @php
                                                $updatedRecordId = session('stage_contents_updated_record_id', null);
                                                $isUpdated =
                                                    $updatedRecordId == $uploadstageContent->id ? 'updated-row' : '';
                                            @endphp
                                            <tr class="text-center {{ $isUpdated }}"
                                                data-id="{{ $uploadstageContent->id }}">
                                                <td>{{ ($uploadstageContents->currentPage() - 1) * $uploadstageContents->perPage() + $loop->iteration }}
                                                </td>
                                                <td>{{ $uploadstageContent->category }}</td>
                                                <td>{{ $uploadstageContent->stage_name }}</td>
                                                <td>{{ $uploadstageContent->syllabus_name }}</td>
                                                <td>{{ $uploadstageContent->heading_ta }}</td>
                                                <td><img class="img-fluid w-28" width="50px" height="50px"
                                                        src="{{ asset($uploadstageContent->thumb_image) }}"
                                                        alt="Thumb Image">
                                                </td>
                                                <td>
                                                    @if ($uploadstageContent->status == 'disapproved' && $uploadstageContent->reason)
                                                        <x-status-badge :status="$uploadstageContent->status" />
                                                        <i class="fas fa-info-circle text-primary ms-1"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Reason: {{ $uploadstageContent->reason }}">
                                                        </i>
                                                    @else
                                                        <x-status-badge :status="$uploadstageContent->status" />
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="form-button-action">
                                                        <button type="button" class="btn btn-primary btn-sm me-2 view-btn"
                                                            data-bs-toggle="offcanvas" data-bs-target="#viewOffcanvas"
                                                            data-url="{{ route('stage-contents.show', $uploadstageContent->id) }}"
                                                            title="View Details">
                                                            <i class="fas fa-info-circle"></i>
                                                        </button>
                                                        @if (!in_array($uploadstageContent->status, ['delete_requested']))
                                                            <a class="btn btn-secondary btn-sm me-2 edit"
                                                                href="{{ route('stage-contents.edit', $uploadstageContent->id) }}"
                                                                title="Edit">
                                                                <i class="fa fa-edit fa-lg"></i>
                                                            </a>
                                                        @endif
                                                        @if ($uploadstageContent->status != 'delete_requested')
                                                            <button type="button"
                                                                class="btn btn-danger btn-sm delete-request-btn"
                                                                data-id="{{ $uploadstageContent->id }}"
                                                                data-url="{{ route('stage-contents.request-delete', $uploadstageContent->id) }}"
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
                                {{ $uploadstageContents->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @include('components.upload-materials.stage-content-details')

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

                        function applyFilters() {
                            let stageName = $('#stageNameDropdown').val();
                            let category = $('#categoryDropdown').val();
                            let syllabusName = $('#syllabusNameDropdown').val();
                            let currentPage = '{{ request()->input('page', 1) }}';

                            $.post("{{ route('stage-contents.filter') }}", {
                                _token: "{{ csrf_token() }}",
                                entries: $('#entriesDropdown').val(),
                                category: category,
                                stageName: stageName,
                                syllabusName: syllabusName,
                                page: currentPage
                            }, function() {
                                location.reload();
                            });
                        }

                        $('#entriesDropdown, #categoryDropdown, #stageNameDropdown, #syllabusNameDropdown').change(
                            applyFilters);


                    });
                </script>
            @endpush
        </div>
    </div>
@endsection
