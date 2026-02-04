<!-- CSS Libraries -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
<!-- FontAwesome for Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

<style>
    :root {
        --brand-color: #6366F1;
        --brand-hover: #4F46E5;
        --bg-surface: #F8FAFC;
        --border-subtle: #E2E8F0;
        --text-main: #334155;
        --text-light: #64748B;
        --step-connector: #CBD5E1;
    }

    /* --- Modal Structure Fixes --- */
    .modal-content {
        border: none;
        border-radius: 16px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        background-color: var(--bg-surface);
        overflow: visible !important;
        /* CRITICAL: Allows dropdown to spill out */
    }

    .modal-dialog {
        /* Ensure the dialog itself doesn't hide overflow */
        overflow: visible !important;
    }

    .modal-header {
        background: white;
        padding: 1.25rem 2rem;
        border-bottom: 1px solid var(--border-subtle);
        border-top-left-radius: 16px;
        border-top-right-radius: 16px;
    }

    .modal-title {
        font-weight: 800;
        color: #1E293B;
        font-size: 1.25rem;
    }

    .modal-body {
        padding: 2rem;
        background-color: var(--bg-surface);
        overflow: visible !important;
        /* CRITICAL: No scroll container here */
        min-height: 450px;
        /* Ensure space for content */
    }

    /* --- Control Bar --- */
    .control-bar {
        background: white;
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
        position: relative;
        z-index: 5;
        /* Lower than dropdowns */
    }

    /* --- Category Grid --- */
    .category-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .category-tile {
        position: relative;
    }

    .category-tile input {
        position: absolute;
        opacity: 0;
        cursor: pointer;
        height: 0;
        width: 0;
    }

    .tile-label {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: white;
        border: 2px solid var(--border-subtle);
        border-radius: 12px;
        padding: 1rem;
        cursor: pointer;
        transition: all 0.2s ease-in-out;
        height: 100%;
        color: var(--text-light);
    }

    .tile-icon {
        font-size: 1.5rem;
        margin-bottom: 0.5rem;
        color: #94A3B8;
        transition: color 0.2s;
    }

    .category-tile input:checked+.tile-label {
        border-color: var(--brand-color);
        background-color: #EEF2FF;
        color: var(--brand-color);
        transform: translateY(-2px);
        box-shadow: 0 4px 6px -1px rgba(99, 102, 241, 0.1);
    }

    .category-tile input:checked+.tile-label .tile-icon {
        color: var(--brand-color);
    }

    /* --- Accordion Fixes for Overflow --- */
    .accordion-item {
        background: white;
        border: 1px solid var(--border-subtle);
        border-radius: 12px !important;
        margin-bottom: 1.5rem;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        overflow: visible !important;
        /* Allow dropdown to escape */
    }

    .accordion-button {
        background: white !important;
        color: var(--text-main) !important;
        font-weight: 700;
        padding: 1rem 1.5rem;
        border-radius: 12px !important;
    }

    .accordion-button:not(.collapsed) {
        border-bottom: 1px solid var(--border-subtle);
        border-bottom-left-radius: 0 !important;
        border-bottom-right-radius: 0 !important;
        color: var(--brand-color) !important;
    }

    .accordion-collapse {
        overflow: visible !important;
    }

    .accordion-body {
        padding: 1.5rem;
        background-color: #fff;
        overflow: visible !important;
        border-bottom-left-radius: 12px;
        border-bottom-right-radius: 12px;
    }

    /* --- Flow Steps --- */
    .flow-container {
        display: flex;
        gap: 1rem;
        align-items: flex-start;
    }

    .flow-step {
        flex: 1;
        background: #F8FAFC;
        padding: 1rem;
        border-radius: 8px;
        border: 1px solid var(--border-subtle);
        position: relative;
        overflow: visible !important;
        /* Allow dropdown to escape */
    }

    @media (max-width: 768px) {
        .flow-container {
            flex-direction: column;
        }

        .flow-step {
            width: 100%;
        }

        .flow-arrow {
            display: none !important;
        }
    }

    .flow-arrow {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 80px;
        color: var(--step-connector);
        font-size: 1.2rem;
    }

    .step-badge {
        display: inline-block;
        background: var(--brand-color);
        color: white;
        font-size: 0.7rem;
        font-weight: 700;
        padding: 2px 6px;
        border-radius: 4px;
        margin-right: 6px;
        text-transform: uppercase;
    }

    .form-label {
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 0.5rem;
        display: block;
    }

    /* --- Choices.js Z-Index & Layout Fixes --- */
    .choices {
        overflow: visible;
        margin-bottom: 0;
    }

    .choices__inner {
        background-color: white !important;
        border: 1px solid #CBD5E1 !important;
        border-radius: 6px !important;
        min-height: 42px;
        z-index: 1;
    }

    /* The Dropdown Menu Itself */
    .choices__list--dropdown,
    .choices__list[aria-expanded] {
        z-index: 1060 !important;
        /* Above Bootstrap Modal (1055) */
        border: 1px solid var(--brand-color);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        margin-top: 4px;
        /* Allow width to expand if text is long */
        width: auto;
        min-width: 100%;
        max-width: 150%;
    }

    .choices__list--multiple .choices__item {
        background-color: #EEF2FF !important;
        border: 1px solid #818CF8 !important;
        color: var(--brand-color) !important;
        border-radius: 4px;
        white-space: normal;
        /* Fix for long text */
    }

    /* Footer */
    .modal-footer {
        background: white;
        padding: 1.5rem 2rem;
        border-top: 1px solid var(--border-subtle);
        border-bottom-left-radius: 16px;
        border-bottom-right-radius: 16px;
        z-index: 10;
        position: relative;
    }

    .btn-success {
        background-color: var(--brand-color);
        border-color: var(--brand-color);
        font-weight: 600;
        padding: 0.6rem 1.5rem;
        border-radius: 8px;
    }
