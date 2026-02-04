@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Upload Samacheer Materials</h4>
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
                    <a href="{{ route('samacheer-materials.index') }}">View Uploaded Samacheer Materials</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="">Edit Upload Samacheer Materials</a>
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
                                    <h4 class="card-title">Edit Upload Samacheer Materials</h4>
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
                            <form action="{{ route('samacheer-materials.update', $SamacheerMaterial->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <input type="hidden" name="status" value="updated_pending">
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
                                            <option value="பாடங்கள்"
                                                {{ old('type', $SamacheerMaterial->type) == 'பாடங்கள்' ? 'selected' : '' }}>
                                                பாடங்கள்</option>
                                            <option value="பணித்தாள்கள்"
                                                {{ old('type', $SamacheerMaterial->type) == 'பணித்தாள்கள்' ? 'selected' : '' }}>
                                                பணித்தாள்கள்
                                            </option>
                                            <option value="பாடநூல்கள்"
                                                {{ old('type', $SamacheerMaterial->type) == 'பாடநூல்கள்' ? 'selected' : '' }}>
                                                பாடநூல்கள்</option>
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
                                            <option value="">Select Category</option>
                                        </select>
                                        @error('category')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label for="class_name" class="col-form-label fw-semibold">வகுப்பு<span
                                                class="text-danger">*</span></label>
                                        <select id="classNameDropdown"
                                            class="form-select @error('class_name') is-invalid @enderror"
                                            name="class_name">
                                            <option value="">Select Class Name</option>
                                            @foreach ($classNames as $class_name)
                                                <option value="{{ $class_name }}"
                                                    {{ old('class_name', $SamacheerMaterial->class_name) == $class_name ? 'selected' : '' }}>
                                                    {{ $class_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('class_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3 col-md-6">
                                        <label for="subject_name" class="col-form-label fw-semibold">பாடம்<span
                                                class="text-danger">*</span></label>
                                        <select id="subjectNameDropdown"
                                            class="form-select @error('subject_name') is-invalid @enderror"
                                            name="subject_name">
                                            <option value="">Select Subject Name</option>
                                        </select>
                                        @error('subject_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label for="syllabus_name" class="col-form-label fw-semibold">பாடத்திட்டம்<span
                                                class="text-danger">*</span></label>
                                        <select id="syllabusNameDropdown"
                                            class="form-select @error('syllabus_name') is-invalid @enderror"
                                            name="syllabus_name">
                                            <option value="">Select Syllabus Name</option>
                                        </select>
                                        @error('syllabus_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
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
                                </div>
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label for="heading_ta" class="col-form-label fw-semibold">தலைப்பு (in
                                            Tamil)<span class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('heading_ta')) {{ 'is-invalid' }} @endif"
                                            name="heading_ta"
                                            value="{{ old('heading_ta', $SamacheerMaterial->heading_ta) }}">
                                        @error('heading_ta')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="heading_en" class="col-form-label fw-semibold">தலைப்பு (in
                                            English)<span class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('heading_en')) {{ 'is-invalid' }} @endif"
                                            name="heading_en"
                                            value="{{ old('heading_en', $SamacheerMaterial->heading_en) }}">
                                        @error('heading_en')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div id="relatedInputWrapper" class="mb-3 col-md-6 d-none">
                                        <label for="refer_link " class="col-form-label fw-semibold">Reference Link<span
                                                class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('refer_link')) {{ 'is-invalid' }} @endif"
                                            name="refer_link"
                                            value="{{ old('refer_link', $SamacheerMaterial->refer_link) }}">
                                        @error('refer_link')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="uploaded_by " class="col-form-label fw-semibold">பதிவேற்றம்
                                            செய்பவர்<span class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('uploaded_by')) {{ 'is-invalid' }} @endif"
                                            name="uploaded_by"
                                            value="{{ old('uploaded_by', $SamacheerMaterial->uploaded_by) }}" readonly>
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
                                        @if ($SamacheerMaterial->thumb_image)
                                            <div class="mt-2">
                                                <img src="{{ asset($SamacheerMaterial->thumb_image) }}" width="100"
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
                                    {{-- PDF --}}
                                    @include('layouts.partials.file_upload_section', [
                                        'label' => 'PDF உள்ளதா?',
                                        'input_name' => 'pdf_option',
                                        'file_input_name' => 'pdf',
                                        'file_accept' => '.pdf',
                                        'file_note' => 'Upload PDF file',
                                        'file_size' => '10MB',
                                        'selected_option' => old('pdf_option', $SamacheerMaterial->pdf_option),
                                        'existing_file' => $SamacheerMaterial->pdf,
                                        'existing_file_label' => 'View Existing PDF',
                                        'isEdit' => true,
                                    ])
                                </div>
                                <div class="row">
                                    {{-- AUDIO PPT --}}
                                    @include('layouts.partials.file_upload_section', [
                                        'label' => 'Audio PPT உள்ளதா?',
                                        'input_name' => 'audio_ppt_option',
                                        'file_input_name' => 'audio_ppt',
                                        'file_accept' => '.mp3,.wav,.ppt,.pptx',
                                        'file_note' => 'Upload Audio (MP3/WAV) or PPT file',
                                        'file_size' => '60MB',
                                        'selected_option' => old(
                                            'audio_ppt_option',
                                            $SamacheerMaterial->audio_ppt_option),
                                        'existing_file' => $SamacheerMaterial->audio_ppt,
                                        'existing_file_label' => 'View Existing Audio PPT',
                                        'isEdit' => true,
                                    ])
                                </div>
                                <div class="row">
                                    {{-- ANSWER PDF --}}
                                    @include('layouts.partials.file_upload_section', [
                                        'label' => 'Answer PDF உள்ளதா?',
                                        'input_name' => 'ans_pdf_option',
                                        'file_input_name' => 'ans_pdf',
                                        'file_accept' => '.pdf',
                                        'file_note' => 'Upload Answer PDF file',
                                        'file_size' => '10MB',
                                        'selected_option' => old(
                                            'ans_pdf_option',
                                            $SamacheerMaterial->ans_pdf_option),
                                        'existing_file' => $SamacheerMaterial->ans_pdf,
                                        'existing_file_label' => 'View Existing Answer PDF',
                                        'isEdit' => true,
                                    ])
                                </div>
                                <div class="row">
                                    {{-- ANSWER AUDIO PPT --}}
                                    @include('layouts.partials.file_upload_section', [
                                        'label' => 'Answer Audio PPT உள்ளதா?',
                                        'input_name' => 'ans_audio_ppt_option',
                                        'file_input_name' => 'ans_audio_ppt',
                                        'file_accept' => '.mp3,.wav,.ppt,.pptx',
                                        'file_note' => 'Upload Answer Audio (MP3/WAV) or PPT file',
                                        'file_size' => '60MB',
                                        'selected_option' => old(
                                            'ans_audio_ppt_option',
                                            $SamacheerMaterial->ans_audio_ppt_option),
                                        'existing_file' => $SamacheerMaterial->ans_audio_ppt,
                                        'existing_file_label' => 'View Existing Answer Audio PPT',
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
                const fileOptions = [
                    'audio_ppt_option', 'pdf_option', 'ans_pdf_option', 'ans_audio_ppt_option',
                ];
                fileOptions.forEach(function(optionName) {
                    const yesRadio = document.getElementById(`${optionName}_yes`);
                    const noRadio = document.getElementById(`${optionName}_no`);
                    const fileDiv = document.getElementById(`${optionName}_div`);
                    function toggleInput() {
                        if (fileDiv) {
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
                        'பாடப்புத்தகம்|பாடங்கள்': 'பாடப்புத்தகம்',
                        'கற்பித்தல் தளவாடங்கள்|பாடங்கள்': 'கற்பித்தல் தளவாடங்கள்',
                        'விளக்கப்பாடங்கள்|பாடங்கள்': 'விளக்கப்பாடங்கள்',
                        'எளிய குறிப்புரை|பாடங்கள்': 'எளிய குறிப்புரை',
                    },
                    'பணித்தாள்கள்': {
                        'பாடப்பணித்தாள்கள்|பணித்தாள்கள்': 'பாடப்பணித்தாள்கள்',
                        'குறிப்புரைப்பணித்தாள்கள்|பணித்தாள்கள்': 'குறிப்புரைப்பணித்தாள்கள்',
                        'செயல்திறன் பணித்தாள்கள்|பணித்தாள்கள்': 'செயல்திறன் பணித்தாள்கள்',
                    },
                    'பாடநூல்கள்': {
                        'பாடப்புத்தகம்|பாடநூல்கள்': 'பாடப்புத்தகம்',
                        'தேர்வு வினாத்தாள்கள்|பாடநூல்கள்': 'தேர்வு வினாத்தாள்கள்',
                        'பாடப்பணித்தாள் புத்தகம்|பாடநூல்கள்': 'பாடப்பணித்தாள் புத்தகம்',
                        'குறிப்புரைப்பணித்தாள் புத்தகம்|பாடநூல்கள்': 'குறிப்புரைப்பணித்தாள் புத்தகம்',
                        'செயல்திறன் பணித்தாள் புத்தகம்|பாடநூல்கள்': 'செயல்திறன் பணித்தாள் புத்தகம்',
                        'துணைப்பாடங்கள்|பாடநூல்கள்': 'துணைப்பாடங்கள்',
                    }
                };

                $('#type').on('change', function() {
                    let selectedType = $(this).val();
                    let categoryDropdown = $('#category');
                    let oldCategory =
                        "{{ old('category', $SamacheerMaterial->category . '|' . $SamacheerMaterial->type) }}";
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
                    categoryDropdown.trigger('change');
                }).trigger('change');

                $('#category').on('change', function() {
                    const selectedValue = this.value;
                    const inputWrapper = document.getElementById('relatedInputWrapper');
                    if (selectedValue === 'துணைப்பாடங்கள்|பாடநூல்கள்' || selectedValue ===
                        'விளக்கப்பாடங்கள்|பாடங்கள்') {
                        inputWrapper.classList.remove('d-none');
                    } else {
                        inputWrapper.classList.add('d-none');
                    }
                }).trigger('change');

                function fetchSubCategories() {
                    let className = $('#classNameDropdown').val();
                    let subjectName = $('#subjectNameDropdown').val();
                    let syllabusName = $('#syllabusNameDropdown').val();
                    let subCategoryDropdown = $('#subCategoryDropdown');
                    subCategoryDropdown.empty().append('<option value="">துணைப் பிரிவைத் தேர்ந்தெடுக்கவும்</option>');
                    if (className && subjectName && syllabusName) {
                        subCategoryDropdown.empty().append('<option value="">Loading...</option>');
                        let url =
                            "{{ route('samacheer-materials.getSubCategories', ['class_name' => '__class__', 'subject_name' => '__subject__', 'syllabus_name' => '__syllabus__']) }}"
                            .replace('__class__', encodeURIComponent(className))
                            .replace('__subject__', encodeURIComponent(subjectName))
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
                            let oldSubCategory =
                                "{{ old('sub_category', $SamacheerMaterial->sub_category) }}";
                            if (oldSubCategory) {
                                subCategoryDropdown.val(oldSubCategory);
                            }
                        });
                    }
                }

                $('#classNameDropdown').change(function() {
                    let className = $(this).val();
                    let subjectDropdown = $('#subjectNameDropdown');
                    subjectDropdown.empty().append('<option value="">Select Subject Name</option>');
                    $('#syllabusNameDropdown').empty().append('<option value="">Select Syllabus Name</option>');
                    $('#subCategoryDropdown').empty().append('<option value="">துணைப் பிரிவைத் தேர்ந்தெடுக்கவும்</option>');
                    if (className) {
                        subjectDropdown.empty().append('<option value="">Loading...</option>');
                        let url =
                            "{{ route('samacheer_subjects.getSubjects', ['class_name' => '__class__']) }}"
                            .replace('__class__', encodeURIComponent(className));
                        $.get(url, function(subjects) {
                            subjectDropdown.empty().append(
                                '<option value="">Select Subject Name</option>');
                            $.each(subjects, function(index, subject) {
                                subjectDropdown.append($('<option>', {
                                    value: subject,
                                    text: subject
                                }));
                            });
                            let oldSubject =
                                "{{ old('subject_name', $SamacheerMaterial->subject_name) }}";
                            if (oldSubject) {
                                subjectDropdown.val(oldSubject).trigger('change');
                            }
                        });
                    }
                });

                $('#subjectNameDropdown').change(function() {
                    let className = $('#classNameDropdown').val();
                    let subjectName = $(this).val();
                    let syllabusDropdown = $('#syllabusNameDropdown');
                    syllabusDropdown.empty().append('<option value="">Select Syllabus Name</option>');
                    $('#subCategoryDropdown').empty().append('<option value="">துணைப் பிரிவைத் தேர்ந்தெடுக்கவும்</option>');
                    if (className && subjectName) {
                        syllabusDropdown.empty().append('<option value="">Loading...</option>');
                        let url =
                            "{{ route('samacheer_syllabuses.getSyllabuses', ['class_name' => '__class__', 'subject_name' => '__subject__']) }}"
                            .replace('__class__', encodeURIComponent(className))
                            .replace('__subject__', encodeURIComponent(subjectName));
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
                                "{{ old('syllabus_name', $SamacheerMaterial->syllabus_name) }}";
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

                // Initial trigger
                if ($('#classNameDropdown').val()) {
                    $('#classNameDropdown').trigger('change');
                }
            });
        </script>
    @endpush
@endsection