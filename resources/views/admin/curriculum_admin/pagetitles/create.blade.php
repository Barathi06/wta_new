@extends('layouts.admin')

@section('content')

<div class="page-inner">
    <div class="page-header">
      <h4 class="page-title">Page Title</h4>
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
            <a href="{{ route('pagetitles.index') }}">View Page Titles</a>
        </li>
          <li class="separator">
              <i class="icon-arrow-right"></i>
          </li>
          <li class="nav-item">
              <a href="{{ route('pagetitles.create') }}">Add Page Title</a>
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
                      <h4 class="card-title">Add Page Title</h4>
                  </div>
                </div>
              </div>
                
                <div class="card-body">
                    <form action="{{ route('pagetitles.store') }}"  method="POST">
                      <input type="hidden" name="status" value="pending">
                        @csrf   
                          <div class="mb-3">
                          <label for="name" class="col-form-label">Page Name<span class="text-danger">*</span></label>
                              <input type="text" class="form-control @if($errors->has('name')){{'is-invalid'}} @endif"  name="name" value="{{old('name')}}">
                              @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                          </div>
                          <div class="mb-3">
                            <label for="title" class="col-form-label">Title<span class="text-danger">*</span></label>
                            <textarea class="form-control @if($errors->has('title')){{'is-invalid'}} @endif" rows="3" name="title">{{old('title')}}</textarea>
                            @error('title')
                              <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                          </div>
                          <div class="mb-3">
                            <label for="description" class="col-form-label">Page Description<span class="text-danger">*</span></label>
                            <textarea class="form-control  @if($errors->has('description')){{'is-invalid'}} @endif" rows="3" name="description">{{old('description')}}</textarea>
                            @error('description')
                              <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                          </div>
                          <div class="mb-3">
                            <label for="keywords" class="col-form-label">Keywords<span class="text-danger">*</span></label>
                            <textarea class="form-control  @if($errors->has('keywords')){{'is-invalid'}} @endif" rows="3" name="keywords">{{old('keywords')}}</textarea>
                            @error('keywords')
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