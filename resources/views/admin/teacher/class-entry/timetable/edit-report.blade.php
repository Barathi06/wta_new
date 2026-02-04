@extends('layouts.admin')

@section('content')
    <style>
        .syllabus-title {
            font-size: 1.1rem;
            font-weight: 500;
            line-height: 1.5;
        }

        .syllabus-title .text-primary {
            font-weight: 600;
        }

        .syllabus-title .icon-arrow-right {
            font-size: 0.8rem;
            vertical-align: middle;
        }
    </style>
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Update Report</h4>
            <ul class="breadcrumbs">
                <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('timetable.view') }}">View Timetable</a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item">Update Report</li>
            </ul>
        </div>

        <div class="row">
            <div class="col-md-12 mx-auto">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="card-title">Class Report for:
                                    <strong>{{ $timetable->studentRelation->student_name ?? 'N/A' }}</strong>
                                </h4>
                                <p class="mb-0 text-muted">
                                    Date: {{ \Carbon\Carbon::parse($timetable->t_date)->format('d-M-Y') }} at
                                    {{ $timetable->t_start_time }}
                                </p>
                            </div>
                            <div>
                                <strong class="text-muted">Teacher: {{ $timetable->teacher_name }}</strong>
                            </div>
                        </div>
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
                            class="needs-validation" novalidate>
                            @csrf
                            <div class="form-group">
                                <label class="form-label font-weight-bold">1. Was the class held as scheduled?</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="class_held_status" id="statusHeld"
                                        value="held"
                                        {{ old('class_held_status', $timetable->class_held_status) == 'held' ? 'checked' : '' }}
                                        required>
                                    <label class="form-check-label" for="statusHeld">Yes, class was held</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="class_held_status"
                                        id="statusNotHeld" value="not_held"
                                        {{ old('class_held_status', $timetable->class_held_status) == 'not_held' ? 'checked' : '' }}
                                        required>
                                    <label class="form-check-label" for="statusNotHeld">No, class was not held</label>
                                </div>
                            </div>

                            {{-- SECTION FOR 'HELD' CLASS (Initially hidden) --}}
                            <div id="held-section" class="mt-4" style="display:none;">
                                <hr>
                                <h5>Overall Class Rating</h5>
                                <div class="form-group">
                                    @if ($timetable->rating)
                                        @for ($i = 1; $i <= 5; $i++)
                                            @if ($i <= $timetable->rating)
                                                <i class="fa fa-star text-warning"></i>
                                            @else
                                                <i class="fa fa-star text-muted"></i>
                                            @endif
                                        @endfor
                                        <span class="ml-2">({{ $timetable->rating }} out of 5)</span>
                                    @else
                                        <p class="text-muted">Rating will be calculated automatically based on syllabus
                                            feedback.</p>
                                    @endif
                                </div>

                                @if ($timetable->lesson_category)
                                    <hr>
                                    <h5>Syllabus Progress & Rating</h5>
                                    @php $syllabusTypes = ['stage', 'samacheer', 'sobl', 'book']; @endphp

                                    @foreach ($syllabusTypes as $type)
                                        @if ($timetable->$type->isNotEmpty())
                                            @foreach ($timetable->$type as $syllabus)
                                                <div class="card mb-3 bg-light">
                                                    <div class="card-body">
                                                        <div class="syllabus-item mb-3">
                                                            <span class="badge bg-info mb-2">{{ ucfirst($type) }}</span>
                                                            <h5 class="syllabus-title">
                                                                @if ($type === 'stage' || $type === 'sobl')
                                                                    <span
                                                                        class="text-primary">{{ $syllabus->stage_name }}</span>
                                                                    <i class="icon-arrow-right mx-2 text-muted"></i>
                                                                    <span>{{ $syllabus->syllabus_name }}</span>
                                                                @elseif($type === 'samacheer')
                                                                    <span
                                                                        class="text-primary">{{ $syllabus->class_name }}</span>
                                                                    <i class="icon-arrow-right mx-2 text-muted"></i>
                                                                    <span
                                                                        class="text-primary">{{ $syllabus->subject_name }}</span>
                                                                    <i class="icon-arrow-right mx-2 text-muted"></i>
                                                                    <span>{{ $syllabus->syllabus_name }}</span>
                                                                @elseif($type === 'book')
                                                                    <span>{{ $syllabus->book_name }}</span>
                                                                @endif
                                                            </h5>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <label class="form-label">Progress</label>
                                                                <select
                                                                    name="progress[{{ $type }}][{{ $syllabus->id }}][progress]"
                                                                    class="form-control syllabus-progress">
                                                                    <option value="started"
                                                                        {{ $syllabus->progress == 'started' ? 'selected' : '' }}>
                                                                        Started</option>
                                                                    <option value="in_progress"
                                                                        {{ $syllabus->progress == 'in_progress' ? 'selected' : '' }}>
                                                                        In Progress</option>
                                                                    <option value="completed"
                                                                        {{ $syllabus->progress == 'completed' ? 'selected' : '' }}>
                                                                        Completed</option>
                                                                </select>
                                                                <div class="invalid-feedback">Please select a progress status.</div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label">Rating</label>
                                                                <select
                                                                    name="progress[{{ $type }}][{{ $syllabus->id }}][rating]"
                                                                    class="form-control syllabus-rating">
                                                                    <option value="">No Rating</option>
                                                                    @foreach ([1, 2, 3, 4, 5] as $r)
                                                                        <option value="{{ $r }}"
                                                                            {{ $syllabus->rating == $r ? 'selected' : '' }}>
                                                                            {{ $r }} Star(s)</option>
                                                                    @endforeach
                                                                </select>
                                                                <div class="invalid-feedback">A rating is required.</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif
                                    @endforeach
                                @else
                                    <p class="text-muted">No syllabus was assigned to this class.</p>
                                @endif

                                {{-- Homework Section --}}
                                <hr>
                                <h5>Additional Details</h5>
                                <div class="form-group mt-3">
                                    <label class="form-label">2. Was homework assigned for this class?</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="homework_status"
                                            id="homeworkYes" value="yes"
                                            {{ $timetable->homework_status == 'yes' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="homeworkYes">Yes</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="homework_status"
                                            id="homeworkNo" value="no"
                                            {{ $timetable->homework_status == 'no' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="homeworkNo">No</label>
                                    </div>
                                </div>

                                <div id="homework-reason-section" class="form-group mt-2" style="display:none;">
                                    <label for="homework_reason">Reason for no homework:</label>
                                    <textarea name="homework_reason" class="form-control" rows="2">{{ $timetable->homework_reason }}</textarea>
                                </div>

                                {{-- Quiz Section --}}
                                <div class="form-group mt-3">
                                    <label class="form-label">3. Was a quiz conducted for this class?</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="quiz_status" id="quizYes"
                                            value="yes" {{ $timetable->quiz_status == 'yes' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="quizYes">Yes</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="quiz_status" id="quizNo"
                                            value="no" {{ $timetable->quiz_status == 'no' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="quizNo">No</label>
                                    </div>
                                </div>
                                
                                {{-- ** ADDED THIS SECTION ** --}}
                                <div id="quiz-reason-section" class="form-group mt-2" style="display:none;">
                                    <label for="quiz_reason">Reason for no quiz:</label>
                                    <textarea name="quiz_reason" class="form-control" rows="2">{{ $timetable->quiz_reason }}</textarea>
                                </div>
                            </div>

                            {{-- SECTION FOR 'NOT HELD' CLASS (Initially hidden) --}}
                            <div id="not-held-section" class="mt-4" style="display:none;">
                                <hr>
                                <h5>Reason for Cancellation</h5>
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
                                        <button type="button" class="btn btn-outline-secondary btn-sm ml-6"
                                            onclick="clearRescheduledDate()">
                                            <i class="fas fa-sync-alt"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mt-4">
                                <button type="submit" class="btn btn-primary">Update Report</button>
                                <a href="{{ route('timetable.view') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- *** REVISED AND COMBINED SCRIPT *** --}}
    <script>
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

            const syllabusProgressSelects = document.querySelectorAll('.syllabus-progress');
            const syllabusRatingSelects = document.querySelectorAll('.syllabus-rating');

            const homeworkRadios = document.querySelectorAll('input[name="homework_status"]');
            const homeworkReasonSection = document.getElementById('homework-reason-section');
            const homeworkNoRadio = document.getElementById('homeworkNo');

            const quizRadios = document.querySelectorAll('input[name="quiz_status"]');
            const quizReasonSection = document.getElementById('quiz-reason-section');
            const quizNoRadio = document.getElementById('quizNo');

            const reasonDropdown = document.getElementById('reason-dropdown');
            const addReasonBtn = document.getElementById('add-reason-btn');
            const newReasonSection = document.getElementById('new-reason-section');
            const saveReasonBtn = document.getElementById('save-reason-btn');
            const newReasonInput = document.getElementById('new_reason_input');
            const reasonError = document.getElementById('reason-error');

            // --- Toggle Functions ---
            function toggleMainSections() {
                if (statusHeldRadio.checked) {
                    heldSection.style.display = 'block';
                    notHeldSection.style.display = 'none';
                    reasonDropdown.required = false;
                    syllabusProgressSelects.forEach(s => s.required = true);
                    // syllabusRatingSelects.forEach(s => s.required = true); // Usually rating is optional
                } else if (statusNotHeldRadio.checked) {
                    heldSection.style.display = 'none';
                    notHeldSection.style.display = 'block';
                    reasonDropdown.required = true;
                    syllabusProgressSelects.forEach(s => s.required = false);
                    // syllabusRatingSelects.forEach(s => s.required = false);
                } else {
                    // This is the default state on page load if nothing is checked
                    heldSection.style.display = 'none';
                    notHeldSection.style.display = 'none';
                }
            }

            function toggleHomeworkReason() {
                if (homeworkNoRadio.checked) {
                    homeworkReasonSection.style.display = 'block';
                } else {
                    homeworkReasonSection.style.display = 'none';
                }
            }

            function toggleQuizReason() {
                if (quizNoRadio.checked) {
                    quizReasonSection.style.display = 'block';
                } else {
                    quizReasonSection.style.display = 'none';
                }
            }

            // --- Event Listeners ---
            statusHeldRadio.addEventListener('change', toggleMainSections);
            statusNotHeldRadio.addEventListener('change', toggleMainSections);
            homeworkRadios.forEach(radio => radio.addEventListener('change', toggleHomeworkReason));
            quizRadios.forEach(radio => radio.addEventListener('change', toggleQuizReason));

            // --- New Dynamic Reason Logic ---
            addReasonBtn.addEventListener('click', function() {
                newReasonSection.style.display = 'block';
                newReasonInput.focus();
            });

            saveReasonBtn.addEventListener('click', function() {
                const newReason = newReasonInput.value.trim();
                reasonError.textContent = '';
                if (!newReason) {
                    reasonError.textContent = 'Reason cannot be empty.';
                    return;
                }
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
                    } else if (data.errors) {
                        reasonError.textContent = data.errors.reason[0];
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    reasonError.textContent = 'An unexpected error occurred.';
                });
            });

            // --- Form Validation ---
            form.addEventListener('submit', function(event) {
                if (rescheduledDateInput.value === '0001-01-01') {
                    rescheduledDateInput.value = '';
                }
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);

            // --- Initial Calls on Page Load ---
            // These functions will run once the page is loaded to show the correct sections
            // based on the data from the database (e.g., if you are editing a saved report).
            toggleMainSections();
            toggleHomeworkReason();
            toggleQuizReason();
        });
    </script>
@endsection