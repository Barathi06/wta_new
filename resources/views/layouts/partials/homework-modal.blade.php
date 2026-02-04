<!-- Homework Details Modal -->
<div class="modal fade" id="homeworkModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0" style="border-radius: 24px; overflow: hidden; background-color: var(--body-bg, #FFF9F4);">
            
            <!-- Scoped Styles using Theme Variables -->
            <style>
                #homeworkModal {
                    /* Theme Variables */
                    --theme-primary: #2ED0D4;       /* Teal */
                    --theme-secondary: #FF8552;     /* Orange */
                    --theme-dark: #2c3e50;          /* Deep Blue */
                    --theme-card-bg: #ffffff;
                    --status-success: #4caf50;
                    --status-retry: #e91e63;
                }

                /* Header Design */
                .modal-header-mission {
                    background-color: var(--theme-card-bg);
                    border-bottom: 2px dashed #e0e0e0;
                    padding: 25px 30px;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    position: relative;
                }
                .modal-header-mission::before {
                    content: '';
                    position: absolute;
                    top: 0; left: 0; bottom: 0;
                    width: 8px;
                    background: linear-gradient(to bottom, #003366, #00bcd4);
                }

                /* Timeline Bar */
                .hw-timeline-track {
                    display: flex;
                    gap: 15px;
                    margin-bottom: 25px;
                    padding: 10px;
                    background: rgba(44, 62, 80, 0.03);
                    border-radius: 20px;
                }
                .hw-timeline-block {
                    flex: 1;
                    background: var(--theme-card-bg);
                    padding: 10px 15px;
                    border-radius: 16px;
                    display: flex;
                    align-items: center;
                    box-shadow: 0 4px 10px rgba(0,0,0,0.02);
                    border-left: 4px solid transparent;
                }
                .hw-icon-box {
                    width: 35px; height: 35px;
                    border-radius: 10px;
                    display: flex; align-items: center; justify-content: center;
                    color: white; margin-right: 10px; flex-shrink: 0;
                }
                
                /* Specific Blocks */
                .hw-assigned { border-left-color: #2196f3; }
                .hw-assigned .hw-icon-box { background: #2196f3; }
                
                .hw-remind { border-left-color: #ffc107; }
                .hw-remind .hw-icon-box { background: #ffc107; }
                
                .hw-due { border-left-color: #e91e63; }
                .hw-due .hw-icon-box { background: #e91e63; }

                /* Material Cards */
                .material-card {
                    background: white;
                    border: 1px solid #eee;
                    border-radius: 16px;
                    overflow: hidden;
                    transition: transform 0.2s;
                    height: 100%;
                }
                .material-card:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
                .mat-thumb-box {
                    height: 120px;
                    background: #f8fafc;
                    display: flex; align-items: center; justify-content: center;
                    border-bottom: 1px solid #f0f0f0;
                }

                /* Upload Zone */
                .upload-zone {
                    border: 2px dashed #cbd5e0;
                    background-color: #f8fafc;
                    border-radius: 20px;
                    cursor: pointer;
                    transition: all 0.3s ease;
                }
                .upload-zone:hover {
                    background-color: #e0f7fa !important;
                    border-color: var(--theme-primary) !important;
                }

                /* Section Headers */
                .section-title {
                    font-size: 0.9rem;
                    font-weight: 800;
                    text-transform: uppercase;
                    color: #94a3b8;
                    letter-spacing: 0.5px;
                    margin-bottom: 15px;
                    display: flex; align-items: center;
                }
                .section-title::after {
                    content: ''; flex: 1; height: 1px; background: #e0e0e0; margin-left: 15px;
                }
            </style>

            <!-- Header -->
            <div class="modal-header-mission">
                <div>
                    <h3 class="mb-1 fw-bold" style="color: var(--theme-dark);">
                        <i class="fas fa-book-reader me-2" style="color: #00bcd4;"></i>Homework Details
                    </h3>
                    <p class="text-muted small mb-0 fw-bold">Check materials and submit your work.</p>
                </div>
                <button type="button" class="btn-close shadow-sm bg-light p-3 rounded-circle" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">
                <!-- SCENARIO A: Homework NOT Assigned -->
                <div id="hwNotAssignedView" class="text-center py-5" style="display: none;">
                    <div class="p-5 rounded-4 bg-white border d-inline-block shadow-sm">
                        <div class="mb-3">
                            <i class="fas fa-book-open fa-3x text-muted opacity-25"></i>
                        </div>
                        <h4 class="fw-bold text-dark">Homework Not Assigned</h4>
                        <p class="text-muted mb-3">No homework tasks for this class session.</p>

                        <div class="d-inline-flex align-items-center bg-light border rounded-pill px-4 py-2 mt-2">
                            <i class="fas fa-info-circle text-primary me-2"></i>
                            <span id="modalNotAssignedReason" class="text-dark fw-bold small">N/A</span>
                        </div>
                    </div>
                </div>

                <!-- SCENARIO B: Homework Assigned -->
                <div id="hwAssignedView" style="display: none;">

                    <!-- 1. Timeline Bar -->
                    <div class="hw-timeline-track flex-column flex-md-row">
                        <div class="hw-timeline-block hw-assigned">
                            <div class="hw-icon-box"><i class="fas fa-calendar-check"></i></div>
                            <div>
                                <small class="text-uppercase text-muted fw-bold" style="font-size: 0.65rem;">Assigned</small>
                                <div id="modalClassDate" class="fw-bold text-dark">--</div>
                            </div>
                        </div>
                        <div class="hw-timeline-block hw-remind">
                            <div class="hw-icon-box"><i class="fas fa-bell"></i></div>
                            <div>
                                <small class="text-uppercase text-muted fw-bold" style="font-size: 0.65rem;">Reminder</small>
                                <div id="modalReminderDate" class="fw-bold text-dark">--</div>
                            </div>
                        </div>
                        <div class="hw-timeline-block hw-due">
                            <div class="hw-icon-box"><i class="fas fa-hourglass-end"></i></div>
                            <div>
                                <small class="text-uppercase text-muted fw-bold" style="font-size: 0.65rem;">Due Date</small>
                                <div id="modalDueDate" class="fw-bold text-dark">--</div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4">
                        <!-- LEFT COLUMN: Materials & Instructions -->
                        <div class="col-lg-7">
                            
                            <!-- Materials Section -->
                            <div class="section-title"><i class="fas fa-folder-open me-2 text-primary"></i>Study Materials</div>
                            <div id="modalMaterialsList" class="row g-3 mb-4">
                                <!-- JS injects materials here -->
                            </div>

                            <!-- Instructions Section -->
                            <div class="section-title"><i class="fas fa-chalkboard-teacher me-2 text-warning"></i>Instructions</div>
                            <div class="p-3 bg-white border rounded-3 shadow-sm mb-4">
                                <p id="modalInstructions" class="mb-0 text-dark small" style="white-space: pre-wrap; line-height: 1.6;"></p>
                            </div>
                        </div>

                        <!-- RIGHT COLUMN: Work Status & Actions -->
                        <div class="col-lg-5">
                            <div class="bg-white border rounded-4 shadow-sm p-4 h-100">
                                <div class="section-title mt-0"><i class="fas fa-chart-line me-2 text-success"></i>Work Status</div>

                                <!-- ============================================ -->
                                <!-- CASE 1: COMPLETED & GRADED (No Upload Needed) -->
                                <!-- ============================================ -->
                                <div id="modalCompletedSection" style="display:none;">
                                    <div class="text-center mb-4">
                                        <div class="badge bg-success rounded-pill px-3 py-2 fs-6 mb-3">
                                            <i class="fas fa-check-circle me-1"></i> Checked & Graded
                                        </div>
                                        
                                        <div class="row g-2">
                                            <div class="col-6">
                                                <div class="p-2 bg-light rounded-3 border">
                                                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size:0.65rem">Rating</small>
                                                    <div id="modalStarContainer" class="text-warning fs-6"></div>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="p-2 bg-light rounded-3 border">
                                                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size:0.65rem">Grade</small>
                                                    <div id="modalPerformance" class="fw-bold text-success"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="alert alert-light border small text-muted fst-italic mb-3">
                                        <i class="fas fa-comment-dots me-1"></i> <span id="modalTeacherNotes"></span>
                                    </div>

                                    <!-- Teacher's Corrected Copy -->
                                    <div id="modalCorrectedSection" class="mt-3" style="display: none;">
                                        <div class="d-grid">
                                            <a id="modalCorrectedLink" href="#" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill fw-bold">
                                                <i class="fas fa-eye me-1"></i> View Corrected Copy
                                            </a>
                                        </div>
                                        <div class="text-center mt-2">
                                            <img id="modalCorrectedImg" src="" class="img-fluid rounded border shadow-sm" style="max-height: 150px;" alt="Preview">
                                        </div>
                                    </div>
                                </div>

                                <!-- ============================================ -->
                                <!-- CASE 2: INCOMPLETE OR PENDING (Upload Active) -->
                                <!-- ============================================ -->
                                <div id="modalIncompleteSection" style="display:none;">
                                    
                                    <!-- Header for Incomplete (Reason) - Hidden if Submitted -->
                                    <div id="incompleteHeader">
                                        <div class="text-center mb-3">
                                            <span class="badge bg-danger rounded-pill px-3 py-2">
                                                <i class="fas fa-times-circle me-1"></i> Not Completed
                                            </span>
                                        </div>
                                        <div class="p-3 bg-danger bg-opacity-10 rounded-3 border border-danger mb-3">
                                            <strong class="text-danger small d-block mb-1">Reason:</strong>
                                            <span id="modalStudentReason" class="text-dark fw-bold small"></span>
                                            <small class="text-muted fst-italic" id="modalPendingMsg" style="display:none;">(No reason provided)</small>
                                        </div>
                                    </div>

                                    <!-- Case 2A: Submitted, Waiting for Correction -->
                                    <div id="modalSubmittedPendingSection" class="text-center py-5" style="display: none;">
                                        <div class="mb-3 position-relative d-inline-block">
                                            <i class="fas fa-file-contract fa-4x text-light-blue" style="color: #e3f2fd;"></i>
                                            <div class="position-absolute bottom-0 end-0 bg-white rounded-circle p-1 shadow-sm">
                                                <i class="fas fa-clock text-warning fa-lg"></i>
                                            </div>
                                        </div>
                                        <h6 class="fw-bold text-dark">Waiting for Correction</h6>
                                        <p class="text-muted small mb-3 px-2">
                                            You have submitted your homework. The teacher has not checked it yet.
                                        </p>
                                        
                                        <!-- View Current File Link -->
                                        <div class="mb-3">
                                            <a id="btnViewSentFile" href="#" target="_blank" class="btn btn-link btn-sm text-decoration-none fw-bold">
                                                <i class="fas fa-eye me-1"></i> View Sent File
                                            </a>
                                        </div>

                                        <!-- Edit/Re-upload Option -->
                                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-4" onclick="toggleReupload()">
                                            <i class="fas fa-pen me-1"></i> Edit Submission / Re-upload
                                        </button>
                                    </div>

                                    <!-- Case 2B: Upload Form (Active if not submitted OR Edit clicked) -->
                                    <div id="modalUploadSection" class="mt-4 pt-2 border-top" style="display: none;">
                                        <h6 class="fw-bold text-dark mb-3 small text-uppercase">
                                            <i class="fas fa-cloud-upload-alt me-2 text-primary"></i>
                                            <span id="uploadTitleText">Submit Homework</span>
                                        </h6>

                                        <form id="modalUploadForm" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <!-- Upload Zone -->
                                            <div class="upload-zone text-center p-4 mb-3" onclick="document.getElementById('homework_file').click();">
                                                <i class="fas fa-file-pdf text-primary mb-2 fa-2x"></i>
                                                <h6 class="fw-bold text-dark mb-0 small">Click to Upload PDF/Image</h6>
                                                <input type="file" id="homework_file" name="homework_file" class="d-none" accept=".pdf,.jpg,.jpeg,.png" onchange="updateFileName(this)">
                                            </div>

                                            <!-- Preview & Submit -->
                                            <div id="file-preview-area" class="d-none animate__animated animate__fadeIn">
                                                <div class="d-flex align-items-center justify-content-between p-2 rounded bg-white border mb-3">
                                                    <div class="d-flex align-items-center text-truncate">
                                                        <i class="fas fa-paperclip text-muted me-2"></i>
                                                        <span id="file-name-display" class="text-dark fw-bold small text-truncate" style="max-width: 140px;"></span>
                                                    </div>
                                                    <i class="fas fa-check-circle text-success"></i>
                                                </div>
                                                <button class="btn btn-primary w-100 rounded-pill fw-bold shadow-sm" type="submit" style="background: var(--theme-primary); border:none;">
                                                    <i class="fas fa-paper-plane me-2"></i> Submit Now
                                                </button>
                                            </div>
                                        </form>
                                        
                                        <!-- Cancel Re-upload Button (Only visible if doing re-upload) -->
                                        <div id="cancelReuploadBtn" class="text-center mt-3" style="display:none;">
                                             <button type="button" class="btn btn-light btn-sm text-muted rounded-pill px-3" onclick="cancelReupload()">
                                                <i class="fas fa-times me-1"></i> Cancel Edit
                                             </button>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div> <!-- End Row -->

                </div> <!-- End Assigned View -->

            </div>
            
            <div class="modal-footer border-top-0 pt-0 pb-4 pe-4 bg-transparent justify-content-center">
                <button type="button" class="btn btn-light rounded-pill px-5 fw-bold text-muted shadow-sm" data-bs-dismiss="modal">Close Window</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const homeworkModal = document.getElementById('homeworkModal');

        if (homeworkModal) {
            homeworkModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;

                // --- Extract Data Attributes ---
                const hwStatus = button.getAttribute('data-hw-status');
                const classDate = button.getAttribute('data-class-date');

                // --- UI Elements ---
                const viewNotAssigned = document.getElementById('hwNotAssignedView');
                const viewAssigned = document.getElementById('hwAssignedView');
                const elMaterialsList = document.getElementById('modalMaterialsList');

                // Clear previous data
                viewNotAssigned.style.display = 'none';
                viewAssigned.style.display = 'none';
                elMaterialsList.innerHTML = '';
                resetUploadForm(); // Ensure form is fresh

                if (hwStatus === 'no') {
                    // === SCENARIO: NOT ASSIGNED ===
                    viewNotAssigned.style.display = 'block';
                    const reason = button.getAttribute('data-not-assigned-reason');
                    document.getElementById('modalNotAssignedReason').textContent = reason ? reason : "No specific reason provided.";

                } else {
                    // === SCENARIO: ASSIGNED ===
                    viewAssigned.style.display = 'block';

                    // 1. Basic Info
                    document.getElementById('modalClassDate').textContent = classDate;
                    document.getElementById('modalDueDate').textContent = button.getAttribute('data-due-date');
                    document.getElementById('modalReminderDate').textContent = button.getAttribute('data-reminder-date');

                    // 2. Instructions
                    const instructions = button.getAttribute('data-instructions');
                    document.getElementById('modalInstructions').textContent = instructions ? instructions : "No textual instructions. Please refer to materials.";

                    // 3. Materials
                    let materials = [];
                    try {
                        materials = JSON.parse(button.getAttribute('data-materials'));
                    } catch (e) { console.error('JSON Error', e); }

                    if (materials.length > 0) {
                        materials.forEach(mat => {
                            const col = document.createElement('div');
                            col.className = 'col-md-6';
                            col.innerHTML = `
                            <div class="material-card h-100">
                                <div class="mat-thumb-box">
                                    <img src="${mat.thumb}" class="img-fluid" style="max-height: 80px; object-fit: contain;" alt="File">
                                </div>
                                <div class="p-3 d-flex flex-column">
                                    <h6 class="text-dark fw-bold small text-truncate mb-2" title="${mat.heading}">${mat.heading}</h6>
                                    <a href="${mat.url}" target="_blank" class="btn btn-sm btn-outline-primary w-100 rounded-pill fw-bold" style="font-size: 0.75rem;">
                                        <i class="fas fa-external-link-alt me-1"></i> Open
                                    </a>
                                </div>
                            </div>`;
                            elMaterialsList.appendChild(col);
                        });
                    } else {
                        elMaterialsList.innerHTML = '<div class="col-12 text-center py-4"><span class="text-muted small fst-italic">No digital materials attached.</span></div>';
                    }

                    // 4. Status Logic
                    const isCompleted = button.getAttribute('data-is-completed');
                    const secCompleted = document.getElementById('modalCompletedSection');
                    const secIncomplete = document.getElementById('modalIncompleteSection');

                    secCompleted.style.display = 'none';
                    secIncomplete.style.display = 'none';

                    if (isCompleted == '1') {
                        // === COMPLETED & CHECKED (Teacher Graded) ===
                        // * Logic: Hide upload form completely. Show only results.
                        secCompleted.style.display = 'block';
                        
                        // Rating & Grade
                        const rating = parseInt(button.getAttribute('data-rating') || 0);
                        let stars = '';
                        for (let i = 1; i <= 5; i++) {
                            stars += (i <= rating) ? '<i class="fas fa-star"></i>' : '<i class="far fa-star opacity-25"></i>';
                        }
                        document.getElementById('modalStarContainer').innerHTML = stars;
                        document.getElementById('modalPerformance').textContent = button.getAttribute('data-performance') || 'N/A';
                        document.getElementById('modalTeacherNotes').textContent = button.getAttribute('data-teacher-notes') || 'Review completed.';

                        // Corrected Image Logic
                        const correctedUrl = button.getAttribute('data-corrected-image');
                        const elCorrectedSec = document.getElementById('modalCorrectedSection');
                        if (correctedUrl && correctedUrl !== '') {
                            elCorrectedSec.style.display = 'block';
                            document.getElementById('modalCorrectedImg').src = correctedUrl;
                            document.getElementById('modalCorrectedLink').href = correctedUrl; 
                        } else {
                            elCorrectedSec.style.display = 'none';
                        }

                    } else {
                        // === INCOMPLETE OR SUBMITTED PENDING (Teacher has NOT graded yet) ===
                        secIncomplete.style.display = 'block';

                        const sReason = button.getAttribute('data-student-reason');
                        const uploadUrl = button.getAttribute('data-upload-url');
                        const submittedFile = button.getAttribute('data-submitted-file'); // The file student already sent

                        const elIncompleteHeader = document.getElementById('incompleteHeader');
                        const elUploadSec = document.getElementById('modalUploadSection');
                        const elSubmittedPending = document.getElementById('modalSubmittedPendingSection');
                        const elUploadForm = document.getElementById('modalUploadForm');
                        const btnCancelReupload = document.getElementById('cancelReuploadBtn');
                        const btnViewSentFile = document.getElementById('btnViewSentFile');

                        // Reason for Incomplete (only show if not submitted yet)
                        if (sReason && sReason !== 'null' && sReason.trim() !== '') {
                            document.getElementById('modalStudentReason').textContent = sReason;
                            document.getElementById('modalStudentReason').style.display = 'inline';
                            document.getElementById('modalPendingMsg').style.display = 'none';
                            elIncompleteHeader.style.display = 'block';
                        } else {
                            elIncompleteHeader.style.display = 'none';
                        }

                        // Determine if "Submitted & Waiting" OR "Not Submitted"
                        if (submittedFile && submittedFile !== '') {
                            // -- SUBMITTED PENDING --
                            elSubmittedPending.style.display = 'block';
                            elUploadSec.style.display = 'none'; // Hide form initially
                            elIncompleteHeader.style.display = 'none'; // Don't show "Incomplete" red badge if submitted
                            
                            // Setup "View Sent File" Button
                            btnViewSentFile.href = submittedFile;
                            btnViewSentFile.style.display = 'inline-block';

                            // Allow Re-upload (Edit)
                            btnCancelReupload.style.display = 'block'; 
                            document.getElementById('uploadTitleText').textContent = "Update / Re-upload File";

                        } else {
                            // -- NOT SUBMITTED --
                            elSubmittedPending.style.display = 'none';
                            elUploadSec.style.display = 'block';
                            btnCancelReupload.style.display = 'none'; // No "back" action needed
                            document.getElementById('uploadTitleText').textContent = "Submit Homework";
                        }

                        // Form Action Setup
                        if (uploadUrl && uploadUrl !== '#') {
                            elUploadForm.action = uploadUrl;
                        } else {
                            elUploadSec.style.display = 'none';
                        }
                    }
                }
            });
        }
    });

    // Toggle: Switch from "Waiting Message" to "Upload Form"
    function toggleReupload() {
        document.getElementById('modalSubmittedPendingSection').style.display = 'none';
        document.getElementById('modalUploadSection').style.display = 'block';
        document.getElementById('modalUploadSection').classList.add('animate__animated', 'animate__fadeIn');
        resetUploadForm();
    }

    // Cancel: Switch back from "Upload Form" to "Waiting Message"
    function cancelReupload() {
        document.getElementById('modalSubmittedPendingSection').style.display = 'block';
        document.getElementById('modalUploadSection').style.display = 'none';
        resetUploadForm();
    }

    function resetUploadForm() {
        document.getElementById('homework_file').value = '';
        document.getElementById('file-preview-area').classList.add('d-none');
        const zone = document.querySelector('.upload-zone');
        if (zone) {
            zone.style.borderColor = '#cbd5e0';
            zone.style.backgroundColor = '#f8fafc';
        }
        document.getElementById('file-name-display').textContent = '';
    }

    function updateFileName(input) {
        const previewArea = document.getElementById('file-preview-area');
        const nameDisplay = document.getElementById('file-name-display');
        const uploadZone = document.querySelector('.upload-zone');

        if (input.files && input.files[0]) {
            nameDisplay.textContent = input.files[0].name;
            previewArea.classList.remove('d-none');
            uploadZone.style.borderColor = 'var(--theme-primary)';
            uploadZone.style.backgroundColor = '#e0f7fa';
        } else {
            previewArea.classList.add('d-none');
            uploadZone.style.borderColor = '#cbd5e0';
            uploadZone.style.backgroundColor = '#f8fafc';
        }
    }
</script>