</style>

<!-- REMOVED 'modal-dialog-scrollable' class to fix the clipping issue -->
<div class="modal fade" id="assignSyllabusModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="assignSyllabusModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="assignSyllabusModalLabel">Assignment Configuration</h5>
                    <div class="text-muted small">Manage syllabus mapping and teacher allocation</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="assignSyllabusForm" class="needs-validation" novalidate enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="timetable_id" name="timetable_id">
                    <input type="hidden" id="student_id" name="student_id">

                    <!-- 1. Top Control Bar -->
                    <div class="control-bar">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">வகுப்பு வகை <span class="text-danger">*</span></label>
                                <select class="form-select" name="class_type" required>
                                    <option value="வழக்கமான வகுப்பு" selected>வழக்கமான வகுப்பு (Regular Class)</option>
                                    <option value="சிறப்பு வகுப்பு">சிறப்பு வகுப்பு (Special Class)</option>
                                    <option value="தேர்வு">தேர்வு (Exam)</option>
                                    <option value="ஆண்டுத் தேர்வு">ஆண்டுத் தேர்வு (Annual Exam)</option>
                                </select>
                                <div class="invalid-feedback">Please select a class type.</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Assign Teacher <span class="text-danger">*</span></label>
                                <select class="form-select" name="teacher_name" required></select>
                                <div class="invalid-feedback">Please assign a teacher.</div>
                            </div>
                        </div>
                    </div>

                    <div id="syllabus-selection-wrapper">
                        <!-- 2. Syllabus Categories -->
                        <label class="form-label mb-3">Select Curriculum Categories</label>
                        <div class="category-grid">
                            @foreach (['stages' => 'Stages', 'samacheer' => 'Samacheer', 'sobl' => 'SOBL', 'library' =>
                            'Library'] as $value => $label)
                            <div class="category-tile">
                                <input class="syllabus-category-checkbox" type="checkbox" name="syllabus_categories[]"
                                    value="{{ $value }}" id="cat_{{ $value }}">
                                <label class="tile-label" for="cat_{{ $value }}">
                                    @if($value == 'stages') <i class="tile-icon fas fa-layer-group"></i>
                                    @elseif($value == 'samacheer') <i class="tile-icon fas fa-graduation-cap"></i>
                                    @elseif($value == 'sobl') <i class="tile-icon fas fa-cubes"></i>
                                    @else <i class="tile-icon fas fa-book-open"></i> @endif
                                    <span class="tile-text">{{ $label }}</span>
                                </label>
                            </div>
                            @endforeach
                        </div>
                        <div id="category-error" class="alert alert-danger py-2 small" style="display: none;">
                            <i class="fas fa-exclamation-triangle me-1"></i> Please select at least one category.
                        </div>

                        <!-- 3. Dynamic Fields -->
                        <div class="accordion mt-4" id="dynamic-syllabus-fields-accordion">
                            <!-- JS appends templates here -->
                        </div>
                    </div>

                    <!-- 4. Exam Paper Upload -->
                    <div class="row mt-4" id="question-paper-upload-section" style="display: none;">
                        <div class="col-12">
                            <div class="upload-box p-4 border rounded bg-light text-center">
                                <i class="fas fa-file-upload fa-2x text-warning mb-3"></i>
                                <h6 class="fw-bold text-dark">Exam Question Paper</h6>
                                <p class="text-muted small mb-3">Upload the required PDF/DOCX for this exam session.</p>
                                <span id="question-paper-status" class="d-block mb-2"></span>
                                <input type="file" class="form-control w-50 mx-auto" name="question_paper"
                                    id="question_paper">
                            </div>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light text-muted border" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success shadow-sm">
                        <i class="fas fa-check-circle me-1"></i> Confirm Assignment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- TEMPLATES -->
