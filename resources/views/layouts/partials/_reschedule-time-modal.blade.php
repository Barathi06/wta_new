{{-- This modal is Step 1 of the reschedule process --}}
<div class="modal fade" id="rescheduleTimeModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="rescheduleTimeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rescheduleTimeModalLabel">Set New Time & Teacher</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="rescheduleTimeForm" class="needs-validation" novalidate>
                <div class="modal-body">
                    {{-- Hidden fields for IDs and date --}}
                    <input type="hidden" name="original_timetable_id">
                    <input type="hidden" name="student_id">
                    <input type="hidden" name="t_date">
                    <input type="hidden" name="class_type" value="">

                    {{-- Reschedule details section --}}
                    <div class="alert alert-info">
                        <h6 class="alert-heading fw-bold"><i class="fas fa-info-circle me-2"></i>Reschedule Details</h6>
                        <p class="mb-1">This class has been scheduled for the following date. Please set the new time
                            and assign a teacher.</p>
                        <hr>
                        <p class="mb-1">
                            <strong><i class="fas fa-calendar-check me-2"></i>Rescheduled Date:</strong>
                            <span id="displayRescheduledDate" class="fw-bold"></span>
                        </p>
                        <p class="mb-0">
                            <strong><i class="fas fa-comment-alt me-2"></i>Reason:</strong>
                            <span id="displayRescheduleReason"></span>
                        </p>
                    </div>

                    {{-- Time and Teacher selection with validation feedback --}}
                    <div class="row mt-4">
                        <div class="col-md-6 mb-3">
                            <label for="newClassTimePicker" class="form-label">Start Time (Teacher Timezone)
                                <span class="text-danger">*</span></label>
                            <input type="text" id="newClassTimePicker" class="form-control" name="t_start_time"
                                placeholder="Select Time" required>
                            <div class="invalid-feedback">
                                Please select a valid start time.
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="teacherSelect" class="form-label">Assign Teacher <span
                                    class="text-danger">*</span></label>
                            <select id="teacherSelect" class="form-select" name="teacher_name" required>
                                <option value="" selected disabled>Select a teacher...</option>
                                {{-- Teacher options are loaded dynamically via JS --}}
                            </select>
                            <div class="invalid-feedback">Please assign a teacher.</div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    {{-- The button is initially disabled and has a unique ID --}}
                    <button type="submit" id="nextButton" class="btn btn-primary" disabled>
                        Next: Confirm Syllabus <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- 1. SELECT ELEMENTS ---
            const form = document.getElementById('rescheduleTimeForm');
            const timePickerInput = document.getElementById('newClassTimePicker');
            const teacherSelect = document.getElementById('teacherSelect');
            const nextButton = document.getElementById('nextButton');
            const rescheduleModal = document.getElementById('rescheduleTimeModal');

            // --- 2. INITIALIZE FLATPCIKR WITH THE FIX ---
            const flatpickrInstance = flatpickr(timePickerInput, {
                enableTime: true,
                noCalendar: true,
                dateFormat: "h:i K",
                time_24hr: false,
                minuteIncrement: 5,
                static: true, // Fix for the Bootstrap modal focus issue.
                onChange: function(selectedDates, dateStr, instance) {
                    validateForm();
                }
            });

            // --- 3. VALIDATION LOGIC ---
            function validateForm() {
                const isTimeValid = timePickerInput.value.trim() !== '';
                const isTeacherValid = teacherSelect.value.trim() !== '';
                nextButton.disabled = !(isTimeValid && isTeacherValid);
            }

            // --- 4. MODAL OPEN EVENT (with d-m-Y date formatting) ---
            rescheduleModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;

                // Extract all data from the button
                const timetableId = button.getAttribute('data-timetable-id');
                const studentId = button.getAttribute('data-student-id');
                const rescheduleDate = button.getAttribute('data-reschedule-date'); // Example: "2025-09-23"
                const rescheduleReason = button.getAttribute('data-reschedule-reason');
                const classType = button.getAttribute('data-class-type');

                // Get elements inside the modal
                const displayDateEl = document.getElementById('displayRescheduledDate');
                const displayReasonEl = document.getElementById('displayRescheduleReason');
                const timetableIdInput = rescheduleModal.querySelector(
                    'input[name="original_timetable_id"]');
                const studentIdInput = rescheduleModal.querySelector('input[name="student_id"]');
                const tDateInput = rescheduleModal.querySelector('input[name="t_date"]');
                const classTypeInput = rescheduleModal.querySelector('input[name="class_type"]');

                // --- New, Safer Date Formatting (Avoids Timezone Issues) ---
                if (rescheduleDate && rescheduleDate.includes('-')) {
                    // Split "YYYY-MM-DD" into parts
                    const parts = rescheduleDate.split('-');

                    if (parts.length === 3) {
                        const year = parts[0];
                        const month = parts[1];
                        const day = parts[2];

                        // Reassemble as "DD-MM-YYYY"
                        const formattedDate = `${day}-${month}-${year}`;
                        displayDateEl.textContent = formattedDate;

                        // console.log("Formatted Date:", formattedDate);

                    } else {
                        // Fallback if the format is unexpected
                        displayDateEl.textContent = rescheduleDate;
                    }
                } else {
                    displayDateEl.textContent = rescheduleDate || 'N/A';
                }
                // --- End of Date Formatting ---


                // Populate all other fields in the modal
                displayReasonEl.textContent = rescheduleReason || 'No reason provided.';
                timetableIdInput.value = timetableId;
                studentIdInput.value = studentId;
                tDateInput.value = rescheduleDate; // Keep original Y-m-d format for the backend
                classTypeInput.value = classType;
            });

            // --- 5. ADD OTHER EVENT LISTENERS ---
            teacherSelect.addEventListener('change', validateForm);

            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);

            // --- 6. MODAL CLEANUP ---
            rescheduleModal.addEventListener('hidden.bs.modal', function() {
                form.reset();
                form.classList.remove('was-validated');
                flatpickrInstance.clear();
                nextButton.disabled = true;
                document.getElementById('displayRescheduledDate').textContent = '';
                document.getElementById('displayRescheduleReason').textContent = '';
            });

        });
    </script>
@endpush
