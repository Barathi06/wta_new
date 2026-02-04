@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Upload Books</h4>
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
                    <a href="">Edit Upload Books</a>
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
                                    <h4 class="card-title">Edit Upload Books</h4>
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
                            <form action="{{ route('books.update', $Book->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <input type="hidden" name="status" value="updated_pending">
                                <!-- ====================== Book Information ====================== -->
                                <h4 class="mt-4 mb-4">Book Information</h4>

                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label for="type" class="col-form-label fw-semibold">பகுதி <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select @error('type') is-invalid @enderror" name="type">
                                            <option value="">Select Book Type</option>
                                            @foreach ($uniqueType as $type)
                                                <option value="{{ $type }}"
                                                    {{ old('type', $Book->type) == $type ? 'selected' : '' }}>
                                                    {{ $type }}</option>
                                            @endforeach
                                        </select>
                                        @error('type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="category" class="col-form-label fw-semibold">பிரிவு <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select @error('category') is-invalid @enderror" name="category">
                                            <option value="">Select Book Category</option>
                                            @foreach ($uniqueCategory as $category)
                                                <option value="{{ $category }}"
                                                    {{ old('category', $Book->category) == $category ? 'selected' : '' }}>
                                                    {{ $category }}</option>
                                            @endforeach
                                        </select>
                                        @error('category')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">

                                    <div class="mb-3 col-md-6">
                                        <label class="col-form-label fw-semibold">புத்தகத்தின் பெயர் (in Tamil)<span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="book_name"
                                            class="form-control @error('book_name') is-invalid @enderror"
                                            value="{{ old('book_name', $Book->book_name) }}">
                                        @error('book_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3 col-md-6">
                                        <label class="col-form-label fw-semibold">புத்தகத்தின் பெயர் (in English)<span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="eng_book_name"
                                            class="form-control @error('eng_book_name') is-invalid @enderror"
                                            value="{{ old('eng_book_name', $Book->eng_book_name) }}">
                                        @error('eng_book_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label class="col-form-label fw-semibold">பதிப்பகத்தின் பெயர் <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="publication_name"
                                            class="form-control @error('publication_name') is-invalid @enderror"
                                            value="{{ old('publication_name', $Book->publication_name) }}">
                                        @error('publication_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3 col-md-6">
                                        <label class="col-form-label fw-semibold">நூலாசிரியர் பெயர் <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="author_name"
                                            class="form-control @error('author_name') is-invalid @enderror"
                                            value="{{ old('author_name', $Book->author_name) }}">
                                        @error('author_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="mb-3 col-md-12">
                                        <label class="col-form-label fw-semibold">சிறுகுறிப்பு <span
                                                class="text-danger">*</span></label>
                                        <textarea name="short_desc" rows="3" class="form-control @error('short_desc') is-invalid @enderror">{{ old('short_desc', $Book->short_desc) }}</textarea>
                                        @error('short_desc')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>

                                <div class="row">

                                    <div class="mb-3 col-md-6">
                                        <label for="uploaded_by" class="col-form-label fw-semibold">பதிவேற்றம் செய்பவர்
                                            <span class="text-danger">*</span></label>
                                        <input type="text" name="uploaded_by"
                                            class="form-control @error('uploaded_by') is-invalid @enderror"
                                            value="{{ old('uploaded_by', $Book->uploaded_by) }}" readonly>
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
                                        <input type="file" name="thumb_image"
                                            class="form-control @error('thumb_image') is-invalid @enderror">
                                        @if ($Book->thumb_image)
                                            <div class="mt-1"><img src="{{ asset($Book->thumb_image) }}"
                                                    width="100">
                                            </div>
                                        @endif
                                        @if (session('errors'))
                                            <small class="text-warning">If a file already exists, leave this field empty to
                                                retain it.</small>
                                        @endif
                                        @error('thumb_image')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted d-block mt-1">
                                            <strong>Note:</strong> Upload an image of exactly <span
                                                class="text-primary">200*200
                                                pixels</span>.
                                        </small>
                                    </div>

                                    <div class="mb-3 col-md-6">
                                        <label class="col-form-label fw-semibold">Sample PDF கோப்பு<span
                                                class="text-danger">*</span></label>
                                        <input type="file" name="sample_pdf"
                                            class="form-control @error('sample_pdf') is-invalid @enderror"
                                            accept="application/pdf">
                                        @if ($Book->sample_pdf)
                                            <div class="mt-1"><a href="{{ asset($Book->sample_pdf) }}"
                                                    target="_blank">View Existing Sample PDF</a></div>
                                        @endif
                                        @if (session('errors'))
                                            <small class="text-warning">If a file already exists, leave this field empty to
                                                retain it.</small>
                                        @endif
                                        <small class="form-text text-muted d-block mt-1">
                                            <strong>Note:</strong> Upload a Sample PDF file. <strong>Max Size:</strong>
                                            <span class="text-primary">5MB</span>.
                                        </small>
                                        @error('sample_pdf')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">

                                    <div class="mb-3 col-md-6">
                                        <label class="col-form-label fw-semibold">PDF கோப்பு<span
                                                class="text-danger">*</span></label>
                                        <input type="file" name="pdf"
                                            class="form-control @error('pdf') is-invalid @enderror"
                                            accept="application/pdf">
                                        @if ($Book->pdf)
                                            <div class="mt-1"><a href="{{ asset($Book->pdf) }}" target="_blank">View
                                                    Existing PDF</a></div>
                                        @endif
                                        @if (session('errors'))
                                            <small class="text-warning">If a file already exists, leave this field empty to
                                                retain it.</small>
                                        @endif
                                        <small class="form-text text-muted d-block mt-1">
                                            <strong>Note:</strong> Upload a PDF file. <strong>Max Size:</strong> <span
                                                class="text-primary">10MB</span>.
                                        </small>
                                        @error('pdf')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label class="col-form-label fw-semibold">Audio PPT உள்ளதா? <span
                                                class="text-danger">*</span></label><br>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="audio_ppt_option"
                                                value="yes" id="audio_ppt_yes"
                                                {{ old('audio_ppt_option', $Book->audio_ppt_option) == 'yes' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="audio_ppt_yes">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="audio_ppt_option"
                                                value="no" id="audio_ppt_no"
                                                {{ old('audio_ppt_option', $Book->audio_ppt_option) == 'no' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="audio_ppt_no">No</label>
                                        </div>
                                    </div>

                                    <div class="mb-3 col-md-6" id="audio_ppt_div"
                                        style="{{ old('audio_ppt_option', $Book->audio_ppt_option) == 'yes' ? '' : 'display:none;' }}">
                                        <label class="col-form-label fw-semibold">Audio PPT கோப்பு</label>
                                        <input type="file" name="audio_ppt"
                                            class="form-control @error('audio_ppt') is-invalid @enderror"
                                            accept=".mp3,.wav,.ppt,.pptx">
                                        @if ($Book->audio_ppt)
                                            <div class="mt-1"><a href="{{ asset($Book->audio_ppt) }}"
                                                    target="_blank">View Existing Audio PPT</a></div>
                                        @endif
                                        @if (session('errors'))
                                            <small class="text-warning">If a file already exists, leave this field empty to
                                                retain it.</small>
                                        @endif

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
                div.style.display = yes.checked ? 'block' : 'none';
            }
            yes.addEventListener('change', toggleDiv);
            no.addEventListener('change', toggleDiv);
            toggleDiv(); // Initial load
        });
    </script>
@endsection
