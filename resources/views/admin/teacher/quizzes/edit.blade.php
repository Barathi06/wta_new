@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Edit Quiz</h4>
            <ul class="breadcrumbs">
                <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('quizzes.index') }}">View Quiz</a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item">Edit Quiz</li>
            </ul>
        </div>
        <div class="page-category">
            <div class="container-fluid">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <h5 class="alert-heading">Validation Errors Found!</h5>
                        <p>Please review the fields below and correct the following issues:</p>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Editing Quiz: {{ $quiz->quiz_title }}</h4>
                            <a href="{{ route('quizzes.index') }}" class="btn btn-secondary btn-sm ms-auto"><i
                                    class="fas fa-arrow-left"></i> Back to List</a>
                        </div>
                    </div>
                    <form action="{{ route('quizzes.update', $quiz->id) }}" method="POST" id="editQuizForm"
                        enctype="multipart/form-data" class="needs-validation" novalidate>
                        @csrf
                        @method('PUT')
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">Quiz Details</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="mb-3">
                                            <label for="quiz_title" class="form-label">Quiz Title</label>
                                            <input type="text" name="quiz_title" id="quiz_title" class="form-control"
                                                value="{{ old('quiz_title', $quiz->quiz_title) }}" required>
                                            <div class="invalid-feedback">
                                                Please provide a quiz title.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="thumb_image" class="form-label">Update Quiz Thumb Image</label>
                                            <input type="file" class="form-control" name="thumb_image"
                                                id="thumb_image" accept="image/*">
                                            <small class="form-text text-muted">Leave blank to keep the current
                                                image.</small>
                                            @if ($quiz->thumb_image)
                                                <div class="mt-2">
                                                    <p class="mb-1"><small>Current Image:</small></p>
                                                    <img src="{{ asset('storage/' . $quiz->thumb_image) }}"
                                                        alt="Current Thumbnail" height="80" class="rounded">
                                                </div>
                                            @endif
                                            <div class="invalid-feedback">
                                                Please provide a valid image file.
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <input type="hidden" name="active_tab" id="active_tab"
                                    value="{{ old('active_tab', $selectedSyllabusType) }}">

                                <ul class="nav nav-tabs" id="categoryTab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link @if (old('active_tab', $selectedSyllabusType) == 'our_stages') active @endif"
                                            id="our-stages-tab" data-bs-toggle="tab" data-bs-target="#our-stages"
                                            type="button" role="tab" aria-selected="true">Our
                                            Stages</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link @if (old('active_tab', $selectedSyllabusType) == 'samacheer') active @endif"
                                            id="samacheer-tab" data-bs-toggle="tab" data-bs-target="#samacheer"
                                            type="button" role="tab" aria-selected="false">Samacheer</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link @if (old('active_tab', $selectedSyllabusType) == 'sobl') active @endif"
                                            id="sobl-tab" data-bs-toggle="tab" data-bs-target="#sobl" type="button"
                                            role="tab" aria-selected="false">SOBL</button>
                                    </li>
                                </ul>

                                <div class="tab-content pt-3" id="categoryTabContent">
                                    <div class="tab-pane fade @if (old('active_tab', $selectedSyllabusType) == 'our_stages') show active @endif"
                                        id="our-stages" role="tabpanel">
                                        @if ($quiz->quizzable_type == \App\Models\Admin\LearningCategory\OurSyllabus::class)
                                            <p class="text-info"><small>Currently assigned to:
                                                    <strong>{{ $quiz->quizzable->syllabus_name ?? 'N/A' }}</strong></small>
                                            </p>
                                        @endif
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label for="our_stage_name" class="form-label">Stage Name</label>
                                                <select id="our_stage_name" class="form-select">
                                                    <option value="">-- Select Stage --</option>
                                                    @foreach ($ourStages as $stage)
                                                        <option value="{{ $stage->name }}"
                                                            @if ($selectedSyllabusType == 'our_stages' && optional($quiz->quizzable)->stage_name == $stage->name) selected @endif>
                                                            {{ $stage->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="our_syllabus_id" class="form-label">Syllabus
                                                    Name</label>
                                                <select name="our_syllabus_id" id="our_syllabus_id"
                                                    class="form-select"
                                                    @if ($selectedSyllabusType != 'our_stages' || $ourSyllabi->isEmpty()) disabled @endif>
                                                    <option value="">-- Select Syllabus --</option>
                                                    @if ($selectedSyllabusType == 'our_stages')
                                                        @foreach ($ourSyllabi as $syllabus)
                                                            <option value="{{ $syllabus }}"
                                                                @if (optional($quiz->quizzable)->syllabus_name == $syllabus) selected @endif>
                                                                {{ $syllabus }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="our_sub_category" class="form-label">துணைப்
                                                    பிரிவு</label>
                                                <div class="input-group">
                                                    <select name="sub_category" id="our_sub_category"
                                                        class="form-select" disabled>
                                                        <option value="">-- Select --</option>
                                                    </select>
                                                    <button class="btn btn-secondary add-new-sub-btn"
                                                        type="button">+</button>
                                                </div>
                                                <div class="new-sub-category-div mt-2" style="display: none;">
                                                    <input type="text" name="new_sub_category"
                                                        class="form-control"
                                                        placeholder="புதிய துணைப் பிரிவின் பெயரை உள்ளிடவும்">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade @if (old('active_tab', $selectedSyllabusType) == 'samacheer') show active @endif"
                                        id="samacheer" role="tabpanel">
                                        @if ($quiz->quizzable_type == \App\Models\Admin\LearningCategory\SamacheerSyllabus::class)
                                            <p class="text-info"><small>Currently assigned to:
                                                    <strong>{{ $quiz->quizzable->syllabus_name ?? 'N/A' }}</strong></small>
                                            </p>
                                        @endif
                                        <div class="row">
                                            <div class="col-md-3 mb-3">
                                                <label for="samacheer_class_name" class="form-label">Class
                                                    Name</label>
                                                <select id="samacheer_class_name" class="form-select">
                                                    <option value="">-- Select Class --</option>
                                                    @foreach ($samacheerClasses as $class)
                                                        <option value="{{ $class->class_name }}"
                                                            @if ($selectedSyllabusType == 'samacheer' && optional($quiz->quizzable)->class_name == $class->class_name) selected @endif>
                                                            {{ $class->class_name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label for="samacheer_subject_name" class="form-label">Subject
                                                    Name</label>
                                                <select id="samacheer_subject_name" class="form-select"
                                                    @if ($selectedSyllabusType != 'samacheer' || $samacheerSubjects->isEmpty()) disabled @endif>
                                                    <option value="">-- Select Subject --</option>
                                                    @if ($selectedSyllabusType == 'samacheer')
                                                        @foreach ($samacheerSubjects as $subject)
                                                            <option value="{{ $subject }}"
                                                                @if (optional($quiz->quizzable)->subject_name == $subject) selected @endif>
                                                                {{ $subject }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label for="samacheer_syllabus_id" class="form-label">Syllabus
                                                    Name</label>
                                                <select name="samacheer_syllabus_id" id="samacheer_syllabus_id"
                                                    class="form-select"
                                                    @if ($selectedSyllabusType != 'samacheer' || $samacheerSyllabi->isEmpty()) disabled @endif>
                                                    <option value="">-- Select Syllabus --</option>
                                                    @if ($selectedSyllabusType == 'samacheer')
                                                        @foreach ($samacheerSyllabi as $syllabus)
                                                            <option value="{{ $syllabus }}"
                                                                @if (optional($quiz->quizzable)->syllabus_name == $syllabus) selected @endif>
                                                                {{ $syllabus }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label for="samacheer_sub_category" class="form-label">துணைப்
                                                    பிரிவு</label>
                                                <div class="input-group">
                                                    <select name="sub_category" id="samacheer_sub_category"
                                                        class="form-select" disabled>
                                                        <option value="">-- Select --</option>
                                                    </select>
                                                    <button class="btn btn-secondary add-new-sub-btn"
                                                        type="button">+</button>
                                                </div>
                                                <div class="new-sub-category-div mt-2" style="display: none;">
                                                    <input type="text" name="new_sub_category"
                                                        class="form-control"
                                                        placeholder="புதிய துணைப் பிரிவின் பெயரை உள்ளிடவும்">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade @if (old('active_tab', $selectedSyllabusType) == 'sobl') show active @endif"
                                        id="sobl" role="tabpanel">
                                        @if ($quiz->quizzable_type == \App\Models\Admin\LearningCategory\SoblSyllabus::class)
                                            <p class="text-info"><small>Currently assigned to:
                                                    <strong>{{ $quiz->quizzable->syllabus_name ?? 'N/A' }}</strong></small>
                                            </p>
                                        @endif
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label for="sobl_stage_name" class="form-label">Stage Name</label>
                                                <select id="sobl_stage_name" class="form-select">
                                                    <option value="">-- Select Stage --</option>
                                                    @foreach ($soblStages as $stage)
                                                        <option value="{{ $stage->stage_name }}"
                                                            @if ($selectedSyllabusType == 'sobl' && optional($quiz->quizzable)->stage_name == $stage->stage_name) selected @endif>
                                                            {{ $stage->stage_name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="sobl_syllabus_id" class="form-label">Syllabus
                                                    Name</label>
                                                <select name="sobl_syllabus_id" id="sobl_syllabus_id"
                                                    class="form-select"
                                                    @if ($selectedSyllabusType != 'sobl' || $soblSyllabi->isEmpty()) disabled @endif>
                                                    <option value="">-- Select Syllabus --</option>
                                                    @if ($selectedSyllabusType == 'sobl')
                                                        @foreach ($soblSyllabi as $syllabus)
                                                            <option value="{{ $syllabus }}"
                                                                @if (optional($quiz->quizzable)->syllabus_name == $syllabus) selected @endif>
                                                                {{ $syllabus }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="sobl_sub_category" class="form-label">Sub Category</label>
                                                <div class="input-group">
                                                    <select name="sub_category" id="sobl_sub_category"
                                                        class="form-select" disabled>
                                                        <option value="">-- Select --</option>
                                                    </select>
                                                    <button class="btn btn-secondary add-new-sub-btn"
                                                        type="button">+</button>
                                                </div>
                                                <div class="new-sub-category-div mt-2" style="display: none;">
                                                    <input type="text" name="new_sub_category"
                                                        class="form-control"
                                                        placeholder="Enter the name of the new subcategory">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Quiz Questions</h5>
                            </div>
                            <div class="card-body">
                                <div class="p-3 border rounded bg-light-subtle mb-4">
                                    <p class="fw-bold mb-2">Question Generator (to add new questions)</p>
                                    <div class="row align-items-end">
                                        <div class="col-md-5">
                                            <label for="q_type" class="form-label">Question Type</label>
                                            <select class="form-select" id="q_type">
                                                <option value="">---Select Quiz Type---</option>
                                                <option value="txt" @if ($lastQuestionType == 'txt') selected @endif
                                                    data-question="text" data-answer="text">Choose - Text & Text
                                                </option>
                                                <option value="img" @if ($lastQuestionType == 'img') selected @endif
                                                    data-question="image" data-answer="image">Choose - Image & Image
                                                </option>
                                                <option value="imgtxt"
                                                    @if ($lastQuestionType == 'imgtxt') selected @endif
                                                    data-question="image" data-answer="text">Choose - Image & Text
                                                </option>
                                                <option value="txtimg"
                                                    @if ($lastQuestionType == 'txtimg') selected @endif
                                                    data-question="text" data-answer="image">Choose - Text & Image
                                                </option>
                                                <option value="audtxt"
                                                    @if ($lastQuestionType == 'audtxt') selected @endif
                                                    data-question="audio" data-answer="text">Choose - Audio & Text
                                                </option>
                                                <option value="audimg"
                                                    @if ($lastQuestionType == 'audimg') selected @endif
                                                    data-question="audio" data-answer="image">Choose - Audio & Image
                                                </option>
                                                <option value="txtinput"
                                                    @if ($lastQuestionType == 'txtinput') selected @endif
                                                    data-question="text" data-answer="input">Input - Text & Text
                                                </option>
                                                <option value="imginput"
                                                    @if ($lastQuestionType == 'imginput') selected @endif
                                                    data-question="image" data-answer="input">Input - Image & Text
                                                </option>
                                                <option value="audinput"
                                                    @if ($lastQuestionType == 'audinput') selected @endif
                                                    data-question="audio" data-answer="input">Input - Audio & Text
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="num_questions" class="form-label">Number of Questions to
                                                Add</label>
                                            <input type="number" id="num_questions" class="form-control"
                                                min="1" max="50" value="1">
                                        </div>
                                        <div class="col-md-3">
                                            <button type="button" class="btn btn-primary w-100"
                                                id="generateQuestionsBtn">Add Questions</button>
                                        </div>
                                    </div>
                                </div>

                                <hr>
                                <h5 class="mb-3">Existing & New Questions</h5>

                                @php
                                    $all_questions = [];
                                    if (old('questions')) {
                                        $all_questions = old('questions');
                                    } elseif (isset($quiz)) {
                                        foreach ($quiz->questions as $q) {
                                            $options = [];
                                            $correct_index = null;
                                            $correct_input_answer = '';

                                            $isInputType = str_contains($q->q_type, 'input');
                                            if ($isInputType) {
                                                $correct_option = $q->options->firstWhere('is_correct', true);
                                                $correct_input_answer = $correct_option ? $correct_option->option_text : '';
                                                if ($correct_option) {
                                                    $options[] = ['id' => $correct_option->id];
                                                }
                                            } else {
                                                foreach ($q->options as $o_index => $opt) {
                                                    $options[] = [
                                                        'id' => $opt->id,
                                                        'text' => $opt->option_text,
                                                        'existing_image' => $opt->option_media_path,
                                                    ];
                                                    if ($opt->is_correct) {
                                                        $correct_index = (string) $o_index;
                                                    }
                                                }
                                            }

                                            $all_questions[] = [
                                                'id' => $q->id,
                                                'q_type' => $q->q_type,
                                                'question_text' => $q->question_text,
                                                'question_db_media' => $q->question_media_path,
                                                'level' => $q->level,
                                                'options' => $options,
                                                'is_correct' => $correct_index,
                                                'correct_answer_input' => $correct_input_answer,
                                            ];
                                        }
                                    }
                                @endphp

                                <div id="questions_container">
                                    @foreach ($all_questions as $q_index => $question)
                                        @php
                                            $q_type = $question['q_type'];
                                            $isInputType = str_contains($q_type, 'input');
                                        @endphp
                                        <div id="question-{{ $q_index }}"
                                            class="card mb-3 question-card">
                                            <div class="card-body">
                                                <div
                                                    class="d-flex justify-content-between align-items-center mb-2">
                                                    <h6 class="question-title-text fw-bold">Question
                                                        #<span>{{ $loop->iteration }}</span></h6>
                                                    <button type="button" class="btn-close" aria-label="Close"
                                                        title="Remove This Question"></button>
                                                </div>

                                                <input type="hidden" name="questions[{{ $q_index }}][id]"
                                                    value="{{ $question['id'] ?? '' }}">
                                                <input type="hidden" class="q_type_hidden"
                                                    name="questions[{{ $q_index }}][q_type]"
                                                    value="{{ $q_type }}">

                                                <div class="row">
                                                    <div class="col-md-9">
                                                        <div class="mb-3">
                                                            <label class="form-label">Question</label>

                                                            @php
                                                                $questionInputType = 'text';
                                                                if (str_starts_with($q_type, 'img')) {
                                                                    $questionInputType = 'image';
                                                                } elseif (str_starts_with($q_type, 'aud')) {
                                                                    $questionInputType = 'audio';
                                                                }
                                                            @endphp
                                                            <div class="question-input-text"
                                                                @if ($questionInputType !== 'text') style="display: none;" @endif>
                                                                <input type="text" class="form-control"
                                                                    name="questions[{{ $q_index }}][question_text]"
                                                                    value="{{ $question['question_text'] ?? '' }}">
                                                            </div>

                                                            <div class="question-input-image"
                                                                @if ($questionInputType !== 'image') style="display: none;" @endif>
                                                                @if (!empty($question['question_db_media']))
                                                                    <div
                                                                        class="media-preview-container mb-2">
                                                                        <img src="{{ asset('storage/' . $question['question_db_media']) }}"
                                                                            height="60" class="rounded me-2">
                                                                        <button type="button"
                                                                            class="btn btn-sm btn-outline-secondary change-media-btn">Change
                                                                            Image</button>
                                                                    </div>
                                                                @endif
                                                                <input type="file"
                                                                    class="form-control file-input @if (!empty($question['question_db_media'])) d-none @endif"
                                                                    name="questions[{{ $q_index }}][question_image]"
                                                                    accept="image/*">
                                                            </div>
                                                            <div class="question-input-audio"
                                                                @if ($questionInputType !== 'audio') style="display: none;" @endif>
                                                                @if (!empty($question['question_db_media']))
                                                                    <div
                                                                        class="media-preview-container mb-2">
                                                                        <audio controls class="me-2">
                                                                            <source
                                                                                src="{{ asset('storage/' . $question['question_db_media']) }}">
                                                                        </audio>
                                                                        <button type="button"
                                                                            class="btn btn-sm btn-outline-secondary change-media-btn">Change
                                                                            Audio</button>
                                                                    </div>
                                                                @endif
                                                                <input type="file"
                                                                    class="form-control file-input @if (!empty($question['question_db_media'])) d-none @endif"
                                                                    name="questions[{{ $q_index }}][question_audio]"
                                                                    accept="audio/*">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Level</label>
                                                            <select class="form-select"
                                                                name="questions[{{ $q_index }}][level]"
                                                                required>
                                                                <option value="easy"
                                                                    @if (($question['level'] ?? '') == 'easy') selected @endif>
                                                                    Easy
                                                                </option>
                                                                <option value="medium"
                                                                    @if (($question['level'] ?? 'medium') == 'medium') selected @endif>
                                                                    Medium</option>
                                                                <option value="hard"
                                                                    @if (($question['level'] ?? '') == 'hard') selected @endif>
                                                                    Hard
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div
                                                    class="d-flex justify-content-between align-items-center @if ($isInputType) d-none @endif">
                                                    <label class="form-label mb-0">Answers</label>
                                                    <button type="button"
                                                        class="btn btn-success btn-sm add-option-btn"
                                                        @if (isset($question['options']) && count($question['options']) >= 4) disabled @endif>+
                                                        Add
                                                        Option</button>
                                                </div>

                                                <div class="answer-options-multiple-choice"
                                                    @if ($isInputType) style="display: none;" @endif>
                                                    <div class="options-wrapper">
                                                        @if (!$isInputType && !empty($question['options']))
                                                            @foreach ($question['options'] as $o_index => $option)
                                                                <div class="input-group mb-2">
                                                                    <input type="hidden"
                                                                        name="questions[{{ $q_index }}][options][{{ $o_index }}][id]"
                                                                        value="{{ $option['id'] ?? '' }}">
                                                                    <div class="input-group-text">
                                                                        <input class="form-check-input mt-0"
                                                                            type="radio"
                                                                            value="{{ $o_index }}"
                                                                            name="questions[{{ $q_index }}][is_correct]"
                                                                            @if (isset($question['is_correct']) && $question['is_correct'] == $o_index) checked @endif
                                                                            required>
                                                                    </div>
                                                                    @php
                                                                        $answerType = 'text';
                                                                        if (in_array($q_type, ['img', 'txtimg', 'audimg'])) {
                                                                            $answerType = 'image';
                                                                        }
                                                                    @endphp
                                                                    <div class="answer-input-text w-75"
                                                                        @if ($answerType !== 'text') style="display:none;" @endif>
                                                                        <input type="text" class="form-control"
                                                                            name="questions[{{ $q_index }}][options][{{ $o_index }}][text]"
                                                                            value="{{ $option['text'] ?? '' }}">
                                                                    </div>
                                                                    <div class="answer-input-image"
                                                                        @if ($answerType !== 'image') style="display:none;" @else style="flex: 1 1 auto;" @endif>
                                                                        @if (!empty($option['existing_image']))
                                                                            <div
                                                                                class="media-preview-container d-flex align-items-center h-100">
                                                                                <img src="{{ asset('storage/' . $option['existing_image']) }}"
                                                                                    height="38"
                                                                                    class="rounded me-2">
                                                                                <button type="button"
                                                                                    class="btn btn-sm btn-link change-media-btn p-0">Change</button>
                                                                                <input type="hidden"
                                                                                    name="questions[{{ $q_index }}][options][{{ $o_index }}][existing_image]"
                                                                                    value="{{ $option['existing_image'] }}">
                                                                            </div>
                                                                        @endif
                                                                        <input type="file"
                                                                            class="form-control file-input @if (!empty($option['existing_image'])) d-none @endif"
                                                                            name="questions[{{ $q_index }}][options][{{ $o_index }}][image]"
                                                                            accept="image/*">
                                                                    </div>
                                                                    <button
                                                                        class="btn btn-outline-danger remove-option-btn"
                                                                        type="button"
                                                                        @if (count($question['options']) <= 2) style="display: none;" @endif>X</button>
                                                                </div>
                                                            @endforeach
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="answer-options-input"
                                                    @if (!$isInputType) style="display: none;" @endif>
                                                    <input type="hidden"
                                                        name="questions[{{ $q_index }}][options][0][id]"
                                                        value="{{ $question['options'][0]['id'] ?? '' }}">
                                                    <input type="text" class="form-control"
                                                        placeholder="Enter the correct answer"
                                                        name="questions[{{ $q_index }}][correct_answer_input]"
                                                        value="{{ $question['correct_answer_input'] ?? '' }}">
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="text-center mt-3">
                                    <button type="button" class="btn btn-secondary" id="addOneQuestionBtn">
                                        <i class="bi bi-plus-circle"></i> + Add Another Question
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer text-end">
                            <a href="{{ route('quizzes.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Update Quiz</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div id="question_template" class="card mb-3 question-card" style="display: none;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="question-title-text fw-bold">Question #<span></span></h6>
                    <button type="button" class="btn-close" aria-label="Close"
                        title="Remove This Question"></button>
                </div>
                <input type="hidden" class="q_type_hidden" name="questions[__INDEX__][q_type]">
                <div class="row">
                    <div class="col-md-9">
                        <div class="mb-3">
                            <label class="form-label">Question</label>
                            <div class="question-input-text">
                                <input type="text" class="form-control"
                                    name="questions[__INDEX__][question_text]">
                                <div class="invalid-feedback">Please enter the question text.</div>
                            </div>
                            <div class="question-input-image" style="display: none;">
                                <input type="file" class="form-control file-input"
                                    name="questions[__INDEX__][question_image]" accept="image/*">
                                <div class="invalid-feedback">Please select a valid image file.</div>
                            </div>
                            <div class="question-input-audio" style="display: none;">
                                <input type="file" class="form-control file-input"
                                    name="questions[__INDEX__][question_audio]" accept="audio/*">
                                <div class="invalid-feedback">Please select a valid audio file.</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="form-label">Level</label>
                            <select class="form-select" name="questions[__INDEX__][level]" required>
                                <option value="easy">Easy</option>
                                <option value="medium" selected>Medium</option>
                                <option value="hard">Hard</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <label class="form-label mb-0">Answers</label>
                    <button type="button" class="btn btn-success btn-sm add-option-btn">+ Add Option</button>
                </div>
                <div class="answer-options-multiple-choice">
                    <div class="options-wrapper"></div>
                </div>
                <div class="answer-options-input" style="display: none;">
                    <input type="text" class="form-control" placeholder="Enter the correct answer"
                        name="questions[__INDEX__][correct_answer_input]">
                    <div class="invalid-feedback">Please provide the correct answer.</div>
                </div>
            </div>
        </div>

        <div id="option_template" class="input-group mb-2" style="display: none;">
            <div class="input-group-text">
                <input class="form-check-input mt-0" type="radio" value="__OPTION_INDEX__"
                    name="questions[__QUESTION_INDEX__][is_correct]" required>
            </div>
            <div class="answer-input-text w-75">
                <input type="text" class="form-control"
                    name="questions[__QUESTION_INDEX__][options][__OPTION_INDEX__][text]">
                <div class="invalid-feedback">Please enter text for this option.</div>
            </div>
            <div class="answer-input-image" style="flex: 1 1 auto; display:none;">
                <input type="file" class="form-control file-input"
                    name="questions[__QUESTION_INDEX__][options][__OPTION_INDEX__][image]" accept="image/*">
                <div class="invalid-feedback">Please select an image for this option.</div>
            </div>
            <button class="btn btn-outline-danger remove-option-btn" type="button">X</button>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const activeTabInput = document.getElementById('active_tab');

                function manageFormInputs(activeTab) {
                    ['our', 'samacheer', 'sobl'].forEach(prefix => {
                        const syllabusSelect = document.getElementById(`${prefix}_syllabus_id`);
                        const subCategorySelect = document.getElementById(`${prefix}_sub_category`);
                        const newSubCategoryInput = subCategorySelect ? subCategorySelect.closest('.mb-3')
                            .querySelector('.new-sub-category-div input') : null;

                        if (syllabusSelect) {
                            syllabusSelect.name = `${prefix}_syllabus_id_disabled`;
                        }
                        if (subCategorySelect && newSubCategoryInput) {
                            subCategorySelect.name = 'sub_category_disabled';
                            newSubCategoryInput.name = 'new_sub_category_disabled';
                        }
                    });

                    let activePrefix = '';
                    if (activeTab === 'our_stages') activePrefix = 'our';
                    else if (activeTab === 'samacheer') activePrefix = 'samacheer';
                    else if (activeTab === 'sobl') activePrefix = 'sobl';

                    if (activePrefix) {
                        const syllabusSelect = document.getElementById(`${activePrefix}_syllabus_id`);
                        const subCategorySelect = document.getElementById(`${activePrefix}_sub_category`);
                        const newSubCategoryInput = subCategorySelect.closest('.mb-3').querySelector(
                            '.new-sub-category-div input');

                        syllabusSelect.name = `${activePrefix}_syllabus_id`;
                        subCategorySelect.name = 'sub_category';
                        newSubCategoryInput.name = 'new_sub_category';
                    }
                }

                document.querySelectorAll('button[data-bs-toggle="tab"]').forEach(tabEl => {
                    tabEl.addEventListener('shown.bs.tab', event => {
                        const targetId = event.target.getAttribute('data-bs-target');
                        if (targetId === '#our-stages') activeTabInput.value = 'our_stages';
                        else if (targetId === '#samacheer') activeTabInput.value = 'samacheer';
                        else if (targetId === '#sobl') activeTabInput.value = 'sobl';
                        manageFormInputs(activeTabInput.value);
                    });
                });

                manageFormInputs(activeTabInput.value);

                function populateDropdown(selectElement, data, selectedValue = null) {
                    let currentVal = selectElement.value;
                    selectElement.innerHTML = `<option value="">-- Select --</option>`;
                    if (data && Array.isArray(data) && data.length > 0) {
                        data.forEach(item => {
                            const option = document.createElement('option');
                            option.value = item;
                            option.textContent = item;
                            if (item === selectedValue || item === currentVal) {
                                option.selected = true;
                            }
                            selectElement.appendChild(option);
                        });
                        selectElement.disabled = false;
                    } else {
                        selectElement.disabled = true;
                    }
                }

                function setupSubCategoryFetch(syllabusSelect, subCategorySelect, urlBuilder) {
                    syllabusSelect.addEventListener('change', function() {
                        subCategorySelect.disabled = true;
                        subCategorySelect.innerHTML = '<option value="">-- Select --</option>';
                        const url = urlBuilder();
                        if (!url) return;
                        subCategorySelect.innerHTML = '<option value="">Loading...</option>';
                        fetch(url).then(response => {
                                if (!response.ok) {
                                    throw new Error('Network response was not ok');
                                }
                                return response.json();
                            })
                            .then(data => {
                                populateDropdown(subCategorySelect, data, "{{ old('sub_category', $quiz->sub_category) }}");
                            })
                            .catch(error => {
                                console.error('Fetch error:', error);
                                subCategorySelect.innerHTML =
                                    '<option value="">Failed to load</option>';
                                subCategorySelect.disabled = true;
                            });
                    });
                }

                const ourStageSelect = document.getElementById('our_stage_name');
                const ourSyllabusSelect = document.getElementById('our_syllabus_id');
                const ourSubCategorySelect = document.getElementById('our_sub_category');
                ourStageSelect.addEventListener('change', function() {
                    ourSyllabusSelect.disabled = true;
                    ourSyllabusSelect.innerHTML = '<option value="">Loading...</option>';
                    ourSubCategorySelect.disabled = true;
                    ourSubCategorySelect.innerHTML = '<option value="">-- Select --</option>';
                    if (!this.value) {
                        ourSyllabusSelect.innerHTML = '<option value="">-- Select Syllabus --</option>';
                        return;
                    }
                    fetch(`{{ route('api.syllabus.syllabiForStage') }}?stage_name[]=${encodeURIComponent(this.value)}`)
                        .then(response => response.json())
                        .then(data => {
                            populateDropdown(ourSyllabusSelect, data);
                        });
                });
                setupSubCategoryFetch(ourSyllabusSelect, ourSubCategorySelect, () => {
                    if (!ourStageSelect.value || !ourSyllabusSelect.value) return null;
                    let url = "{{ route('stage_contents.getSubCategories', ['stage_name' => '__stage__', 'syllabus_name' => '__syllabus__']) }}"
                        .replace('__stage__', encodeURIComponent(ourStageSelect.value))
                        .replace('__syllabus__', encodeURIComponent(ourSyllabusSelect.value));
                    return url;
                });

                const samacheerClassSelect = document.getElementById('samacheer_class_name');
                const samacheerSubjectSelect = document.getElementById('samacheer_subject_name');
                const samacheerSyllabusSelect = document.getElementById('samacheer_syllabus_id');
                const samacheerSubCategorySelect = document.getElementById('samacheer_sub_category');
                samacheerClassSelect.addEventListener('change', function() {
                    samacheerSubjectSelect.disabled = true;
                    samacheerSubjectSelect.innerHTML = '<option value="">Loading...</option>';
                    samacheerSyllabusSelect.disabled = true;
                    samacheerSyllabusSelect.innerHTML = '<option value="">-- Select Syllabus --</option>';
                    samacheerSubCategorySelect.disabled = true;
                    samacheerSubCategorySelect.innerHTML = '<option value="">-- Select --</option>';
                    if (!this.value) {
                        samacheerSubjectSelect.innerHTML = '<option value="">-- Select Subject --</option>';
                        return;
                    }
                    fetch(`{{ route('api.syllabus.subjectsForClass') }}?class_name[]=${encodeURIComponent(this.value)}`)
                        .then(response => response.json()).then(data => {
                            populateDropdown(samacheerSubjectSelect, data);
                        });
                });
                samacheerSubjectSelect.addEventListener('change', function() {
                    samacheerSyllabusSelect.disabled = true;
                    samacheerSyllabusSelect.innerHTML = '<option value="">Loading...</option>';
                    samacheerSubCategorySelect.disabled = true;
                    samacheerSubCategorySelect.innerHTML = '<option value="">-- Select --</option>';
                    const className = samacheerClassSelect.value;
                    if (!className || !this.value) {
                        samacheerSyllabusSelect.innerHTML = '<option value="">-- Select Syllabus --</option>';
                        return;
                    }
                    fetch(`{{ route('api.syllabus.syllabiForSubject') }}?class_name[]=${encodeURIComponent(className)}&subject_name[]=${encodeURIComponent(this.value)}`)
                        .then(response => response.json()).then(data => {
                            populateDropdown(samacheerSyllabusSelect, data);
                        });
                });
                setupSubCategoryFetch(samacheerSyllabusSelect, samacheerSubCategorySelect, () => {
                    if (!samacheerClassSelect.value || !samacheerSubjectSelect.value || !samacheerSyllabusSelect.value) return null;
                    let url = "{{ route('samacheer-materials.getSubCategories', ['class_name' => '__class__', 'subject_name' => '__subject__', 'syllabus_name' => '__syllabus__']) }}"
                        .replace('__class__', encodeURIComponent(samacheerClassSelect.value))
                        .replace('__subject__', encodeURIComponent(samacheerSubjectSelect.value))
                        .replace('__syllabus__', encodeURIComponent(samacheerSyllabusSelect.value));
                    return url;
                });
                
                const soblStageSelect = document.getElementById('sobl_stage_name');
                const soblSyllabusSelect = document.getElementById('sobl_syllabus_id');
                const soblSubCategorySelect = document.getElementById('sobl_sub_category');
                soblStageSelect.addEventListener('change', function() {
                    soblSyllabusSelect.disabled = true;
                    soblSyllabusSelect.innerHTML = '<option value="">Loading...</option>';
                    soblSubCategorySelect.disabled = true;
                    soblSubCategorySelect.innerHTML = '<option value="">-- Select --</option>';
                    if (!this.value) {
                        soblSyllabusSelect.innerHTML = '<option value="">-- Select Syllabus --</option>';
                        return;
                    }
                    fetch(`{{ route('api.syllabus.syllabiForSoblStage') }}?stage_name[]=${encodeURIComponent(this.value)}`)
                        .then(response => response.json()).then(data => {
                            populateDropdown(soblSyllabusSelect, data);
                        });
                });
                setupSubCategoryFetch(soblSyllabusSelect, soblSubCategorySelect, () => {
                    if (!soblStageSelect.value || !soblSyllabusSelect.value) return null;
                    let url = "{{ route('sobl-materials.getSubCategories', ['stage_name' => '__stage__', 'syllabus_name' => '__syllabus__']) }}"
                        .replace('__stage__', encodeURIComponent(soblStageSelect.value))
                        .replace('__syllabus__', encodeURIComponent(soblSyllabusSelect.value));
                    return url;
                });

                if (ourSyllabusSelect.value) { ourSyllabusSelect.dispatchEvent(new Event('change')); }
                if (samacheerSyllabusSelect.value) { samacheerSyllabusSelect.dispatchEvent(new Event('change')); }
                if (soblSyllabusSelect.value) { soblSyllabusSelect.dispatchEvent(new Event('change')); }

                document.querySelectorAll('.add-new-sub-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const parentDiv = this.closest('.mb-3');
                        const newSubDiv = parentDiv.querySelector('.new-sub-category-div');
                        newSubDiv.style.display = (newSubDiv.style.display === 'none' || !newSubDiv.style.display) ? 'block' : 'none';
                    });
                });

                const generateQuestionsBtn = document.getElementById('generateQuestionsBtn');
                const addOneQuestionBtn = document.getElementById('addOneQuestionBtn');
                const questionsContainer = document.getElementById('questions_container');
                const questionTemplate = document.getElementById('question_template');
                const optionTemplate = document.getElementById('option_template');
                const qTypeSelect = document.getElementById('q_type');
                let questionIndex = {{ count($all_questions) }};

                generateQuestionsBtn.addEventListener('click', function() {
                    const numQuestions = parseInt(document.getElementById('num_questions').value, 10);
                    const selectedType = qTypeSelect.value;
                    if (!selectedType) { alert('Please select a question type first.'); return; }
                    if (isNaN(numQuestions) || numQuestions < 1) { alert('Please enter a valid number of questions to add.'); return; }
                    for (let i = 0; i < numQuestions; i++) { addQuestion(selectedType); }
                });

                addOneQuestionBtn.addEventListener('click', function() {
                    const selectedType = qTypeSelect.value;
                    if (!selectedType) { alert('Please select a question type from the generator panel first.'); return; }
                    addQuestion(selectedType);
                });

                function addQuestion(selectedType) {
                    const selectedOption = qTypeSelect.options[qTypeSelect.selectedIndex];
                    const questionInputType = selectedOption.dataset.question;
                    const answerInputType = selectedOption.dataset.answer;
                    const newQuestion = questionTemplate.cloneNode(true);
                    newQuestion.style.display = 'block';
                    newQuestion.id = `question-${questionIndex}`;
                    newQuestion.innerHTML = newQuestion.innerHTML.replace(/__INDEX__/g, questionIndex);
                    newQuestion.querySelector('.question-title-text span').textContent = questionsContainer.children.length + 1;
                    newQuestion.querySelector('.q_type_hidden').value = selectedType;
                    configureQuestionInputs(newQuestion, questionInputType);
                    configureAnswerInputs(newQuestion, answerInputType, questionIndex);
                    questionsContainer.appendChild(newQuestion);
                    questionIndex++;
                }

                function configureQuestionInputs(questionElement, questionInputType) {
                    const qTextDiv = questionElement.querySelector('.question-input-text');
                    const qImageDiv = questionElement.querySelector('.question-input-image');
                    const qAudioDiv = questionElement.querySelector('.question-input-audio');
                    [qTextDiv, qImageDiv, qAudioDiv].forEach(div => div.style.display = 'none');
                    [qTextDiv, qImageDiv, qAudioDiv].forEach(div => div.querySelector('input').required = false);
                    if (questionInputType === 'text') { qTextDiv.style.display = 'block'; qTextDiv.querySelector('input').required = true; }
                    else if (questionInputType === 'image') { qImageDiv.style.display = 'block'; qImageDiv.querySelector('input').required = true; }
                    else if (questionInputType === 'audio') { qAudioDiv.style.display = 'block'; qAudioDiv.querySelector('input').required = true; }
                }

                function configureAnswerInputs(questionElement, answerInputType, qIndex) {
                    const ansMultipleChoice = questionElement.querySelector('.answer-options-multiple-choice');
                    const ansInputDiv = questionElement.querySelector('.answer-options-input');
                    const addOptionBtnParent = questionElement.querySelector('.d-flex.justify-content-between.align-items-center');
                    if (answerInputType === 'input') {
                        ansMultipleChoice.style.display = 'none'; ansInputDiv.style.display = 'block'; ansInputDiv.querySelector('input').required = true;
                        if (addOptionBtnParent) addOptionBtnParent.classList.add('d-none');
                    } else {
                        ansMultipleChoice.style.display = 'block'; ansInputDiv.style.display = 'none'; ansInputDiv.querySelector('input').required = false;
                        if (addOptionBtnParent) addOptionBtnParent.classList.remove('d-none');
                        addAnswerOption(questionElement, qIndex, answerInputType);
                        addAnswerOption(questionElement, qIndex, answerInputType);
                    }
                }

                function addAnswerOption(questionElement, qIndex, answerInputType) {
                    const optionsWrapper = questionElement.querySelector('.options-wrapper');
                    const optionCount = optionsWrapper.children.length;
                    if (optionCount >= 4) return;
                    const newOption = optionTemplate.cloneNode(true);
                    newOption.style.display = 'flex';
                    newOption.innerHTML = newOption.innerHTML.replace(/__QUESTION_INDEX__/g, qIndex).replace(/__OPTION_INDEX__/g, optionCount);
                    const ansTextDiv = newOption.querySelector('.answer-input-text');
                    const ansImageDiv = newOption.querySelector('.answer-input-image');
                    ansTextDiv.style.display = 'none'; ansImageDiv.style.display = 'none';
                    ansTextDiv.querySelector('input').required = false;
                    ansImageDiv.querySelector('input').required = false;
                    if (answerInputType === 'text') { ansTextDiv.style.display = 'block'; ansTextDiv.querySelector('input').required = true; }
                    else if (answerInputType === 'image') { ansImageDiv.style.display = 'block'; ansImageDiv.querySelector('input').required = true; }
                    optionsWrapper.appendChild(newOption);
                    if (optionCount === 0) { newOption.querySelector('.form-check-input').checked = true; }
                    updateOptionControls(questionElement);
                }

                function updateOptionControls(questionElement) {
                    const optionsWrapper = questionElement.querySelector('.options-wrapper');
                    const addBtn = questionElement.querySelector('.add-option-btn');
                    const removeBtns = optionsWrapper.querySelectorAll('.remove-option-btn');
                    const optionCount = optionsWrapper.children.length;
                    removeBtns.forEach(btn => btn.style.display = (optionCount > 2) ? 'inline-block' : 'none');
                    if (addBtn) addBtn.disabled = optionCount >= 4;
                }

                function updateQuestionNumbers() {
                    const allQuestions = questionsContainer.querySelectorAll('.question-card');
                    allQuestions.forEach((question, index) => { question.querySelector('.question-title-text span').textContent = index + 1; });
                }

                questionsContainer.addEventListener('click', function(e) {
                    const target = e.target;
                    if (target.classList.contains('change-media-btn')) {
                        const parentWrapper = target.closest('.question-input-image, .question-input-audio, .answer-input-image');
                        if (parentWrapper) {
                            const preview = parentWrapper.querySelector('.media-preview-container');
                            const input = parentWrapper.querySelector('.file-input');
                            if (preview) preview.classList.add('d-none');
                            if (input) input.classList.remove('d-none');
                        }
                    } else if (target.matches('.btn-close')) {
                        if (confirm('Are you sure you want to remove this question? This may delete it permanently upon saving.')) {
                            target.closest('.question-card').remove();
                            updateQuestionNumbers();
                        }
                    } else if (target.matches('.add-option-btn')) {
                        const questionCard = target.closest('.question-card');
                        const qIndexMatch = questionCard.innerHTML.match(/name="questions\[(\d+)\]/);
                        if (!qIndexMatch) return;
                        const qIndex = parseInt(qIndexMatch[1], 10);
                        const qType = questionCard.querySelector('.q_type_hidden').value;
                        const selectedOption = qTypeSelect.querySelector(`option[value="${qType}"]`);
                        const answerType = selectedOption.dataset.answer;
                        addAnswerOption(questionCard, qIndex, answerType);
                    } else if (target.matches('.remove-option-btn')) {
                        const questionCard = target.closest('.question-card');
                        target.closest('.input-group').remove();
                        updateOptionControls(questionCard);
                    }
                });

                const form = document.querySelector('.needs-validation');
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        </script>
    @endpush
@endsection