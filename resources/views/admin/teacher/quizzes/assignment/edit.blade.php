@extends('layouts.admin')

@section('content')
<style>
    .quiz-item { padding: 8px 5px; }
    .quiz-thumb { width: 40px; height: 40px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd; }
    .quiz-thumb-placeholder { width: 40px; height: 40px; background-color: #f0f0f0; border-radius: 4px; border: 1px solid #ddd; }

    #quizzes-list-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 15px;
    }

    .quiz-card {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 10px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s ease-in-out;
        position: relative; 
    }

    .quiz-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        border-color: #999;
    }

    .quiz-card.selected {
        border-color: #007bff; 
        background-color: #f0f8ff;
        box-shadow: 0 4px 12px rgba(0, 123, 255, 0.2);
    }

    .quiz-card-thumb {
        width: 75%;
        height: fit-content;
        object-fit: cover;
        border-radius: 6px;
        margin-bottom: 10px;
    }

    .quiz-card-title {
        font-size: 14px;
        font-weight: 500;
        color: #333;
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 2; 
        -webkit-box-orient: vertical;
        min-height: 40px; 
    }

    .quiz-card .quiz-checkbox {
        display: none;
    }

    .quiz-card.selected::after {
        content: '\f058'; 
        font-family: "Font Awesome 5 Solid"; 
        font-weight: 900;
        position: absolute;
        top: 10px;
        right: 10px;
        color: #007bff;
        font-size: 20px;
        background-color: white;
        border-radius: 50%;
    }
</style>

<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">Edit Quiz Assignment</h4>
        <ul class="breadcrumbs">
            <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('quiz-assignments.index') }}">Quiz Assignments</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item">Edit Assignment</li>
        </ul>
    </div>

    <div class="page-category">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h4 class="card-title">Assign Quiz for: {{ $quizAssignment->student->student_name ?? 'N/A' }}</h4>
                        <a href="{{ route('quiz-assignments.index') }}" class="btn btn-secondary btn-sm ms-auto"><i class="fas fa-arrow-left"></i> Back to List</a>
                    </div>
                </div>

                <form action="{{ route('quiz-assignments.update', $quizAssignment->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="card-body">
                        <div id="selected-quizzes-storage"></div>
                       

                        <h4 class="mb-3">Select Quizzes from Assigned Syllabus</h4>
                        <div class="list-group">
                            @if($timetable)
                                @if($timetable->stage->isNotEmpty())
                                    @foreach($timetable->stage as $syl)
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-0"><strong>Stage:</strong> {{ $syl->stage_name }} - {{ $syl->syllabus_name }}</h6>
                                            <small class="text-muted">Category: Stage Content</small>
                                        </div>
                                        <button type="button" class="btn btn-outline-primary btn-sm view-quizzes-btn"
                                                data-url="{{ route('quiz-assignments.getQuizzesForSyllabus', ['type' => 'stage', 'id' => $syl->id]) }}"
                                                data-title="Quizzes for Stage: {{ $syl->stage_name }} - {{ $syl->syllabus_name }}">
                                            <i class="fas fa-tasks"></i> View/Select Quizzes
                                        </button>
                                    </div>
                                    @endforeach
                                @endif

                                @if($timetable->samacheer->isNotEmpty())
                                    @foreach($timetable->samacheer as $syl)
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-0"><strong>Samacheer:</strong> {{ $syl->class_name }} - {{ $syl->subject_name }} - {{ $syl->syllabus_name }}</h6>
                                            <small class="text-muted">Category: Samacheer Material</small>
                                        </div>
                                        <button type="button" class="btn btn-outline-primary btn-sm view-quizzes-btn"
                                                data-url="{{ route('quiz-assignments.getQuizzesForSyllabus', ['type' => 'samacheer', 'id' => $syl->id]) }}"
                                                data-title="Quizzes for Samacheer: {{ $syl->class_name }} - {{ $syl->subject_name }}">
                                            <i class="fas fa-tasks"></i> View/Select Quizzes
                                        </button>
                                    </div>
                                    @endforeach
                                 @endif

                                @if($timetable->sobl->isNotEmpty())
                                    @foreach($timetable->sobl as $syl)
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-0"><strong>SOBL:</strong> {{ $syl->stage_name }} - {{ $syl->syllabus_name }}</h6>
                                            <small class="text-muted">Category: SOBL Material</small>
                                        </div>
                                        <button type="button" class="btn btn-outline-primary btn-sm view-quizzes-btn"
                                                data-url="{{ route('quiz-assignments.getQuizzesForSyllabus', ['type' => 'sobl', 'id' => $syl->id]) }}"
                                                data-title="Quizzes for SOBL: {{ $syl->stage_name }} - {{ $syl->syllabus_name }}">
                                            <i class="fas fa-tasks"></i> View/Select Quizzes
                                        </button>
                                    </div>
                                    @endforeach
                                @endif
                            @else
                                <div class="alert alert-warning text-center">No syllabus assigned to this student's timetable.</div>
                            @endif
                        </div>

                        <hr>
                         <div class="form-group">
                            <label for="remarks">Remarks</label>
                            <textarea class="form-control" id="remarks" name="remarks" rows="4">{{ old('remarks', $quizAssignment->remarks) }}</textarea>
                        </div>
                        
                    </div>

                    <div class="card-footer text-end">
                        <a href="{{ route('quiz-assignments.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- MODAL --}}
