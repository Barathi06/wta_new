@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Samacheer Subjects</h4>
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
                    <a href="{{ route('samacheer_subjects.index') }}">View Samacheer Subjects</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="">Edit Samacheer Subjects</a>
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
                                    <h4 class="card-title">Edit Samacheer Subjects</h4>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('samacheer_subjects.update', $samacheerSubject->id) }}" method="POST"
                                enctype="multipart/form-data">
                                <input type="hidden" name="status" value="pending">
                                @csrf
                                @method('PUT')
                                <div class="mb-3">
                                    <label for="name" class="col-form-label">Class Name<span
                                            class="text-danger">*</span></label>
                                    <select class="form-select @error('class_name') is-invalid @enderror" name="class_name">
                                        <option value="">Select Class Name</option>
                                        @foreach ($classNames as $class_name)
                                             <option value="{{ $class_name }}"
                                                {{ old('class_name', $samacheerSubject->class_name ?? '') == $class_name ? 'selected' : '' }}>
                                                {{ $class_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('class_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="subject_name" class="col-form-label">Subject Name<span
                                            class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control @if ($errors->has('subject_name')) {{ 'is-invalid' }} @endif"
                                        name="subject_name" value="{{ old('subject_name',$samacheerSubject->subject_name) }}">
                                    @error('subject_name')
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
                                     <img class="img-fluid w-28" width="50px" height="50px" src="{{ asset($samacheerSubject->thumb_image) }}" alt="Thumb Image">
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
@endsection
