@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Mainmenu</h4>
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
                    <a href="{{ route('mainmenus.index') }}">View Mainmenus</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="">Edit Mainmenu</a>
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
                                    <h4 class="card-title">Edit Mainmenu</h4>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('mainmenus.update', $mainmenu->id) }}" method="POST"
                                enctype="multipart/form-data">
                                <input type="hidden" name="status" value="pending">
                                @csrf
                                @method('PUT')
                                <div class="mb-3">
                                    <label for="name" class="col-form-label">Mainmenu Name<span class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control @if ($errors->has('name')) {{ 'is-invalid' }} @endif"
                                        name="name" placeholder="Enter Page Name"
                                        value="{{ old('name', $mainmenu->name) }}">
                                    @if ($errors->has('name'))
                                        <div class="invalid-feedback">{{ $errors->first('name') }}</div>
                                    @endif
                                </div>
                                <div class="mb-3">
                                    <label class="col-form-label">Mainmenu Image<span class="text-danger">*</span></label>
                                    <input type="file"
                                        class="form-control @if ($errors->has('image')) {{ 'is-invalid' }} @endif"
                                        name="image">
                                    @error('image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="pixel-size text-info">Upload an image of exactly 50x50 pixels.</small>

                                    <img class="img-fluid w-28" src="{{ asset($mainmenu->image) }}" alt="Menu Image">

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
