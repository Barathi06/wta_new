@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Add Student Details</h4>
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
                    <a href="{{ route('students.activated') }}">View Activated Students</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="">Add Student Details</a>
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
                                    <h4 class="card-title">Add Student Details</h4>
                                </div>
                            </div>
                        </div>

                        {{-- பிழைச் செய்தியைக் காட்ட புதிய பகுதி (New section for error message) --}}
                        @if ($message = Session::get('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-triangle fa-lg pe-3"></i> {{-- ஐகானை மாற்றியுள்ளோம் --}}
                                <strong>Error!</strong> {{ $message }}
                                <button type="button" class="btn-sm btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <div class="card-body">

                            <div class="modal fade" id="scheduleWarningModal" tabindex="-1"
                                aria-labelledby="scheduleWarningModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content border-0 shadow-lg">
                                        <div class="modal-header bg-primary text-white border-0">
                                            <h5 class="modal-title" id="scheduleWarningModalLabel">
                                                <i class="fas fa-cogs me-2"></i> Important Notice: Auto-Scheduling
                                            </h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <div class="alert alert-light-warning" role="alert">
                                                Please ensure the following fields are correctly filled to manage the
                                                student's class schedule.
                                            </div>

                                            <div class="px-3">
                                                <div class="row row-cols-1 row-cols-md-2 g-3">
                                                    @php
                                                        $fields = [
                                                            [
                                                                'icon' => 'fa-calendar-alt',
                                                                'text' => 'Class Day(s)',
                                                                'color' => 'success',
                                                            ],
                                                            [
                                                                'icon' => 'fa-clock',
                                                                'text' => 'Class Time',
                                                                'color' => 'primary',
                                                            ],
                                                            [
                                                                'icon' => 'fa-hourglass-half',
                                                                'text' => 'Duration',
                                                                'color' => 'danger',
                                                            ],
                                                            
                                                            [
                                                                'icon' => 'fa-globe-asia',
                                                                'text' => 'Time Zone',
                                                                'color' => 'info',
                                                            ],
                                                            [
                                                                'icon' => 'fa-user-tie',
                                                                'text' => 'Preferred Teacher',
                                                                'color' => 'warning',
                                                            ],
                                                        ];
                                                    @endphp

                                                    @foreach ($fields as $field)
                                                        <div class="col">
                                                            <div class="d-flex align-items-center p-3 rounded"
                                                                style="background-color: #f8f9fa;">

                                                                <div class="flex-shrink-0 me-3">
                                                                    <span class="fa-stack fa-2x">
                                                                        <i
                                                                            class="fas fa-circle fa-stack-2x text-{{ $field['color'] }}"></i>
                                                                        <i
                                                                            class="fas {{ $field['icon'] }} fa-stack-1x fa-inverse"></i>
                                                                    </span>
                                                                </div>
                                                                <div class="flex-grow-1">
                                                                    <h6 class="mb-0 fw-normal">{{ $field['text'] }}</h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                    <div class="text-center mb-3">
                                                        <a href="{{ route('students.showAssignTeacher') }}" style="position: relative;top: 50%;"
                                                            class="text-decoration-none">
                                                            <i class="fas fa-plus-circle me-1"></i> Assign or Change Teacher
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>

                                            <hr>

                                            <h6 class="fw-bold text-dark">How Auto-Scheduling Works:</h6>
                                            <ul class="list-unstyled">
                                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>The
                                                    system automatically schedules the next <strong>two upcoming
                                                        classes</strong> when you click "Submit".</li>
                                                <li><i class="fas fa-sync-alt text-info me-2"></i>If you <strong>change any
                                                        of the fields listed above</strong>, previously scheduled classes
                                                    will be replaced with new ones.</li>
                                            </ul>
                                        </div>
                                        <div class="modal-footer border-0">
                                            <button type="button" class="btn btn-primary w-100" data-bs-dismiss="modal">I
                                                Understand</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <form action="{{ route('students.update', $student->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <!-- ====================== Student Information ====================== -->
                                <h4 class="mt-4">Student Information</h4>

                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="col-form-label">Student Id</label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('student_id')) is-invalid @endif"
                                            name="student_id" value="{{ old('student_id', $student->student_id) }}"
                                            readonly>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="col-form-label">Student Name<span class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('student_name')) is-invalid @endif"
                                            name="student_name" value="{{ old('student_name', $student->student_name) }}">
                                        @error('student_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="col-form-label">மாணவர் பெயர்<span class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('tamil_name')) is-invalid @endif"
                                            name="tamil_name" value="{{ old('tamil_name', $student->tamil_name) }}">
                                        @error('tamil_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="col-form-label">Student Age<span
                                                class="text-danger">*</span></label>
                                        <input type="number"
                                            class="form-control @if ($errors->has('student_age')) is-invalid @endif"
                                            name="student_age" value="{{ old('student_age', $student->student_age) }}">
                                        @error('student_age')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="col-form-label">Date of Joining<span
                                                class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control  @if ($errors->has('activated_at')) {{ 'is-invalid' }} @endif"
                                            name="activated_at" id="datepicker" placeholder="Pick a activated_at"
                                            value="{{ old('activated_at', \Carbon\Carbon::parse($student->activated_at)->format('d-m-Y')) }}">
                                        @error('activated_at')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="col-form-label">Gender <span class="text-danger">*</span></label>
                                        <select name="gender" class="form-select @error('gender') is-invalid @enderror">
                                            <option value="">Select Gender</option>
                                            <option value="Male"
                                                {{ old('gender', $student->gender) == 'Male' ? 'selected' : '' }}>
                                                Male</option>
                                            <option value="Female"
                                                {{ old('gender', $student->gender) == 'Female' ? 'selected' : '' }}>
                                                Female</option>
                                        </select>
                                        @error('gender')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- ====================== Parent Information ====================== -->
                                <h4 class="mt-5">Parent Information</h4>
                                <div class="row">

                                    <div class="col-md-4 mb-3">
                                        <label class="col-form-label">Father Name<span
                                                class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('parent_name')) is-invalid @endif"
                                            name="parent_name" value="{{ old('parent_name', $student->parent_name) }}">
                                        @error('parent_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="col-form-label">Mother Name</label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('mother_name')) is-invalid @endif"
                                            name="mother_name" value="{{ old('mother_name', $student->mother_name) }}">
                                        @error('mother_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="col-form-label">Parent Mobile Number<span
                                                class="text-danger">*</span></label>
                                        <input type="number"
                                            class="form-control @if ($errors->has('mobile_number')) is-invalid @endif"
                                            name="mobile_number"
                                            value="{{ old('mobile_number', $student->mobile_number) }}">
                                        @error('mobile_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="col-form-label">Alternate Mobile Number</label>
                                        <input type="number"
                                            class="form-control @if ($errors->has('alter_mobile')) is-invalid @endif"
                                            name="alter_mobile"
                                            value="{{ old('alter_mobile', $student->alter_mobile) }}">
                                        @error('alter_mobile')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="col-form-label">Mail ID<span class="text-danger">*</span></label>
                                        <input type="email"
                                            class="form-control @if ($errors->has('email')) is-invalid @endif"
                                            name="email" value="{{ old('email', $student->email) }}">
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="col-form-label">Alternate Mail ID</label>
                                        <input type="email"
                                            class="form-control @if ($errors->has('alter_email')) is-invalid @endif"
                                            name="alter_email" value="{{ old('alter_email', $student->alter_email) }}">
                                        @error('alter_email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="col-form-label">Paypal (or) Bank Account Name<span
                                                class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('account_name')) is-invalid @endif"
                                            name="account_name"
                                            value="{{ old('account_name', $student->account_name) }}">
                                        @error('account_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>


                                <!-- ====================== Class & Technical Info ====================== -->
                                <h4 class="mt-5">Class Details</h4>

                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="col-form-label">MS Teams ID</label>
                                        <input type="email"
                                            class="form-control @if ($errors->has('ms_teams_email')) is-invalid @endif"
                                            name="ms_teams_email"
                                            value="{{ old('ms_teams_email', $student->ms_teams_email) }}">
                                        @error('ms_teams_email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <label for="classDay" class="col-form-label">Class Day<span
                                                class="text-danger">*</span></label>
                                        <select id="classDay" name="class_day[]"
                                            class="form-select @error('class_day') is-invalid @enderror" multiple>
                                            @foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day)
                                                @php
                                                    $selected_days = old('class_day', $student->class_day ?? []);
                                                @endphp
                                                <option value="{{ $day }}"
                                                    {{ is_array($selected_days) && in_array($day, $selected_days) ? 'selected' : '' }}>
                                                    {{ $day }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error('class_day')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="classTimePicker" class="col-form-label">Class Time<span
                                                class="text-danger">*</span></label>

                                        <input type="text" id="classTimePicker" name="class_time"
                                            class="form-control @error('class_time') is-invalid @enderror"
                                            value="{{ old('class_time', $student->class_time) }}"
                                            placeholder="Select Class Time" readonly>

                                        @error('class_time')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- ====================== Address ====================== -->
                                <h4 class="mt-5">Address</h4>

                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="addr1" class="col-form-label">Address 1</label>
                                        <textarea class="form-control  @if ($errors->has('addr1')) {{ 'is-invalid' }} @endif" rows="3"
                                            name="addr1">{!! old('addr1', $student->addr1) !!}</textarea>
                                        @if ($errors->has('addr1'))
                                            <div class="invalid-feedback">{{ $errors->first('addr1') }}</div>
                                        @endif
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="addr2" class="col-form-label">Address 2</label>
                                        <textarea class="form-control  @if ($errors->has('addr2')) {{ 'is-invalid' }} @endif" rows="3"
                                            name="addr2">{!! old('addr2', $student->addr2) !!}</textarea>
                                        @if ($errors->has('addr2'))
                                            <div class="invalid-feedback">{{ $errors->first('addr2') }}</div>
                                        @endif
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="addr3" class="col-form-label">Address 3</label>
                                        <textarea class="form-control  @if ($errors->has('addr3')) {{ 'is-invalid' }} @endif" rows="3"
                                            name="addr3">{!! old('addr3', $student->addr3) !!}</textarea>
                                        @if ($errors->has('addr3'))
                                            <div class="invalid-feedback">{{ $errors->first('addr3') }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="col-form-label">City</label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('city')) is-invalid @endif"
                                            name="city" value="{{ old('city', $student->city) }}">
                                        @error('city')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="col-form-label">State</label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('state')) is-invalid @endif"
                                            name="state" value="{{ old('state', $student->state) }}">
                                        @error('state')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="col-form-label">Zipcode</label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('zipcode')) is-invalid @endif"
                                            name="zipcode" value="{{ old('zipcode', $student->zipcode) }}">
                                        @error('zipcode')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- ====================== Time Zone Info ====================== -->
                                <h4 class="mt-5">Time Zone Info</h4>

                                <div class="row">
                                    <div class="col-md-4 col-sm-4 mb-3">
                                        <label>Country <span class="text-danger">*</span></label>
                                        @php
                                            $selectedCountry = old('country', $student->country);
                                        @endphp
                                        <select id="countryDropdown"
                                            class="form-select @error('country') is-invalid @enderror" name="country">
                                            <option value="">Select Country</option>
                                            @foreach ($countryWithCode as $country => $callingCode)
                                                @php
                                                    $optionValue = "$country ($callingCode)";
                                                @endphp
                                                <option value="{{ $optionValue }}"
                                                    data-timezones="{{ json_encode($countryTimezones[$country] ?? []) }}"
                                                    {{ $selectedCountry == $optionValue ? 'selected' : '' }}>
                                                    {{ $optionValue }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error('country')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror

                                    </div>

                                    <div class="col-md-4 col-sm-4 mb-3">
                                        <label>Time Zone <span class="text-danger">*</span></label>
                                        @php
                                            $selectedTimezone = old('time_zone', $student->time_zone);
                                        @endphp
                                        <select id="timezoneDropdown" name="time_zone"
                                            class="form-select @error('time_zone') is-invalid @enderror">
                                            <option value="">Select Timezone</option>
                                            {{-- Will be populated via JavaScript --}}
                                        </select>

                                        @error('time_zone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    @php
                                        $tz = new DateTimeZone($student->time_zone);
                                        $dt = new DateTime('now', $tz);
                                        $abbr = $dt->format('T');
                                    @endphp
                                    <div class="col-md-4 col-sm-4 mb-3">
                                        <label>Time Zone Abbreviation</label>
                                        <input type="text" id="timezoneAbbr" class="form-control"
                                            name="timezone_abbr" value="{{ $abbr }}" readonly>

                                    </div>

                                </div>
                                <div class="row">

                                    {{-- <div class="col-md-4 mb-3">
                                        <label class="col-form-label">Daylight Saving <span
                                                class="text-danger">*</span></label>
                                        <select name="daylight"
                                            class="form-select @error('daylight') is-invalid @enderror">
                                            <option value="">Select Daylight Saving</option>
                                            <option value="NO DST"
                                                {{ old('daylight', $student->daylight) == 'NO DST' ? 'selected' : '' }}>
                                                NO DST</option>
                                            <option value="start"
                                                {{ old('daylight', $student->daylight) == 'start' ? 'selected' : '' }}>
                                                Start</option>
                                            <option value="running"
                                                {{ old('daylight', $student->daylight) == 'running' ? 'selected' : '' }}>
                                                Running</option>
                                            <option value="end"
                                                {{ old('daylight', $student->daylight) == 'end' ? 'selected' : '' }}>
                                                End</option>
                                        </select>
                                        @error('daylight')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div> --}}
                                </div>

                                <!-- ====================== Course Preferences ====================== -->
                                <h4 class="mt-5">Course Preferences</h4>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="col-form-label">இருமொழிக் கல்வியில் இணைந்துள்ளாரா? <span
                                                class="text-danger">*</span></label>
                                        <select name="is_sobl"
                                            class="form-select @error('is_sobl') is-invalid @enderror">
                                            <option value="">Select</option>
                                            <option value="yes"
                                                {{ old('is_sobl', $student->is_sobl) == 'yes' ? 'selected' : '' }}>
                                                ஆம்</option>
                                            <option value="no"
                                                {{ old('is_sobl', $student->is_sobl) == 'no' ? 'selected' : '' }}>
                                                இல்லை</option>
                                        </select>
                                        @error('is_sobl')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>


                                    <div class="col-md-4 mb-3">
                                        <label class="col-form-label">Other Tamil Course</label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('other_course')) is-invalid @endif"
                                            name="other_course"
                                            value="{{ old('other_course', $student->other_course) }}">
                                        @error('other_course')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="col-form-label">Special Request</label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('special_request')) is-invalid @endif"
                                            name="special_request"
                                            value="{{ old('special_request', $student->special_request) }}">
                                        @error('special_request')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- ====================== Remarks & Homework ====================== -->
                                <h4 class="mt-5">Remarks & Homework</h4>

                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="col-form-label">Teacher Remark</label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('t_remark')) is-invalid @endif"
                                            name="t_remark" value="{{ old('t_remark', $student->t_remark) }}">
                                        @error('t_remark')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="col-form-label">Parent Remark</label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('p_remark')) is-invalid @endif"
                                            name="p_remark" value="{{ old('p_remark', $student->p_remark) }}">
                                        @error('p_remark')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="col-form-label">Homework Drive Link<span
                                                class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('hw_link')) is-invalid @endif"
                                            name="hw_link" value="{{ old('hw_link', $student->hw_link) }}">
                                        @error('hw_link')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <h4 class="mt-4">Fee Details</h4>
                                <div class="row">
                                    <!-- Class Type Dropdown -->
                                    <div class="mb-3 col-md-4">
                                        <label for="class_type" class="col-form-label">Class Type (வகுப்பு / வாரம்)<span
                                                class="text-danger">*</span></label>
                                        <select class="form-select @error('class_type') is-invalid @enderror"
                                            name="class_type">
                                            <option value="">Select Class Type</option>
                                            <option value="1 வகுப்பு / வாரம்"
                                                {{ old('class_type', $student->class_type ?? '') == '1 வகுப்பு / வாரம்' ? 'selected' : '' }}>
                                                1 வகுப்பு / வாரம்</option>
                                            <option value="2 வகுப்புகள் / வாரம்"
                                                {{ old('class_type', $student->class_type ?? '') == '2 வகுப்புகள் / வாரம்' ? 'selected' : '' }}>
                                                2 வகுப்புகள் / வாரம்</option>
                                            <option value="3 வகுப்புகள் / வாரம்"
                                                {{ old('class_type', $student->class_type ?? '') == '3 வகுப்புகள் / வாரம்' ? 'selected' : '' }}>
                                                3 வகுப்புகள் / வாரம்</option>
                                        </select>
                                        @error('class_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <!-- Student Type Dropdown -->
                                    <div class="mb-3 col-md-4">
                                        <label for="stud_type" class="col-form-label">Student Type (மாணவர்கள் / வீடு)<span
                                                class="text-danger">*</span></label>
                                        <select class="form-select @error('stud_type') is-invalid @enderror"
                                            name="stud_type">
                                            <option value="">Select Student Type</option>
                                            <option value="1 மாணவர் / வீடு"
                                                {{ old('stud_type', $student->stud_type ?? '') == '1 மாணவர் / வீடு' ? 'selected' : '' }}>
                                                1 மாணவர் / வீடு</option>
                                            <option value="2 மாணவர்கள் / வீடு"
                                                {{ old('stud_type', $student->stud_type ?? '') == '2 மாணவர்கள் / வீடு' ? 'selected' : '' }}>
                                                2 மாணவர்கள் / வீடு</option>
                                            <option value="3 மாணவர்கள் / வீடு"
                                                {{ old('stud_type', $student->stud_type ?? '') == '3 மாணவர்கள் / வீடு' ? 'selected' : '' }}>
                                                3 மாணவர்கள் / வீடு</option>
                                        </select>
                                        @error('stud_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <!-- Duration Dropdown -->
                                    <div class="mb-3 col-md-4">
                                        <label for="duration" class="col-form-label">Duration<span
                                                class="text-danger">*</span></label>

                                        @php
                                            $durationOptions = [
                                                '30' => '30 minutes',
                                                '60' => '1 hour',
                                                '90' => '1 hour 30 minutes',
                                                '120' => '2 hours',
                                            ];
                                        @endphp

                                        <select class="form-select @error('duration') is-invalid @enderror"
                                            id="duration" name="duration">
                                            <option value="">Select Duration</option>

                                            {{-- அந்த வரிசையை loop செய்து, option-களை உருவாக்கவும் --}}
                                            @foreach ($durationOptions as $value => $text)
                                                <option value="{{ $value }}" {{-- சரியான ஒப்பீடு: மாணவரின் எண்ணை, option-ன் எண்ணுடன் ஒப்பிடுதல் --}}
                                                    {{ old('duration', $student->duration) == $value ? 'selected' : '' }}>
                                                    {{ $text }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error('duration')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="col-form-label">Currency Format <span
                                                class="text-danger">*</span></label>
                                        <select name="currency_format"
                                            class="form-select @error('currency_format') is-invalid @enderror">
                                            <option value="">Select Currency Format</option>
                                            <option value="₹-INR"
                                                {{ old('currency_format', $student->currency_format) == '₹-INR' ? 'selected' : '' }}>
                                                ₹-INR</option>
                                            <option value="$-USD"
                                                {{ old('currency_format', $student->currency_format) == '$-USD' ? 'selected' : '' }}>
                                                $-USD</option>
                                            <option value="$-SGD"
                                                {{ old('currency_format', $student->currency_format) == '$-SGD' ? 'selected' : '' }}>
                                                $-SGD</option>
                                        </select>
                                        @error('currency_format')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="col-form-label">Actual Amount</label>
                                        <input type="text"
                                            class="form-control @if ($errors->has('actual_amt')) is-invalid @endif"
                                            name="actual_amt" value="{{ old('actual_amt', $student->actual_amt) }}"
                                            readonly>
                                        @error('actual_amt')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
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
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const countryDropdown = document.getElementById('countryDropdown');
            const timezoneDropdown = document.getElementById('timezoneDropdown');
            const timezoneAbbrField = document.getElementById('timezoneAbbr');

            const oldOrStudentTimezone = @json(old('time_zone', $student->time_zone));

            function updateTimezoneAbbreviation(tz) {
                if (tz) {
                    try {
                        const now = new Date();
                        const formatter = new Intl.DateTimeFormat('en-US', {
                            timeZone: tz,
                            timeZoneName: 'short'
                        });
                        const parts = formatter.formatToParts(now);
                        const abbr = parts.find(part => part.type === 'timeZoneName')?.value || '';
                        timezoneAbbrField.value = abbr;
                    } catch (e) {
                        console.error('Invalid timezone selected:', tz);
                        timezoneAbbrField.value = '';
                    }
                } else {
                    timezoneAbbrField.value = '';
                }
            }

            function populateTimezoneDropdown() {
                const selectedOption = countryDropdown.options[countryDropdown.selectedIndex];
                const timezonesData = selectedOption.getAttribute('data-timezones');
                timezoneDropdown.innerHTML = '<option value="">Select Timezone</option>';

                if (timezonesData) {
                    const timezones = JSON.parse(timezonesData);

                    if (Array.isArray(timezones)) {
                        timezones.forEach(function(timezone) {
                            const option = document.createElement('option');
                            option.value = timezone['zone'];
                            option.textContent = timezone['label'] + ' (' + timezone['offset'] + ')';
                            timezoneDropdown.appendChild(option);
                        });
                    } else {
                        for (const key in timezones) {
                            if (timezones.hasOwnProperty(key)) {
                                const timezone = timezones[key];
                                if (timezone && timezone['zone'] && timezone['label']) {
                                    const option = document.createElement('option');
                                    option.value = timezone['zone'];
                                    option.textContent = timezone['label'] + ' (' + timezone['offset'] + ')';
                                    timezoneDropdown.appendChild(option);
                                }
                            }
                        }
                    }

                    if (oldOrStudentTimezone) {
                        timezoneDropdown.value = oldOrStudentTimezone;
                        updateTimezoneAbbreviation(oldOrStudentTimezone);
                    } else {
                        timezoneAbbrField.value = '';
                    }
                }
            }

            timezoneDropdown.addEventListener('change', function() {
                updateTimezoneAbbreviation(this.value);
            });

            countryDropdown.addEventListener('change', populateTimezoneDropdown);

            // Auto-populate on page load
            if (countryDropdown.value) {
                populateTimezoneDropdown();
            }
        });


        document.addEventListener("DOMContentLoaded", function() {
            const classType = document.querySelector('[name="class_type"]');
            const studType = document.querySelector('[name="stud_type"]');
            const duration = document.querySelector('[name="duration"]');
            const currencyFormat = document.querySelector('[name="currency_format"]');
            const actualAmt = document.querySelector('[name="actual_amt"]');

            function fetchFeeAmount() {
                const data = {
                    class_type: classType.value,
                    stud_type: studType.value,
                    duration: duration.value,
                    currency_format: currencyFormat.value
                };

                if (data.class_type && data.stud_type && data.duration && data.currency_format) {
                    fetch("{{ route('get.fee.amount') }}", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            },
                            body: JSON.stringify(data)
                        })
                        .then(response => response.json())
                        .then(result => {
                            actualAmt.value = result.amount ?? '';
                        });
                }
            }

            [classType, studType, duration, currencyFormat].forEach(select => {
                select.addEventListener('change', fetchFeeAmount);
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            flatpickr("#classTimePicker", {
                enableTime: true,
                noCalendar: true,
                dateFormat: "h:i K",
                time_24hr: false,
                minuteIncrement: 30
            });

        });
        document.addEventListener('DOMContentLoaded', function() {
            var myModal = new bootstrap.Modal(document.getElementById('scheduleWarningModal'), {
                keyboard: false
            });
            myModal.show();
        });
    </script>
@endsection
