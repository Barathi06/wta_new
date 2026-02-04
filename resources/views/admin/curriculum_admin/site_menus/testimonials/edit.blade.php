@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Testimonials</h4>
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
                    <a href="{{ route('testimonials.index') }}">View Testimonials</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="">Edit Testimonial</a>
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
                                    <h4 class="card-title">Edit Testimonial</h4>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('testimonials.update', $testimonial->id) }}" method="POST"
                                enctype="multipart/form-data">
                                <input type="hidden" name="status" value="pending">
                                @csrf
                                @method('PUT')
                                 <div class="mb-3">
                                    <label class="col-form-label">Event Date<span class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control  @if ($errors->has('date')) {{ 'is-invalid' }} @endif"
                                        name="date" id="datepicker" placeholder="Pick a date"
                                        value="{{ old('date', \Carbon\Carbon::parse($testimonial->date)->format('d-m-Y')) }}">
                                    @error('date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Profile<span class="text-danger">*</span></label>
                                    <input type="file"
                                        class="form-control @if ($errors->has('profile')) {{ 'is-invalid' }} @endif"
                                        name="profile">
                                    @error('profile')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted d-block mt-1">
                                        <strong>Note:</strong> Upload an image of exactly <span class="text-primary">110x110
                                            pixels</span>.
                                    </small>
                                    <img class="img-fluid w-28 p-2" src="{{ asset($testimonial->profile) }}" alt="Image"  height="50px" width="50px">
                                </div>
                                <div class="mb-3">
                                    <label class="col-form-label">Name<span class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control @if ($errors->has('name')) {{ 'is-invalid' }} @endif"
                                        name="name" value="{{ old('name', $testimonial->name) }}">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="col-form-label">Student Name<span class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control @if ($errors->has('student_name')) {{ 'is-invalid' }} @endif"
                                        name="student_name" value="{{ old('student_name', $testimonial->student_name) }}">
                                    @error('student_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="col-form-label">Country<span class="text-danger">*</span></label>
                                    <select class="form-select @error('country') is-invalid @enderror" name="country">
                                        <option value="">Select Country</option>
                                        @foreach ($uniquecountry as $country)
                                            <option value="{{ $country }}"
                                                {{ old('country', $testimonial->country ?? '') == $country ? 'selected' : '' }}>
                                                {{ $country }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('country')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="col-form-label">Content<span class="text-danger">*</span></label>
                                    <textarea class="form-control @if ($errors->has('contents')) {{ 'is-invalid' }} @endif" rows="3"
                                        name="contents">{{ old('contents', $testimonial->contents) }}</textarea>
                                    @error('contents')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Image Content<span class="text-danger">*</span></label>
                                    <input type="file"
                                        class="form-control @if ($errors->has('image_content')) {{ 'is-invalid' }} @endif"
                                        name="image_content">
                                    @error('image_content')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted d-block mt-1">
                                        <strong>Note:</strong> Upload an image of exactly <span class="text-primary">400x300
                                            pixels</span>.
                                    </small>
                                    <img class="img-fluid w-28 p-2" src="{{ asset($testimonial->image_content) }}" alt="Image"  height="150px" width="150px">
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
        $(document).ready(function() {
            flatpickr("#datepicker", {
                dateFormat: "d-m-Y",
                allowInput: true,
            });
        });
    </script>
@endsection
