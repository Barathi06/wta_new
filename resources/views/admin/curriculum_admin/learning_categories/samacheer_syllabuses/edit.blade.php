@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Samacheer Syllabuses</h4>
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
                    <a href="{{ route('samacheer_syllabuses.index') }}">View Samacheer Syllabuses</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="">Edit Samacheer Syllabus</a>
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
                                    <h4 class="card-title">Edit Samacheer Syllabuses</h4>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('samacheer_syllabuses.update', $samacheerSyllabus->id) }}" method="POST"
                                enctype="multipart/form-data">
                                <input type="hidden" name="status" value="pending">
                                @csrf
                                @method('PUT')
                                <div class="mb-3">
                                    <label for="name" class="col-form-label">Class Name<span
                                            class="text-danger">*</span></label>
                                    <select id="classNameDropdown" class="form-select @error('class_name') is-invalid @enderror" name="class_name">
                                        <option value="">Select Class Name</option>
                                        @foreach ($classNames as $class_name)
                                             <option value="{{ $class_name }}"
                                                {{ old('class_name', $samacheerSyllabus->class_name ?? '') == $class_name ? 'selected' : '' }}>
                                                {{ $class_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('class_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="name" class="col-form-label">Subject Name<span
                                            class="text-danger">*</span></label>
                                    <select id="subjectNameDropdown" class="form-select @error('subject_name') is-invalid @enderror" name="subject_name">
                                        <option value="">Select Subject Name</option>
                                        @foreach ($subjects as $subject_name)
                                             <option value="{{ $subject_name }}"
                                                {{ old('subject_name', $samacheerSyllabus->subject_name ?? '') == $subject_name ? 'selected' : '' }}>
                                                {{ $subject_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('subject_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="syllabus_name" class="col-form-label">Syllabus Name<span
                                            class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control @if ($errors->has('syllabus_name')) {{ 'is-invalid' }} @endif"
                                        name="syllabus_name" value="{{ old('syllabus_name',$samacheerSyllabus->syllabus_name) }}">
                                    @error('syllabus_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="col-form-label">Thumb Image<span class="text-danger">*</span></label>
                                    <input type="file"
                                        class="form-control @if ($errors->has('thumb_image')) is-invalid @endif"
                                        name="thumb_image">
                                    @error('thumb_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    <small class="form-text text-muted d-block mt-1">
                                        <strong>Note:</strong> Upload an image of exactly <span class="text-primary">150x150
                                            pixels</span>.
                                    </small>
                                     <img class="img-fluid w-28" width="50px" height="50px" src="{{ asset($samacheerSyllabus->thumb_image) }}" alt="Thumb Image">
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
        $(document).ready(function() {
            $('#classNameDropdown').change(function() {
                let className = $(this).val();
                let subjectDropdown = $('#subjectNameDropdown');

                subjectDropdown.empty().append('<option value="">Loading...</option>');

                if (className) {
                    let url =
                        "{{ route('samacheer_subjects.getSubjects', ['class_name' => '__class__']) }}"
                        .replace('__class__', encodeURIComponent(className));

                    $.ajax({
                        url: url,
                        type: 'GET',
                        success: function(subjects) {
                            subjectDropdown.empty().append(
                                '<option value="">Select Subject Name</option>'
                            ); 

                            $.each(subjects, function(index, subject) {
                                subjectDropdown.append('<option value="' + subject +
                                    '">' + subject + '</option>');
                            });

                            let oldSubject =
                                "{{ old('subject_name', $samacheerSyllabus->subject_name) }}";
                            if (oldSubject) {
                                subjectDropdown.val(
                                    oldSubject); 
                            }
                        },
                        error: function() {
                            subjectDropdown.empty().append(
                                '<option value="">Select Subject Name</option>');
                        }
                    });
                } else {
                    subjectDropdown.empty().append('<option value="">Select Subject Name</option>');
                }
            });

            if ($('#classNameDropdown').val()) {
                $('#classNameDropdown').trigger('change');
            }
        });
    </script>
@endsection
