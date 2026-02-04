<div class="offcanvas offcanvas-end w-50" tabindex="-1" id="viewOffcanvas" aria-labelledby="viewQuizOffcanvasLabel">
    <div class="offcanvas-header bg-primary text-white">
        <h5 class="offcanvas-title" id="viewQuizOffcanvasLabel">
            <i class="fas fa-clipboard-list me-2"></i> Quiz Details
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">

        <div id="quizDetailsContainer">
            <h4 class="text-primary border-bottom pb-2 mb-4">Quiz Information</h4>

            <div class="row g-3">
                {{-- Quiz Title --}}
                <div class="col-12">
                    <div class="detail-card">
                        <div class="detail-icon-wrapper bg-primary text-white">
                            <i class="fas fa-heading fa-lg"></i>
                        </div>
                        <div class="detail-content">
                            <h6 class="detail-label">Quiz Title</h6>
                            <p class="detail-value" id="quiz_title">Loading...</p>
                        </div>
                    </div>
                </div>

                {{-- Category --}}
                <div class="col-md-6">
                    <div class="detail-card h-100">
                        <div class="detail-icon-wrapper bg-info text-white">
                            <i class="fas fa-layer-group fa-lg"></i>
                        </div>
                        <div class="detail-content">
                            <h6 class="detail-label">Category</h6>
                            <p class="detail-value" id="quiz_category">Loading...</p>
                        </div>
                    </div>
                </div>

                {{-- Status --}}
                <div class="col-md-6">
                    <div class="detail-card h-100">
                        <div class="detail-icon-wrapper bg-success text-white">
                            <i class="fas fa-check-circle fa-lg"></i>
                        </div>
                        <div class="detail-content">
                            <h6 class="detail-label">Status</h6>
                            <p class="detail-value" id="quiz_status">Loading...</p>
                        </div>
                    </div>
                </div>

                {{-- Syllabus Details --}}
                <div class="col-6">
                    <div class="detail-card">
                        <div class="detail-icon-wrapper bg-secondary text-white">
                            <i class="fas fa-book-open fa-lg"></i>
                        </div>
                        <div class="detail-content">
                            <h6 class="detail-label">Syllabus Details</h6>
                            <p class="detail-value" style="font-size:13px!important;" id="quiz_syllabus">Loading...</p>
                        </div>
                    </div>
                </div>

                {{-- Sub Category --}}
                <div class="col-md-6">
                    <div class="detail-card h-100">
                        <div class="detail-icon-wrapper bg-info text-white">
                            <i class="fas fa-layer-group fa-lg"></i>
                        </div>
                        <div class="detail-content">
                            <h6 class="detail-label">Sub Category</h6>
                            <p class="detail-value" id="sub_category">Loading...</p>
                        </div>
                    </div>
                </div>

                {{-- Thumbnail Image --}}
                <div class="col-6">
                    <div class="detail-card">
                        <div class="detail-icon-wrapper bg-dark text-white">
                            <i class="fas fa-image fa-lg"></i>
                        </div>
                        <div class="detail-content">
                            <h6 class="detail-label">Thumbnail Image</h6>
                            <div class="detail-value" id="quiz_thumb" class="mt-2">Loading...</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 2: Questions --}}
        <div id="quizQuestionsSection" class="mt-4">
            <h4 class="text-primary border-bottom pb-2 mb-3">Questions & Answers</h4>
            <div id="quizQuestionsContainer" class="p-2" style="background-color: #f8f9fa; border-radius: 8px;">
                {{-- Questions will be dynamically inserted here --}}
                <p class="text-center text-muted p-4">Loading questions...</p>
            </div>
        </div>

    </div>
</div>

