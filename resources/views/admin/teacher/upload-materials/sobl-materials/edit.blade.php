@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Upload Sobl Materials</h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="#">
                        <i class="icon-home"></i>
                    </a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="{{ route('sobl-materials.index') }}">View Uploaded Sobl Materials</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="">Edit Upload Sobl Materials</a>
                </li>
            </ul>
        </div>


        <div class="page-category">
            <div class="container">
                <div class="row">
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-6">
                                    <h4 class="card-title">Edit Upload Sobl Materials</h4>
                                </div>
                                <div class="col-md-6">
                                    @include('layouts.partials.form-top-note', [
                                        'message' =>
                                            'Please re-upload the Thumb Image, PDF, PPT, or Audio files after validation errors.',
                                    ])
                                </div>

                            </div>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('sobl-materials.update', $SoblMaterial->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <input type="hidden" name="status" value="updated_pending">

                                @php
                                    $selectedType = old('type', $SoblMaterial->type ?? '');
                                    $selectedCategory = old(
                                        'category',
                                        $SoblMaterial->category . '|' . $SoblMaterial->type ?? '',
                                    );
                                @endphp

                                <!-- ====================== Material Information ====================== -->
                                <h4 class="mt-4 mb-4">📄 Material Information</h4>

                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label for="type" class="col-form-label fw-semibold">
                                            பகுதி <span class="text-danger">*</span>
                                        </label>
                                        <select id="type" name="type"
                                            class="form-select @error('type') is-invalid @enderror">
                                            <option value="">Select type</option>
                                            <option value="பாடங்கள்" {{ $selectedType == 'பாடங்கள்' ? 'selected' : '' }}>
                                                பாடங்கள்</option>
                                            <option value="பயிற்சி" {{ $selectedType == 'பயிற்சி' ? 'selected' : '' }}>
                                                பயிற்சி</option>
                                            <option value="புத்தகங்கள்"
                                                {{ $selectedType == 'புத்தகங்கள்' ? 'selected' : '' }}>புத்தகங்கள்</option>
                                        </select>
                                        @error('type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="category" class="col-form-label fw-semibold">
                                            பிரிவு <span class="text-danger">*</span>
                                        </label>
                                        <select id="category" name="category"
                                            class="form-select @error('category') is-invalid @enderror">
                                            {{-- Options loaded by JS --}}
                                        </select>
                                        @error('category')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label for="stage_name" class="col-form-label fw-semibold">பாடநிலை<span
                                                class="text-danger">*</span></label>
                                        <select id="stageNameDropdown"
                                            class="form-select @error('stage_name') is-invalid @enderror" name="stage_name">
                                            <option value="">Select Stage Name</option>
                                            @foreach ($stageNames as $stage_name)
                                                <option value="{{ $stage_name }}"
                                                    {{ old('stage_name', $SoblMaterial->stage_name) == $stage_name ? 'selected' : '' }}>
                                                    {{ $stage_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('stage_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3 col-md-6">
                                        <label for="syllabus_name" class="col-form-label fw-semibold">பாடத்திட்டம்<span
                                                class="text-danger">*</span></label>
                                        <select id="syllabusNameDropdown"
                                            class="form-select @error('syllabus_name') is-invalid @enderror"
                                            name="syllabus_name">
                                            <option value="">Select Syllabus Name</option>
                                            {{-- Options loaded by JS --}}
                                        </select>
                                        @error('syllabus_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label for="sub_category" class="col-form-label fw-semibold">துணைப் பிரிவு</label>
                                        <div class="input-group">
                                            <select id="subCategoryDropdown"
                                                class="form-select @error('sub_category') is-invalid @enderror"
                                                name="sub_category">
                                                <option value="">துணைப் பிரிவைத் தேர்ந்தெடுக்கவும்</option>
                                            </select>
                                            <button class="btn btn-secondary" type="button" id="addSubCategoryBtn"
                                                title="புதிய துணைப் பிரிவைச் சேர்க்கவும்">+</button>
                                        </div>
                                        @error('sub_category')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                        <div id="newSubCategoryDiv" style="display: none;" class="mt-2">
                                            <input type="text" id="new_sub_category"
                                                class="form-control @error('new_sub_category') is-invalid @enderror"
                                                name="new_sub_category"
                                                placeholder="புதிய துணைப் பிரிவின் பெயரை உள்ளிடவும்">
                                            @error('new_sub_category')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="heading_ta" class="col-form-label fw-semibold">தலைப்பு (in
                                            Tamil)<span class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('heading_ta')) {{ 'is-invalid' }} @endif"
                                            name="heading_ta" value="{{ old('heading_ta', $SoblMaterial->heading_ta) }}">
                                        @error('heading_ta')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label for="heading_en" class="col-form-label fw-semibold">தலைப்பு (in
                                            English)<span class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('heading_en')) {{ 'is-invalid' }} @endif"
                                            name="heading_en" value="{{ old('heading_en', $SoblMaterial->heading_en) }}">
                                        @error('heading_en')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="uploaded_by " class="col-form-label fw-semibold">பதிவேற்றம்
                                            செய்பவர்<span class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('uploaded_by')) {{ 'is-invalid' }} @endif"
                                            name="uploaded_by"
                                            value="{{ old('uploaded_by', $SoblMaterial->uploaded_by) }}" readonly>
                                        @error('uploaded_by')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- ====================== Upload Material Files ====================== -->
                                <h4 class="mt-4 mb-4">📎 Upload Material Files</h4>

                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label class="col-form-label fw-semibold">காட்சி படம்<span
                                                class="text-danger">*</span></label>
                                        <input type="file"
                                            class="form-control @if ($errors->has('thumb_image')) is-invalid @endif"
                                            name="thumb_image">
                                        @error('thumb_image')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        @if ($SoblMaterial->thumb_image)
                                            <div class="mt-2">
                                                <img src="{{ asset($SoblMaterial->thumb_image) }}" width="100"
                                                    alt="Existing Thumbnail">
                                            </div>
                                        @endif
                                        <small class="form-text text-muted d-block mt-1">
                                            <strong>Note:</strong> Upload an image of exactly <span
                                                class="text-primary">200*200
                                                pixels</span>.
                                        </small>
                                    </div>
                                </div>
                                <div class="row">
                                    @include('layouts.partials.file_upload_section', [
                                        'label' => 'PDF உள்ளதா?',
                                        'input_name' => 'pdf_option',
                                        'file_input_name' => 'pdf',
                                        'file_accept' => '.pdf',
                                        'file_note' => 'Upload PDF file',
                                        'file_size' => '10MB',
                                        'selected_option' => old('pdf_option', $SoblMaterial->pdf_option),
                                        'existing_file' => $SoblMaterial->pdf,
                                        'existing_file_label' => 'View Existing PDF',
                                        'isEdit' => true,
                                    ])
                                </div>
                                <div class="row">
                                    @include('layouts.partials.file_upload_section', [
                                        'label' => 'Audio PPT உள்ளதா?',
                                        'input_name' => 'audio_ppt_option',
                                        'file_input_name' => 'audio_ppt',
                                        'file_accept' => '.mp3,.wav,.ppt,.pptx',
                                        'file_note' => 'Upload Audio (MP3/WAV) or PPT file',
                                        'file_size' => '60MB',
                                        'selected_option' => old(
                                            'audio_ppt_option',
                                            $SoblMaterial->audio_ppt_option),
                                        'existing_file' => $SoblMaterial->audio_ppt,
                                        'existing_file_label' => 'View Existing Audio PPT',
                                        'isEdit' => true,
                                    ])
                                </div>

                                <div class="mb-3 text-end">
                                    <button type="submit" class="btn btn-dark">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const fileOptions = ['audio_ppt_option', 'pdf_option'];
                fileOptions.forEach(function(optionName) {
                    const yesRadio = document.getElementById(`${optionName}_yes`);
                    const noRadio = document.getElementById(`${optionName}_no`);
                    const fileDiv = document.getElementById(`${optionName}_div`);

                    function toggleInput() {
                        if (fileDiv && yesRadio) {
                            fileDiv.style.display = yesRadio.checked ? 'block' : 'none';
                        }
                    }
                    if (yesRadio && noRadio) {
                        yesRadio.addEventListener('change', toggleInput);
                        noRadio.addEventListener('change', toggleInput);
                        toggleInput();
                    }
                });
            });

            $(document).ready(function() {
                const allCategories = {
                    'பாடங்கள்': {
                        'பாடங்கள்|பாடங்கள்': 'பாடங்கள்',
                        'கேட்டல்|பாடங்கள்': 'கேட்டல்',
                        'வாசித்தல்|பாடங்கள்': 'வாசித்தல்',
                        'எழுதுதல்|பாடங்கள்': 'எழுதுதல்',
                        'பேசுதல்|பாடங்கள்': 'பேசுதல்'
                    },
                    'பயிற்சி': {
                        'பயிற்சி|பயிற்சி': 'பயிற்சி',
                        'கேட்டல்|பயிற்சி': 'கேட்டல்',
                        'வாசித்தல்|பயிற்சி': 'வாசித்தல்',
                        'எழுதுதல்|பயிற்சி': 'எழுதுதல்',
                        'பேசுதல்|பயிற்சி': 'பேசுதல்'
                    },
                    'புத்தகங்கள்': {
                        'புத்தகங்கள்|புத்தகங்கள்': 'புத்தகங்கள்',
                        'கேட்டல்|புத்தகங்கள்': 'கேட்டல்',
                        'வாசித்தல்|புத்தகங்கள்': 'வாசித்தல்',
                        'எழுதுதல்|புத்தகங்கள்': 'எழுதுதல்',
                        'பேசுதல்|புத்தகங்கள்': 'பேசுதல்'
                    }
                };

                $('#type').on('change', function() {
                    let selectedType = $(this).val();
                    let categoryDropdown = $('#category');
                    let oldCategory =
                        "{{ old('category', $SoblMaterial->category . '|' . $SoblMaterial->type) }}";
                    categoryDropdown.html('<option value="">Select Category</option>');
                    if (allCategories[selectedType]) {
                        $.each(allCategories[selectedType], function(value, text) {
                            let option = $('<option></option>').attr('value', value).text(text);
                            if (value === oldCategory) {
                                option.prop('selected', true);
                            }
                            categoryDropdown.append(option);
                        });
                    }
                }).trigger('change');

                function fetchSubCategories() {
                    let stageName = $('#stageNameDropdown').val();
                    let syllabusName = $('#syllabusNameDropdown').val();
                    let subCategoryDropdown = $('#subCategoryDropdown');
                    subCategoryDropdown.empty().append('<option value="">துணைப் பிரிவைத் தேர்ந்தெடுக்கவும்</option>');
                    if (stageName && syllabusName) {
                        subCategoryDropdown.empty().append('<option value="">Loading...</option>');
                        let url =
                            "{{ route('sobl-materials.getSubCategories', ['stage_name' => '__stage__', 'syllabus_name' => '__syllabus__']) }}"
                            .replace('__stage__', encodeURIComponent(stageName))
                            .replace('__syllabus__', encodeURIComponent(syllabusName));

                        $.get(url, function(subCategories) {
                            subCategoryDropdown.empty().append(
                                '<option value="">துணைப் பிரிவைத் தேர்ந்தெடுக்கவும்</option>');
                            $.each(subCategories, function(index, subCategory) {
                                subCategoryDropdown.append($('<option>', {
                                    value: subCategory,
                                    text: subCategory
                                }));
                            });
                            let oldSubCategory = "{{ old('sub_category', $SoblMaterial->sub_category) }}";
                            if (oldSubCategory) {
                                subCategoryDropdown.val(oldSubCategory);
                            }
                        }).fail(function() {
                            subCategoryDropdown.empty().append('<option value="">Could not load</option>');
                        });
                    }
                }

                $('#stageNameDropdown').change(function() {
                    let stageName = $(this).val();
                    let syllabusDropdown = $('#syllabusNameDropdown');
                    syllabusDropdown.empty().append('<option value="">Select Syllabus Name</option>');
                    $('#subCategoryDropdown').empty().append(
                        '<option value="">துணைப் பிரிவைத் தேர்ந்தெடுக்கவும்</option>');
                    if (stageName) {
                        syllabusDropdown.empty().append('<option value="">Loading...</option>');
                        let url = "{{ route('sobl_syllabuses.getSyllabuses', ['stage_name' => '__stage__']) }}"
                            .replace('__stage__', encodeURIComponent(stageName));
                        $.get(url, function(syllabuses) {
                            syllabusDropdown.empty().append(
                                '<option value="">Select Syllabus Name</option>');
                            $.each(syllabuses, function(index, syllabus) {
                                syllabusDropdown.append($('<option>', {
                                    value: syllabus,
                                    text: syllabus
                                }));
                            });
                            let oldSyllabus =
                                "{{ old('syllabus_name', $SoblMaterial->syllabus_name) }}";
                            if (oldSyllabus) {
                                syllabusDropdown.val(oldSyllabus).trigger('change');
                            }
                        });
                    }
                });

                $('#syllabusNameDropdown').change(fetchSubCategories);

                $('#addSubCategoryBtn').click(function() {
                    $('#newSubCategoryDiv').toggle();
                });

                if ($('#stageNameDropdown').val()) {
                    $('#stageNameDropdown').trigger('change');
                }
            });
        </script>
    @endpush
@endsection
