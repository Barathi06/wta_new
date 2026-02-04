@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Send Fee Mails</h4>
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
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="{{ route('update-fees-mail.index') }}">View Send Fee Mails</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a>Send Fee Mail</a>
                </li>
            </ul>
        </div>


        <div class="page-category">
            <div class="container">
                <div class="row">

                    @if ($message = Session::get('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fas fa-check-circle fa-lg pe-3 text-success"></i> {{ $message }}
                            <button type="button" class="btn btn-sm btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @elseif ($message = Session::get('Error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="fas fa-times-circle fa-lg pe-3 text-danger"></i> {{ $message }}
                            <button type="button" class="btn btn-sm btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-6">
                                    <h4 class="card-title">Send Fee Mail</h4>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">

                            <form action="{{ route('update-fees-mail.send', $fee->id) }}" method="POST"
                                class="text-center">
                                @csrf
                                <div class="mb-3">
                                    @if ($fee->update_fee_mail == 'Y')
                                        <div class="alert alert-info">
                                            <i class="glyphicon glyphicon-envelope"></i> Email sent.
                                            <button type="submit" class="btn btn-warning btn-sm pull-right">Resend
                                                Mail</button>
                                        </div>
                                    @else
                                        <button type="submit" class="btn btn-success">Send Mail</button>
                                    @endif
                                    <a href="{{ route('update-fees-mail.index') }}" class="btn btn-secondary">Back to
                                        List</a>
                                </div>
                            </form>

                            <div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">
                                <div class="card p-4 mb-4"
                                    style="width: 100%; max-width: 1500px; max-height: 70vh; overflow-y: auto;">
                                        @include('layouts.partials.update-fee-mail-content')
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
