@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Sobl Stages</h4>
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
                    <a href="{{ route('sobl_stages.index') }}">View Sobl Stages</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="">Edit Sobl Stage</a>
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
                                    <h4 class="card-title">Edit Sobl Stage</h4>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('sobl_stages.update', $soblStage->id) }}" method="POST"
                                enctype="multipart/form-data">
                                <input type="hidden" name="status" value="pending">
                                @csrf
                                @method('PUT')
                                <div class="mb-3">
                                    <label for="stage_name" class="col-form-label">Stage Name<span
                                            class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control @if ($errors->has('stage_name')) {{ 'is-invalid' }} @endif"
                                        name="stage_name" value="{{ old('stage_name',$soblStage->stage_name) }}">
                                    @error('stage_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="col-form-label">Thumb Image<span class="text-danger">*</span></label>
                                    <input type="file"
                                        class="form-control @if ($errors->has('thumb_image')) is-invalid @endif"
                                        name="thumb_image">
                                    @error('thumb_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    <small class="form-text text-muted d-block mt-1">
                                        <strong>Note:</strong> Upload an image of exactly <span class="text-primary">120x120
                                            pixels</span>.
                                    </small>
                                     <img class="img-fluid w-28" width="50px" height="50px" src="{{ asset($soblStage->thumb_image) }}" alt="Thumb Image">
                                </div>

                                <div class="mb-3">
                                    <label class="col-form-label">Description<span class="text-danger">*</span></label>
                                    <textarea class="form-control @if ($errors->has('description')) {{ 'is-invalid' }} @endif" rows="3"
                                        name="description">{{ old('description',$soblStage->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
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
