@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">School Details</h4>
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
                    <a href="{{ route('schools.index') }}">View School Details</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="">Edit School Detail</a>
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
                                    <h4 class="card-title">Edit School Detail</h4>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('schools.update', $school->id) }}" method="POST"
                                enctype="multipart/form-data">
                                <input type="hidden" name="status" value="inactive">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="col-form-label">Short Name<span class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('short_name')) is-invalid @endif"
                                            name="short_name" value="{{ old('short_name', $school->short_name) }}">
                                        @error('short_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="col-form-label">School Name<span class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('school_name')) is-invalid @endif"
                                            name="school_name" value="{{ old('school_name', $school->school_name) }}">
                                        @error('school_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="col-form-label">Address<span class="text-danger">*</span></label>
                                        <textarea class="form-control @if ($errors->has('address')) {{ 'is-invalid' }} @endif" rows="3"
                                            name="address">{{ old('address', $school->address) }}</textarea>
                                        @error('address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="col-form-label">Phone Number<span class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('phone_no')) {{ 'is-invalid' }} @endif"
                                            name="phone_no" value="{{ old('phone_no', $school->phone_no) }}">
                                        @error('phone_no')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="col-form-label">Email ID<span class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('email')) {{ 'is-invalid' }} @endif"
                                            name="email" value="{{ old('email', $school->email) }}">
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="col-form-label">Alter Email ID<span
                                                class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('alter_email')) {{ 'is-invalid' }} @endif"
                                            name="alter_email" value="{{ old('alter_email', $school->alter_email) }}">
                                        @error('alter_email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Logo<span class="text-danger">*</span></label>
                                        <input type="file"
                                            class="form-control @if ($errors->has('logo')) {{ 'is-invalid' }} @endif"
                                            name="logo">
                                        @error('logo')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted d-block mt-1">
                                            <strong>Note:</strong> Upload an image of exactly <span
                                                class="text-primary">100x100
                                                pixels</span>.
                                        </small>
                                        <img class="img-fluid w-28" src="{{ asset($school->logo) }}" alt="Image"
                                        height="50px" width="50px">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="col-form-label">About<span class="text-danger">*</span></label>
                                    <textarea class="form-control @if ($errors->has('about')) {{ 'is-invalid' }} @endif" rows="3"
                                        name="about">{{ old('about', $school->about) }}</textarea>
                                    @error('about')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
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
@endsection
