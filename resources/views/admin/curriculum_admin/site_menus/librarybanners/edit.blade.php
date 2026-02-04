@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Library Banners</h4>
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
                    <a href="{{ route('librarybanners.index') }}">View Library Banners</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="">Edit Library Banner</a>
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
                                    <h4 class="card-title">Edit Library Banner</h4>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('librarybanners.update', $librarybanner->id) }}" method="POST"
                                enctype="multipart/form-data">
                                <input type="hidden" name="status" value="pending">
                                <input type="hidden" name="type" value="library">
                                @csrf
                                @method('PUT')
                                
                                <div class="mb-3">
                                    <label class="col-form-label">Banner Image<span class="text-danger">*</span></label>
                                    <input type="file"
                                        class="form-control @if ($errors->has('image')) {{ 'is-invalid' }} @endif"
                                        name="image">
                                    @error('image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="pixel-size text-info">Upload an image of exactly 840x140 pixels.</small>

                                    <img class="img-fluid w-28 p-2" width="200px" height="200px" src="{{ asset($librarybanner->image) }}" alt="Image">
                                </div>
                                <div class="mb-3">
                                    <label for="position" class="col-form-label">Position<span class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control @if ($errors->has('position')) {{ 'is-invalid' }} @endif"
                                        name="position" placeholder="Enter position"
                                        value={{ old('position', $librarybanner->position) }}>
                                    @if ($errors->has('position'))
                                        <div class="invalid-feedback">{{ $errors->first('position') }}</div>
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
