<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
<style>
    .accordion-button:focus,
    .accordion-button:not(.collapsed) {
        background-color: #6861CE !important;
        color: white !important;
    }

    .choices__list--multiple .choices__item {
        background-color: white !important;
        color: black !important;
        border: 2px solid #6861CE !important;
    }
</style>

<div class="modal fade" id="rescheduleSyllabusModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="rescheduleSyllabusModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rescheduleSyllabusModalLabel">Syllabus for Rescheduled Class</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- MODIFIED: Added enctype for file uploads -->
            <form id="rescheduleSyllabusForm" class="needs-validation" novalidate enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="timetable_id">
                <input type="hidden" name="original_timetable_id">
                <input type="hidden" name="student_id">
                <input type="hidden" name="teacher_name">
                <input type="hidden" name="t_date">
                <input type="hidden" name="t_start_time">

                <div class="modal-body">
                    <div class="alert alert-info">
                        <strong>Note:</strong> You are assigning or modifying a substitute class or test.
                    </div>
                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="reschedule_class_type" class="form-label fw-bold">Reschedule Type</label>
                            <select class="form-select" id="reschedule_class_type" name="class_type" required>
                                <option value="">---Select---</option>
                                <option value="அறிமுக வகுப்பு">அறிமுக வகுப்பு (Trial Class)</option>
                                <option value="மாற்று வகுப்பு">மாற்று வகுப்பு (Substitute Class)</option>
                                <option value="மாற்றுத் தேர்வு">மாற்றுத் தேர்வு (Substitute Test)</option>
                                <option value="மாற்று ஆண்டுத் தேர்வு">மாற்று ஆண்டுத் தேர்வு (Substitute Annual Test)
                                </option>
                            </select>
                            <div class="invalid-feedback">Please select a reschedule type.</div>
                        </div>
                    </div>

                    <div id="reschedule-syllabus-section" style="display: none;">
                        <label class="form-label fw-bold">Syllabus Categories (Select one or more)</label>
                        <div class="d-flex flex-wrap border rounded p-2 bg-light">
                            @foreach (['stages' => 'Stages', 'samacheer' => 'Samacheer', 'sobl' => 'SOBL', 'library' => 'Library'] as $value => $label)
                                <div class="form-check form-check-inline p-2">
                                    <input class="form-check-input syllabus-category-checkbox" type="checkbox"
                                        name="syllabus_categories[]" value="{{ $value }}"
                                        id="reschedule_cat_{{ $value }}">
                                    <label class="form-check-label"
                                        for="reschedule_cat_{{ $value }}">{{ $label }}</label>
                                </div>
                            @endforeach
                        </div>
                        <div id="reschedule-category-error" class="text-danger small mt-1" style="display: none;">Please
                            select at least one category for a substitute class.</div>
                        <div class="accordion mt-3" id="reschedule-dynamic-syllabus-fields-accordion"></div>
                    </div>

                    <div id="reschedule-question-paper-section" class="mt-3" style="display: none;">
                        <div class="card">
                            <div class="card-body">
                                <!-- NEW: Placeholder for existing file link -->
                                
                                <div class="mb-3">
                                    <label for="reschedule_question_paper" class="form-label">Upload Question Paper
                                        (PDF, DOC, DOCX, JPG, PNG)</label><div id="current-question-paper-display" class="mb-3"></div>
                                    <input class="form-control" type="file" id="reschedule_question_paper"
                                        name="question_paper" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                    <div class="invalid-feedback" id="question-paper-error">A question paper is
                                        mandatory for exam types.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Submit Assignment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- All your HTML templates remain unchanged -->
