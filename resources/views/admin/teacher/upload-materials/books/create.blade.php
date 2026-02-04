@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Uploaded Books</h4>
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
                    <a href="{{ route('books.index') }}">View Uploaded Books</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="{{ route('books.create') }}">Upload Books</a>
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
                                    <h4 class="card-title">Upload Books</h4>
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
                            <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="status" value="pending">
                                @csrf
                                <!-- ====================== Book Information ====================== -->
                                <h4 class="mt-4 mb-4">Book Information</h4>


                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label for="name" class="col-form-label fw-semibold">பகுதி<span
                                                class="text-danger">*</span></label>
                                        <select class="form-select @error('type') is-invalid @enderror" name="type">
                                            <option value="">Select Book Type</option>
                                            @foreach ($uniqueType as $type)
                                                <option value="{{ $type }}"
                                                    {{ old('type', session('books_type')) == $type ? 'selected' : '' }}>
                                                    {{ $type }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="name" class="col-form-label fw-semibold">பிரிவு<span
                                                class="text-danger">*</span></label>
                                        <select class="form-select @error('category') is-invalid @enderror" name="category">
                                            <option value="">Select Book Category</option>
                                            @foreach ($uniqueCategory as $category)
                                                <option value="{{ $category }}"
                                                    {{ old('category', session('books_category')) == $category ? 'selected' : '' }}>
                                                    {{ $category }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('category')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label for="book_name" class="col-form-label fw-semibold">புத்தகத்தின் பெயர் (in
                                            Tamil)<span class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('book_name')) {{ 'is-invalid' }} @endif"
                                            name="book_name" value="{{ old('book_name') }}">
                                        @error('book_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="eng_book_name" class="col-form-label fw-semibold">புத்தகத்தின் பெயர் (in
                                            English)<span class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('eng_book_name')) {{ 'is-invalid' }} @endif"
                                            name="eng_book_name" value="{{ old('eng_book_name') }}">
                                        @error('eng_book_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                 <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label for="publication_name" class="col-form-label fw-semibold">பதிப்பகத்தின்
                                            பெயர்<span class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('publication_name')) {{ 'is-invalid' }} @endif"
                                            name="publication_name" value="{{ old('publication_name') }}">
                                        @error('publication_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="author_name" class="col-form-label fw-semibold">நூலாசிரியர் பெயர்<span
                                                class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('author_name')) {{ 'is-invalid' }} @endif"
                                            name="author_name" value="{{ old('author_name') }}">
                                        @error('author_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="mb-3 col-md-12">
                                        <label class="col-form-label fw-semibold">புத்தகம் பற்றிய சிறுகுறிப்பு<span
                                                class="text-danger">*</span></label>
                                        <textarea class="form-control @if ($errors->has('short_desc')) {{ 'is-invalid' }} @endif" rows="3"
                                            name="short_desc">{{ old('short_desc') }}</textarea>
                                        @error('short_desc')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>
                                <div class="row">


                                    <div class="mb-3 col-md-6">
                                        <label for="uploaded_by " class="col-form-label fw-semibold">பதிவேற்றம்
                                            செய்பவர்<span class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('uploaded_by')) {{ 'is-invalid' }} @endif"
                                            name="uploaded_by" value="{{ old('uploaded_by', Auth::user()->name) }}"
                                            readonly>
                                        @error('uploaded_by')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                 <!-- ====================== Upload Book Files ====================== -->
                                <h4 class="mt-4 mb-4">Upload Book Files</h4>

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
                                            <strong>Note:</strong> Upload an image of exactly <span
                                                class="text-primary">200*200
                                                pixels</span>.
                                        </small>
                                    </div>

                                    <!-- PDF Upload -->
                                    <div class="mb-3 col-md-6">
                                        <label class="col-form-label fw-semibold">Sample PDF கோப்பு <span
                                                class="text-danger">*</span></label>
                                        <input type="file"
                                            class="form-control @if ($errors->has('sample_pdf')) is-invalid @endif"
                                            name="sample_pdf" accept="application/pdf">
                                        @error('sample_pdf')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted d-block mt-1">
                                            <strong>Note:</strong> Upload a Sample PDF file. <strong>Max Size:</strong>
                                            <span class="text-primary">5MB</span>.
                                        </small>
                                    </div>


                                </div>

                                <div class="row">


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
                                                {{ old('audio_ppt_option') == 'no' ? 'checked' : '' }}>
                                            <label class="form-check-label fw-semibold" for="audio_ppt_no">No</label>
                                        </div>

                                        {{-- Error message outside radio inputs --}}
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
        });
    </script>
@endsection