<div id="syllabus-templates" style="display: none;">
    <!-- STAGES TEMPLATE -->
    <div id="stages-template">
        <div class="accordion-item" id="accordion-item-stages">
            <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapse-stages">
                    <span class="badge bg-secondary me-2">ST</span> Stages Workflow
                </button>
            </h2>
            <div id="collapse-stages" class="accordion-collapse collapse show"
                data-bs-parent="#dynamic-syllabus-fields-accordion">
                <div class="accordion-body">
                    <div class="d-flex align-items-center gap-2 flex-wrap flex-md-nowrap flow-container">
                        <div class="flow-step">
                            <label class="form-label"><span class="step-badge">01</span> Stage Name</label>
                            <select class="form-select" name="stages_stage_name[]" multiple required></select>
                        </div>
                        <div class="flow-arrow"><i class="fas fa-chevron-right"></i></div>
                        <div class="flow-step">
                            <label class="form-label"><span class="step-badge">02</span> Syllabus</label>
                            <select class="form-select" name="stages_syllabus_name[]" multiple required></select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SAMACHEER TEMPLATE -->
    <div id="samacheer-template">
        <div class="accordion-item" id="accordion-item-samacheer">
            <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapse-samacheer">
                    <span class="badge bg-info text-dark me-2">SM</span> Samacheer Workflow
                </button>
            </h2>
            <div id="collapse-samacheer" class="accordion-collapse collapse show"
                data-bs-parent="#dynamic-syllabus-fields-accordion">
                <div class="accordion-body">
                    <div class="d-flex align-items-center gap-2 flex-wrap flex-md-nowrap flow-container">
                        <div class="flow-step">
                            <label class="form-label"><span class="step-badge">01</span> Class</label>
                            <select class="form-select" name="samacheer_class_name[]" multiple required></select>
                        </div>
                        <div class="flow-arrow"><i class="fas fa-chevron-right"></i></div>
                        <div class="flow-step">
                            <label class="form-label"><span class="step-badge">02</span> Subject</label>
                            <select class="form-select" name="samacheer_subject_name[]" multiple required></select>
                        </div>
                        <div class="flow-arrow"><i class="fas fa-chevron-right"></i></div>
                        <div class="flow-step">
                            <label class="form-label"><span class="step-badge">03</span> Syllabus</label>
                            <select class="form-select" name="samacheer_syllabus_name[]" multiple required></select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SOBL TEMPLATE -->
    <div id="sobl-template"></div>

    <!-- LIBRARY TEMPLATE -->
    <div id="library-template">
        <div class="accordion-item" id="accordion-item-library">
            <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapse-library">
                    <span class="badge bg-warning text-dark me-2">LB</span> Library Workflow
                </button>
            </h2>
            <div id="collapse-library" class="accordion-collapse collapse show"
                data-bs-parent="#dynamic-syllabus-fields-accordion">
                <div class="accordion-body">
                    <div class="d-flex align-items-center gap-2 flex-wrap flex-md-nowrap flow-container">
                        <div class="flow-step">
                            <label class="form-label"><span class="step-badge">Type</span> Book Category</label>
                            <select class="form-select" name="library_type_name[]" multiple required></select>
                        </div>
                        <div class="flow-arrow"><i class="fas fa-chevron-right"></i></div>
                        <div class="flow-step">
                            <label class="form-label"><span class="step-badge">Item</span> Book Name</label>
                            <select class="form-select" name="library_book_name[]" multiple required disabled></select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
