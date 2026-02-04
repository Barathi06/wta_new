@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Uploaded Samacheer Materials</h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="#"><i class="icon-home"></i></a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('samacheer-materials.index') }}">View Uploaded Samacheer Materials</a>
                </li>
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
                                    <h4 class="card-title">View Uploaded Samacheer Materials</h4>
                                </div>

                                <div class="col-md-6 d-flex justify-content-end align-items-center gap-3">
                                    <label>Show Entries</label>
                                    <select id="entriesDropdown" class="form-control w-auto">
                                        @foreach ([10, 25, 50, 100] as $entry)
                                            <option value="{{ $entry }}"
                                                {{ session('samacheer_materials_entries', 10) == $entry ? 'selected' : '' }}>
                                                {{ $entry }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <a href="{{ route('samacheer-materials.create') }}" class="btn btn-black btn-round">
                                        <i class="fa fa-plus"></i> Upload Material
                                    </a>
                                    <a href="{{ route('samacheer-materials.reorder') }}" class="btn btn-secondary btn-round">
                                        <i class="fa fa-sort"></i> Reorder Materials
                                    </a>
                                </div>
                            </div>

                            <div class="row justify-content-start text-end mt-3">
                                <div class="col-md-3 col-sm-6 mb-3">
                                    <select id="typeDropdown" class="form-select">
                                        <option value="">Select Type</option>
                                        <option value="பாடங்கள்"
                                            {{ session('samacheer_materials_type') == 'பாடங்கள்' ? 'selected' : '' }}>
                                            பாடங்கள்</option>
                                        <option value="பணித்தாள்கள்"
                                            {{ session('samacheer_materials_type') == 'பணித்தாள்கள்' ? 'selected' : '' }}>
                                            பணித்தாள்கள்
                                        </option>
                                        <option value="பாடநூல்கள்"
                                            {{ session('samacheer_materials_type') == 'பாடநூல்கள்' ? 'selected' : '' }}>
                                            பாடநூல்கள்
                                        </option>
                                    </select>
                                </div>

                                @php
                                    $selectedCategory = session('samacheer_materials_category'); // e.g., 'பாடப்புத்தகம்'
                                    $selectedType = session('samacheer_materials_type'); // e.g., 'பாடநூல்கள்'
                                @endphp


                                <div class="col-md-3 col-sm-6 mb-3">
                                    <select id="categoryDropdown" class="form-select">
                                        <option value="">Select Category</option>
                                        {{-- பாடங்கள் --}}
                                        <option value="பாடப்புத்தகம்"
                                            {{ $selectedCategory == 'பாடப்புத்தகம்' && $selectedType == 'பாடங்கள்' ? 'selected' : '' }}
                                            data-type="பாடங்கள்">
                                            பாடப்புத்தகம்</option>
                                        <option value="கற்பித்தல் தளவாடங்கள்"
                                            {{ $selectedCategory == 'கற்பித்தல் தளவாடங்கள்' && $selectedType == 'பாடங்கள்' ? 'selected' : '' }}
                                            data-type="பாடங்கள்">
                                            கற்பித்தல் தளவாடங்கள்
                                        </option>
                                        <option value="விளக்கப்பாடங்கள்"
                                            {{ $selectedCategory == 'விளக்கப்பாடங்கள்' && $selectedType == 'பாடங்கள்' ? 'selected' : '' }}
                                            data-type="பாடங்கள்">விளக்கப்பாடங்கள்
                                        </option>
                                        <option value="எளிய குறிப்புரை"
                                            {{ $selectedCategory == 'எளிய குறிப்புரை' && $selectedType == 'பாடங்கள்' ? 'selected' : '' }}
                                            data-type="பாடங்கள்">எளிய குறிப்புரை
                                        </option>

                                        {{-- பணித்தாள்கள் --}}

                                        <option value="பாடப்பணித்தாள்கள்"
                                            {{ $selectedCategory == 'பாடப்பணித்தாள்கள்' && $selectedType == 'பணித்தாள்கள்' ? 'selected' : '' }}
                                            data-type="பணித்தாள்கள்">பாடப்பணித்தாள்கள்
                                        </option>
                                        <option value="குறிப்புரைப்பணித்தாள்கள்"
                                            {{ $selectedCategory == 'குறிப்புரைப்பணித்தாள்கள்' && $selectedType == 'பணித்தாள்கள்' ? 'selected' : '' }}
                                            data-type="பணித்தாள்கள்">குறிப்புரைப்பணித்தாள்கள்
                                        </option>
                                        <option value="செயல்திறன் பணித்தாள்கள்"
                                            {{ $selectedCategory == 'செயல்திறன் பணித்தாள்கள்' && $selectedType == 'பணித்தாள்கள்' ? 'selected' : '' }}
                                            data-type="பணித்தாள்கள்">செயல்திறன் பணித்தாள்கள்
                                        </option>
                                        {{-- பாடநூல்கள் --}}
                                        <option value="பாடப்புத்தகம்"
                                            {{ $selectedCategory == 'பாடப்புத்தகம்' && $selectedType == 'பாடநூல்கள்' ? 'selected' : '' }}
                                            data-type="பாடநூல்கள்">பாடப்புத்தகம்
                                        </option>
                                        <option value="தேர்வு வினாத்தாள்கள்"
                                            {{ $selectedCategory == 'தேர்வு வினாத்தாள்கள்' && $selectedType == 'பாடநூல்கள்' ? 'selected' : '' }}
                                            data-type="பாடநூல்கள்">தேர்வு வினாத்தாள்கள்
                                        </option>
                                        <option value="பாடப்பணித்தாள் புத்தகம்"
                                            {{ $selectedCategory == 'பாடப்பணித்தாள் புத்தகம்' && $selectedType == 'பாடநூல்கள்' ? 'selected' : '' }}
                                            data-type="பாடநூல்கள்">பாடப்பணித்தாள் புத்தகம்
                                        </option>
                                        <option value="குறிப்புரைப்பணித்தாள் புத்தகம்"
                                            {{ $selectedCategory == 'குறிப்புரைப்பணித்தாள் புத்தகம்' && $selectedType == 'பாடநூல்கள்' ? 'selected' : '' }}
                                            data-type="குறிப்புரைப்பணித்தாள் புத்தகம்">குறிப்புரைப்பணித்தாள் புத்தகம்
                                        </option>
                                        <option value="செயல்திறன் பணித்தாள் புத்தகம்"
                                            {{ $selectedCategory == 'செயல்திறன் பணித்தாள் புத்தகம்' && $selectedType == 'பாடநூல்கள்' ? 'selected' : '' }}
                                            data-type="பாடநூல்கள்">செயல்திறன் பணித்தாள் புத்தகம்
                                        </option>

                                    </select>
                                </div>

                                <div class="col-md-3 col-sm-6 mb-3">
                                    <select id="classNameDropdown" class="form-select">
                                        <option value="">Select Class Name</option>
                                        @foreach ($uniqueClassNames as $class_name)
                                            <option value="{{ $class_name }}"
                                                {{ session('samacheer_materials_class_name') == $class_name ? 'selected' : '' }}>
                                                {{ $class_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3 col-sm-6 mb-3">
                                    <select id="subjectNameDropdown" class="form-select">
                                        <option value="">Select Subject Name</option>
                                        @if (session('samacheer_materials_class_name'))
                                            @foreach (App\Models\Admin\LearningCategory\SamacheerSubject::where('class_name', session('samacheer_materials_class_name'))->where('status', 'approved')->pluck('subject_name') as $subject_name)
                                                <option value="{{ $subject_name }}"
                                                    {{ session('samacheer_materials_subject_name') == $subject_name ? 'selected' : '' }}>
                                                    {{ $subject_name }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>

                                <div class="col-md-3 col-sm-6 mb-3">
                                    <select id="syllabusNameDropdown" class="form-select">
                                        <option value="">Select Syllabus Name</option>
                                        @if (session('samacheer_materials_subject_name'))
                                            @foreach (App\Models\Admin\LearningCategory\SamacheerSyllabus::where('class_name', session('samacheer_materials_class_name'))->where('subject_name', session('samacheer_materials_subject_name'))->where('status', 'approved')->pluck('syllabus_name') as $syllabus_name)
                                                <option value="{{ $syllabus_name }}"
                                                    {{ session('samacheer_materials_syllabus_name') == $syllabus_name ? 'selected' : '' }}>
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
                                            <th>பிரிவு</th>
                                            <th>வகுப்பு</th>
                                            <th>பாடம்</th>
                                            <th>தலைப்பு</th>
                                            <th>காட்சி படம்</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($uploadSamacheerMaterials as $uploadSamacheerMaterial)
                                            @php
                                                $updatedRecordId = session(
                                                    'samacheer_materials_updated_record_id',
                                                    null,
                                                );
                                                $isUpdated =
                                                    $updatedRecordId == $uploadSamacheerMaterial->id
                                                        ? 'updated-row'
                                                        : '';
                                            @endphp
                                            <tr class="text-center {{ $isUpdated }}"
                                                data-id="{{ $uploadSamacheerMaterial->id }}">
                                                <td>{{ ($uploadSamacheerMaterials->currentPage() - 1) * $uploadSamacheerMaterials->perPage() + $loop->iteration }}
                                                </td>
                                                <td>{{ $uploadSamacheerMaterial->type }}</td>
                                                <td>{{ $uploadSamacheerMaterial->category }}</td>
                                                <td>{{ $uploadSamacheerMaterial->class_name }}</td>
                                                <td>{{ $uploadSamacheerMaterial->subject_name }}</td>
                                                <td>{{ $uploadSamacheerMaterial->heading_ta }}</td>
                                                <td><img class="img-fluid w-28" width="50px" height="50px"
                                                        src="{{ asset($uploadSamacheerMaterial->thumb_image) }}"
                                                        alt="Thumb Image">
                                                </td>

                                                <td>
                                                      @if ($uploadSamacheerMaterial->status == 'disapproved' && $uploadSamacheerMaterial->reason)
                                                        <x-status-badge :status="$uploadSamacheerMaterial->status" />
                                                        <i class="fas fa-info-circle text-primary ms-1" data-bs-toggle="tooltip"
                                                           data-bs-placement="top" title="Reason: {{ $uploadSamacheerMaterial->reason }}">
                                                        </i>
                                                    @else
                                                        <x-status-badge :status="$uploadSamacheerMaterial->status" />
                                                    @endif
                                                </td>

                                                <td>
                                                    <div class="form-button-action">
                                                        <button type="button" class="btn btn-primary btn-sm me-2 view-btn"
                                                            data-bs-toggle="offcanvas" data-bs-target="#viewOffcanvas"
                                                            data-url="{{ route('samacheer-materials.show', $uploadSamacheerMaterial->id) }}"
                                                            title="View Details">
                                                            <i class="fas fa-info-circle"></i>
                                                        </button>
                                                        @if ($uploadSamacheerMaterial->status != 'delete_requested')
                                                            <a class="btn btn-secondary btn-sm edit me-2"
                                                                href="{{ route('samacheer-materials.edit', $uploadSamacheerMaterial->id) }}"
                                                                title="Edit">
                                                                <i class="fa fa-edit fa-lg"></i>
                                                            </a>
                                                            <button type="button"
                                                                class="btn btn-danger btn-sm delete-request-btn"
                                                                data-url="{{ route('samacheer-materials.request-delete', $uploadSamacheerMaterial->id) }}"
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
                                {{ $uploadSamacheerMaterials->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Include the reusable offcanvas --}}
            @include('components.upload-materials.samacheer-material-details')
            @include('layouts.partials.deleteReasonModal')
            @push('scripts')
                @include('layouts.partials.delete-request-script')

                <script>
                    $(document).ready(function() {
                        function filterCategories() {
                            var selectedType = $('#typeDropdown').val();

                            $('#categoryDropdown option').each(function() {
                                var optionType = $(this).data('type');

                                if (!optionType) {
                                    $(this).show(); // Show "Select Category"
                                } else if (optionType === selectedType) {
                                    $(this).show();
                                } else {
                                    $(this).hide();
                                }
                            });

                            // If the current category doesn't match, reset
                            if ($('#categoryDropdown option:selected').data('type') !== selectedType) {
                                $('#categoryDropdown').val('');
                            }
                        }

                        $('#typeDropdown').on('change', function() {
                            filterCategories();
                        });

                        filterCategories();
                    });
                </script>

                <script>
                    $(document).ready(function() {
                        function applyFilters() {
                            let category = $('#categoryDropdown').val();
                            let type = $('#typeDropdown').val();
                            let className = $('#classNameDropdown').val();
                            let subjectName = $('#subjectNameDropdown').val();
                            let syllabusName = $('#syllabusNameDropdown').val();
                            let currentPage = '{{ request()->input('page', 1) }}';

                            $.post("{{ route('samacheer-materials.filter') }}", {
                                _token: "{{ csrf_token() }}",
                                entries: $('#entriesDropdown').val(),
                                type: type,
                                category: category,
                                className: className,
                                subjectName: subjectName,
                                syllabusName: syllabusName,
                                page: currentPage
                            }, function() {
                                location.reload();
                            });
                        }

                        $('#entriesDropdown').change(applyFilters);
                        $('#typeDropdown').off('change').on('change', function() {
                            $('#categoryDropdown').val('');
                            $('#categoryDropdown').trigger('change');
                            applyFilters();
                        });
                        $('#categoryDropdown').change(applyFilters);
                        $('#classNameDropdown').change(applyFilters);
                        $('#subjectNameDropdown').change(applyFilters);
                        $('#syllabusNameDropdown').change(applyFilters);
                    });
                </script>
            @endpush
        </div>
    </div>

@endsection
