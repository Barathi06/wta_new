@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Sobl Syllabuses</h4>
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
                    <a href="{{ route('sobl_syllabuses.index') }}">View Sobl Syllabuses</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="">Edit Sobl Syllabus</a>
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
                                    <h4 class="card-title">Edit Sobl Syllabus</h4>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('sobl_syllabuses.update', $soblSyllabus->id) }}" method="POST"
                                enctype="multipart/form-data">
                                <input type="hidden" name="status" value="pending">
                                @csrf
                                @method('PUT')
                                <div class="mb-3">
                                    <label for="name" class="col-form-label">Stage Name<span
                                            class="text-danger">*</span></label>
                                    <select class="form-select @error('stage_name') is-invalid @enderror" name="stage_name">
                                        <option value="">Select Stage Name</option>
                                        @foreach ($stageNames as $stage_name)
                                             <option value="{{ $stage_name }}"
                                                {{ old('stage_name', $soblSyllabus->stage_name ?? '') == $stage_name ? 'selected' : '' }}>
                                                {{ $stage_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('stage_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="syllabus_name" class="col-form-label">Syllabus Name<span
                                            class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control @if ($errors->has('syllabus_name')) {{ 'is-invalid' }} @endif"
                                        name="syllabus_name" value="{{ old('syllabus_name',$soblSyllabus->syllabus_name) }}">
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
                                     <img class="img-fluid w-28" width="50px" height="50px" src="{{ asset($soblSyllabus->thumb_image) }}" alt="Thumb Image">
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
