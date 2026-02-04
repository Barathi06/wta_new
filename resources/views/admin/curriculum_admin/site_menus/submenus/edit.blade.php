@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Submenu</h4>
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
                    <a href="{{ route('submenus.index') }}">View Submenus</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="">Edit Submenu</a>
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
                                    <h4 class="card-title">Edit Submenu</h4>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('submenus.update', $submenu->id) }}" method="POST"
                                enctype="multipart/form-data">
                                <input type="hidden" name="status" value="pending">
                                @csrf
                                @method('PUT')
                                <div class="mb-3">
                                    <label for="name" class="col-form-label">Mainmenu Name<span
                                            class="text-danger">*</span></label>
                                    <select class="form-select @error('mainmenu_name') is-invalid @enderror"
                                        name="mainmenu_name">
                                        <option value="">Select Mainmenu Name</option>
                                        @foreach ($mainMenuNames as $mainmenu_name)
                                            <option value="{{ $mainmenu_name }}"
                                                {{ old('mainmenu_name', $submenu->mainmenu_name ?? '') == $mainmenu_name ? 'selected' : '' }}>
                                                {{ $mainmenu_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('mainmenu_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>


                                <div class="mb-3">
                                    <label for="name" class="col-form-label">Submenu Name<span
                                            class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control @if ($errors->has('name')) {{ 'is-invalid' }} @endif"
                                        name="name" value="{{ old('name', $submenu->name) }}">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="description" class="col-form-label">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" name="description" rows="4">{{ old('description', $submenu->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="col-form-label">Submenu Image<span class="text-danger">*</span></label>
                                    <input type="file"
                                        class="form-control @if ($errors->has('image')) is-invalid @endif"
                                        name="image">
                                    @error('image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    <small class="form-text text-muted d-block mt-1">
                                        <strong>Note:</strong> Upload an image of exactly <span class="text-primary">120x120
                                            pixels</span>.
                                    </small>

                                    <img class="img-fluid w-28" src="{{ asset($submenu->image) }}" alt="Menu Image">


                                </div>

                                <div class="mb-3">
                                    <label class="col-form-label">Our Stages</label>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="our_stages" name="our_stages"
                                            value="yes"
                                            {{ old('our_stages', $submenu->our_stages) == 'yes' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="our_stages">Yes</label>
                                    </div>
                                    @error('our_stages')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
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
