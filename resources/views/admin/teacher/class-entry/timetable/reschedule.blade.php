@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        {{-- Page Header --}}

        <div class="page-header">
            <h4 class="page-title">Assign Reschedule</h4>
            <ul class="breadcrumbs">
                <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('timetable.view') }}">View Timetable</a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item">Assign Reschedule</li>
            </ul>
        </div>

        {{-- Main Content Card --}}
        <div class="row">
            <div class="col-md-12 mx-auto">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Class Rescheduling</h5>
                        <p class="card-subtitle text-muted mt-1">Begin by selecting the student and the class you wish to
                            reschedule.
                        </p>
                    </div>
                    <div class="card-body">
                        {{-- Step 1: Selection Area --}}
                        <div class="row">
                            {{-- Student Selection --}}
                            <div class="col-lg-6 mb-3">
                                <label for="studentSelect" class="form-label fw-bold">Select Student <span
                                        class="text-danger">*</span></label>
                                <select id="studentSelect" class="form-select" required>
                                    <option value="" disabled selected>-- Choose a student --</option>
                                    @foreach ($students as $student)
                                        <option value="{{ $student->student_id }}">{{ $student->student_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Original Class Selection --}}
                            <div class="col-lg-6 mb-3">
                                <label for="originalClassSelect" class="form-label fw-bold">Date of Original Class <span
                                        class="text-danger">*</span></label>
                                <select id="originalClassSelect" class="form-select" required disabled>
                                    <option value="">-- Select a student first --</option>
                                </select>
                            </div>
                        </div>

                        {{-- Divider --}}
                        <hr class="my-4">

                        {{-- Step 2: Action Button --}}
                        <div class="row">
                            <div class="col-md-4">
                                <button id="setNewTimeBtn" class="btn btn-primary w-100 mt-3" disabled
                                    data-bs-toggle="modal" data-bs-target="#rescheduleTimeModal">
                                    <i class="fas fa-calendar-alt me-2"></i>Set New Time & Teacher
                                </button>
                            </div>
                        </div>

                        {{-- Error Display --}}
                        <div id="fetch-error" class="alert alert-danger mt-4" style="display: none;"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Hidden button for JavaScript to trigger the second modal --}}
        <button id="hiddenSyllabusTrigger" type="button" class="d-none" data-bs-toggle="modal"
            data-bs-target="#rescheduleSyllabusModal"></button>
    </div>

    {{-- Include Modal Files --}}
    @include('layouts.partials._reschedule-time-modal')
    @include('layouts.partials._reschedule-syllabus-modal')
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            const studentSelect = $('#studentSelect');
            const classSelect = $('#originalClassSelect');
            const setTimeButton = $('#setNewTimeBtn');
            const teacherSelect = $('#rescheduleTimeModal select[name="teacher_name"]');
            const fetchError = $('#fetch-error');

            studentSelect.on('change', function() {
                const studentId = $(this).val();

                // Reset dependent fields
                classSelect.prop('disabled', true).html('<option value="">Loading classes...</option>');
                teacherSelect.html('<option value="">-- Select a student first --</option>');
                setTimeButton.prop('disabled', true);
                fetchError.hide();

                if (studentId) {
                    let urlTemplate =
                        "{{ route('api.timetable.eligibleRescheduleDates', ['student_id' => '__ID__']) }}";
                    const url = urlTemplate.replace('__ID__', studentId);

                    $.get(url, function(data) {
                        classSelect.empty().append(
                            '<option value="" selected disabled>-- Select a class to reschedule --</option>'
                        );
                        if (data.dates && data.dates.length > 0) {
                            $.each(data.dates, function(index, item) {
                                classSelect.append(
                                    `<option value="${item.id}"
                                            data-class-type="${item.class_type}"
                                            data-rescheduled-date="${item.rescheduled_date}"
                                            data-reason="${item.reason_not_held}">
                                        ${item.display_text}
                                    </option>`
                                );
                            });
                            classSelect.prop('disabled', false);
                        } else {
                            classSelect.html(
                                '<option value="">No eligible classes found for this student</option>'
                            );
                        }

                        teacherSelect.empty().append(
                            '<option value="" selected disabled>-- Assign a teacher --</option>'
                        );
                        if (data.teachers && data.teachers.length > 0) {
                            $.each(data.teachers, function(index, teacher) {
                                teacherSelect.append(
                                    `<option value="${teacher.value}">${teacher.text}</option>`
                                );
                            });
                        } else {
                            teacherSelect.html('<option value="">No teachers found</option>');
                        }

                    }).fail(function() {
                        classSelect.html('<option value="">Error: Failed to load classes</option>');
                        teacherSelect.html(
                            '<option value="">Error: Failed to load teachers</option>');
                        fetchError.text('An error occurred while fetching data. Please try again.')
                            .show();
                    });
                } else {
                    // If no student is selected, reset to initial state
                    classSelect.html('<option value="">-- Select a student first --</option>');
                }
            });

            classSelect.on('change', function() {
                // Enable the button only if a valid class is selected
                setTimeButton.prop('disabled', !$(this).val());
            });

            setTimeButton.on('click', function() {
                const studentId = studentSelect.val();
                const selectedClass = classSelect.find('option:selected');

                const timetableId = selectedClass.val();
                const rescheduledDate = selectedClass.data('rescheduled-date');
                const reason = selectedClass.data('reason');
                const originalClassType = selectedClass.data('class-type'); // 1. Get original class type

                // 2. Apply your required logic here
                const newClassType = originalClassType === 'அறிமுக வகுப்பு' ?
                    'அறிமுக வகுப்பு' :
                    'மாற்று வகுப்பு';

                const modal = $('#rescheduleTimeModal');

                // Set hidden inputs
                modal.find('input[name="original_timetable_id"]').val(timetableId);
                modal.find('input[name="student_id"]').val(studentId);
                modal.find('input[name="t_date"]').val(rescheduledDate);
                modal.find('input[name="class_type"]').val(
                    newClassType); // 3. Set the correct new class type

                // Set display text
                modal.find('#displayRescheduledDate').text(rescheduledDate);
                modal.find('#displayRescheduleReason').text(reason || 'No reason provided.');
            });

            $('#rescheduleTimeForm').on('submit', function(e) {
                e.preventDefault();
                const form = $(this);
                const syllabusModal = $('#rescheduleSyllabusModal');

                // Collect all data from the first modal
                const rescheduleData = {
                    original_timetable_id: form.find('input[name="original_timetable_id"]').val(),
                    student_id: form.find('input[name="student_id"]').val(),
                    t_date: form.find('input[name="t_date"]').val(),
                    t_start_time: form.find('input[name="t_start_time"]').val(),
                    teacher_name: form.find('select[name="teacher_name"]').val(),
                    class_type: form.find('input[name="class_type"]').val() // <-- ADD THIS LINE
                };

                // Store this data in the second modal using jQuery's .data() method
                syllabusModal.data('reschedule-data', rescheduleData);

                // Close the first modal and trigger the second one
                $('#rescheduleTimeModal').modal('hide');
                $('#hiddenSyllabusTrigger').click();
            });
        });
    </script>
@endpush
