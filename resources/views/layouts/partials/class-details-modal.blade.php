<style>
    #modalSyllabusBody .list-group-item {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }

    #modalSyllabusBody .list-group-item:hover {
        transform: translateX(5px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.07);
    }
</style>
<div class="modal fade" id="detailsModal" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content class-details-modal">
            <div class="modal-header">
                <h5 class="modal-title" id="detailsModalLabel">
                    <i class="fas fa-info-circle me-2"></i>
                    <span id="modalTitle">Details</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="details-card">
                    <div class="card-header-custom">Class Details</div>
                    <div class="card-body">
                        <div class="row g-4 justify-content-center">
                            <div class="col-lg-3 col-md-6" data-modal-field="studentName">
                                <div class="detail-item">
                                    <div class="icon-wrapper student-icon"><i class="fas fa-user"></i></div>
                                    <h6>Student Name</h6>
                                    <p data-modal-info="studentName">N/A</p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6" data-modal-field="studentId">
                                <div class="detail-item">
                                    <div class="icon-wrapper id-icon"><i class="fas fa-id-card"></i></div>
                                    <h6>Student ID</h6>
                                    <p data-modal-info="studentId">N/A</p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <div class="detail-item">
                                    <div class="icon-wrapper date-icon"><i class="fas fa-calendar-alt"></i></div>
                                    <h6>Date & Day</h6>
                                    <p data-modal-info="classDate">N/A</p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <div class="detail-item">
                                    <div class="icon-wrapper staff-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                                    <h6>Staff Name</h6>
                                    <p data-modal-info="staffName">N/A</p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <div class="detail-item">
                                    <div class="icon-wrapper time-icon"><i class="fas fa-clock"></i></div>
                                    <h6>Slot Time</h6>
                                    <p data-modal-info="slotTime">N/A</p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <div class="detail-item">
                                    <div class="icon-wrapper type-icon"><i class="fas fa-tag"></i></div>
                                    <h6>Class Type</h6>
                                    <p data-modal-info="classType">N/A</p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <div class="detail-item">
                                    <div class="icon-wrapper status-icon"><i class="fas fa-check-circle"></i></div>
                                    <h6>Status</h6>
                                    <p data-modal-info="status" class="status-badge">N/A</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="modalRescheduleContent" class="mt-4" style="display: none;">
                    <hr>
                    <h4 class="section-header"><i class="fas fa-history me-2 text-warning"></i>Reschedule Details</h4>
                    <div class="alert alert-light border-warning" role="alert">
                        <p class="fw-bold mb-1">Reason for Rescheduling:</p>
                        <p id="rescheduleReasonText" class="mb-3 fst-italic">N/A</p>
                        <p class="fw-bold mb-1">New Proposed Date:</p>
                        <p id="rescheduledDateTime" class="mb-0 text-danger fw-bold">N/A</p>
                    </div>
                </div>

                <div id="modalReportContent" class="mt-4" style="display: none;">
                    <hr>
                    <h4 class="section-header"><i class="fas fa-clipboard-check me-2 text-success"></i>Class Report</h4>
                    <div class="list-group">
                        <div class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <h6 class="mb-0">Overall Class Rating</h6><small class="text-muted">Your general
                                    feedback on the session.</small>
                            </div>
                            <div class="report-value rating-stars fs-5" id="reportRating"></div>
                        </div>
                        <div class="list-group-item">
                            <h6 class="mb-2">Session Summary</h6>
                            <p class="text-muted" id="classSummarySentences"></p>
                        </div>
                    </div>
                </div>

                <div id="examView" class="mt-4" style="display: none;">
                    <hr>
                    <h4 class="section-header"><i class="fas fa-file-signature me-2 text-primary"></i>Exam Report</h4>
                    <div class="list-group">
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Evaluated By</h6><span class="text-muted"
                                    id="examValuationTeacher">N/A</span>
                            </div><i class="fas fa-user-check fs-2 text-info opacity-75"></i>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Performance</h6><span class="badge bg-primary rounded-pill fs-6"
                                    id="examPerformance">N/A</span>
                            </div><i class="fas fa-chart-line fs-2 text-warning opacity-75"></i>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Rating</h6>
                                <div class="rating-stars fs-5" id="examRating"></div>
                            </div><i class="fas fa-star-half-alt fs-2 text-success opacity-75"></i>
                        </div>
                        <div class="list-group-item text-center p-3" id="examDownloads"></div>
                    </div>
                </div>

                <div id="modalDynamicContent" class="mt-4">
                    <hr>
                    <h4 id="syllabusOverviewHeader" class="section-header"><i class="fas fa-tags me-2"></i>Syllabus
                        Overview</h4>
                    <div id="modalSyllabusNames" class="p-3 syllabus-tags"></div>
                    <hr>
                    <h4 id="keyTopicsHeader" class="section-header"><i class="fas fa-clipboard-list me-2"></i>Key
                        Topics & Path</h4>
                    <div id="modalSyllabusBody" class="p-3"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const style = document.createElement('style');
            style.innerHTML = `
        .syllabus-tags .syllabus-badge { background-color: var(--primary-light, #e0f7fa); color: var(--text-dark, #333); border: 1px solid #b2ebf2; font-weight: 500; padding: 0.4em 0.8em; margin: 0.2rem; font-size: 0.85rem; display: inline-block; }
        #modalSyllabusBody .list-group-item { border-left-width: 4px; margin-bottom: 0.5rem; border-radius: 0.25rem; }
        #modalSyllabusBody .border-primary { border-left-color: var(--primary-color, #00bcd4) !important; }
        #modalSyllabusBody .border-secondary { border-left-color: var(--secondary-color, #ff9800) !important; }
    `;
            document.head.appendChild(style);

            const detailsModal = document.getElementById('detailsModal');
            if (!detailsModal) return;

            const generateClassSummarySentence = (data) => {
                let sentences = [];
                if (data.classHeldStatus === 'Held') {
                    sentences.push('This class was successfully held as scheduled.');
                } else if (data.classHeldStatus === 'Not Held' && data.reasonNotHeld) {
                    sentences.push(
                    `This class was not held for the following reason: "${data.reasonNotHeld}".`);
                } else if (data.classHeldStatus === 'Not Held') {
                    sentences.push('This class was not held.');
                } else {
                    sentences.push('The status of this class session has been updated.');
                }
                if (data.homeworkStatus && data.homeworkStatus.toLowerCase() === 'yes') {
                    sentences.push('Homework was assigned for this session.');
                } else {
                    sentences.push('No new homework was assigned.');
                }
                if (data.quizStatus && data.quizStatus.toLowerCase() === 'yes') {
                    sentences.push('A quiz was part of this session.');
                } else {
                    sentences.push('No quiz was assigned.');
                }
                return sentences.join(' ');
            };

            const renderSyllabusOverview = (namesContainer, bodyContainer, selection) => {
                const syllabusNamesOnly = new Set();
                if (selection?.samacheer?.syllabus_name) {
                    selection.samacheer.syllabus_name.forEach(s => syllabusNamesOnly.add(s));
                }
                if (selection?.stages?.syllabus_name) {
                    selection.stages.syllabus_name.forEach(s => syllabusNamesOnly.add(s));
                }
                if (selection?.sobl?.syllabus_name) {
                    selection.sobl.syllabus_name.forEach(s => syllabusNamesOnly.add(s));
                }
                if (selection?.library?.book_name) {
                    selection.library.book_name.forEach(b => syllabusNamesOnly.add(b));
                }

                if (syllabusNamesOnly.size > 0) {
                    let namesHtml = '';
                    syllabusNamesOnly.forEach(name => {
                        namesHtml += `<span class="badge syllabus-badge">${name}</span>`;
                    });
                    namesContainer.innerHTML = namesHtml;
                } else {
                    namesContainer.innerHTML = '<p class="text-muted">No syllabus items assigned.</p>';
                }

                let keyTopicsHtml = '<div class="list-group">';
                let hasTopics = false;

                if (selection?.samacheer?.syllabus_name?.length > 0) {
                    hasTopics = true;
                    selection.samacheer.syllabus_name.forEach(name => {
                        const path =
                            `${selection.samacheer.class_name.join(', ')} &raquo; ${selection.samacheer.subject_name.join(', ')} &raquo; <strong>${name}</strong>`;
                        keyTopicsHtml +=
                            `<div class="list-group-item border-primary"><p class="mb-0"><strong>Samacheer:</strong> ${path}</p></div>`;
                    });
                }
                if (selection?.stages?.syllabus_name?.length > 0) {
                    hasTopics = true;
                    selection.stages.syllabus_name.forEach(name => {
                        const path =
                            `${selection.stages.stage_name.join(', ')} &raquo; <strong>${name}</strong>`;
                        keyTopicsHtml +=
                            `<div class="list-group-item border-secondary"><p class="mb-0"><strong>Stage:</strong> ${path}</p></div>`;
                    });
                }
                if (selection?.sobl?.syllabus_name?.length > 0) {
                    hasTopics = true;
                    selection.sobl.syllabus_name.forEach(name => {
                        const path =
                            `${selection.sobl.stage_name.join(', ')} &raquo; <strong>${name}</strong>`;
                        keyTopicsHtml +=
                            `<div class="list-group-item border-primary"><p class="mb-0"><strong>SOBL:</strong> ${path}</p></div>`;
                    });
                }
                if (selection?.library?.book_name?.length > 0) {
                    hasTopics = true;
                    selection.library.book_name.forEach(name => {
                        const path =
                            `${selection.library.type_name.join(', ')} &raquo; <strong>${name}</strong>`;
                        keyTopicsHtml +=
                            `<div class="list-group-item border-secondary"><p class="mb-0"><strong>Library:</strong> ${path}</p></div>`;
                    });
                }
                keyTopicsHtml += '</div>';

                if (hasTopics) {
                    bodyContainer.innerHTML = keyTopicsHtml;
                } else {
                    bodyContainer.innerHTML = '<p class="text-muted">No key topics available.</p>';
                }
            };

            const renderSyllabusReport = (bodyContainer, reportDetails) => {
                if (!reportDetails || reportDetails.length === 0) {
                    bodyContainer.innerHTML =
                        '<p class="text-muted">No specific syllabus progress was recorded for this session.</p>';
                    return;
                }
                let html = '<div class="list-group">';
                reportDetails.forEach(item => {
                    let starsHtml = '';
                    const rating = parseInt(item.rating, 10) || 0;
                    for (let i = 1; i <= 5; i++) {
                        starsHtml +=
                            `<i class="fas fa-star fa-xs ${i <= rating ? 'text-warning' : 'text-muted'}"></i>`;
                    }
                    let progressValue = 0;
                    let progressClass = '';
                    let progressText = (item.progress || 'not_started').toLowerCase();
                    switch (progressText) {
                        case 'started':
                            progressValue = 25;
                            progressClass = 'bg-warning';
                            break;
                        case 'in_progress':
                            progressValue = 50;
                            progressClass = 'bg-info';
                            break;
                        case 'completed':
                            progressValue = 100;
                            progressClass = 'bg-success';
                            break;
                        default:
                            progressValue = 0;
                            progressClass = '';
                            break;
                    }
                    const borderColorClass = item.category === 'Samacheer' || item.category === 'SOBL' ?
                        'border-primary' : 'border-secondary';
                    html += `
                <div class="list-group-item ${borderColorClass}">
                    <div class="d-flex w-100 justify-content-between">
                        <div class="mb-1">${item.path}</div>
                        <small class="text-nowrap ms-3">${starsHtml}</small>
                    </div>
                    <div class="progress mt-2" style="height: 10px;">
                        <div class="progress-bar ${progressClass}" role="progressbar" style="width: ${progressValue}%;" aria-valuenow="${progressValue}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <small class="text-muted">Progress: ${progressText.replace('_', ' ')}</small>
                </div>`;
                });
                html += '</div>';
                bodyContainer.innerHTML = html;
            };

            detailsModal.addEventListener('show.bs.modal', function(event) {
                const trigger = event.relatedTarget;
                const data = trigger.dataset;
                console.log(data);
                const status = (data.status || '').toLowerCase();
                const classType = data.classType || '';
                const examTypes = ['தேர்வு', 'ஆண்டுத் தேர்வு', 'மாற்று தேர்வு', 'மாற்று ஆண்டுத் தேர்வு'];
                const isTakenRegularClass = status === 'taken' && !examTypes.includes(classType);

                detailsModal.querySelector('#modalRescheduleContent').style.display = 'none';
                detailsModal.querySelector('#modalReportContent').style.display = 'none';
                detailsModal.querySelector('#examView').style.display = 'none';
                detailsModal.querySelectorAll('[data-modal-field]').forEach(el => el.style.display =
                    'block');
                detailsModal.querySelector('#syllabusOverviewHeader').style.display = 'block';
                detailsModal.querySelector('#modalSyllabusNames').style.display = 'block';

                detailsModal.querySelector('#modalTitle').textContent = data.modalTitle || 'Class Details';
                detailsModal.querySelectorAll('[data-modal-info]').forEach(el => {
                    const key = el.getAttribute('data-modal-info');
                    el.textContent = data[key] || 'N/A';
                    if (key === 'status') {
                        el.className = 'status-badge';
                        let statusClass = 'status-default';
                        if (status === 'taken') statusClass = 'status-taken';
                        else if (['rescheduled', 'upcoming', 'assign'].includes(status))
                            statusClass = 'status-upcoming';
                        else if (status === 'cancelled') statusClass = 'status-cancelled';
                        el.classList.add(statusClass);
                    }
                });

                if (examTypes.includes(classType) && status === "taken") {
                    const examView = detailsModal.querySelector('#examView');
                    examView.querySelector('#examValuationTeacher').textContent = data
                        .examValuationTeacher || 'Not Assigned';
                    examView.querySelector('#examPerformance').textContent = data.performance ||
                        'Not Graded';
                    const examRatingContainer = examView.querySelector('#examRating');
                    const examRating = parseInt(data.examRating, 10) || 0;
                    examRatingContainer.innerHTML = '';
                    if (examRating > 0) {
                        for (let i = 1; i <= 5; i++) {
                            examRatingContainer.innerHTML +=
                                `<i class="fas fa-star ${i <= examRating ? 'text-warning' : 'text-muted'}"></i>`;
                        }
                    } else {
                        examRatingContainer.innerHTML = '<span class="text-muted">Not Rated</span>';
                    }
                    const examDownloadsContainer = examView.querySelector('#examDownloads');
                    examDownloadsContainer.innerHTML = '';
                    if (data.questionPaperPath && data.questionPaperPath.length > 1) {
                        examDownloadsContainer.innerHTML +=
                            `<a href="${data.questionPaperPath}" target="_blank" class="btn btn-outline-primary me-2"><i class="fas fa-file-alt me-1"></i> Question Paper</a>`;
                    }
                    if (data.answersheetPath && data.answersheetPath.length > 1) {
                        examDownloadsContainer.innerHTML +=
                            `<a href="${data.answersheetPath}" target="_blank" class="btn btn-outline-success"><i class="fas fa-file-signature me-1"></i> Answer Sheet</a>`;
                    }
                    if (examDownloadsContainer.innerHTML === '') {
                        examDownloadsContainer.innerHTML =
                            '<p class="text-muted mb-0">No documents are available.</p>';
                    }
                    examView.style.display = 'block';
                } else {
                    if (status === 'rescheduled') {
                        const rescheduleContainer = detailsModal.querySelector('#modalRescheduleContent');
                        rescheduleContainer.querySelector('#rescheduleReasonText').textContent = data
                            .reasonNotHeld || 'No reason provided.';
                        rescheduleContainer.querySelector('#rescheduledDateTime').textContent = data
                            .rescheduledDate ?
                            new Date(data.rescheduledDate).toLocaleDateString('en-GB').replace(/\//g, '-') :
                            'Date not confirmed.';
                        rescheduleContainer.style.display = 'block';
                    } else if (isTakenRegularClass) {
                        const reportContainer = detailsModal.querySelector('#modalReportContent');
                        const rating = parseInt(data.rating, 10) || 0;
                        const ratingContainer = reportContainer.querySelector('#reportRating');
                        ratingContainer.innerHTML = '';
                        if (rating > 0) {
                            for (let i = 1; i <= 5; i++) {
                                ratingContainer.innerHTML +=
                                    `<i class="fas fa-star ${i <= rating ? 'text-warning' : 'text-muted'}"></i>`;
                            }
                        } else {
                            ratingContainer.innerHTML = '<span class="text-muted">Not Rated</span>';
                        }
                        reportContainer.querySelector('#classSummarySentences').textContent =
                            generateClassSummarySentence(data);
                        reportContainer.style.display = 'block';
                        // detailsModal.querySelector('[data-modal-field="studentName"]').style.display =
                        //     'none';
                    }
                }

                const syllabusNamesContainer = detailsModal.querySelector('#modalSyllabusNames');
                const syllabusBody = detailsModal.querySelector('#modalSyllabusBody');
                const keyTopicsHeader = detailsModal.querySelector('#keyTopicsHeader');
                syllabusNamesContainer.innerHTML =
                    '<p class="text-center text-muted">Loading Syllabus...</p>';
                syllabusBody.innerHTML = '';

                if (isTakenRegularClass) {
                    detailsModal.querySelector('#syllabusOverviewHeader').style.display = 'none';
                    syllabusNamesContainer.style.display = 'none';
                    keyTopicsHeader.innerHTML = '<i class="fas fa-tasks me-2"></i>Syllabus Progress Report';
                } else {
                    keyTopicsHeader.innerHTML =
                        '<i class="fas fa-clipboard-list me-2"></i>Key Topics & Path';
                }

                if (data.apiEndpoint) {
                    fetch(data.apiEndpoint)
                        .then(response => response.ok ? response.json() : Promise.reject('Network error'))
                        .then(response => {
                            if (isTakenRegularClass) {
                                renderSyllabusReport(syllabusBody, response.report_details);
                            } else {
                                renderSyllabusOverview(syllabusNamesContainer, syllabusBody, response
                                    .selection);
                            }
                        })
                        .catch(error => {
                            console.error('Syllabus Fetch Error:', error);
                            syllabusNamesContainer.innerHTML =
                                '<p class="text-center text-danger">Could not load syllabus.</p>';
                            syllabusBody.innerHTML = '';
                        });
                } else {
                    syllabusNamesContainer.innerHTML =
                        '<p class="text-muted">No syllabus information linked.</p>';
                }
            });
        });
    </script>
@endpush
