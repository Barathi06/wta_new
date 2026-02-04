@extends('layouts.admin')

@section('content')
    <style>
        .profile-header-banner {
            background: rgb(42, 47, 91);
            height: 180px;
            border-radius: 0 0 20px 20px;
        }

        .profile-card-pull-up {
            margin-top: -100px;
        }

        .avatar-upload-container {
            position: relative;
            width: 150px;
            height: 150px;
            margin: 0 auto;
        }

        .avatar-image {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border: 5px solid #fff;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        .avatar-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: opacity 0.3s ease;
            cursor: pointer;
            border: 5px solid transparent; 
        }

        .avatar-upload-container:hover .avatar-overlay {
            opacity: 1;
        }

        .info-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6c757d;
            font-weight: 600;
        }

        .info-value {
            font-size: 0.95rem;
            font-weight: 500;
            color: #212529;
        }

        .card-icon-bg {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background-color: #f8f9fa;
            color: #4e73df;
        }
    </style>

    <div class="profile-header-banner"></div>

    <div class="container mx-3 pb-5">
        
        <div class="row profile-card-pull-up">
            <div class="col-lg-4 mb-4">
                <div class="card border-0 shadow-lg rounded-4 text-center h-100">
                    <div class="card-body p-4">
                        <form action="{{ route('admin.update-image', $user->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="avatar-upload-container mb-3" onclick="document.getElementById('fileInput').click()">
                                <img src="{{ asset($user->profile) }}" alt="Profile"
                                    class="rounded-circle avatar-image bg-white">
                                <div class="avatar-overlay rounded-circle">
                                    <i class="fas fa-camera text-white fs-3"></i>
                                </div>
                            </div>
                            <input type="file" name="profile" id="fileInput" class="d-none" accept="image/*"
                                onchange="this.form.submit()">
                        </form>

                        <h3 class="fw-bold text-dark mb-1">{{ $user->name }}</h3>
                        <div class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill mb-3">
                            {{ $user->role }}
                        </div>

                        <div class="d-grid gap-2 mb-4">
                            <button class="btn btn-outline-primary rounded-pill fw-semibold" data-bs-toggle="modal"
                                data-bs-target="#changePasswordModal">
                                <i class="fas fa-key me-2"></i> Change Password
                            </button>
                        </div>

                        <hr class="my-4 text-muted opacity-25">

                        <div class="text-start px-2">
                            <div class="d-flex align-items-center mb-3">
                                <div class="me-3 text-secondary"><i class="fas fa-envelope fa-fw"></i></div>
                                <div class="text-truncate" style="max-width: 200px;">
                                    <small class="d-block text-muted">Email</small>
                                    <span class="fw-medium text-dark">{{ $user->email }}</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center">
                                <div class="me-3 text-secondary"><i class="fas fa-phone fa-fw"></i></div>
                                <div>
                                    <small class="d-block text-muted">Phone</small>
                                    <span class="fw-medium text-dark">{{ $user->phone_no }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card border-0 shadow-lg rounded-4" style="margin-right: 2rem; !important">
                    <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                        <h5 class="fw-bold text-dark mb-0"><i class="fas fa-user-circle me-2 text-primary"></i>About & Information</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-5">
                            <label class="info-label mb-2">Biography</label>
                            <div class="p-3 bg-light rounded-3 border-start border-4 border-primary">
                                <p class="text-muted mb-0 small" style="line-height: 1.7;">
                                    {{ $user->about ?? 'No biography information available.' }}
                                </p>
                            </div>
                        </div>

                        <div class="row g-4">
                            <div class="col-12">
                                <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">Personal Details</h6>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="d-flex">
                                    <div class="card-icon-bg me-3"><i class="fas fa-birthday-cake"></i></div>
                                    <div>
                                        <div class="info-label">Date of Birth</div>
                                        <div class="info-value">{{ $user->dob }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="d-flex">
                                    <div class="card-icon-bg me-3"><i class="fas fa-venus-mars"></i></div>
                                    <div>
                                        <div class="info-label">Gender</div>
                                        <div class="info-value">{{ $user->gender }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="d-flex">
                                    <div class="card-icon-bg me-3"><i class="fas fa-map-marker-alt"></i></div>
                                    <div>
                                        <div class="info-label">Address</div>
                                        <div class="info-value">{{ $user->address }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="d-flex">
                                    <div class="card-icon-bg me-3"><i class="fas fa-id-card"></i></div>
                                    <div>
                                        <div class="info-label">Personal ID</div>
                                        <div class="info-value">{{ $user->personal_id }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 mt-4">
                                <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">Professional & Academic</h6>
                            </div>

                            <div class="col-md-6">
                                <div class="d-flex">
                                    <div class="card-icon-bg me-3"><i class="fas fa-university"></i></div>
                                    <div>
                                        <div class="info-label">University / School</div>
                                        <div class="info-value">{{ $user->education }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="d-flex">
                                    <div class="card-icon-bg me-3"><i class="fas fa-graduation-cap"></i></div>
                                    <div>
                                        <div class="info-label">Degree</div>
                                        <div class="info-value">{{ $user->degree }}</div>
                                    </div>
                                </div>
                            </div>
                            
                             <div class="col-md-6">
                                <div class="d-flex">
                                    <div class="card-icon-bg me-3"><i class="fas fa-briefcase"></i></div>
                                    <div>
                                        <div class="info-label">Current Role</div>
                                        <div class="info-value">{{ $user->role }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="changePasswordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header bg-light border-0 rounded-top-4">
                    <h5 class="modal-title fw-bold"><i class="fas fa-lock me-2 text-primary"></i>Change Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.update-password', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label small text-muted fw-bold">Current Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="fas fa-key text-muted"></i></span>
                                <input name="current_password" type="password"
                                    class="form-control border-start-0 ps-0 @error('current_password') is-invalid @enderror"
                                    placeholder="Enter current password">
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted fw-bold">New Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="fas fa-lock text-muted"></i></span>
                                <input name="new_password" type="password"
                                    class="form-control border-start-0 ps-0 @error('new_password') is-invalid @enderror"
                                    placeholder="Enter new password">
                                @error('new_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-1">
                            <label class="form-label small text-muted fw-bold">Confirm New Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="fas fa-check-circle text-muted"></i></span>
                                <input name="new_password_confirmation" type="password"
                                    class="form-control border-start-0 ps-0 @error('new_password_confirmation') is-invalid @enderror"
                                    placeholder="Retype new password">
                                @error('new_password_confirmation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0 p-4">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Update Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @include('layouts.partials.toast-container')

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
        
        <script>
            document.getElementById("fileInput").addEventListener("change", function() {
                if (this.files.length > 0) {
                   
                }
            });
        </script>
        
        @include('layouts.partials.toast-script')
    @endpush
@endsection