@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Upload Stage Contents</h4>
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
                    <a href="{{ route('stage-contents.index') }}">View Uploaded Stage Contents</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="">Edit Upload Stage Contents</a>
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
                                    <h4 class="card-title">Edit Upload Stage Contents</h4>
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
                            <form action="{{ route('stage-contents.update', $StageContent->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <input type="hidden" name="status" value="updated_pending">
                                <!-- ====================== Material Information ====================== -->
                                <h4 class="mt-4 mb-4">📄 Material Information</h4>
                                <div class="row">
                                    {{-- Category --}}
                                    <div class="mb-3 col-md-6">
                                        <label for="category" class="col-form-label fw-semibold">பகுதி <span
                                                class="text-danger">*</span></label>
                                        <select id="category" name="category"
                                            class="form-select @error('category') is-invalid @enderror">
                                            <option value="">Select Category</option>
                                            @foreach (['பாடங்கள்', 'அச்சிட', 'பணித்தாள்கள்', 'வினாக்கள்', 'கற்பித்தல் தளவாடங்கள்', 'திறன் அறியும் தளவாடங்கள்'] as $option)
                                                <option value="{{ $option }}"
                                                    {{ old('category', $StageContent->category) == $option ? 'selected' : '' }}>
                                                    {{ $option }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('category')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    {{-- Stage Name --}}
                                    <div class="mb-3 col-md-6">
                                        <label for="stage_name" class="col-form-label fw-semibold">பாடநிலை <span
                                                class="text-danger">*</span></label>
                                        <select id="stageNameDropdown"
                                            class="form-select @error('stage_name') is-invalid @enderror" name="stage_name">
                                            <option value="">Select Stage Name</option>
                                            @foreach ($stageNames as $stage_name)
                                                <option value="{{ $stage_name }}"
                                                    {{ old('stage_name', $StageContent->stage_name) == $stage_name ? 'selected' : '' }}>
                                                    {{ $stage_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('stage_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    {{-- Syllabus Name --}}
                                    <div class="mb-3 col-md-6">
                                        <label for="syllabus_name" class="col-form-label fw-semibold">பாடத்திட்டம் <span
                                                class="text-danger">*</span></label>
                                        <select id="syllabusNameDropdown"
                                            class="form-select @error('syllabus_name') is-invalid @enderror"
                                            name="syllabus_name">
                                            <option value="">Select Syllabus Name</option>
                                             {{-- This will be populated by AJAX --}}
                                        </select>
                                        @error('syllabus_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    {{-- Sub Category --}}
                                    <div class="mb-3 col-md-6">
                                        <label for="sub_category" class="col-form-label fw-semibold">துணைப் பிரிவு</label>
                                        <div class="input-group">
                                            <select id="subCategoryDropdown" class="form-select @error('sub_category') is-invalid @enderror" name="sub_category">
                                                <option value="">Select Sub Category</option>
                                            </select>
                                            <button class="btn btn-secondary" type="button" id="addSubCategoryBtn" title="Add New Sub Category">+</button>
                                        </div>
                                        @error('sub_category')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror

                                        {{-- Hidden input for new sub category --}}
                                        <div id="newSubCategoryDiv" style="display: none;" class="mt-2">
                                            <input type="text" id="new_sub_category" class="form-control @error('new_sub_category') is-invalid @enderror" name="new_sub_category" placeholder="Enter new sub category name">
                                             @error('new_sub_category')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    {{-- Heading Tamil --}}
                                    <div class="mb-3 col-md-6">
                                        <label for="heading_ta" class="col-form-label fw-semibold">தலைப்பு (Tamil)<span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('heading_ta') is-invalid @enderror"
                                            name="heading_ta" value="{{ old('heading_ta', $StageContent->heading_ta) }}">
                                        @error('heading_ta')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Heading English --}}
                                    <div class="mb-3 col-md-6">
                                        <label for="heading_en" class="col-form-label fw-semibold">தலைப்பு (English)<span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('heading_en') is-invalid @enderror"
                                            name="heading_en" value="{{ old('heading_en', $StageContent->heading_en) }}">
                                        @error('heading_en')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    {{-- Uploaded By --}}
                                    <div class="mb-3 col-md-6">
                                        <label for="uploaded_by" class="col-form-label fw-semibold">பதிவேற்றம் செய்பவர்
                                            <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('uploaded_by') is-invalid @enderror"
                                            name="uploaded_by" value="{{ old('uploaded_by', $StageContent->uploaded_by) }}"
                                            readonly>
                                        @error('uploaded_by')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- ====================== Upload Material Files ====================== -->
                                <h4 class="mt-4 mb-4">📎 Upload Material Files</h4>

                                <div class="row">
                                    <!-- Thumbnail Image -->
                                    <div class="mb-3 col-md-6">
                                        <label class="col-form-label fw-semibold">காட்சி படம் <span
                                                class="text-danger">*</span></label>
                                        <input type="file" class="form-control @error('thumb_image') is-invalid @enderror"
                                            name="thumb_image">
                                        @error('thumb_image')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror

                                        @if ($StageContent->thumb_image)
                                            <div class="mt-2">
                                                <img src="{{ asset($StageContent->thumb_image) }}" width="100"
                                                    alt="Existing Thumbnail">
                                            </div>
                                        @endif
                                        @if (session('errors'))
                                            <small class="text-warning">If a file already exists, leave this field empty to retain
                                                it.</small>
                                        @endif
                                        <small class="form-text text-muted d-block mt-1">
                                            <strong>Note:</strong> Upload image (200x200 pixels).
                                        </small>
                                    </div>

                                    <!-- PDF Upload -->
                                    <div class="mb-3 col-md-6">
                                        <label class="col-form-label fw-semibold">PDF கோப்பு <span
                                                class="text-danger">*</span></label>
                                        <input type="file" class="form-control @error('pdf') is-invalid @enderror"
                                            name="pdf" accept="application/pdf">
                                        @error('pdf')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        @if ($StageContent->pdf)
                                            <div class="mt-2">
                                                <a href="{{ asset($StageContent->pdf) }}" target="_blank">View Existing
                                                    PDF</a>
                                            </div>
                                        @endif
                                        @if (session('errors'))
                                            <small class="text-warning">If a file already exists, leave this field empty to retain
                                                it.</small>
                                        @endif
                                        <small class="form-text text-muted d-block mt-1">
                                            <strong>Note:</strong> Upload a PDF file. <strong>Max Size:</strong> <span
                                                class="text-primary">10MB</span>.
                                        </small>
                                    </div>
                                </div>

                                <div class="row">
                                    <!-- Audio PPT Option -->
                                    <div class="mb-3 col-md-6">
                                        <label class="col-form-label fw-semibold">Audio PPT உள்ளதா? <span
                                                class="text-danger">*</span></label><br>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input @error('audio_ppt_option') is-invalid @enderror"
                                                type="radio" name="audio_ppt_option" id="audio_ppt_yes" value="yes"
                                                {{ old('audio_ppt_option', $StageContent->audio_ppt_option) == 'yes' ? 'checked' : '' }}>
                                            <label class="form-check-label fw-semibold" for="audio_ppt_yes">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input @error('audio_ppt_option') is-invalid @enderror"
                                                type="radio" name="audio_ppt_option" id="audio_ppt_no" value="no"
                                                {{ old('audio_ppt_option', $StageContent->audio_ppt_option) == 'no' ? 'checked' : '' }}>
                                            <label class="form-check-label fw-semibold" for="audio_ppt_no">No</label>
                                        </div>
                                        @error('audio_ppt_option')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Audio PPT File Upload -->
                                    <div class="mb-3 col-md-6" id="audio_ppt_div" style="display: none;">
                                        <label class="col-form-label fw-semibold">Audio PPT கோப்பு <span
                                                class="text-danger">*</span></label>
                                        <input type="file" class="form-control @error('audio_ppt') is-invalid @enderror"
                                            name="audio_ppt" accept=".mp3,.wav,.ppt,.pptx">
                                        @error('audio_ppt')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror

                                        @if ($StageContent->audio_ppt)
                                            <div class="mt-2">
                                                <a href="{{ asset($StageContent->audio_ppt) }}" target="_blank">View
                                                    Existing Audio/PPT</a>
                                            </div>
                                        @endif
                                        @if (session('errors'))
                                            <small class="text-warning">If a file already exists, leave this field empty to retain
                                                it.</small>
                                        @endif
                                        <small class="form-text text-muted d-block mt-1">
                                            <strong>Note:</strong> Upload Audio (MP3/WAV) or PPT file. <strong>Max
                                                Size:</strong> <span class="text-primary">60MB</span>.
                                        </small>
                                    </div>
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const yes = document.getElementById('audio_ppt_yes');
            const no = document.getElementById('audio_ppt_no');
            const div = document.getElementById('audio_ppt_div');

            function toggleDiv() {
                if (yes.checked) {
                    div.style.display = 'block';
                } else {
                    div.style.display = 'none';
                }
            }

            yes.addEventListener('change', toggleDiv);
            no.addEventListener('change', toggleDiv);

            toggleDiv();
        });
    </script>

    <script>
        $(document).ready(function() {
            function fetchSubCategories() {
                let stageName = $('#stageNameDropdown').val();
                let syllabusName = $('#syllabusNameDropdown').val();
                let subCategoryDropdown = $('#subCategoryDropdown');

                subCategoryDropdown.empty().append('<option value="">Loading...</option>');

                if (stageName && syllabusName) {
                    let url =
                        "{{ route('stage_contents.getSubCategories', ['stage_name' => '__stage__', 'syllabus_name' => '__syllabus__']) }}"
                        .replace('__stage__', encodeURIComponent(stageName))
                        .replace('__syllabus__', encodeURIComponent(syllabusName));

                    $.ajax({
                        url: url,
                        type: 'GET',
                        success: function(subCategories) {
                            subCategoryDropdown.empty().append('<option value="">Select Sub Category</option>');
                            $.each(subCategories, function(index, subCategory) {
                                subCategoryDropdown.append($('<option>', {
                                    value: subCategory,
                                    text: subCategory
                                }));
                            });

                            let selectedSubCategory = "{{ old('sub_category', $StageContent->sub_category) }}";
                            if (selectedSubCategory) {
                                subCategoryDropdown.val(selectedSubCategory);
                            }
                        },
                        error: function() {
                            console.error('Failed to fetch sub-categories.');
                            subCategoryDropdown.empty().append('<option value="">Could not load sub-categories</option>');
                        }
                    });
                } else {
                    subCategoryDropdown.empty().append('<option value="">Select Sub Category</option>');
                }
            }

            $('#stageNameDropdown').change(function() {
                let stageName = $(this).val();
                let syllabusDropdown = $('#syllabusNameDropdown');

                syllabusDropdown.empty().append('<option value="">Loading...</option>');
                $('#subCategoryDropdown').empty().append('<option value="">Select Sub Category</option>');
                $('#newSubCategoryDiv').hide();
                $('#new_sub_category').val('');


                if (stageName) {
                    let url =
                        "{{ route('our_syllabuses.getSyllabuses', ['stage_name' => '__class__']) }}"
                        .replace('__class__', encodeURIComponent(stageName));

                    $.ajax({
                        url: url,
                        type: 'GET',
                        success: function(syllabuses) {
                            syllabusDropdown.empty().append(
                                '<option value="">Select Syllabus Name</option>'
                            );

                            $.each(syllabuses, function(index, syllabus) {
                                syllabusDropdown.append($('<option>', {
                                    value: syllabus,
                                    text: syllabus
                                }));
                            });

                            let oldSyllabus = "{{ old('syllabus_name', $StageContent->syllabus_name) }}";
                            if (oldSyllabus) {
                                syllabusDropdown.val(oldSyllabus).trigger('change');
                            }
                        },
                        error: function() {
                            syllabusDropdown.empty().append(
                                '<option value="">Select Syllabus Name</option>');
                        }
                    });
                } else {
                    syllabusDropdown.empty().append('<option value="">Select Syllabus Name</option>');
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
@endsection