<script>
    if (typeof window.assignSyllabusScriptLoaded === 'undefined') {
        window.assignSyllabusScriptLoaded = true;

        $(document).ready(function () {
            const modal = $('#assignSyllabusModal');
            const form = document.getElementById('assignSyllabusForm');
            const classTypeSelect = $('select[name="class_type"]');
            const questionUploadSection = $('#question-paper-upload-section');
            const questionPaperInput = $('#question_paper');
            const questionPaperStatus = $('#question-paper-status');
            const viewPaperLink = $('#view-question-paper-link');
            const syllabusWrapper = $('#syllabus-selection-wrapper');

            function initializeChoices(element) {
                if (element?.choices) element.choices.destroy();
                element.choices = new Choices(element, {
                    removeItemButton: true,
                    allowHTML: true,
                    placeholder: true,
                    placeholderValue: 'Select options...',
                    shouldSort: false,
                    position: 'bottom',
                    itemSelectText: '' // Clean UI
                });
            }

            function populateSelect(selectElement, data) {
                const element = selectElement[0];
                if (element?.choices) {
                    const choicesInstance = element.choices;
                    choicesInstance.clearStore();
                    choicesInstance.setChoices(data.map(item => ({
                        value: item,
                        label: item
                    })), 'value', 'label', false);
                    choicesInstance.enable();
                } else {
                    selectElement.empty().prop('disabled', false);
                    if (Array.isArray(data)) $.each(data, (i, v) => selectElement.append(new Option(v, v)));
                }
            }

            // ... (Rest of JS logic kept exactly as original) ...
            function fetchAndPopulateTeachers(studentId) {
                const select = $('select[name="teacher_name"]');
                const classType = classTypeSelect.val();
                select.prop('disabled', true).html('<option>Loading...</option>');
                let url = "{{ route('api.syllabus.teachersForStudent', ['student' => '__ID__']) }}".replace(
                    '__ID__', studentId);
                const urlWithParam = `${url}?class_type=${encodeURIComponent(classType)}`;

                return $.get(urlWithParam, function (data) {
                    select.empty().append(
                        '<option value="" selected disabled>Select a teacher...</option>');
                    if (data.all_teachers) {
                        $.each(data.all_teachers, (i, name) => select.append(
                            `<option value="${name}">${name}</option>`));
                    } else {
                        if (data.preferred) select.append(
                            `<option value="${data.preferred}">${data.preferred} (Preferred)</option>`
                        );
                        if (data.substitutes) data.substitutes.split(',').forEach(t => t.trim() &&
                            select.append(
                                `<option value="${t.trim()}">${t.trim()} (Substitute)</option>`));
                    }
                    select.prop('disabled', false);
                }).fail(() => select.empty().append('<option value="">Could not load teachers</option>')
                    .prop('disabled', true));
            }

            function updateUiForClassType() {
                const selectedType = classTypeSelect.val();
                const isExam = (selectedType === 'தேர்வு' || selectedType === 'ஆண்டுத் தேர்வு');
                const questionPaperExists = modal.data('question-paper-exists');
                const questionPaperPath = modal.data('question-paper-path');
                const requiredAsterisk = $('label[for="question_paper"] .text-danger');

                questionPaperStatus.find('.dynamic-status').remove();
                viewPaperLink.hide();
                questionPaperInput.prop('required', false);
                requiredAsterisk.hide();

                if (isExam) {
                    questionUploadSection.slideDown();
                    syllabusWrapper.slideDown();
                    if (questionPaperExists) {
                        questionPaperInput.prop('required', false);
                        requiredAsterisk.hide();
                        const statusText = $('<span>').addClass('dynamic-status').html(
                            '<i class="fas fa-check-circle text-success"></i> A paper is already uploaded. Uploading a new one will replace it. '
                        );
                        questionPaperStatus.prepend(statusText);
                        let storageUrl = "{{ Storage::url('__PATH__') }}".replace('__PATH__', questionPaperPath);
                        viewPaperLink.attr('href', storageUrl).show();
                    } else {
                        questionPaperInput.prop('required', true);
                        requiredAsterisk.show();
                    }
                } else {
                    questionUploadSection.slideUp();
                    syllabusWrapper.slideDown();
                }
            }

            modal.off('show.bs.modal').on('show.bs.modal', function (event) {
                const button = $(event.relatedTarget);
                const isEditMode = button.data('is-edit') === true;
                modal.data({
                    'is-edit-triggered': isEditMode,
                    'question-paper-exists': false,
                    'question-paper-path': ''
                });
                form.reset();
                form.classList.remove('was-validated');
                $('.syllabus-category-checkbox').prop('checked', false);
                $('#dynamic-syllabus-fields-accordion').html('');
                $('#category-error').hide();
                questionPaperStatus.find('.dynamic-status').remove();
                viewPaperLink.hide();

                const timetableId = button.data('timetable-id');
                const studentId = button.data('student-id');
                $('#timetable_id').val(timetableId);
                $('#student_id').val(studentId);

                const teacherSelect = $('select[name="teacher_name"]');
                classTypeSelect.prop('disabled', false).find("option[value='அறிமுக வகுப்பு']").remove();
                classTypeSelect.val('வழக்கமான வகுப்பு');

                let detailsUrl = "{{ route('api.timetable.details', ['timetable' => '__ID__']) }}"
                    .replace('__ID__', timetableId);
                teacherSelect.prop('disabled', true).html('<option>Loading details...</option>');

                $.get(detailsUrl, function (response) {
                    const { selection, options } = response;
                    modal.data('question-paper-exists', selection.question_paper_exists);
                    modal.data('question-paper-path', selection.question_paper_path);

                    if (selection.class_type === 'அறிமுக வகுப்பு') {
                        if (classTypeSelect.find("option[value='அறிமுக வகுப்பு']").length === 0) {
                            classTypeSelect.prepend('<option value="அறிமுக வகுப்பு">அறிமுக வகுப்பு (Trial Class)</option>');
                        }
                        classTypeSelect.val('அறிமுக வகுப்பு').prop('disabled', true);
                    } else {
                        classTypeSelect.val(selection.class_type || 'வழக்கமான வகுப்பு');
                    }

                    updateUiForClassType();

                    fetchAndPopulateTeachers(studentId).done(() => {
                        if (selection.teacher_name) {
                            if (teacherSelect.find(`option[value="${selection.teacher_name}"]`).length === 0) {
                                teacherSelect.append(new Option(selection.teacher_name, selection.teacher_name));
                            }
                            teacherSelect.val(selection.teacher_name);
                        }
                    });

                    if (isEditMode && selection.categories.length > 0) {
                        selection.categories.forEach(cat => cat && $(`#cat_${cat}`).prop('checked', true).trigger('change'));
                        setTimeout(() => {
                            if (selection.stages?.stage_name.length > 0) {
                                const sel = $('select[name="stages_stage_name[]"]');
                                sel.closest('.accordion-body').find('select[name="stages_syllabus_name[]"]').data('selected-value', selection.stages.syllabus_name);
                                populateSelect(sel, options.stages);
                                sel[0]?.choices.setChoiceByValue(selection.stages.stage_name);
                                sel.trigger('change');
                            }
                            if (selection.samacheer?.class_name.length > 0) {
                                const sel = $('select[name="samacheer_class_name[]"]');
                                const body = sel.closest('.accordion-body');
                                body.find('select[name="samacheer_subject_name[]"]').data('selected-value', selection.samacheer.subject_name);
                                body.find('select[name="samacheer_syllabus_name[]"]').data('selected-value', selection.samacheer.syllabus_name);
                                populateSelect(sel, options.samacheerClasses);
                                sel[0]?.choices.setChoiceByValue(selection.samacheer.class_name);
                                sel.trigger('change');
                            }
                            if (selection.sobl?.stage_name.length > 0) {
                                const sel = $('select[name="sobl_stage_name[]"]');
                                sel.closest('.accordion-body').find('select[name="sobl_syllabus_name[]"]').data('selected-value', selection.sobl.syllabus_name);
                                populateSelect(sel, options.soblStages);
                                sel[0]?.choices.setChoiceByValue(selection.sobl.stage_name);
                                sel.trigger('change');
                            }
                            if (selection.library?.type_name.length > 0) {
                                const sel = $('select[name="library_type_name[]"]');
                                sel.closest('.accordion-body').find('select[name="library_book_name[]"]').data('selected-value', selection.library.book_name);
                                populateSelect(sel, options.libraryTypes);
                                sel[0]?.choices.setChoiceByValue(selection.library.type_name);
                                sel.trigger('change');
                            }
                        }, 250);
                    }
                }).fail(() => alert('Failed to load details.'))
                    .always(() => modal.data('is-edit-triggered', false));
            });

            classTypeSelect.on('change', updateUiForClassType);

            $('.syllabus-category-checkbox').on('change', function () {
                const category = $(this).val();
                if (this.checked) {
                    let templateHtml = $(`#${category}-template`).html();
                    if (category === 'sobl') templateHtml = $('#stages-template').html().replace(/stages/g, 'sobl').replace(/Stages/g, 'SOBL');
                    $('#dynamic-syllabus-fields-accordion').append(templateHtml);
                    const newAccordionItem = $(`#accordion-item-${category}`);
                    newAccordionItem.find('select').each((_, el) => initializeChoices(el));

                    if (!modal.data('is-edit-triggered')) {
                        const firstSelect = newAccordionItem.find('select').first();
                        let url = '';
                        if (category === 'stages') url = "{{ route('api.syllabus.stages') }}";
                        if (category === 'samacheer') url = "{{ route('api.syllabus.samacheerClasses') }}";
                        if (category === 'sobl') url = "{{ route('api.syllabus.soblStages') }}";
                        if (category === 'library') url = "{{ route('api.syllabus.libraryTypes') }}";
                        if (url) $.get(url, data => populateSelect(firstSelect, data));
                    }
                } else {
                    $(`#accordion-item-${category}`).remove();
                }
            });

            $('#dynamic-syllabus-fields-accordion').on('change', 'select', function () {
                const select = $(this),
                    name = select.attr('name'),
                    selectedValues = select.val();
                if (!selectedValues || selectedValues.length === 0) return;

                function populateAndSet(targetSelector, data) {
                    const target = select.closest('.accordion-body').find(targetSelector);
                    populateSelect(target, data);
                    const storedVal = target.data('selected-value');
                    if (storedVal) {
                        target[0]?.choices.setChoiceByValue(storedVal);
                        target.removeData('selected-value').trigger('change');
                    }
                }

                if (name === 'stages_stage_name[]') $.get(
                    "{{ route('api.syllabus.syllabiForStage') }}", { stage_name: selectedValues }, data => populateAndSet('select[name="stages_syllabus_name[]"]', data));
                if (name === 'samacheer_class_name[]') $.get(
                    "{{ route('api.syllabus.subjectsForClass') }}", { class_name: selectedValues }, data => populateAndSet('select[name="samacheer_subject_name[]"]', data));
                if (name === 'samacheer_subject_name[]') $.get(
                    "{{ route('api.syllabus.syllabiForSubject') }}", {
                    class_name: select.closest('.accordion-body').find('select[name="samacheer_class_name[]"]').val(),
                    subject_name: selectedValues
                }, data => populateAndSet('select[name="samacheer_syllabus_name[]"]', data));
                if (name === 'sobl_stage_name[]') $.get(
                    "{{ route('api.syllabus.syllabiForSoblStage') }}", { stage_name: selectedValues }, data => populateAndSet('select[name="sobl_syllabus_name[]"]', data));
                if (name === 'library_type_name[]') $.get("{{ route('api.syllabus.booksForType') }}", { type: selectedValues }, data => populateAndSet('select[name="library_book_name[]"]', data));
            });

            $('#assignSyllabusForm').on('submit', function (e) {
                e.preventDefault();
                let isValid = true;
                const isExam = ['தேர்வு', 'ஆண்டுத் தேர்வு'].includes(classTypeSelect.val());

                if (!isExam && $('.syllabus-category-checkbox:checked').length === 0) {
                    $('#category-error').slideDown();
                    isValid = false;
                } else {
                    $('#category-error').slideUp();
                }

                if (!form.checkValidity()) {
                    e.stopPropagation();
                    isValid = false;
                }
                form.classList.add('was-validated');
                if (!isValid) return;

                const submitButton = $(this).find('button[type="submit"]');
                const isClassTypeDisabled = classTypeSelect.is(':disabled');
                if (isClassTypeDisabled) classTypeSelect.prop('disabled', false);
                const formData = new FormData(this);
                if (isClassTypeDisabled) classTypeSelect.prop('disabled', true);

                $.ajax({
                    url: "{{ route('teacher.syllabus.store') }}",
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: () => submitButton.prop('disabled', true).html(
                        '<span class="spinner-border spinner-border-sm"></span> Processing...'
                    ),
                    success: (res) => {
                        alert(res.success);
                        modal.modal('hide');
                        location.reload();
                    },
                    error: (xhr) => {
                        let msg = xhr.responseJSON?.message || 'An unknown error occurred.';
                        if (xhr.responseJSON?.errors) {
                            msg = Object.values(xhr.responseJSON.errors).flat().join('\n');
                        }
                        alert("Error:\n" + msg);
                    },
                    complete: () => {
                        submitButton.prop('disabled', false).html('<i class="fas fa-check-circle me-1"></i> Confirm Assignment');
                        if (isClassTypeDisabled) classTypeSelect.prop('disabled', true);
                    }
                });
            });
        });
    }
</script>