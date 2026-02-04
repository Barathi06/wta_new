@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Procedure Contents</h4>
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
                    <a href="{{ route('procedureContents.index') }}">View Procedure Contents</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="">Edit Procedure Content</a>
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
                                    <h4 class="card-title">Edit Procedure Content</h4>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('procedureContents.update', $procedureContent->id) }}" method="POST"
                                enctype="multipart/form-data">
                                <input type="hidden" name="status" value="pending">
                                @csrf
                                @method('PUT')
                                <div class="mb-3">
                                    <label for="procedure_for" class="col-form-label">Procedure For <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select @error('procedure_for') is-invalid @enderror"
                                        name="procedure_for">
                                        <option value="">Select Procedure For</option>
                                        <option value="Teachers"
                                            {{ old('procedure_for', $procedureContent->procedure_for) == 'Teachers' ? 'selected' : '' }}>
                                            Teachers
                                        </option>
                                        <option value="Students"
                                            {{ old('procedure_for', $procedureContent->procedure_for) == 'Students' ? 'selected' : '' }}>
                                            Students
                                        </option>
                                        <option value="Parents"
                                            {{ old('procedure_for', $procedureContent->procedure_for) == 'Parents' ? 'selected' : '' }}>
                                            Parents
                                        </option>
                                    </select>

                                    @error('procedure_for')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="col-form-label">Image<span class="text-danger">*</span></label>
                                    <input type="file"
                                        class="form-control @if ($errors->has('image')) is-invalid @endif"
                                        name="image">
                                    @error('image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    <small class="form-text text-muted d-block mt-1">
                                        <strong>Note:</strong> Upload an image of exactly <span class="text-primary">660x575
                                            pixels</span>.
                                    </small>
                                    <img class="img-fluid w-28" width="100px" height="100px"
                                        src="{{ asset($procedureContent->image) }}" alt="Image">
                                </div>
                                <div class="mb-3">
                                    <label class="col-form-label">Content<span class="text-danger">*</span></label>
                                    <textarea name="contents" id="editor">{{ old('contents', $procedureContent->contents) }}</textarea>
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

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            if (typeof tex !== "undefined" && tex.init) {
                tex.init({
                    element: document.getElementById("editor"),
                    buttons: ['fontSize', 'bold', 'italic', 'underline', 'strikethrough', 'heading1',
                        'heading2',
                        'paragraph', 'removeFormat', 'quote', 'olist', 'ulist', 'code', 'line', 'link',
                        'image', 'html',
                        'textColor', 'textBackColor', 'indent', 'outdent', 'undo', 'redo',
                        'justifyCenter',
                        'justifyFull', 'justifyLeft', 'justifyRight'
                    ],
                    onChange: (contents) => {
                        console.log("Editor Content:", contents);
                    }
                });
            } else {
                console.error("Tex Editor is not loaded.");
            }
        });
    </script>
@endsection
