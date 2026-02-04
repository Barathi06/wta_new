@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Star Contents</h4>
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
                    <a href="{{ route('starcontents.index') }}">View Star Contents</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="">Edit Star Content</a>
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
                                    <h4 class="card-title">Edit Star Content</h4>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('starcontents.update', $starcontent->id) }}" method="POST">
                                <input type="hidden" name="status" value="pending">
                                @csrf
                                @method('PUT')
                                <div class="mb-3">
                                    <label for="name" class="col-form-label">Name<span
                                            class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control @if ($errors->has('name')) {{ 'is-invalid' }} @endif"
                                        name="name" placeholder="Enter Name"
                                        value="{{ old('name', $starcontent->name) }}">
                                    @if ($errors->has('name'))
                                        <div class="invalid-feedback">{{ $errors->first('name') }}</div>
                                    @endif
                                </div>
                                <div class="mb-3">
                                    <label for="youtube_link" class="col-form-label">Youtube Link<span
                                            class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control @if ($errors->has('youtube_link')) {{ 'is-invalid' }} @endif"
                                        name="youtube_link" placeholder="Enter Youtube Link"
                                        value="{{ old('youtube_link', $starcontent->youtube_link) }}">
                                    @if ($errors->has('youtube_link'))
                                        <div class="invalid-feedback">{{ $errors->first('youtube_link') }}</div>
                                    @endif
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