<div class="modal fade" id="quizzesModal" tabindex="-1" aria-labelledby="quizzesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="quizzesModalLabel">Select Quizzes</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="quizzes-list-container" style="max-height: 60vh; overflow-y: auto;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Done</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // 1. Define Base URLs
    const ASSET_BASE_URL = "{{ url('/storage/') }}";
    const QUIZ_BASE_URL  = "{{ url('/quiz/take') }}"; // Base URL for the quiz link

    const quizzesModal = new bootstrap.Modal(document.getElementById('quizzesModal'));
    let selectedQuizzes = new Set(@json($selectedQuizzes ?? []));

    function syncSelectedToForm() {
        $('#selected-quizzes-storage').empty();
        selectedQuizzes.forEach(id => {
            $('#selected-quizzes-storage').append(`<input type="hidden" name="quizzes[]" value="${id}">`);
        });
    }
    syncSelectedToForm();

    // 2. Event Listener: Handle Quiz Card Clicks
    $('#quizzes-list-container').on('click', '.quiz-card', function(event) {
        // If the user clicked the Image Link (<a>), let it open the new tab.
        // Don't toggle the checkbox.
        if ($(event.target).closest('a').length) {
            return;
        }

        // Otherwise, toggle the selection
        const card = $(this);
        const checkbox = card.find('.quiz-checkbox');
        checkbox.prop('checked', !checkbox.prop('checked')).trigger('change');
    });

    // 3. Handle Checkbox Changes (Visual selection state)
    $(document).on('change', '.quiz-checkbox', function() {
        const checkbox = $(this);
        const compositeId = checkbox.val();
        const card = checkbox.closest('.quiz-card');

        if (checkbox.prop('checked')) {
            selectedQuizzes.add(compositeId);
            card.addClass('selected');
        } else {
            selectedQuizzes.delete(compositeId);
            card.removeClass('selected');
        }
        syncSelectedToForm();
    });

    // 4. Load Quizzes via AJAX
    $('.view-quizzes-btn').on('click', function() {
        const url = $(this).data('url');
        const title = $(this).data('title');
        
        const listContainer = $('#quizzes-list-container');
        $('#quizzesModalLabel').text(title);
        listContainer.html('<div class="text-center p-5"><div class="spinner-border" role="status"></div></div>');
        quizzesModal.show();

        $.ajax({
            url: url,
            type: 'GET',
            success: function(response) {
                listContainer.empty();
                if (!response.quizzes || response.quizzes.length === 0) {
                    listContainer.html('<p class="text-muted text-center p-3">No quizzes found for this syllabus.</p>');
                    return;
                }
                let contentHtml = response.quizzes.map(quiz => buildQuizHtml(quiz)).join('');
                listContainer.html(contentHtml);
            },
            error: () => listContainer.html('<div class="alert alert-danger">Could not load quizzes.</div>')
        });
    });

    // 5. Build HTML for Quiz Card
    function buildQuizHtml(quiz) {
        const compositeId = `quiz-${quiz.id}`;
        const isChecked = selectedQuizzes.has(compositeId);
        const uniqueCheckboxId = `quiz_${compositeId}`;
        const selectedClass = isChecked ? 'selected' : '';

        const thumbUrl = quiz.thumb_image 
            ? `${ASSET_BASE_URL}/${quiz.thumb_image}`
            : 'https://via.placeholder.com/300x200.png?text=No+Image';

        // --- FIX HERE: Generate the correct URL dynamically ---
        const previewUrl = `${QUIZ_BASE_URL}/${quiz.id}`; 

        return `
        <div class="quiz-card ${selectedClass}">
            <input class="quiz-checkbox" type="checkbox" value="${compositeId}" id="${uniqueCheckboxId}" ${isChecked ? 'checked' : ''}>
            
            <!-- Link opens in new tab (target="_blank") -->
            <a href="${previewUrl}" target="_blank" title="Preview Quiz (Opens in new tab)">
                <img src="${thumbUrl}" class="quiz-card-thumb" alt="${quiz.quiz_title}">
            </a>
            
            <div class="quiz-card-title">${quiz.quiz_title}</div>
        </div>`;
    }
});
</script>
@endpush