@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Submit Exam Report</h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="#"><i class="icon-home"></i></a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('timetable.exam_logs') }}">View Exam Logs</a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item">Submit Report</li>
            </ul>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Exam Report Details</h4>
                        <p class="mb-0 text-muted small">For Student:
                            {{ $timetable->studentRelation->student_name ?? 'N/A' }} | Date:
                            {{ \Carbon\Carbon::parse($timetable->t_date)->format('d-M-Y') }}</p>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('timetable.report.update', $timetable->id) }}" method="POST"
                            enctype="multipart/form-data" class="needs-validation" novalidate>
                            @csrf

                            {{-- Class Held Status --}}
                            <div class="form-group">
                                <label class="form-label font-weight-bold">1. Was the exam held as scheduled?</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="class_held_status" id="statusHeld"
                                        value="held"
                                        {{ old('class_held_status', $timetable->class_held_status) == 'held' ? 'checked' : '' }}
                                        required>
                                    <label class="form-check-label" for="statusHeld">Yes, exam was held</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="class_held_status"
                                        id="statusNotHeld" value="not_held"
                                        {{ old('class_held_status', $timetable->class_held_status) == 'not_held' ? 'checked' : '' }}
                                        required>
                                    <label class="form-check-label" for="statusNotHeld">No, exam was not held</label>
                                </div>
                            </div>

                            {{-- SECTION FOR 'HELD' EXAM (Initially hidden) --}}
                            <div id="held-section" style="display:none;">
                                <hr>
                                {{-- Answer Sheet Upload --}}
                                <div class="form-group">
                                    <label for="answer_sheet">Upload Answer Sheet (PDF, DOC, JPG, etc.)</label>
                                    <input type="file" class="form-control @error('answer_sheet') is-invalid @enderror"
                                        id="answer_sheet" name="answer_sheet">
                                    @if ($timetable->examDetail && $timetable->examDetail->answersheet_path)
                                        <small class="form-text text-muted">
                                            Current file: <a href="{{ Storage::url($timetable->examDetail->answersheet_path) }}"
                                                target="_blank">View Uploaded Sheet</a>
                                        </small>
                                    @endif
                                    @error('answer_sheet')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Performance Dropdown --}}
                                <div class="form-group">
                                    <label for="performance">Student Performance</label>
                                    <select class="form-control @error('performance') is-invalid @enderror" id="performance"
                                        name="performance">
                                        <option value="">---SELECT---</option>
                                        @php
                                            $performanceOptions = [
                                                'மிக நன்கு தெரியும்' => 'மிக நன்கு தெரியும் (Knows very well)',
                                                'நன்கு தெரியும்' => 'நன்கு தெரியும் (Knows well)',
                                                'கற்றல் நிலை' => 'கற்றல் நிலை (Learning stage)',
                                                'முயற்சி தேவை' => 'முயற்சி தேவை (Needs effort)',
                                                'பெற்றோர் உதவி தேவை' => 'பெற்றோர் உதவி தேவை (Needs parental help)',
                                            ];
                                        @endphp
                                        @foreach ($performanceOptions as $value => $display)
                                            <option value="{{ $value }}"
                                                {{ old('performance', optional($timetable->examDetail)->performance) == $value ? 'selected' : '' }}>
                                                {{ $display }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('performance')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @else
                                        <div class="invalid-feedback">Please select a performance level.</div>
                                    @enderror
                                </div>

                                {{-- Rating Dropdown --}}
                                <div class="form-group">
                                    <label for="rating">Rating</label>
                                    <select class="form-control @error('rating') is-invalid @enderror" id="rating" name="rating">
                                        <option value="">--- Select a Rating ---</option>
                                        @for ($i = 1; $i <= 5; $i++)
                                            <option value="{{ $i }}"
                                                {{ old('rating', optional($timetable->examDetail)->rating) == $i ? 'selected' : '' }}>
                                                {{ $i }} Star{{ $i > 1 ? 's' : '' }}
                                            </option>
                                        @endfor
                                    </select>
                                    @error('rating')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Valuation Teacher Selection --}}
                                <div class="form-group">
                                    <label for="exam_valuation_teacher">Valuation Teacher</label>
                                    <select class="form-control @error('exam_valuation_teacher') is-invalid @enderror"
                                        id="exam_valuation_teacher" name="exam_valuation_teacher">
                                        <option value="">Select a Teacher</option>
                                        @foreach ($teachers as $teacher)
                                            <option value="{{ $teacher }}"
                                                {{ old('exam_valuation_teacher', optional($timetable->examDetail)->exam_valuation_teacher) == $teacher ? 'selected' : '' }}>
                                                {{ $teacher }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('exam_valuation_teacher')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @else
                                        <div class="invalid-feedback">Please select a valuation teacher.</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- SECTION FOR 'NOT HELD' EXAM (Initially hidden) --}}
                            <div id="not-held-section" style="display:none;">
                                <hr>
                                <h5>Reason for Cancellation</h5>
                                {{-- *** MODIFIED THIS SECTION *** --}}
                                <div class="form-group">
                                    <label for="reason-dropdown">Select or Add a Reason:</label>
                                    <div class="input-group">
                                        <select name="reason_not_held" id="reason-dropdown" class="form-control">
                                            <option value="">-- Select a Reason --</option>
                                            @foreach ($cancellationReasons as $reason)
                                                <option value="{{ $reason->reason }}"
                                                    {{ old('reason_not_held', $timetable->reason_not_held) == $reason->reason ? 'selected' : '' }}>
                                                    {{ $reason->reason }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="input-group-append">
                                            <button id="add-reason-btn" type="button" class="btn btn-outline-primary"
                                                title="Add New Reason">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="invalid-feedback">Please select a reason for cancellation.</div>
                                </div>

                                <div id="new-reason-section" class="form-group" style="display:none;">
                                    <label for="new_reason_input">New Reason:</label>
                                    <div class="input-group">
                                        <input type="text" id="new_reason_input" class="form-control"
                                            placeholder="e.g., Student Unavailable due to a family outing.">
                                        <div class="input-group-append">
                                            <button id="save-reason-btn" type="button"
                                                class="btn btn-success">Save</button>
                                        </div>
                                    </div>
                                    <small id="reason-error" class="text-danger mt-1"></small>
                                </div>

                                <div class="form-group">
                                    <label for="rescheduled_date">Suggest a reschedule date (optional):</label>
                                    <div style="display: flex; align-items: center;">
                                        <input type="date" name="rescheduled_date"
                                            value="{{ old('rescheduled_date', $timetable->rescheduled_date) }}"
                                            class="form-control" id="rescheduledDateInput">
                                        <button type="button" class="btn btn-outline-secondary btn-sm ml-2"
                                            onclick="clearRescheduledDate()">
                                            <i class="fas fa-sync-alt"></i>
                                        </button>
                                    </div>
                                </div>
                                {{-- *** END OF MODIFIED SECTION *** --}}
                            </div>


                            <div class="card-action mt-4">
                                <button type="submit" class="btn btn-primary">Submit Report</button>
                                <a href="{{ route('timetable.exam_logs') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    {{-- *** REVISED AND COMBINED SCRIPT *** --}}
    <script>
        // Function to clear the reschedule date input
        function clearRescheduledDate() {
            document.getElementById('rescheduledDateInput').value = '';
        }

        document.addEventListener('DOMContentLoaded', function() {
            // --- Element Declarations ---
            const form = document.querySelector('.needs-validation');
            const statusHeldRadio = document.getElementById('statusHeld');
            const statusNotHeldRadio = document.getElementById('statusNotHeld');
            const heldSection = document.getElementById('held-section');
            const notHeldSection = document.getElementById('not-held-section');

            // Elements inside 'held' section
            const performanceSelect = document.getElementById('performance');
            const ratingSelect = document.getElementById('rating');
            const teacherSelect = document.getElementById('exam_valuation_teacher');

            // Elements inside 'not-held' section for dynamic reason
            const reasonDropdown = document.getElementById('reason-dropdown');
            const addReasonBtn = document.getElementById('add-reason-btn');
            const newReasonSection = document.getElementById('new-reason-section');
            const saveReasonBtn = document.getElementById('save-reason-btn');
            const newReasonInput = document.getElementById('new_reason_input');
            const reasonError = document.getElementById('reason-error');

            // --- Toggle Function ---
            function toggleSections() {
                if (statusHeldRadio.checked) {
                    heldSection.style.display = 'block';
                    notHeldSection.style.display = 'none';
                    performanceSelect.required = true;
                    ratingSelect.required = true;
                    teacherSelect.required = true;
                    reasonDropdown.required = false;
                } else if (statusNotHeldRadio.checked) {
                    heldSection.style.display = 'none';
                    notHeldSection.style.display = 'block';
                    performanceSelect.required = false;
                    ratingSelect.required = false;
                    teacherSelect.required = false;
                    reasonDropdown.required = true;
                }
            }

            // --- Event Listeners ---
            statusHeldRadio.addEventListener('change', toggleSections);
            statusNotHeldRadio.addEventListener('change', toggleSections);

            // --- New Dynamic Reason Logic ---
            if(addReasonBtn) {
                addReasonBtn.addEventListener('click', function() {
                    newReasonSection.style.display = 'block';
                    newReasonInput.focus();
                });
            }

            if(saveReasonBtn) {
                saveReasonBtn.addEventListener('click', function() {
                    const newReason = newReasonInput.value.trim();
                    reasonError.textContent = '';
                    if (!newReason) {
                        reasonError.textContent = 'Reason cannot be empty.';
                        return;
                    }
                    // Assumes you have a meta tag for the CSRF token: <meta name="csrf-token" content="{{ csrf_token() }}">
                    fetch('{{ route('timetable.reasons.store') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ reason: newReason })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const option = document.createElement('option');
                            option.value = data.reason.reason;
                            option.textContent = data.reason.reason;
                            option.selected = true;
                            reasonDropdown.appendChild(option);
                            newReasonInput.value = '';
                            newReasonSection.style.display = 'none';
                            // Remove validation error class if present
                            reasonDropdown.classList.remove('is-invalid');
                        } else if (data.errors) {
                            reasonError.textContent = data.errors.reason[0];
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        reasonError.textContent = 'An unexpected error occurred.';
                    });
                });
            }

            // --- Form Validation ---
            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);

            // --- Initial Call on Page Load ---
            toggleSections();
        });
    </script>
    @endpush
@endsection