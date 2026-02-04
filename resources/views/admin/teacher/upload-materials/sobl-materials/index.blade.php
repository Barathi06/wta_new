@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Uploaded Sobl Materials</h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="#"><i class="icon-home"></i></a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('sobl-materials.index') }}">View Uploaded Sobl Materials</a>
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
                                    <h4 class="card-title">View Uploaded Sobl Materials</h4>
                                </div>

                                <div class="col-md-6 d-flex justify-content-end align-items-center gap-3">
                                    <label>Show Entries</label>
                                    <select id="entriesDropdown" class="form-control w-auto">
                                        @foreach ([10, 25, 50, 100] as $entry)
                                            <option value="{{ $entry }}"
                                                {{ session('sobl_materials_entries', 10) == $entry ? 'selected' : '' }}>
                                                {{ $entry }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <a href="{{ route('sobl-materials.create') }}" class="btn btn-black btn-round">
                                        <i class="fa fa-plus"></i> Upload Material
                                    </a>
                                    <a href="{{ route('sobl-materials.reorder') }}" class="btn btn-secondary btn-round">
                                        <i class="fa fa-sort"></i> Reorder Materials
                                    </a>
                                </div>
                            </div>

                            <div class="row justify-content-start text-end mt-3">
                                <div class="col-md-3 col-sm-6 mb-3">
                                    <select id="typeDropdown" class="form-select">
                                        <option value="">Select Type</option>
                                        <option value="பாடங்கள்"
                                            {{ session('sobl_materials_type') == 'பாடங்கள்' ? 'selected' : '' }}>
                                            பாடங்கள்</option>
                                        <option value="பயிற்சி"
                                            {{ session('sobl_materials_type') == 'பயிற்சி' ? 'selected' : '' }}>
                                            பயிற்சி
                                        </option>
                                        <option value="புத்தகங்கள்"
                                            {{ session('sobl_materials_type') == 'புத்தகங்கள்' ? 'selected' : '' }}>
                                            புத்தகங்கள்
                                        </option>
                                    </select>
                                </div>

                                @php
                                    $selectedCategory = session('sobl_materials_category');
                                    $selectedType = session('sobl_materials_type');
                                @endphp


                                <div class="col-md-3 col-sm-6 mb-3">
                                    <select id="categoryDropdown" class="form-select">
                                        <option value="">Select Category</option>
                                        {{-- பாடங்கள் --}}
                                        <option value="பாடங்கள்"
                                            {{ $selectedCategory == 'பாடங்கள்' && $selectedType == 'பாடங்கள்' ? 'selected' : '' }}
                                            data-type="பாடங்கள்">
                                            பாடங்கள்</option>
                                        <option value="கேட்டல்"
                                            {{ $selectedCategory == 'கேட்டல்' && $selectedType == 'பாடங்கள்' ? 'selected' : '' }}
                                            data-type="பாடங்கள்">
                                            கேட்டல்
                                        </option>
                                        <option value="வாசித்தல்"
                                            {{ $selectedCategory == 'வாசித்தல்' && $selectedType == 'பாடங்கள்' ? 'selected' : '' }}
                                            data-type="பாடங்கள்">வாசித்தல்
                                        </option>
                                        <option value="எழுதுதல்"
                                            {{ $selectedCategory == 'எழுதுதல்' && $selectedType == 'பாடங்கள்' ? 'selected' : '' }}
                                            data-type="பாடங்கள்">எழுதுதல்
                                        </option>
                                        <option value="பேசுதல்"
                                            {{ $selectedCategory == 'பேசுதல்' && $selectedType == 'பாடங்கள்' ? 'selected' : '' }}
                                            data-type="பாடங்கள்">பேசுதல்
                                        </option>

                                        {{-- பயிற்சி --}}

                                        <option value="பயிற்சி"
                                            {{ $selectedCategory == 'பயிற்சி' && $selectedType == 'பயிற்சி' ? 'selected' : '' }}
                                            data-type="பயிற்சி">பயிற்சி
                                        </option>
                                        <option value="கேட்டல்"
                                            {{ $selectedCategory == 'கேட்டல்' && $selectedType == 'பயிற்சி' ? 'selected' : '' }}
                                            data-type="பயிற்சி">கேட்டல்
                                        </option>
                                        <option value="வாசித்தல்"
                                            {{ $selectedCategory == 'வாசித்தல்' && $selectedType == 'பயிற்சி' ? 'selected' : '' }}
                                            data-type="பயிற்சி">வாசித்தல்
                                        </option>
                                        <option value="எழுதுதல்"
                                            {{ $selectedCategory == 'எழுதுதல்' && $selectedType == 'பயிற்சி' ? 'selected' : '' }}
                                            data-type="பயிற்சி">எழுதுதல்
                                        </option>
                                        <option value="பேசுதல்"
                                            {{ $selectedCategory == 'பேசுதல்' && $selectedType == 'பயிற்சி' ? 'selected' : '' }}
                                            data-type="பயிற்சி">பேசுதல்
                                        </option>
                                        {{-- புத்தகங்கள் --}}
                                        <option value="புத்தகங்கள்"
                                            {{ $selectedCategory == 'புத்தகங்கள்' && $selectedType == 'புத்தகங்கள்' ? 'selected' : '' }}
                                            data-type="புத்தகங்கள்">புத்தகங்கள்
                                        </option>
                                        <option value="கேட்டல்"
                                            {{ $selectedCategory == 'கேட்டல்' && $selectedType == 'புத்தகங்கள்' ? 'selected' : '' }}
                                            data-type="புத்தகங்கள்">கேட்டல்
                                        </option>
                                        <option value="வாசித்தல்"
                                            {{ $selectedCategory == 'வாசித்தல்' && $selectedType == 'புத்தகங்கள்' ? 'selected' : '' }}
                                            data-type="புத்தகங்கள்">வாசித்தல்
                                        </option>
                                        <option value="எழுதுதல்"
                                            {{ $selectedCategory == 'எழுதுதல்' && $selectedType == 'புத்தகங்கள்' ? 'selected' : '' }}
                                            data-type="புத்தகங்கள்">எழுதுதல்
                                        </option>
                                        <option value="பேசுதல்"
                                            {{ $selectedCategory == 'பேசுதல்' && $selectedType == 'புத்தகங்கள்' ? 'selected' : '' }}
                                            data-type="புத்தகங்கள்">பேசுதல்
                                        </option>
                                    </select>
                                </div>

                                <div class="col-md-3 col-sm-6 mb-3">
                                    <select id="stageNameDropdown" class="form-select">
                                        <option value="">Select Stage Name</option>
                                        @foreach ($uniqueStageNames as $stage_name)
                                            <option value="{{ $stage_name }}"
                                                {{ session('sobl_materials_stage_name') == $stage_name ? 'selected' : '' }}>
                                                {{ $stage_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3 col-sm-6 mb-3">
                                    <select id="syllabusNameDropdown" class="form-select">
                                        <option value="">Select Syllabus Name</option>
                                        @if (session('sobl_materials_stage_name'))
                                            @foreach (App\Models\Admin\LearningCategory\SoblSyllabus::where('stage_name', session('sobl_materials_stage_name'))->where('status', 'approved')->pluck('syllabus_name') as $syllabus_name)
                                                <option value="{{ $syllabus_name }}"
                                                    {{ session('sobl_materials_syllabus_name') == $syllabus_name ? 'selected' : '' }}>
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
                                            <th>பாடநிலை</th>
                                            <th>பாடத்திட்டம்</th>
                                            <th>தலைப்பு</th>
                                            <th>காட்சி படம்</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($uploadSoblMaterials as $uploadSoblMaterial)
                                            @php
                                                $updatedRecordId = session('sobl_materials_updated_record_id', null);
                                                $isUpdated =
                                                    $updatedRecordId == $uploadSoblMaterial->id ? 'updated-row' : '';
                                            @endphp
                                            <tr class="text-center {{ $isUpdated }}"
                                                data-id="{{ $uploadSoblMaterial->id }}">
                                                <td>{{ ($uploadSoblMaterials->currentPage() - 1) * $uploadSoblMaterials->perPage() + $loop->iteration }}
                                                </td>
                                                <td>{{ $uploadSoblMaterial->type }}</td>
                                                <td>{{ $uploadSoblMaterial->category }}</td>
                                                <td>{{ $uploadSoblMaterial->stage_name }}</td>
                                                <td>{{ $uploadSoblMaterial->syllabus_name }}</td>
                                                <td>{{ $uploadSoblMaterial->heading_ta }}</td>
                                                <td><img class="img-fluid w-28" width="50px" height="50px"
                                                        src="{{ asset($uploadSoblMaterial->thumb_image) }}"
                                                        alt="Thumb Image">
                                                </td>

                                                <td>
                                                     @if ($uploadSoblMaterial->status == 'disapproved' && $uploadSoblMaterial->reason)
                                                        <x-status-badge :status="$uploadSoblMaterial->status" />
                                                        <i class="fas fa-info-circle text-primary ms-1" data-bs-toggle="tooltip"
                                                           data-bs-placement="top" title="Reason: {{ $uploadSoblMaterial->reason }}"></i>
                                                    @else
                                                        <x-status-badge :status="$uploadSoblMaterial->status" />
                                                    @endif
                                                </td>

                                                <td>
                                                    <div class="form-button-action">
                                                        <button type="button" class="btn btn-primary btn-sm me-2 view-btn"
                                                            data-bs-toggle="offcanvas" data-bs-target="#viewOffcanvas"
                                                            data-url="{{ route('sobl-materials.show', $uploadSoblMaterial->id) }}"
                                                            title="View Details">
                                                            <i class="fas fa-info-circle"></i>
                                                        </button>
                                                        @if ($uploadSoblMaterial->status != 'delete_requested')
                                                            <a class="btn btn-secondary btn-sm me-2 edit"
                                                                href="{{ route('sobl-materials.edit', $uploadSoblMaterial->id) }}"
                                                                title="Edit">
                                                                <i class="fa fa-edit fa-lg"></i>
                                                            </a>
                                                            <button type="button"
                                                                class="btn btn-danger btn-sm delete-request-btn"
                                                                data-url="{{ route('sobl-materials.request-delete', $uploadSoblMaterial->id) }}"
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
                                {{ $uploadSoblMaterials->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @include('components.upload-materials.sobl-material-details')
            @include('layouts.partials.deleteReasonModal')
            @push('scripts')
                @include('layouts.partials.delete-request-script')
                <script>
                    $(document).ready(function() {
                        const typeDropdown = $('#typeDropdown');
                        const categoryDropdown = $('#categoryDropdown');

                        function filterCategories() {
                            if (!typeDropdown.length || !categoryDropdown.length) {
                                return;
                            }

                            const selectedType = typeDropdown.val();
                            const currentCategory = categoryDropdown.val();
                            categoryDropdown.val('');

                            categoryDropdown.find('option').each(function() {
                                const option = $(this);
                                const optionType = option.data('type');
                                if (!optionType || optionType === selectedType) {
                                    option.show();
                                } else {
                                    option.hide();
                                }
                            });
                            if (currentCategory && categoryDropdown.find(`option[value="${currentCategory}"]`).data('type') ===
                                selectedType) {
                                categoryDropdown.val(currentCategory);
                            }
                        }
                        filterCategories();
                        const filterSelectors =
                            '#entriesDropdown, #typeDropdown, #categoryDropdown, #stageNameDropdown, #syllabusNameDropdown, #classNameDropdown, #subjectNameDropdown';

                        $(document).on('change', filterSelectors, function() {
                            if ($(this).is('#typeDropdown')) {
                                filterCategories();
                                categoryDropdown.val('');
                            }

                            applyFilters();
                        });

                        function applyFilters() {
                            const filterData = {
                                _token: "{{ csrf_token() }}",
                                entries: $('#entriesDropdown').val(),
                                type: $('#typeDropdown').val(),
                                category: $('#categoryDropdown').val(),
                                stageName: $('#stageNameDropdown').val(),
                                syllabusName: $('#syllabusNameDropdown').val(),
                                className: $('#classNameDropdown').val(),
                                subjectName: $('#subjectNameDropdown').val(),
                                page: '{{ request()->input('page', 1) }}'
                            };

                            $.post("{{ route('sobl-materials.filter') }}", filterData, function() {
                                location.reload();
                            }).fail(function(xhr) {
                                console.error("Filter request failed:", xhr.responseText);
                                alert("An error occurred while applying filters.");
                            });
                        }

                    });
                </script>
            @endpush

        </div>
    </div>



@endsection
