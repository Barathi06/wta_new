@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Users</h4>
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
                    <a href="{{ route('users.index') }}">View Users</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="{{ route('users.create') }}">Add User</a>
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
                                    <h4 class="card-title">Add User</h4>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="status" value="inactive">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="col-form-label">Staff Name<span class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('name')) is-invalid @endif"
                                            name="name" value="{{ old('name') }}">
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="col-form-label">DOB<span class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('dob')) is-invalid @endif"
                                            name="dob" id="datepicker" placeholder="Pick a dob"
                                            value="{{ old('dob') }}">
                                        @error('dob')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="gender" class="col-form-label">Gender <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select @error('gender') is-invalid @enderror" name="gender">
                                            <option value="">Select Gender</option>
                                            <option value="male"
                                                {{ old('gender', session('user_gender')) == 'male' ? 'selected' : '' }}>
                                                Male</option>
                                            <option value="female"
                                                {{ old('gender', session('user_gender')) == 'female' ? 'selected' : '' }}>
                                                Female</option>
                                        </select>
                                        @error('gender')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="col-form-label">Email ID<span class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('email')) {{ 'is-invalid' }} @endif"
                                            name="email" value="{{ old('email') }}">
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="col-form-label">Address<span class="text-danger">*</span></label>
                                    <textarea class="form-control @if ($errors->has('address')) {{ 'is-invalid' }} @endif" rows="3"
                                        name="address">{{ old('address') }}</textarea>
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="col-form-label">Education<span class="text-danger">*</span></label>
                                    <textarea class="form-control @if ($errors->has('education')) {{ 'is-invalid' }} @endif" rows="3"
                                        name="education">{{ old('education') }}</textarea>
                                    @error('education')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="col-form-label">Degree<span class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('degree')) {{ 'is-invalid' }} @endif"
                                            name="degree" value="{{ old('degree') }}">
                                        @error('degree')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="role" class="col-form-label">Role <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select @error('role') is-invalid @enderror" name="role">
                                            <option value="">Select Role</option>
                                            <option value="curriculum_admin"
                                                {{ old('role', session('user_role')) == 'curriculum_admin' ? 'selected' : '' }}>
                                                Curriculum Admin</option>
                                            <option value="site_admin"
                                                {{ old('role', session('user_role')) == 'site_admin' ? 'selected' : '' }}>
                                                Site Admin</option>
                                            <option value="principal"
                                                {{ old('role', session('user_role')) == 'principal' ? 'selected' : '' }}>
                                                Principal</option>
                                            <option value="hod"
                                                {{ old('role', session('user_role')) == 'hod' ? 'selected' : '' }}>HOD
                                            </option>
                                            <option value="teacher"
                                                {{ old('role', session('user_role')) == 'teacher' ? 'selected' : '' }}>
                                                Teacher</option>
                                        </select>
                                        @error('role')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="col-form-label">Phone Number<span
                                                class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('phone_no')) {{ 'is-invalid' }} @endif"
                                            name="phone_no" value="{{ old('phone_no') }}">
                                        @error('phone_no')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="col-form-label">Teams ID<span
                                                class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('teams_id')) {{ 'is-invalid' }} @endif"
                                            name="teams_id" value="{{ old('teams_id') }}">
                                        @error('teams_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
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
                                        <strong>Note:</strong> Upload an image of exactly <span
                                            class="text-primary">110x110
                                            pixels</span>.
                                    </small>
                                </div>
                                <div class="mb-3">
                                    <label class="col-form-label">About<span class="text-danger">*</span></label>
                                    <textarea class="form-control @if ($errors->has('about')) {{ 'is-invalid' }} @endif" rows="3"
                                        name="about">{{ old('about') }}</textarea>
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

    <script>
        $(document).ready(function() {
            flatpickr("#datepicker", {
                dateFormat: "d-m-Y",
                allowInput: true,
            });
        });
    </script>
@endsection
