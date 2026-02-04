@extends('layouts.admin')

@section('content')
<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">Fee Mail Actions</h4>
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
                <a href="{{ route('fees-mail.options') }}">Fee Mail Actions</a>
            </li>
        </ul>
    </div>

    <div class="page-category">
        <div class="container">
            <div class="row">

                {{-- Flash Messages --}}
                @if ($message = Session::get('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle fa-lg pe-2 text-success"></i> {{ $message }}
                        <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @elseif ($message = Session::get('Error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-times-circle fa-lg pe-2 text-danger"></i> {{ $message }}
                        <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="col-md-8 offset-md-2">
                    <div class="card border-0 shadow rounded-4 bg-light">
                        <div class="card-header bg-gradient-primary text-secondary text-center rounded-top-4">
                            <h4 class="mb-0"><i class="fas fa-paper-plane me-2"></i>Fee Mail Actions</h4>
                        </div>

                        <div class="card-body p-5">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <a href="{{ route('fees-mail.index') }}" class="btn btn-outline-primary btn-lg w-100">
                                        <i class="fas fa-plus-circle me-2"></i> Add Fee Mail
                                    </a>
                                </div>
                                <div class="col-md-6">
                                    <a href="{{ route('update-fees-mail.index') }}" class="btn btn-outline-success btn-lg w-100">
                                        <i class="fas fa-edit me-2"></i> Update Fee Mail
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer text-muted text-center">
                            <small>Choose the appropriate action to manage fee reminder mails.</small>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
