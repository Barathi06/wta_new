@extends('layouts.app')
@section('title', $quiz->quiz_title)

@section('content')

    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    

    <style>
        body {
            background: url("{{ asset('/frontend/quiz-page2.jpg') }}") no-repeat center center fixed;
            background-size: cover;
        }
    </style>

    <div class="container pt-3 mt-5">

        <div class="row mb-4 mt-4 pt-4 animate__animated animate__fadeInDown">
            <div class="col-12">
                <div class="quiz-header-card">
                    <div class="d-flex align-items-center justify-content-between position-relative" style="z-index: 2;">

                        <!-- Left Side: Title & Info -->
                        <div>
                            <!-- Title -->
                            <h2 class="quiz-title mb-2">
                                <i class="fas fa-shapes me-2 opacity-50"></i>
                                {{ $quiz->quiz_title }}
                            </h2>

                            <!-- Student Info Badge -->
                            <div class="student-badge">
                                <i class="fas fa-user-graduate me-2"></i>
                                <span>
                                    Hi,
                                    {{ Auth::guard('student')->check() ? Auth::guard('student')->user()->student_name : 'Guest' }}!
                                </span>

                                <!-- Date (If exists) -->
                                @if (request('class_date'))
                                    <div class="vr mx-3 bg-white opacity-50"></div>
                                    <i class="fas fa-calendar-day me-2"></i>
                                    <span>{{ \Carbon\Carbon::parse(request('class_date'))->format('M d, Y') }}</span>
                                @endif
                            </div>
                        </div>

                        <!-- Right Side: Question Counter (Box Style) -->
                        <div class="d-none d-md-block">
                            <div class="question-counter-box">
                                <span class="q-count-number">{{ $quiz->questions->count() }}</span>
                                <span class="q-count-label">Ques</span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <form id="quizForm">
            @csrf
            <input type="hidden" name="class_date" value="{{ request('class_date') }}">
            <input type="hidden" name="is_guest" value="{{ Auth::guard('student')->check() ? 0 : 1 }}">

            <div class="row">
                <div class="col-lg-3 d-none d-lg-block">
                    <div class="quiz-sidebar animate__animated animate__fadeInLeft">
                        <h5 class="fw-bold text-dark mb-4 ps-3">Your Progress</h5>
                        <div class="stepper-wrapper">
                            @foreach ($quiz->questions as $index => $question)
                                <div class="stepper-item {{ $index === 0 ? 'active' : '' }}"
                                    id="step-indicator-{{ $index }}">
                                    <div class="step-circle"></div>
                                    <div class="step-content">
                                        <h6>Question {{ $index + 1 }}</h6>
                                        <p class="text-truncate" style="max-width: 150px;">
                                            {{ Str::limit($question->question_text, 20) }}</p>
                                    </div>
                                </div>
                            @endforeach
                            <div class="stepper-item" id="step-indicator-finish">
                                <div class="step-circle" style="border-style: dashed;"></div>
                                <div class="step-content">
                                    <h6>Finish</h6>
                                    <p>View Result</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-9 col-md-12">
                    <div id="questions-container">
                        @foreach ($quiz->questions as $index => $question)
                            <div class="question-card shadow-sm animate__animated {{ $index === 0 ? 'active' : 'locked collapsed' }}"
                                id="q-card-{{ $index }}" data-index="{{ $index }}">

                                <div class="p-3 border-bottom d-flex justify-content-between align-items-center bg-light bg-opacity-25"
                                    onclick="focusQuestion({{ $index }})" style="cursor: pointer;">
                                    <h5 class="fw-bold m-0 text-dark">
                                        <span class="badge rounded-circle bg-white text-primary border me-2"
                                            style="width:30px; height:30px; display:inline-flex; align-items:center; justify-content:center;">{{ $index + 1 }}</span>
                                        {{ $question->question_text }}
                                    </h5>
                                    <div class="status-icon">
                                        @if ($index === 0)
                                            <span class="badge bg-secondary rounded-pill">Current</span>
                                        @else
                                            <i class="fas fa-lock text-muted" id="lock-icon-{{ $index }}"></i>
                                        @endif
                                    </div>
                                </div>

                                <div class="card-body p-4">
                                    @if ($question->question_media_path)
                                        @php $ext = strtolower(pathinfo($question->question_media_path, PATHINFO_EXTENSION)); @endphp
                                        <div class="q-media-container text-center mb-4" id="q-media-{{ $index }}">
                                            @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                                <img src="{{ asset('storage/' . $question->question_media_path) }}"
                                                    class="img-fluid" style="max-height: 150px;">
                                            @elseif(in_array($ext, ['wav', 'mp3', 'ogg']))
                                                <div class="d-inline-block p-3 border rounded bg-light">
                                                    <p class="mb-1 text-muted small fw-bold"><i
                                                            class="fas fa-volume-up"></i> Play Audio</p>
                                                    <audio controls class="w-100"
                                                        style="height: 45px; border-radius: 50px; border: 1px solid #e0e0e0; background-color: #f8f9fa; box-shadow: 0 3px 6px rgba(0,0,0,0.05); outline: none;">
                                                        <source
                                                            src="{{ asset('storage/' . $question->question_media_path) }}"
                                                            type="audio/{{ $ext }}">
                                                    </audio>
                                                </div>
                                            @elseif(in_array($ext, ['mp4', 'webm']))
                                                <video width="100%" controls class="rounded">
                                                    <source src="{{ asset('storage/' . $question->question_media_path) }}"
                                                        type="video/{{ $ext }}">
                                                </video>
                                            @endif
                                        </div>
                                    @endif

                                    @if ($question->q_type == 'txtinput' || $question->q_type == 'imginput' || $question->q_type == 'audinput')
                                        <div class="tamil-input-wrapper">
                                            <input type="text" name="answers[{{ $question->id }}]"
                                                class="form-control-quiz" id="text-input-{{ $index }}"
                                                placeholder="Type your answer here..." autocomplete="off"
                                                onkeyup="checkTextInput({{ $index }})">
                                            <button type="button" class="btn-keypad"
                                                onclick="openKeypad('text-input-{{ $index }}')">
                                                <i class="fas fa-keyboard"></i> Tamil
                                            </button>
                                        </div>

                                        @if ($question->options->first())
                                            <input type="hidden" id="correct-text-{{ $index }}"
                                                value="{{ $question->options->first()->option_text }}">
                                        @endif
                                    @else
                                        <div class="row g-3">
                                            @foreach ($question->options as $option)
                                                <div
                                                    class="col-12 {{ $option->option_media_path ? 'col-md-6' : 'col-md-6' }}">
                                                    <label class="option-label">
                                                        <input type="radio" name="answers[{{ $question->id }}]"
                                                            value="{{ $option->id }}" class="d-none option-input"
                                                            onchange="enableNextBtn({{ $index }})">
                                                        <div
                                                            class="option-box {{ $option->option_media_path ? 'has-media' : '' }}">
                                                            <div
                                                                class="opt-inner-content w-100 d-flex align-items-center {{ $option->option_media_path ? 'flex-column text-center' : '' }}">
                                                                @if ($option->option_media_path)
                                                                    <img src="{{ asset('storage/' . $option->option_media_path) }}"
                                                                        class="option-media-img mb-2">
                                                                @endif
                                                                <div class="fw-bold text-dark w-100">
                                                                    {{ $option->option_text }}</div>
                                                            </div>
                                                        </div>
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif

                                    <div class="mt-4 d-flex justify-content-end border-top pt-4">
                                        @if ($index < $quiz->questions->count() - 1)
                                            <button type="button"
                                                class="btn btn-outline-custom rounded-pill px-5 py-2 btn-next-q"
                                                id="btn-next-{{ $index }}"
                                                onclick="goToNextQuestion({{ $index }})" disabled>
                                                Next Question <i class="fas fa-chevron-down ms-2 small"></i>
                                            </button>
                                        @else
                                            <button type="button"
                                                class="btn btn-outline-custom btn-outline-submit rounded-pill px-5 py-2 btn-submit-q"
                                                id="btn-submit-quiz" onclick="submitQuiz()" disabled>
                                                Submit Quiz <i class="fas fa-check-circle ms-2"></i>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div id="tamilKeypadModal">
        <div class="keypad-header">
            <h6 class="fw-bold m-0 text-primary">Tamil Keypad</h6>
            <button type="button" class="btn-close" onclick="closeKeypad()"></button>
        </div>
        <div class="keypad-grid" id="tamil-keys">
            <div class="key-btn" onclick="insertChar('அ')">அ</div>
            <div class="key-btn" onclick="insertChar('ஆ')">ஆ</div>
            <div class="key-btn" onclick="insertChar('இ')">இ</div>
            <div class="key-btn" onclick="insertChar('ஈ')">ஈ</div>
            <div class="key-btn" onclick="insertChar('உ')">உ</div>
            <div class="key-btn" onclick="insertChar('ஊ')">ஊ</div>
            <div class="key-btn" onclick="insertChar('எ')">எ</div>
            <div class="key-btn" onclick="insertChar('ஏ')">ஏ</div>
            <div class="key-btn" onclick="insertChar('ஐ')">ஐ</div>
            <div class="key-btn" onclick="insertChar('ஒ')">ஒ</div>
            <div class="key-btn" onclick="insertChar('ஓ')">ஓ</div>
            <div class="key-btn" onclick="insertChar('ஔ')">ஔ</div>
            <div class="key-btn" onclick="insertChar('ஃ')">ஃ</div>
            <div class="key-btn" onclick="insertChar('க')">க</div>
            <div class="key-btn" onclick="insertChar('ங')">ங</div>
            <div class="key-btn" onclick="insertChar('ச')">ச</div>
            <div class="key-btn" onclick="insertChar('ஞ')">ஞ</div>
            <div class="key-btn" onclick="insertChar('ட')">ட</div>
            <div class="key-btn" onclick="insertChar('ண')">ண</div>
            <div class="key-btn" onclick="insertChar('த')">த</div>
            <div class="key-btn" onclick="insertChar('ந')">ந</div>
            <div class="key-btn" onclick="insertChar('ப')">ப</div>
            <div class="key-btn" onclick="insertChar('ம')">ம</div>
            <div class="key-btn" onclick="insertChar('ய')">ய</div>
            <div class="key-btn" onclick="insertChar('ர')">ர</div>
            <div class="key-btn" onclick="insertChar('ல')">ல</div>
            <div class="key-btn" onclick="insertChar('வ')">வ</div>
            <div class="key-btn" onclick="insertChar('ழ')">ழ</div>
            <div class="key-btn" onclick="insertChar('ள')">ள</div>
            <div class="key-btn" onclick="insertChar('ற')">ற</div>
            <div class="key-btn" onclick="insertChar('ன')">ன</div>
            <div class="key-btn" onclick="insertChar('ஜ')">ஜ</div>
            <div class="key-btn" onclick="insertChar('ஷ')">ஷ</div>
            <div class="key-btn" onclick="insertChar('ஸ')">ஸ</div>
            <div class="key-btn" onclick="insertChar('ஹ')">ஹ</div>
            <div class="key-btn" onclick="insertChar('ா')">ா</div>
            <div class="key-btn" onclick="insertChar('ி')">ி</div>
            <div class="key-btn" onclick="insertChar('ீ')">ீ</div>
            <div class="key-btn" onclick="insertChar('ு')">ு</div>
            <div class="key-btn" onclick="insertChar('ூ')">ூ</div>
            <div class="key-btn" onclick="insertChar('ெ')">ெ</div>
            <div class="key-btn" onclick="insertChar('ே')">ே</div>
            <div class="key-btn" onclick="insertChar('ை')">ை</div>
            <div class="key-btn" onclick="insertChar('ொ')">ொ</div>
            <div class="key-btn" onclick="insertChar('ோ')">ோ</div>
            <div class="key-btn" onclick="insertChar('ௌ')">ௌ</div>
            <div class="key-btn" onclick="insertChar('்')">்</div>
            <div class="key-btn" style="grid-column: span 2; background:#f8d7da" onclick="deleteChar()"><i
                    class="fas fa-backspace"></i></div>
            <div class="key-btn" style="grid-column: span 2;" onclick="insertChar(' ')">Space</div>
        </div>
    </div>

    <div class="modal fade" id="resultModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 border-0 overflow-hidden">
                <div class="modal-header border-0 text-white justify-content-center py-4"
                    style="background: linear-gradient(135deg, var(--primary), #26a69a);">
                    <h3 class="modal-title fw-bold">Quiz Complete!</h3>
                </div>

                <div class="modal-body text-center p-5">
                    <div class="mb-3">
                        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" width="100"
                            class="animate__animated animate__bounceIn">
                    </div>

                    <h6 class="text-uppercase text-muted fw-bold ls-1">Your Score</h6>
                    <h1 class="display-3 fw-bold mb-0" style="color: var(--dark);">
                        <span id="score-display">0</span><span
                            class="fs-4 text-muted">/{{ $quiz->questions->count() }}</span>
                    </h1>

                    <div class="star-rating my-3" id="star-container">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                            class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>

                    <p class="lead text-muted mb-4" id="feedback-text">Calculating result...</p>

                    <div class="row g-3 justify-content-center">
                        <div class="col-md-5">
                            <button class="btn btn-outline-success w-100 rounded-pill py-2 fw-bold"
                                onclick="openAnswerSheetModal()">
                                <i class="fas fa-key me-2"></i> Correct Answer Key
                            </button>
                        </div>
                    </div>

                    <div class="text-center mt-5 mb-5 d-print-none">
                        <a href="{{ url()->previous() }}" class="btn btn-back shadow">
                            <i class="fas fa-arrow-left me-2"></i> Go Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalAnswerSheet" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content rounded-4 border-0">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold text-danger"><i class="fas fa-file-signature me-2"></i> Your Answer
                        Sheet</h5>
                    <button type="button" class="btn-close" data-bs-target="#resultModal"
                        data-bs-toggle="modal"></button>
                </div>
                <div class="modal-body bg-light-subtle" id="answer-sheet-body"></div>
                <div class="modal-footer">
                    <button class="btn btn-secondary rounded-pill" data-bs-target="#resultModal"
                        data-bs-toggle="modal">Back to Result</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalAnswerKey" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content rounded-4 border-0">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold text-success"><i class="fas fa-check-circle me-2"></i> Correct Answer
                        Key</h5>
                    <button type="button" class="btn-close" data-bs-target="#resultModal"
                        data-bs-toggle="modal"></button>
                </div>
                <div class="modal-body bg-light-subtle" id="answer-key-body"></div>
                <div class="modal-footer">
                    <button class="btn btn-secondary rounded-pill" data-bs-target="#resultModal"
                        data-bs-toggle="modal">Back to Result</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const totalQuestions = {{ $quiz->questions->count() }};
        let quizResultsData = null;
        let activeInputId = null;
        let maxReachedIndex = 0;

        function openKeypad(inputId) {
            activeInputId = inputId;
            document.getElementById('tamilKeypadModal').classList.add('show');
            document.body.style.paddingBottom = "300px";
        }

        function closeKeypad() {
            document.getElementById('tamilKeypadModal').classList.remove('show');
            activeInputId = null;
            document.body.style.paddingBottom = "0";
        }

        function insertChar(char) {
            if (!activeInputId) return;
            const input = document.getElementById(activeInputId);
            const start = input.selectionStart;
            const end = input.selectionEnd;
            const text = input.value;
            input.value = text.substring(0, start) + char + text.substring(end);
            input.focus();
            input.selectionStart = input.selectionEnd = start + 1;
            const index = parseInt(activeInputId.replace('text-input-', ''));
            checkTextInput(index);
        }

        function deleteChar() {
            if (!activeInputId) return;
            const input = document.getElementById(activeInputId);
            const start = input.selectionStart;
            if (start > 0) {
                const text = input.value;
                input.value = text.substring(0, start - 1) + text.substring(start);
                input.focus();
                input.selectionStart = input.selectionEnd = start - 1;
                const index = parseInt(activeInputId.replace('text-input-', ''));
                checkTextInput(index);
            }
        }

        function enableNextBtn(index) {
            const btn = (index < totalQuestions - 1) ? document.getElementById(`btn-next-${index}`) : document
                .getElementById(`btn-submit-quiz`);
            if (btn) btn.disabled = false;
        }

        function checkTextInput(index) {
            const input = document.getElementById(`text-input-${index}`);
            const btn = (index < totalQuestions - 1) ? document.getElementById(`btn-next-${index}`) : document
                .getElementById(`btn-submit-quiz`);
            if (input.value.trim().length > 0) {
                if (btn) btn.disabled = false;
            } else {
                if (btn) btn.disabled = true;
            }
        }

        function goToNextQuestion(currentIndex) {
            const nextIndex = currentIndex + 1;
            if (nextIndex > maxReachedIndex) maxReachedIndex = nextIndex;

            document.getElementById(`step-indicator-${currentIndex}`).classList.replace('active', 'completed');
            if (document.getElementById(`step-indicator-${nextIndex}`)) {
                document.getElementById(`step-indicator-${nextIndex}`).classList.add('active');
            }

            const currentCard = document.getElementById(`q-card-${currentIndex}`);
            currentCard.classList.remove('active');
            currentCard.classList.add('collapsed', 'completed');
            currentCard.querySelector('.status-icon').innerHTML = '<i class="fas fa-check-circle text-success"></i>';

            const nextCard = document.getElementById(`q-card-${nextIndex}`);
            if (nextCard) {
                nextCard.classList.remove('locked', 'collapsed');
                nextCard.classList.add('active', 'animate__pulse');
                setTimeout(() => nextCard.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                }), 300);
            }
        }

        function focusQuestion(index) {
            const allCards = document.querySelectorAll('.question-card');

            allCards.forEach(card => {
                if (card.classList.contains('active')) {
                    card.classList.remove('active');
                    card.classList.add('collapsed');
                }
            });

            const targetCard = document.getElementById(`q-card-${index}`);
            if (targetCard) {
                targetCard.classList.remove('collapsed');
                targetCard.classList.add('active');
                setTimeout(() => targetCard.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                }), 300);
            }
        }

        function submitQuiz() {
            const btn = document.getElementById('btn-submit-quiz');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            btn.disabled = true;

            const formData = new FormData(document.getElementById('quizForm'));
            @if (isset($assignment) && $assignment)
                formData.append('assignment_id', '{{ $assignment->id }}');
            @endif

            fetch("{{ route('student.quiz.submit', $quiz->id) }}", {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById(`step-indicator-${totalQuestions-1}`).classList.add('completed');
                        document.getElementById('step-indicator-finish').classList.add('completed', 'active');
                        quizResultsData = data;
                        showResultModal(data);
                    } else {
                        alert('Error: ' + data.message);
                        btn.disabled = false;
                        btn.innerText = 'Submit Quiz';
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert('Something went wrong.');
                    btn.disabled = false;
                });
        }

        function showResultModal(data) {
            const modal = new bootstrap.Modal(document.getElementById('resultModal'));
            modal.show();

            document.getElementById('score-display').innerText = data.score;
            const percent = (data.score / totalQuestions) * 100;

            let msg = percent >= 80 ? "Outstanding Performance! 🏆" : (percent >= 60 ? "Good Job! Keep it up! 🌟" :
                "Nice try! Review your answers. 💪");
            document.getElementById('feedback-text').innerText = msg;

            const stars = document.querySelectorAll('#star-container i');
            const starCount = Math.round((percent / 100) * 5);
            stars.forEach((star, i) => {
                star.classList.remove('active');
                setTimeout(() => {
                    if (i < starCount) star.classList.add('active');
                }, i * 150);
            });

            if (percent >= 50) {
                confetti({
                    particleCount: 150,
                    spread: 70,
                    origin: {
                        y: 0.6
                    },
                    zIndex: 2000
                });
            }
        }

        function openAnswerSheetModal() {
            if (!quizResultsData) return;
            document.getElementById('answer-sheet-body').innerHTML = generateHTML(quizResultsData.results, 'sheet');
            bootstrap.Modal.getInstance(document.getElementById('resultModal')).hide();
            new bootstrap.Modal(document.getElementById('modalAnswerSheet')).show();
        }

        function openAnswerKeyModal() {
            if (!quizResultsData) return;
            document.getElementById('answer-key-body').innerHTML = generateHTML(quizResultsData.results, 'key');
            bootstrap.Modal.getInstance(document.getElementById('resultModal')).hide();
            new bootstrap.Modal(document.getElementById('modalAnswerKey')).show();
        }

        function generateHTML(results, type) {
            let html = '';

            results.forEach((res, index) => {
                const h5El = document.querySelector(`#q-card-${index} h5`);
                const h5Clone = h5El.cloneNode(true);
                const badge = h5Clone.querySelector('.badge');
                if (badge) badge.remove();
                const originalTitle = h5Clone.innerText.trim();

                const mediaContainer = document.getElementById(`q-media-${index}`);
                const mediaHTML = mediaContainer ? mediaContainer.innerHTML : '';

                let optionsHtml = '';
                let cardStatus = '';

                const textInput = document.getElementById(`text-input-${index}`);

                if (textInput) {
                    const userTyped = textInput.value.trim();
                    const correctText = document.getElementById(`correct-text-${index}`).value.trim();
                    const isCorrect = userTyped.toLowerCase() === correctText.toLowerCase();

                    if (type === 'sheet') {
                        cardStatus = isCorrect ? 'correct' : 'wrong';

                        let badgeHtml = isCorrect ?
                            '<span class="status-badge bg-success text-white"><i class="fas fa-check"></i></span>' :
                            '<span class="status-badge bg-danger text-white"><i class="fas fa-times"></i></span>';

                        optionsHtml += `
                        <div class="review-option ${isCorrect ? 'user-correct' : 'user-wrong'}">
                            <div class="opt-content"><strong>Your Answer:</strong> ${userTyped}</div>
                            ${badgeHtml}
                        </div>
                    `;

                        if (!isCorrect) {
                            optionsHtml += `
                            <div class="review-option actual-correct">
                                <div class="opt-content"><strong>Correct Answer:</strong> ${correctText}</div>
                                <span class="status-badge bg-success text-white"><i class="fas fa-check"></i></span>
                            </div>
                        `;
                        }
                    } else {
                        optionsHtml += `
                        <div class="review-option actual-correct">
                            <div class="opt-content"><strong>Answer:</strong> ${correctText}</div>
                            <span class="status-badge bg-success text-white"><i class="fas fa-check"></i></span>
                        </div>
                    `;
                    }
                } else {
                    const inputElements = document.querySelectorAll(`input[name="answers[${res.question_id}]"]`);
                    inputElements.forEach(input => {
                        const optId = parseInt(input.value);
                        const userSelId = parseInt(res.user_selected_id);
                        const correctId = parseInt(res.correct_option_id);
                        const originalOptContent = input.closest('label').querySelector(
                            '.opt-inner-content').innerHTML;

                        let optionClass = '';
                        let badgeHtml = '';

                        if (type === 'sheet') {
                            if (optId === userSelId) {
                                if (optId === correctId) {
                                    optionClass = 'user-correct';
                                    badgeHtml =
                                        '<span class="status-badge bg-success text-white"><i class="fas fa-check"></i></span>';
                                } else {
                                    optionClass = 'user-wrong';
                                    badgeHtml =
                                        '<span class="status-badge bg-danger text-white"><i class="fas fa-times"></i></span>';
                                }
                            } else if (optId === correctId) {
                                optionClass = 'actual-correct';
                                badgeHtml =
                                    '<span class="status-badge bg-success text-white"><i class="fas fa-check"></i></span>';
                            }
                        } else {
                            if (optId === correctId) {
                                optionClass = 'actual-correct';
                                badgeHtml =
                                    '<span class="status-badge bg-success text-white"><i class="fas fa-check"></i></span>';
                            }
                        }

                        optionsHtml += `
                        <div class="review-option ${optionClass}">
                            <div class="opt-content">${originalOptContent}</div>
                            ${badgeHtml}
                        </div>
                    `;
                    });

                    if (type === 'sheet') {
                        cardStatus = (res.is_correct) ? 'correct' : 'wrong';
                    }
                }

                html += `
                <div class="review-card ${cardStatus}">
                    <h6 class="fw-bold mb-3 text-secondary">Q${index + 1}: ${originalTitle}</h6>
                    <div class="text-center mb-3">${mediaHTML}</div>
                    <div class="d-flex flex-column gap-2">${optionsHtml}</div>
                </div>
            `;
            });

            return html;
        }
    </script>
@endsection
