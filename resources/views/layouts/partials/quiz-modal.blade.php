<!-- Student Quiz Details Modal -->
<div class="modal fade" id="quizModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0" style="border-radius: 24px; overflow: hidden; background-color: var(--body-bg, #FFF9F4);">

            <!-- Scoped Styles using YOUR Theme Variables -->
            <style>
                #quizModal {
                    /* Mapping User Theme Variables */
                    --theme-primary: #2ED0D4;       /* Vibrant Teal */
                    --theme-secondary: #FF8552;     /* Warm Gold/Orange */
                    --theme-dark: #2c3e50;          /* Deep Blue */
                    --theme-muted: #8492a6;
                    --theme-bg-warm: #FFF9F4;
                    --theme-card-bg: #ffffff;
                    
                    /* Icon Colors from your root */
                    --status-success: #4caf50;      /* Green */
                    --status-pending: #2196f3;      /* Blue */
                    --status-retry: #e91e63;        /* Red/Pink */
                    --status-warn: #ff9800;         /* Orange */
                }

                /* 1. Header Design: "Mission Control" style */
                .modal-header-mission {
                    background-color: var(--theme-card-bg);
                    border-bottom: 2px dashed #e0e0e0;
                    padding: 25px 30px;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    position: relative;
                    overflow: hidden;
                }
                
                /* Decorative side accent */
                .modal-header-mission::before {
                    content: '';
                    position: absolute;
                    top: 0; left: 0; bottom: 0;
                    width: 8px;
                    background: linear-gradient(to bottom, var(--theme-primary), var(--theme-secondary));
                }

                .mission-title {
                    color: var(--theme-dark);
                    font-weight: 800;
                    letter-spacing: -0.5px;
                }

                /* 2. Timeline Bar (Floating Blocks) */
                .timeline-track {
                    display: flex;
                    gap: 15px;
                    margin-bottom: 30px;
                    padding: 10px;
                    background: rgba(44, 62, 80, 0.03); /* Subtle dark tint */
                    border-radius: 20px;
                    border: 1px solid rgba(0,0,0,0.05);
                }

                .timeline-block {
                    flex: 1;
                    background: var(--theme-card-bg);
                    padding: 12px 15px;
                    border-radius: 16px;
                    display: flex;
                    align-items: center;
                    box-shadow: 0 4px 10px rgba(0,0,0,0.02);
                    transition: transform 0.2s;
                    border-left: 4px solid transparent;
                }
                .timeline-block:hover { transform: translateY(-3px); }
                
                .t-icon {
                    width: 40px; height: 40px;
                    border-radius: 12px;
                    display: flex; align-items: center; justify-content: center;
                    color: white;
                    font-size: 1.1rem;
                    margin-right: 12px;
                    flex-shrink: 0;
                }
                
                /* Specific Colors for Blocks */
                .block-assigned { border-left-color: var(--theme-primary); }
                .block-assigned .t-icon { background: var(--theme-primary); box-shadow: 0 4px 10px rgba(46, 208, 212, 0.3); }
                
                .block-remind { border-left-color: #ffc107; } /* Amber */
                .block-remind .t-icon { background: #ffc107; box-shadow: 0 4px 10px rgba(255, 193, 7, 0.3); }
                
                .block-due { border-left-color: var(--theme-secondary); }
                .block-due .t-icon { background: var(--theme-secondary); box-shadow: 0 4px 10px rgba(255, 133, 82, 0.3); }

                /* 3. Game Card Design */
                .mission-card {
                    background: var(--theme-card-bg);
                    border: 1px solid #f0f0f0;
                    border-radius: 24px;
                    position: relative;
                    overflow: hidden;
                    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
                    height: 100%;
                    display: flex; flex-direction: column;
                }
                .mission-card:hover {
                    transform: translateY(-8px) scale(1.02);
                    box-shadow: 0 15px 35px rgba(44, 62, 80, 0.1);
                    border-color: transparent;
                }

                /* Status Top Strips */
                .mission-card.type-completed { border-top: 6px solid var(--status-success); }
                .mission-card.type-pending { border-top: 6px solid var(--theme-primary); }
                .mission-card.type-rejected { border-top: 6px solid var(--status-retry); }

                .mission-thumb {
                    width: 65px; height: 65px;
                    border-radius: 18px;
                    object-fit: cover;
                    border: 3px solid #fff;
                    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
                }

                /* Unique Badges */
                .status-pill {
                    padding: 5px 12px;
                    border-radius: 30px;
                    font-size: 0.75rem;
                    font-weight: 800;
                    text-transform: uppercase;
                    letter-spacing: 0.5px;
                }
                .pill-success { background: #e8f5e9; color: var(--status-success); }
                .pill-pending { background: #e0f7fa; color: #009688; }
                .pill-retry   { background: #fce4ec; color: var(--status-retry); }

                /* Buttons */
                .btn-mission {
                    border-radius: 15px;
                    font-weight: 700;
                    padding: 10px;
                    transition: all 0.2s;
                    border: none;
                }
                .btn-start {
                    background: linear-gradient(135deg, var(--theme-primary), #22b8bd);
                    color: white;
                    box-shadow: 0 4px 15px rgba(46, 208, 212, 0.4);
                }
                .btn-start:hover { background: var(--theme-dark); color: white; transform: translateY(-2px); }
                
                .btn-result {
                    background: white;
                    border: 2px solid var(--status-success);
                    color: var(--status-success);
                }
                .btn-result:hover { background: var(--status-success); color: white; }

                .btn-retry {
                    background: var(--status-retry);
                    color: white;
                    box-shadow: 0 4px 15px rgba(233, 30, 99, 0.3);
                }
                .btn-retry:hover { background: #c2185b; color: white; transform: translateY(-2px); }

                /* Empty State */
                .empty-mission-box {
                    background: white;
                    border-radius: 30px;
                    padding: 50px;
                    background-image: radial-gradient(var(--theme-bg-warm) 15%, transparent 16%), radial-gradient(var(--theme-bg-warm) 15%, transparent 16%);
                    background-size: 20px 20px;
                    background-position: 0 0, 10px 10px;
                    border: 2px solid #fff;
                    box-shadow: inset 0 0 20px rgba(0,0,0,0.02);
                }
            </style>

            <!-- Header -->
            <div class="modal-header-mission">
                <div>
                    <h3 class="mission-title mb-1"><i class="fas fa-rocket me-2" style="color: var(--theme-secondary);"></i>Quiz Missions</h3>
                    <p class="text-muted small mb-0 fw-bold">Complete your tasks to level up!</p>
                </div>
                <button type="button" class="btn-close shadow-sm bg-light p-3 rounded-circle" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-4">

                <!-- SCENARIO A: NO QUIZ (Relax Mode) -->
                <div id="quizNotAssignedView" style="display: none;">
                    <div class="empty-mission-box text-center mx-auto mt-3 mb-3" style="max-width: 550px;">
                        <div class="mb-4">
                            <!-- Using Theme Icon Colors for visual pop -->
                            <i class="fas fa-umbrella-beach fa-4x" style="color: var(--theme-primary);"></i>
                            <i class="fas fa-sun fa-2x fa-spin" style="color: var(--theme-secondary); margin-left: -15px; margin-bottom: 20px;"></i>
                        </div>
                        
                        <h2 class="fw-bold" style="color: var(--theme-dark);" id="noQuizTitle">Free Day!</h2>
                        <p class="text-muted fs-5 mb-4" id="noQuizText">No missions assigned for this class.</p>

                        <!-- Teacher Note Box -->
                        <div id="noQuizReasonBox" class="d-none text-start p-3 rounded-4 border bg-white shadow-sm d-inline-block" style="border-left: 4px solid var(--theme-secondary) !important;">
                            <div class="d-flex">
                                <i class="fas fa-comment-dots mt-1 me-2" style="color: var(--theme-secondary);"></i>
                                <div>
                                    <strong style="color: var(--theme-dark);">Teacher's Note:</strong><br>
                                    <span id="noQuizReasonContent" class="text-muted small">N/A</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SCENARIO B: QUIZ ASSIGNED -->
                <div id="quizAssignedView" style="display: none;">

                    <!-- 1. Timeline Bar -->
                    <div class="timeline-track d-flex flex-column flex-md-row">
                        <!-- Assigned -->
                        <div class="timeline-block block-assigned">
                            <div class="t-icon"><i class="fas fa-flag"></i></div>
                            <div>
                                <small class="text-uppercase text-muted fw-bold" style="font-size: 0.65rem;">Start Date</small>
                                <div id="quizModalDate" class="fw-bold text-dark fs-6">--</div>
                            </div>
                        </div>

                        <!-- Reminder -->
                        <div class="timeline-block block-remind">
                            <div class="t-icon"><i class="fas fa-stopwatch"></i></div>
                            <div>
                                <small class="text-uppercase text-muted fw-bold" style="font-size: 0.65rem;">Reminder</small>
                                <div id="quizModalReminderDate" class="fw-bold text-dark fs-6">--</div>
                            </div>
                        </div>

                        <!-- Due -->
                        <div class="timeline-block block-due">
                            <div class="t-icon"><i class="fas fa-bomb"></i></div>
                            <div>
                                <small class="text-uppercase text-muted fw-bold" style="font-size: 0.65rem;">Deadline</small>
                                <div id="quizModalDueDate" class="fw-bold text-dark fs-6">--</div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Mission Cards Container -->
                    <div class="row g-4" id="quizListContainer">
                        <!-- Cards injected via JS -->
                    </div>

                </div>
            </div>
            
            <div class="modal-footer border-top-0 pt-0 pb-4 pe-4 bg-transparent justify-content-center">
                <button type="button" class="btn btn-light rounded-pill px-5 fw-bold text-muted" data-bs-dismiss="modal" style="background: #e9ecef;">Close Mission Control</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const quizModal = document.getElementById('quizModal');

        if (quizModal) {
            quizModal.addEventListener('show.bs.modal', function(event) {
                const trigger = event.relatedTarget;

                // 1. Parse JSON Data
                let quizData = {};
                try {
                    quizData = JSON.parse(trigger.getAttribute('data-quiz-details'));
                } catch (e) {
                    console.error("Invalid Quiz JSON", e);
                    return;
                }

                // 2. DOM Elements
                const viewNotAssigned = document.getElementById('quizNotAssignedView');
                const viewAssigned = document.getElementById('quizAssignedView');
                const container = document.getElementById('quizListContainer');

                // Elements for No Quiz View
                const noQuizTitle = document.getElementById('noQuizTitle');
                const noQuizText = document.getElementById('noQuizText');
                const noQuizReasonBox = document.getElementById('noQuizReasonBox');
                const noQuizReasonContent = document.getElementById('noQuizReasonContent');
                
                // Date Elements
                const elDate = document.getElementById('quizModalDate');
                const elDueDate = document.getElementById('quizModalDueDate');
                const elReminderDate = document.getElementById('quizModalReminderDate');

                // 3. Reset View
                viewNotAssigned.style.display = 'none';
                viewAssigned.style.display = 'none';
                container.innerHTML = '';
                noQuizReasonBox.classList.add('d-none');

                // 4. Logic
                if (!quizData || !quizData.has_quiz) {
                    // --- SCENARIO A: NO QUIZ ---
                    viewNotAssigned.style.display = 'block';

                    if (quizData.timetable_reason && quizData.timetable_reason.trim() !== "") {
                        noQuizTitle.textContent = 'Mission Updated';
                        noQuizText.textContent = "Please read the note from your teacher.";
                        noQuizReasonContent.textContent = quizData.timetable_reason;
                        noQuizReasonBox.classList.remove('d-none');
                    } else {
                        noQuizTitle.textContent = "Free Day!";
                        noQuizText.textContent = "No quiz missions assigned for this class. Enjoy!";
                    }

                } else {
                    // --- SCENARIO B: HAS QUIZZES ---
                    viewAssigned.style.display = 'block';
                    
                    // Set Dates
                    elDate.textContent = quizData.date || 'N/A';
                    elDueDate.textContent = quizData.due_date || 'N/A';
                    elReminderDate.textContent = quizData.reminder_date || 'N/A';

                    if (quizData.quizzes && quizData.quizzes.length > 0) {
                        quizData.quizzes.forEach((quiz, index) => {
                            const thumb = quiz.thumb;
                            const collapseId = `quizReason${quiz.id}_${index}`;
                            
                            let typeClass = '';
                            let badgeHtml = '';
                            let statsHtml = '';
                            let actionBtn = '';
                            let reasonHtml = '';

                            // --- Logic for Design Variations ---
                            if (quiz.status === 'completed') {
                                typeClass = 'type-completed';
                                badgeHtml = `<span class="status-pill pill-success"><i class="fas fa-check me-1"></i>Completed</span>`;
                                statsHtml = `
                                    <div class="mt-3 text-center p-3 rounded-3" style="background: #e8f5e9;">
                                        <div class="text-uppercase text-muted fw-bold" style="font-size:0.7rem;">Your Score</div>
                                        <div class="fs-2 fw-bolder" style="color: var(--status-success);">${quiz.score}<span class="fs-5 text-muted">/${quiz.total}</span></div>
                                    </div>`;
                                actionBtn = `
                                    <a href="${quiz.link}" class="btn btn-mission btn-result w-100">
                                        View Report Card
                                    </a>`;
                            } else {
                                // Pending or Rejected
                                if (quiz.reason) { // REJECTED
                                    typeClass = 'type-rejected';
                                    badgeHtml = `<span class="status-pill pill-retry"><i class="fas fa-exclamation-triangle me-1"></i>Retry</span>`;
                                    statsHtml = `<div class="mt-3 text-center text-muted small fw-bold">Action Required</div>`;
                                    
                                    reasonHtml = `
                                        <div class="mt-2 text-center">
                                            <button class="btn btn-sm btn-link text-decoration-none fw-bold text-danger" type="button" data-bs-toggle="collapse" data-bs-target="#${collapseId}">
                                                View Reason <i class="fas fa-chevron-down ms-1"></i>
                                            </button>
                                            <div class="collapse mt-1" id="${collapseId}">
                                                <div class="p-2 rounded bg-danger bg-opacity-10 text-danger small fw-bold">${quiz.reason}</div>
                                            </div>
                                        </div>`;
                                    
                                    actionBtn = `
                                        <a href="${quiz.link}" class="btn btn-mission btn-retry w-100">
                                            <i class="fas fa-redo me-2"></i>Restart Mission
                                        </a>`;
                                } else { // PENDING
                                    typeClass = 'type-pending';
                                    badgeHtml = `<span class="status-pill pill-pending"><i class="fas fa-hourglass-half me-1"></i>Pending</span>`;
                                    statsHtml = `
                                        <div class="mt-3 d-flex justify-content-between align-items-center bg-light p-2 rounded-3">
                                            <span class="small fw-bold text-muted">Questions</span>
                                            <span class="badge bg-white text-dark shadow-sm">${quiz.total}</span>
                                        </div>`;
                                    
                                    actionBtn = `
                                        <a href="${quiz.link}" class="btn btn-mission btn-start w-100">
                                            <i class="fas fa-play me-2"></i>Start Mission
                                        </a>`;
                                }
                            }

                            // Card HTML Structure
                            const cardHtml = `
                            <div class="col-md-6 col-lg-4">
                                <div class="mission-card ${typeClass} p-4">
                                    
                                    <!-- Card Header -->
                                    <div class="d-flex align-items-center">
                                        <img src="${thumb}" class="mission-thumb flex-shrink-0" alt="Quiz">
                                        <div class="ms-3 overflow-hidden">
                                            <h6 class="fw-bold mb-1 text-truncate" style="color: var(--theme-dark); font-size: 1.1rem;" title="${quiz.title}">${quiz.title}</h6>
                                            ${badgeHtml}
                                        </div>
                                    </div>

                                    <!-- Content -->
                                    <div class="flex-grow-1 d-flex flex-column justify-content-center">
                                        ${statsHtml}
                                        ${reasonHtml}
                                    </div>

                                    <!-- Footer -->
                                    <div class="mt-4">
                                        ${actionBtn}
                                    </div>

                                </div>
                            </div>`;
                            container.innerHTML += cardHtml;
                        });
                    } else {
                         container.innerHTML = `
                            <div class="col-12 text-center py-5">
                                <h5 class="text-muted fw-bold">No data found.</h5>
                            </div>`;
                    }
                }
            });
        }
    });
</script>