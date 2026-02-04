@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Banners</h4>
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
                    <a href="{{ route('banners.index') }}">View Banners</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="{{ route('banners.create') }}">Add Banner</a>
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
                                    <h4 class="card-title">Add Banner</h4>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('banners.store') }}" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="status" value="pending">
                                <input type="hidden" name="type" value="home">
                                @csrf
                                <div class="mb-3">
                                    <label class="col-form-label">Banner Image<span class="text-danger">*</span></label>
                                    <input type="file"
                                        class="form-control @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror"
                                        name="images[]" multiple>

                                    @error('images')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    @error('images.*')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    <small class="form-text text-muted d-block mt-1">
                                        <strong>Note:</strong> Upload an image of exactly <span
                                            class="text-primary">1400x320 pixels</span>.
                                    </small>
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