<div id="reschedule-syllabus-templates" style="display: none;">
    <div id="stages-template-reschedule">
        <div class="accordion-item" id="accordion-item-stages">
            <h2 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapse-stages-reschedule">Stages Details</button></h2>
            <div id="collapse-stages-reschedule" class="accordion-collapse collapse show"
                data-bs-parent="#reschedule-dynamic-syllabus-fields-accordion">
                <div class="accordion-body">
                    <div class="row">
                        <div class="col-md-6 mb-3"><label class="form-label">Stage Name</label><select
                                class="form-select" name="stages_stage_name[]" multiple required></select></div>
                        <div class="col-md-6 mb-3"><label class="form-label">Syllabus</label><select
                                class="form-select" name="stages_syllabus_name[]" multiple required></select></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="samacheer-template-reschedule">
        <div class="accordion-item" id="accordion-item-samacheer">
            <h2 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapse-samacheer-reschedule">Samacheer Details</button></h2>
            <div id="collapse-samacheer-reschedule" class="accordion-collapse collapse show"
                data-bs-parent="#reschedule-dynamic-syllabus-fields-accordion">
                <div class="accordion-body">
                    <div class="row">
                        <div class="col-md-4 mb-3"><label class="form-label">Class</label><select class="form-select"
                                name="samacheer_class_name[]" multiple required></select></div>
                        <div class="col-md-4 mb-3"><label class="form-label">Subject</label><select
                                class="form-select" name="samacheer_subject_name[]" multiple required></select></div>
                        <div class="col-md-4 mb-3"><label class="form-label">Syllabus</label><select
                                class="form-select" name="samacheer_syllabus_name[]" multiple required></select></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="library-template-reschedule">
        <div class="accordion-item" id="accordion-item-library">
            <h2 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapse-library-reschedule">Library Details</button></h2>
            <div id="collapse-library-reschedule" class="accordion-collapse collapse show"
                data-bs-parent="#reschedule-dynamic-syllabus-fields-accordion">
                <div class="accordion-body">
                    <div class="row">
                        <div class="col-md-6 mb-3"><label class="form-label">Book Type</label><select
                                class="form-select" name="library_type_name[]" multiple required></select></div>
                        <div class="col-md-6 mb-3"><label class="form-label">Book Name</label><select
                                class="form-select" name="library_book_name[]" multiple required disabled></select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