<style>
     .detail-card {
        display: flex;
        align-items: center;
        background-color: #ffffff;
        border: 1px solid #e9ecef;
        border-radius: 0.5rem; /* 8px */
        padding: 1rem; /* 16px */
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        transition: box-shadow 0.3s ease;
    }

    .detail-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .detail-icon-wrapper {
        flex-shrink: 0;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem; /* 16px */
    }

    .detail-content {
        flex-grow: 1;
    }

    .detail-label {
        font-size: 0.8rem;   /* Slightly smaller for clear hierarchy */
        font-weight: 600;
        color: #6c757d;      /* Muted grey */
        margin-bottom: 0.25rem; /* 4px */
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .detail-value {
        font-size: 1.1rem;   /* Larger for emphasis */
        font-weight: 500;
        color: #212529;      /* Dark text for readability */
        margin-bottom: 0;
        line-height: 1.4;
    }

    /* Keep your existing question styles */
    .question-card {
        background-color: #ffffff;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 15px;
    }
    .question-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }
    .question-title {
        font-weight: bold;
        color: #0d6efd;
    }
    .question-content {
        margin-bottom: 20px;
    }
    .option-item {
        display: flex;
        align-items: center;
        padding: 10px;
        border-radius: 6px;
        border: 1px solid #e9ecef;
        margin-bottom: 8px;
        transition: background-color 0.2s ease;
    }
    .option-item.correct {
        background-color: #d1e7dd; /* Light green for correct answer */
        border-color: #b1dfc7;
    }
    .option-icon {
        font-size: 1.2rem;
        margin-right: 15px;
        width: 25px; 
        text-align: center;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const offcanvasElement = document.getElementById('viewOffcanvas');

        const quizDetailsContainer = document.getElementById('quizDetailsContainer');
        const quizQuestionsContainer = document.getElementById('quizQuestionsContainer');

        offcanvasElement.addEventListener('show.bs.offcanvas', function(event) {
            const button = event.relatedTarget;
            const url = button.getAttribute('data-url');

            resetOffcanvas();

            fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok: ' + response.statusText);
                    }
                    return response.json();
                })
                .then(data => {
                    populateQuizDetails(data);
                    populateSyllabusDetails(data.quizzable, data.quizzable_type);
                    populateQuestions(data.questions);
                })
                .catch(error => {
                    console.error('Error loading quiz data:', error);
                    quizDetailsContainer.innerHTML = `<div class="alert alert-danger">Failed to load quiz details. Please try again.</div>`;
                    quizQuestionsContainer.innerHTML = ''; 
                });
        });

        function populateQuizDetails(data) {
            document.getElementById('quiz_title').textContent = safeText(data.quiz_title);
            const statusEl = document.getElementById('quiz_status');
            
            document.getElementById('sub_category').textContent = safeText(data.sub_category);
            if (data.status) {
                let badgeClass = 'bg-secondary';
                if (data.status === 'approved') badgeClass = 'bg-success';
                if (data.status === 'pending') badgeClass = 'bg-warning';
                if (data.status === 'disapproved') badgeClass = 'bg-danger';
                statusEl.innerHTML = `<span class="badge ${badgeClass}">${safeText(data.status)}</span>`;
            } else {
                statusEl.textContent = 'No data';
            }

            const thumbEl = document.getElementById('quiz_thumb');
            if (data.thumb_image) {
                // Ensure you have the correct asset path if your setup is different
                thumbEl.innerHTML = `<img src="/storage/${data.thumb_image}" class="img-fluid rounded" style="max-height: 150px;" alt="Quiz Thumbnail">`;
            } else {
                thumbEl.innerHTML = '<p class="text-muted">No thumbnail provided.</p>';
            }
        }

        function populateSyllabusDetails(quizzable, type) {
            let category = 'No data';
            let syllabus = 'No data';
            if (type) {
                if (type.includes('OurSyllabus')) {
                    category = 'Our Stages';
                    if (quizzable) syllabus = `${quizzable.stage_name} -> ${quizzable.syllabus_name}`;
                } else if (type.includes('SamacheerSyllabus')) {
                    category = 'Samacheer';
                    if (quizzable) syllabus = `${quizzable.class_name} -> ${quizzable.subject_name} -> ${quizzable.syllabus_name}`;
                } else if (type.includes('SoblSyllabus')) {
                    category = 'SOBL';
                    if (quizzable) syllabus = `${quizzable.stage_name} -> ${quizzable.syllabus_name}`;
                }
            }
            document.getElementById('quiz_category').textContent = category;
            document.getElementById('quiz_syllabus').textContent = syllabus;
        }

        function populateQuestions(questions) {
            if (!questions || questions.length === 0) {
                quizQuestionsContainer.innerHTML = '<p class="text-center text-muted p-4">This quiz has no questions yet.</p>';
                return;
            }

            let questionsHtml = '';
            questions.forEach((q, index) => {
                let questionContentHtml = '';
                if (q.question_media_path) {
                    if (q.q_type.includes('aud')) {
                        questionContentHtml = `<audio controls src="/storage/${q.question_media_path}" class="w-100 mb-2"></audio>`;
                    } else if (q.q_type.includes('img')) {
                        questionContentHtml = `<img src="/storage/${q.question_media_path}" class="img-fluid rounded mb-2" style="max-height: 200px;">`;
                    }
                }
                if (q.question_text) {
                    questionContentHtml += `<p class="lead">${q.question_text}</p>`;
                }

                let optionsHtml = '';
                const isInputType = q.q_type.includes('input');
                if (isInputType) {
                    const correctAnswer = q.options.find(opt => opt.is_correct);
                    if (correctAnswer) {
                        optionsHtml += `
                        <div class="option-item correct">
                             <div class="option-icon"><i class="fas fa-check-circle text-success"></i></div>
                             <div>
                                 <small class="text-muted d-block">Correct Input Answer</small>
                                 <strong>${correctAnswer.option_text}</strong>
                             </div>
                        </div>`;
                    }
                } else {
                    q.options.forEach(opt => {
                        const isCorrect = opt.is_correct;
                        const correctClass = isCorrect ? 'correct' : '';
                        const icon = isCorrect ? '<i class="fas fa-check-circle text-success"></i>' : '<i class="far fa-circle text-muted"></i>';
                        let optionContent = '';
                        if (opt.option_media_path) {
                            optionContent = `<img src="/storage/${opt.option_media_path}" style="height: 40px;" class="rounded me-2">`;
                        }
                        if (opt.option_text) {
                            optionContent += `<span>${opt.option_text}</span>`;
                        }
                        optionsHtml += `
                        <div class="option-item ${correctClass}">
                            <div class="option-icon">${icon}</div>
                            <div>${optionContent || 'No content'}</div>
                        </div>`;
                    });
                }

                questionsHtml += `
                <div class="question-card">
                    <div class="question-header">
                        <span class="question-title">Question #${index + 1}</span>
                         <div>
                            <span class="badge bg-secondary me-1">${q.q_type}</span>
                            <span class="badge bg-info text-capitalize">${q.level}</span>
                        </div>
                    </div>
                    <div class="question-content">${questionContentHtml}</div>
                    <div class="options-list">${optionsHtml}</div>
                </div>`;
            });
            quizQuestionsContainer.innerHTML = questionsHtml;
        }

        function resetOffcanvas() {
            document.getElementById('quiz_title').textContent = 'Loading...';
            document.getElementById('quiz_status').textContent = 'Loading...';
            document.getElementById('quiz_category').textContent = 'Loading...';
            document.getElementById('sub_category').textContent = 'Loading...';
            document.getElementById('quiz_syllabus').textContent = 'Loading...';
            document.getElementById('quiz_thumb').innerHTML = 'Loading...';
            quizQuestionsContainer.innerHTML = '<p class="text-center text-muted p-4">Loading questions...</p>';
        }

        function safeText(val) {
            return val !== null && val !== undefined && val !== '' ? String(val).trim() : 'No data';
        }
    });
</script>