@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Events</h4>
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
                    <a href="{{ route('events.index') }}">View Events</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="">Edit Event</a>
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
                                    <h4 class="card-title">Edit Event</h4>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('events.update', $event->id) }}" method="POST"
                                enctype="multipart/form-data">
                                <input type="hidden" name="status" value="pending">
                                @csrf
                                @method('PUT')

                                <div class="mb-3">
                                    <label class="col-form-label">Event Date<span class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control  @if ($errors->has('date')) {{ 'is-invalid' }} @endif"
                                        name="date" id="datepicker" placeholder="Pick a date"
                                        value="{{ old('date', \Carbon\Carbon::parse($event->date)->format('d-m-Y')) }}">
                                    @error('date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                 <div class="mb-3">
                                    <label for="start_time" class="form-label">Pick Time<span class="text-danger">*</span></label>
                                    <div class="input-group date" id="datetimepicker2">
                                        <input type="text"
                                            class="form-control col-md-7 col-xs-12 @if ($errors->has('time')) {{ 'is-invalid' }} @endif"
                                            placeholder="HH:MM AM/PM" name="time" id="start_time"
                                            value="{{ old('time', $event->time) }}">
                                        @error('time')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="col-form-label">Place<span class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control @if ($errors->has('place')) {{ 'is-invalid' }} @endif"
                                        name="place" value="{{ old('place', $event->place) }}">
                                    @error('place')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="col-form-label">Event Heading<span class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control @if ($errors->has('heading')) {{ 'is-invalid' }} @endif"
                                        name="heading" value="{{ old('heading', $event->heading) }}">
                                    @error('heading')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="col-form-label">Event Description<span class="text-danger">*</span></label>
                                    <textarea class="form-control @if ($errors->has('description')) {{ 'is-invalid' }} @endif" rows="3"
                                        name="description">{{ old('description', $event->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="col-form-label">Participants<span class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control @if ($errors->has('participants')) {{ 'is-invalid' }} @endif"
                                        name="participants" value="{{ old('participants', $event->participants) }}">
                                    @error('participants')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Cover Image<span class="text-danger">*</span></label>
                                    <input type="file"
                                        class="form-control @if ($errors->has('image')) {{ 'is-invalid' }} @endif"
                                        name="image">
                                    @error('image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted d-block mt-1">
                                        <strong>Note:</strong> Upload an image of exactly <span class="text-primary">400x300
                                            pixels</span>.
                                    </small>
                                    <img class="img-fluid w-28" src="{{ asset($event->image) }}" alt="Image"  height="50px" width="50px">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Photo1<span class="text-danger">*</span></label>
                                    <input type="file"
                                        class="form-control @if ($errors->has('photo1')) {{ 'is-invalid' }} @endif"
                                        name="photo1">
                                    @error('photo1')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted d-block mt-1">
                                        <strong>Note:</strong> Upload an image of exactly <span class="text-primary">400x300
                                            pixels</span>.
                                    </small>
                                    <img class="img-fluid w-28" src="{{ asset($event->photo1) }}" alt="Image"  height="50px" width="50px">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Photo2<span class="text-danger">*</span></label>
                                    <input type="file"
                                        class="form-control @if ($errors->has('photo2')) {{ 'is-invalid' }} @endif"
                                        name="photo2">
                                    @error('photo2')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted d-block mt-1">
                                        <strong>Note:</strong> Upload an image of exactly <span
                                            class="text-primary">400x300
                                            pixels</span>.
                                    </small>
                                    <img class="img-fluid w-28" src="{{ asset($event->photo2) }}" alt="Image"  height="50px" width="50px">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Photo3<span class="text-danger">*</span></label>
                                    <input type="file"
                                        class="form-control @if ($errors->has('photo3')) {{ 'is-invalid' }} @endif"
                                        name="photo3">
                                    @error('photo3')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted d-block mt-1">
                                        <strong>Note:</strong> Upload an image of exactly <span
                                            class="text-primary">400x300
                                            pixels</span>.
                                    </small>
                                    <img class="img-fluid w-28" src="{{ asset($event->photo3) }}" alt="Image" height="50px" width="50px">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Photo4<span class="text-danger">*</span></label>
                                    <input type="file"
                                        class="form-control @if ($errors->has('photo4')) {{ 'is-invalid' }} @endif"
                                        name="photo4">
                                    @error('photo4')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted d-block mt-1">
                                        <strong>Note:</strong> Upload an image of exactly <span
                                            class="text-primary">400x300
                                            pixels</span>.
                                    </small>
                                    <img class="img-fluid w-28" src="{{ asset($event->photo4) }}" alt="Image" height="50px" width="50px">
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
        $(document).ready(function() {
            flatpickr("#datepicker", {
                dateFormat: "d-m-Y",
                allowInput: true,
            });
            $('#start_time').flatpickr({
                enableTime: true,
                noCalendar: true,
                dateFormat: "h:i K",
            });
        });
    </script>
@endsection