<script>
    if (typeof window.rescheduleSyllabusScriptLoaded === 'undefined') {
        window.rescheduleSyllabusScriptLoaded = true;

        $(document).ready(function() {
            // --- Element References ---
            const modal = $('#rescheduleSyllabusModal');
            const form = document.getElementById('rescheduleSyllabusForm');
            const accordion = $('#reschedule-dynamic-syllabus-fields-accordion');
            const templatesContainer = $('#reschedule-syllabus-templates');
            const modalTitle = $('#rescheduleSyllabusModalLabel');
            const rescheduleTypeSelect = $('#reschedule_class_type');
            const syllabusSection = $('#reschedule-syllabus-section');
            const questionPaperSection = $('#reschedule-question-paper-section');
            const questionPaperInput = $('#reschedule_question_paper');
            const currentPaperDisplay = $('#current-question-paper-display');

            // --- Helper Functions ---
            function initializeChoices(element) {
                if (element?.choices) element.choices.destroy();
                element.choices = new Choices(element, {
                    removeItemButton: true,
                    allowHTML: true,
                    placeholder: true,
                    placeholderValue: 'Select options...',
                    shouldSort: false
                });
            }

            function populateSelect(selectElement, data) {
                const element = selectElement[0];
                if (element?.choices) {
                    element.choices.clearStore();
                    element.choices.setChoices(Array.isArray(data) ? data.map(item => ({
                        value: item,
                        label: item
                    })) : [], 'value', 'label', false);
                    element.choices.enable();
                } else {
                    selectElement.empty().prop('disabled', false);
                    if (Array.isArray(data)) $.each(data, (i, v) => selectElement.append(new Option(v, v)));
                }
            }

            function toggleRescheduleSections() {
                const selectedType = rescheduleTypeSelect.val();
                const isExam = ['மாற்றுத் தேர்வு', 'மாற்று ஆண்டுத் தேர்வு'].includes(selectedType);

                syllabusSection.show();

                if (isExam) {
                    questionPaperSection.show();
                } else {
                    questionPaperSection.hide();
                }
            }

            // --- Modal Show Event ---
            modal.on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget);
                const action = button.data('action');

                form.reset();
                form.classList.remove('was-validated');
                accordion.html('');
                $('#reschedule-category-error').hide();
                questionPaperInput.removeClass('is-invalid').prop('required', false);
                currentPaperDisplay.html('');
                modal.find('.syllabus-category-checkbox').prop('checked', false);
                rescheduleTypeSelect.prop('disabled', false);

                const studentId = button.data('student-id');
                const timetableId = button.data('timetable-id');
                modal.find('input[name="student_id"]').val(studentId);
                modal.find('input[name="timetable_id"]').val(timetableId);

                if (action === 'edit') {
                    modalTitle.text('Edit Syllabus for Rescheduled Class');
                    modal.data('is-prefilling', true);
                    let detailsUrl = "{{ route('api.timetable.details', ['timetable' => '__ID__']) }}"
                        .replace('__ID__', timetableId);

                    $.get(detailsUrl, function(response) {
                        const {
                            selection,
                            options
                        } = response;

                        modal.find('input[name="teacher_name"]').val(selection.teacher_name);
                        rescheduleTypeSelect.val(selection.class_type);
                        toggleRescheduleSections();

                        const isExam = ['மாற்றுத் தேர்வு', 'மாற்று ஆண்டுத் தேர்வு'].includes(
                            selection.class_type);

                        if (isExam) {
                            if (selection.question_paper_path) {
                                const fileUrl =
                                    `{{ asset('storage') }}/${selection.question_paper_path}`;
                                currentPaperDisplay.html(
                                    `<i class="fas fa-check-circle text-success"></i> A paper is already uploaded. Uploading a new one will replace it. <a href="${fileUrl}" target="_blank" class="fw-bold">View Current Paper</a><hr>`
                                    );
                                questionPaperInput.prop('required', false);
                            } else {
                                questionPaperInput.prop('required', true);
                            }
                        }

                        selection.categories.forEach(cat => cat && modal.find(
                            `#reschedule_cat_${cat}`).prop('checked', true).trigger(
                            'change'));

                        setTimeout(() => {
                            if (selection.stages?.stage_name.length > 0) {
                                const sel = accordion.find(
                                    'select[name="stages_stage_name[]"]');
                                sel.closest('.row').find(
                                    'select[name="stages_syllabus_name[]"]').data(
                                    'selected-value', selection.stages.syllabus_name
                                    );
                                populateSelect(sel, options.stages);
                                if (sel[0]?.choices) sel[0].choices.setChoiceByValue(
                                    selection.stages.stage_name);
                                sel.trigger('change');
                            }
                            if (selection.samacheer?.class_name.length > 0) {
                                const sel = accordion.find(
                                    'select[name="samacheer_class_name[]"]');
                                sel.closest('.row').find(
                                    'select[name="samacheer_subject_name[]"]').data(
                                    'selected-value', selection.samacheer
                                    .subject_name);
                                sel.closest('.row').find(
                                        'select[name="samacheer_syllabus_name[]"]')
                                    .data('selected-value', selection.samacheer
                                        .syllabus_name);
                                populateSelect(sel, options.samacheerClasses);
                                if (sel[0]?.choices) sel[0].choices.setChoiceByValue(
                                    selection.samacheer.class_name);
                                sel.trigger('change');
                            }
                            if (selection.sobl?.stage_name.length > 0) {
                                const sel = accordion.find(
                                    'select[name="sobl_stage_name[]"]');
                                sel.closest('.row').find(
                                    'select[name="sobl_syllabus_name[]"]').data(
                                    'selected-value', selection.sobl.syllabus_name);
                                populateSelect(sel, options.soblStages);
                                if (sel[0]?.choices) sel[0].choices.setChoiceByValue(
                                    selection.sobl.stage_name);
                                sel.trigger('change');
                            }
                            if (selection.library?.type_name.length > 0) {
                                const sel = accordion.find(
                                    'select[name="library_type_name[]"]');
                                sel.closest('.row').find(
                                    'select[name="library_book_name[]"]').data(
                                    'selected-value', selection.library.book_name);
                                populateSelect(sel, options.libraryTypes);
                                if (sel[0]?.choices) sel[0].choices.setChoiceByValue(
                                    selection.library.type_name);
                                sel.trigger('change');
                            }
                            modal.data('is-prefilling', false);
                        }, 250);

                    }).fail(() => {
                        alert('Failed to load syllabus details.');
                        modal.modal('hide');
                    });
                } else {
                    modalTitle.text('Assign Syllabus for Rescheduled Class');
                    modal.data('is-prefilling', false);

                    const rescheduleData = modal.data('reschedule-data');

                    if (rescheduleData) {
                        modal.find('input[name="original_timetable_id"]').val(rescheduleData
                            .original_timetable_id);
                        modal.find('input[name="student_id"]').val(rescheduleData.student_id);
                        modal.find('input[name="teacher_name"]').val(rescheduleData.teacher_name);
                        modal.find('input[name="t_date"]').val(rescheduleData.t_date);
                        modal.find('input[name="t_start_time"]').val(rescheduleData.t_start_time);
                        rescheduleTypeSelect.val(rescheduleData.class_type);
                    }

                    toggleRescheduleSections();
                }
            });
            // --- Event Listeners ---
            rescheduleTypeSelect.on('change', toggleRescheduleSections);

            modal.find('.syllabus-category-checkbox').on('change', function() {
                const category = $(this).val();
                if (this.checked) {
                    let templateHtml = templatesContainer.find(`#${category}-template-reschedule`)
                        .html();
                    if (category === 'sobl') templateHtml = templatesContainer.find(
                        '#stages-template-reschedule').html().replace(/stages/g, 'sobl').replace(
                        /Stages/g, 'SOBL');
                    accordion.append(templateHtml);
                    const newAccordionItem = accordion.find(`#accordion-item-${category}`);
                    newAccordionItem.find('select').each((_, el) => initializeChoices(el));

                    // This block now works correctly for 'assign'
                    if (!modal.data('is-prefilling')) {
                        const firstSelect = newAccordionItem.find('select').first();
                        let url = '';
                        if (category === 'stages') url = "{{ route('api.syllabus.stages') }}";
                        if (category === 'samacheer') url =
                            "{{ route('api.syllabus.samacheerClasses') }}";
                        if (category === 'sobl') url = "{{ route('api.syllabus.soblStages') }}";
                        if (category === 'library') url = "{{ route('api.syllabus.libraryTypes') }}";
                        if (url) $.get(url, data => populateSelect(firstSelect, data));
                    }
                } else {
                    accordion.find(`#accordion-item-${category}`).remove();
                }
            });


            accordion.on('change', 'select', function() {
                const select = $(this),
                    name = select.attr('name'),
                    selectedValues = select.val();
                if (!selectedValues || selectedValues.length === 0) return;

                function populateAndSet(targetSelector, data) {
                    const target = select.closest('.row').find(targetSelector);
                    populateSelect(target, data);
                    const storedVal = target.data('selected-value');
                    if (storedVal) {
                        target[0]?.choices.setChoiceByValue(storedVal);
                        target.removeData('selected-value').trigger('change');
                    }
                }
                if (name === 'stages_stage_name[]') $.get(
                    "{{ route('api.syllabus.syllabiForStage') }}", {
                        stage_name: selectedValues
                    }, data => populateAndSet('select[name="stages_syllabus_name[]"]', data));
                if (name === 'samacheer_class_name[]') $.get(
                    "{{ route('api.syllabus.subjectsForClass') }}", {
                        class_name: selectedValues
                    }, data => populateAndSet('select[name="samacheer_subject_name[]"]', data));
                if (name === 'samacheer_subject_name[]') $.get(
                    "{{ route('api.syllabus.syllabiForSubject') }}", {
                        class_name: select.closest('.row').find(
                            'select[name="samacheer_class_name[]"]').val(),
                        subject_name: selectedValues
                    }, data => populateAndSet('select[name="samacheer_syllabus_name[]"]', data));
                if (name === 'sobl_stage_name[]') $.get(
                    "{{ route('api.syllabus.syllabiForSoblStage') }}", {
                        stage_name: selectedValues
                    }, data => populateAndSet('select[name="sobl_syllabus_name[]"]', data));
                if (name === 'library_type_name[]') $.get("{{ route('api.syllabus.booksForType') }}", {
                    type: selectedValues
                }, data => populateAndSet('select[name="library_book_name[]"]', data));
            });


            // --- Form Submission ---
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const selectedType = rescheduleTypeSelect.val();
                const isExam = ['மாற்றுத் தேர்வு', 'மாற்று ஆண்டுத் தேர்வு'].includes(selectedType);

                let isValid = true;
                $('#reschedule-category-error').hide();
                questionPaperInput.removeClass('is-invalid');

                // 1. Syllabus is now ALWAYS required.
                if (modal.find('.syllabus-category-checkbox:checked').length === 0) {
                    $('#reschedule-category-error').show();
                    isValid = false;
                }

                // 2. Question paper is required ONLY for exams.
                if (isExam) {
                    // Check if input is required (handles edit case where a file already exists)
                    if (questionPaperInput.prop('required') && !questionPaperInput.val()) {
                        questionPaperInput.addClass('is-invalid');
                        isValid = false;
                    }
                }

                // Check standard Bootstrap validation and our custom flag
                if (!form.checkValidity() || !isValid) {
                    form.classList.add('was-validated');
                    return;
                }

                // --- AJAX Submission (No changes to this part) ---
                const submitButton = $(this).find('button[type="submit"]');
                const formData = new FormData(form);
                if (rescheduleTypeSelect.is(':disabled')) {
                    formData.set('class_type', rescheduleTypeSelect.val());
                }

                $.ajax({
                    url: "{{ route('timetable.reschedule.store') }}",
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: () => submitButton.prop('disabled', true).html(
                        '<span class="spinner-border spinner-border-sm"></span> Submitting...'
                    ),
                    success: (res) => {
                        alert(res.success);
                        modal.modal('hide');
                        location.reload();
                    },
                    error: (xhr) => {
                        alert(xhr.responseJSON?.message || 'An error occurred.');
                    },
                    complete: () => submitButton.prop('disabled', false).text(
                        'Submit Assignment')
                });
            });
        });
    }
</script>
