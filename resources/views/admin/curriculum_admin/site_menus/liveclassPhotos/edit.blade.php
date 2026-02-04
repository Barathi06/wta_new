@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Liveclass Photos</h4>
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
                    <a href="{{ route('liveclassPhotos.index') }}">View Liveclass Photos</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="">Edit Liveclass Photo</a>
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
                                    <h4 class="card-title">Edit Liveclass Photo</h4>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('liveclassPhotos.update', $liveclassPhoto->id) }}" method="POST"
                                enctype="multipart/form-data">
                                <input type="hidden" name="status" value="pending">
                                <input type="hidden" name="type" value="home">
                                @csrf
                                @method('PUT')
                                <div class="mb-3">
                                    <label class="col-form-label">Liveclass Photo<span class="text-danger">*</span></label>
                                    <input type="file"
                                        class="form-control @if ($errors->has('image')) {{ 'is-invalid' }} @endif"
                                        name="image">
                                    @error('image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="pixel-size text-info">Upload an image of exactly 775x270 pixels.</small>

                                    <img class="img-fluid w-28" width="100px" height="100px"
                                        src="{{ asset($liveclassPhoto->image) }}" alt="Image">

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
