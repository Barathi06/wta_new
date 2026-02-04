@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Uploaded Stage Contents</h4>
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
                    <a href="{{ route('stage-contents.create') }}">Upload Stage Contents</a>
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
                                    <h4 class="card-title">Upload Stage Contents</h4>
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
                            <form action="{{ route('stage-contents.store') }}" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="status" value="pending">
                                @csrf
                                <!-- ====================== Material Information ====================== -->
                                <h4 class="mt-4 mb-4">📄 Material Information</h4>
                                <div class="row">
                                    {{-- Category Dropdown --}}
                                    <div class="mb-3 col-md-6">
                                        <label for="category" class="col-form-label fw-semibold">
                                            பகுதி <span class="text-danger">*</span>
                                        </label>
                                        <select id="category" name="category"
                                            class="form-select @error('category') is-invalid @enderror">
                                            <option value="">Select Category</option>
                                            <option value="பாடங்கள்" {{ old('category') == 'பாடங்கள்' ? 'selected' : '' }}>
                                                பாடங்கள்</option>
                                            <option value="அச்சிட" {{ old('category') == 'அச்சிட' ? 'selected' : '' }}>
                                                அச்சிட
                                            </option>
                                            <option value="பணித்தாள்கள்"
                                                {{ old('category') == 'பணித்தாள்கள்' ? 'selected' : '' }}>பணித்தாள்கள்
                                            </option>
                                            <option value="வினாக்கள்"
                                                {{ old('category') == 'வினாக்கள்' ? 'selected' : '' }}>
                                                வினாக்கள்</option>
                                            <option value="கற்பித்தல் தளவாடங்கள்"
                                                {{ old('category') == 'கற்பித்தல் தளவாடங்கள்' ? 'selected' : '' }}>
                                                கற்பித்தல் தளவாடங்கள்
                                            </option>
                                            <option value="திறன் அறியும் தளவாடங்கள்"
                                                {{ old('category') == 'திறன் அறியும் தளவாடங்கள்' ? 'selected' : '' }}>
                                                திறன் அறியும் தளவாடங்கள்
                                            </option>
                                        </select>
                                        @error('category')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    {{-- Stage Name Dropdown --}}
                                    <div class="mb-3 col-md-6">
                                        <label for="stage_name" class="col-form-label fw-semibold">பாடநிலை<span
                                                class="text-danger">*</span></label>
                                        <select id="stageNameDropdown"
                                            class="form-select @error('stage_name') is-invalid @enderror" name="stage_name">
                                            <option value="">Select Stage Name</option>
                                            @foreach ($stageNames as $stage_name)
                                                <option value="{{ $stage_name }}"
                                                    {{ old('stage_name') == $stage_name ? 'selected' : '' }}>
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
                                    {{-- Syllabus Name Dropdown --}}
                                    <div class="mb-3 col-md-6">
                                        <label for="syllabus_name" class="col-form-label fw-semibold">பாடத்திட்டம்<span
                                                class="text-danger">*</span></label>
                                        <select id="syllabusNameDropdown"
                                            class="form-select @error('syllabus_name') is-invalid @enderror"
                                            name="syllabus_name">
                                            <option value="">Select Syllabus Name</option>
                                            @foreach ($syllabuses as $syllabus)
                                                <option value="{{ $syllabus }}"
                                                    {{ old('syllabus_name') == $syllabus ? 'selected' : '' }}>
                                                    {{ $syllabus }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('syllabus_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    {{-- Sub Category Dropdown with Add Button --}}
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
                                    {{-- Heading (Tamil) --}}
                                    <div class="mb-3 col-md-6">
                                        <label for="heading_ta" class="col-form-label fw-semibold">தலைப்பு (in
                                            Tamil)<span class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('heading_ta')) {{ 'is-invalid' }} @endif"
                                            name="heading_ta" value="{{ old('heading_ta') }}">
                                        @error('heading_ta')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    {{-- Heading (English) --}}
                                    <div class="mb-3 col-md-6">
                                        <label for="heading_en" class="col-form-label fw-semibold">தலைப்பு (in
                                            English)<span class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('heading_en')) {{ 'is-invalid' }} @endif"
                                            name="heading_en" value="{{ old('heading_en') }}">
                                        @error('heading_en')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    {{-- Uploaded By --}}
                                    <div class="mb-3 col-md-6">
                                        <label for="uploaded_by " class="col-form-label fw-semibold">பதிவேற்றம்
                                            செய்பவர்<span class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('uploaded_by')) {{ 'is-invalid' }} @endif"
                                            name="uploaded_by" value="{{ old('uploaded_by', Auth::user()->name) }}" readonly>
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

                                        <small class="form-text text-muted d-block mt-1">
                                            <strong>Note:</strong> Upload an image of exactly <span class="text-primary">200*200
                                                pixels</span>.
                                        </small>
                                    </div>
                                    <!-- PDF Upload -->
                                    <div class="mb-3 col-md-6">
                                        <label class="col-form-label fw-semibold">PDF கோப்பு <span
                                                class="text-danger">*</span></label>
                                        <input type="file"
                                            class="form-control @if ($errors->has('pdf')) is-invalid @endif"
                                            name="pdf" accept="application/pdf">
                                        @error('pdf')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror

                                        <small class="form-text text-muted d-block mt-1">
                                            <strong>Note:</strong> Upload a PDF file. <strong>Max Size:</strong> <span
                                                class="text-primary">10MB</span>.
                                        </small>
                                    </div>
                                </div>
                                <div class="row">
                                    <!-- AUDIO PPT OPTION -->
                                    <div class="mb-3 col-md-6">
                                        <label class="col-form-label fw-semibold">Audio PPT உள்ளதா? <span
                                                class="text-danger">*</span></label><br>

                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input @error('audio_ppt_option') is-invalid @enderror"
                                                type="radio" name="audio_ppt_option" id="audio_ppt_yes" value="yes"
                                                {{ old('audio_ppt_option') == 'yes' ? 'checked' : '' }}>
                                            <label class="form-check-label fw-semibold" for="audio_ppt_yes">Yes</label>
                                        </div>

                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input @error('audio_ppt_option') is-invalid @enderror"
                                                type="radio" name="audio_ppt_option" id="audio_ppt_no" value="no"
                                                {{ old('audio_ppt_option', 'no') == 'no' ? 'checked' : '' }}>
                                            <label class="form-check-label fw-semibold" for="audio_ppt_no">No</label>
                                        </div>

                                        @error('audio_ppt_option')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <!-- AUDIO PPT FILE UPLOAD -->
                                    <div class="mb-3 col-md-6" id="audio_ppt_div" style="display: none;">
                                        <label class="col-form-label fw-semibold">Audio PPT கோப்பு <span
                                                class="text-danger">*</span></label>
                                        <input type="file"
                                            class="form-control @if ($errors->has('audio_ppt')) is-invalid @endif"
                                            name="audio_ppt" accept=".mp3,.wav,.ppt,.pptx">
                                        @error('audio_ppt')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror

                                        <small class="form-text text-muted d-block mt-1">
                                            <strong>Note:</strong> Upload Audio (MP3/WAV) or PPT file. <strong>Max
                                                Size:</strong> <span class="text-primary">60MB</span>.
                                        </small>
                                    </div>
                                </div>
                                <div class="mb-3 text-end">
                                    <button type="submit" class="btn btn-secondary">Submit</button>
                                    <button type="reset" class="btn btn-primary">Reset</button>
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
            const yesOption = document.getElementById('audio_ppt_yes');
            const noOption = document.getElementById('audio_ppt_no');
            const fileDiv = document.getElementById('audio_ppt_div');

            function toggleFileInput() {
                if (yesOption.checked) {
                    fileDiv.style.display = 'block';
                } else {
                    fileDiv.style.display = 'none';
                }
            }

            yesOption.addEventListener('change', toggleFileInput);
            noOption.addEventListener('change', toggleFileInput);
            toggleFileInput();
        });
    </script>
    <script>
        $(document).ready(function() {
            // Function to fetch sub-categories
            function fetchSubCategories() {
                let stageName = $('#stageNameDropdown').val();
                let syllabusName = $('#syllabusNameDropdown').val();
                let subCategoryDropdown = $('#subCategoryDropdown');

                subCategoryDropdown.empty().append('<option value="">Loading...</option>'); // Clear previous options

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

                            // Re-select old value if it exists (after validation failure)
                            let oldSubCategory = {!! json_encode(old('sub_category')) !!};
                            if(oldSubCategory) {
                                subCategoryDropdown.val(oldSubCategory);
                            }
                        },
                        error: function() {
                            console.error('Failed to fetch sub-categories.');
                             subCategoryDropdown.empty().append('<option value="">Could not load sub categories</option>');
                        }
                    });
                } else {
                    subCategoryDropdown.empty().append('<option value="">Select Sub Category</option>');
                }
            }

            // When Stage Name changes, fetch Syllabuses
            $('#stageNameDropdown').change(function() {
                let stageName = $(this).val();
                let syllabusDropdown = $('#syllabusNameDropdown');

                syllabusDropdown.empty().append('<option value="">Loading...</option>');
                $('#subCategoryDropdown').empty().append('<option value="">Select Sub Category</option>'); // Clear sub-category dropdown
                $('#newSubCategoryDiv').hide(); // Hide new sub-category input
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

                            let oldSyllabus = {!! json_encode(old('syllabus_name')) !!};
                            if (oldSyllabus) {
                                syllabusDropdown.val(oldSyllabus).trigger('change');
                                // Triggering change will automatically call fetchSubCategories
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

            // When Syllabus Name changes, fetch Sub-Categories
            $('#syllabusNameDropdown').change(function() {
                fetchSubCategories();
            });

            // Toggle new sub-category input field
             $('#addSubCategoryBtn').click(function() {
                $('#newSubCategoryDiv').toggle();
            });

            // Initial trigger on page load if old 'stage_name' exists
            if ($('#stageNameDropdown').val()) {
                $('#stageNameDropdown').trigger('change');
            }
        });
    </script>
@endsection