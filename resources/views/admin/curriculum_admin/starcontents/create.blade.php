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
              <a href="{{ route('starcontents.create') }}">Add Star Content</a>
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
                      <h4 class="card-title">Add Star Content</h4>
                  </div>
                </div>
              </div>
                
                <div class="card-body">
                    <form action="{{ route('starcontents.store') }}"  method="POST">
                      <input type="hidden" name="status" value="pending">
                        @csrf   
                          <div class="mb-3">
                          <label for="name" class="col-form-label">Name<span class="text-danger">*</span></label>
                              <input type="text" class="form-control @if($errors->has('name')){{'is-invalid'}} @endif"  name="name" value="{{old('name')}}">
                              @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                          </div>
                          <div class="mb-3">
                            <label for="youtube_link" class="col-form-label">Youtube Link<span class="text-danger">*</span></label>
                            <input type="text" class="form-control @if($errors->has('youtube_link')){{'is-invalid'}} @endif" name="youtube_link" value="{{old('youtube_link')}}">
                            @error('youtube_link')
                              <div class="invalid-feedback">{{ $message }}</div>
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