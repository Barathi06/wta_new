@extends('layouts.admin')

@section('content')
    <div class="container my-5">

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif



        <!-- Profile Card -->
        <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
            <div class="row g-0">
                <!-- Left Column -->
                <div
                    class="col-md-4 bg-secondary text-white text-center p-4 d-flex flex-column align-items-center justify-content-center">
                    <form action="{{ route('admin.update-image', $user->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="position-relative mb-3">
                            <img src="{{ asset($user->profile) }}"
                                alt="Profile" class="rounded-circle border border-white shadow"
                                style="width: 140px; height: 140px; object-fit: cover;" id="profileImage">

                            <input type="file" name="profile" id="fileInput" class="d-none" accept="image/*"
                                onchange="this.form.submit()">

                            <button type="button" id="changeImageBtn"
                                class="btn btn-light btn-sm position-absolute bottom-0 end-0 rounded-circle shadow">
                                <i class="fas fa-upload text-secondary"></i>
                            </button>
                        </div>
                    </form>

                    <h4 class="fw-bold">{{ $user->name }}</h4>
                    <p class="small">{{ $user->role }}</p>
                    <button class="btn btn-outline-light btn-sm rounded-pill px-3" data-bs-toggle="modal"
                        data-bs-target="#changePasswordModal">
                        Change Password
                    </button>
                </div>

                <!-- Right Column -->
                <div class="col-md-8 p-4">
                    <h5 class="fw-semibold text-secondary mb-3">Profile Information</h5>
                    <div class="row g-3 small text-muted">
                        <div class="col-sm-6"><span class="fw-bold text-secondary">User Name:</span> {{ $user->name }}
                        </div>
                        <div class="col-sm-6"><span class="fw-bold text-secondary">Date of Birth:</span> {{ $user->dob }}
                        </div>
                        <div class="col-sm-6"><span class="fw-bold text-secondary">Gender:</span> {{ $user->gender }}</div>
                        <div class="col-sm-6"><span class="fw-bold text-secondary">Email:</span> {{ $user->email }}</div>
                        <div class="col-sm-6"><span class="fw-bold text-secondary">Address:</span> {{ $user->address }}
                        </div>
                        <div class="col-sm-6"><span class="fw-bold text-secondary">Education:</span> {{ $user->education }}
                        </div>
                        <div class="col-sm-6"><span class="fw-bold text-secondary">Degree:</span> {{ $user->degree }}</div>
                        <div class="col-sm-6"><span class="fw-bold text-secondary">Role:</span> {{ $user->role }}</div>
                        <div class="col-sm-6"><span class="fw-bold text-secondary">Phone:</span> {{ $user->phone_no }}
                        </div>
                        <div class="col-sm-6"><span class="fw-bold text-secondary">Personal ID:</span>
                            {{ $user->personal_id }}</div>
                        <div class="col-12"><span class="fw-bold text-secondary">About:</span> {{ $user->about }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Password Modal -->
    <div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 shadow">
                <form action="{{ route('admin.update-password', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="modal-header">
                        <h5 class="modal-title" id="changePasswordModalLabel">Change Password</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Current Password</label>
                            <input name="current_password" type="password"
                                class="form-control rounded-pill shadow-sm @if ($errors->has('current_password')) {{ 'is-invalid' }} @endif"
                                value="{{ old('current_password') }}">
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input name="new_password" type="password"
                                class="form-control rounded-pill shadow-sm @if ($errors->has('new_password')) {{ 'is-invalid' }} @endif"
                                value="{{ old('new_password') }}">
                            @error('new_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <input name="new_password_confirmation" type="password"
                                class="form-control rounded-pill shadow-sm @if ($errors->has('new_password_confirmation')) {{ 'is-invalid' }} @endif"
                                value="{{ old('new_password_confirmation') }}">
                            @error('new_password_confirmation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-secondary w-100 rounded-pill shadow-sm">Update
                            Password</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
    @push('scripts')
        @if (session('show_password_modal') ||
                $errors->has('current_password') ||
                $errors->has('new_password') ||
                $errors->has('new_password_confirmation'))
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    var changePasswordModal = new bootstrap.Modal(document.getElementById('changePasswordModal'));
                    changePasswordModal.show();
                });
            </script>
        @endif
    @endpush



    <script>
        document.getElementById("changeImageBtn").addEventListener("click", function() {
            document.getElementById("fileInput").click();
        });

        document.getElementById("fileInput").addEventListener("change", function() {
            if (this.files.length > 0) {
                alert("File selected: " + this.files[0].name);
            }
        });
    </script>
@endsection
