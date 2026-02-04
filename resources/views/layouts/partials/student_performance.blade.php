<style>
    .timeline-wrapper {
        position: relative;
        padding-left: 20px;
        border-left: 2px solid #e2e8f0;
        margin-left: 10px;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 20px;
        background: #fff;
        border: 1px solid #f1f5f9;
        border-radius: 10px;
        padding: 15px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.02);
    }

    .timeline-item::before {
        content: '';
        position: absolute;
        left: -26px;
        top: 20px;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #fff;
        border: 2px solid #3b82f6;
    }

    .status-pill {
        font-size: 10px;
        padding: 2px 8px;
        border-radius: 10px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .bg-soft-success {
        background: #dcfce7;
        color: #166534;
    }

    .bg-soft-warning {
        background: #fef3c7;
        color: #92400e;
    }

    .bg-soft-danger {
        background: #fee2e2;
        color: #991b1b;
    }

    .accordion-button:not(.collapsed) {
        background-color: #f8fafc;
        color: #3b82f6;
    }

    .accordion-item {
        border: 1px solid #f1f5f9;
        margin-bottom: 8px;
        border-radius: 8px !important;
        overflow: hidden;
    }
</style>

<!-- Today's Classes -->
<div class="mb-4">
    <h5 class="fw-bold text-dark mb-3"><i class="fas fa-calendar-day me-2 text-primary"></i>Today's Classes</h5>
    @if ($todaysClasses->count() > 0)
        <div class="timeline-wrapper">
            @foreach ($todaysClasses as $class)
                <div class="timeline-item">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-bold text-dark">
                                {{ \Carbon\Carbon::parse($class->t_start_time)->format('h:i A') }}</div>
                            <div class="small text-muted">To
                                {{ \Carbon\Carbon::parse($class->t_end_time)->format('h:i A') }}</div>
                        </div>
                        <div class="flex-grow-1 px-3">
                            <div class="fw-bold">{{ $class->class_type ?? 'Regular Class' }}</div>
                            <div class="small text-muted">{{ $class->title ?? 'No Topic' }}</div>
                        </div>
                        <span
                            class="status-pill {{ $class->status == 'taken' ? 'bg-soft-success' : 'bg-soft-warning' }}">
                            {{ $class->status }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-light border text-center text-muted small">No classes scheduled for today.</div>
    @endif
</div>

<!-- Upcoming Classes -->
<div class="mb-4">
    <h5 class="fw-bold text-dark mb-3"><i class="fas fa-calendar-alt me-2 text-info"></i>Upcoming</h5>
    <div class="row g-2">
        @forelse($upcomingClasses as $class)
            <div class="col-md-4">
                <div class="p-3 border rounded bg-white text-center">
                    <div class="fw-bold text-primary">{{ \Carbon\Carbon::parse($class->t_date)->format('d M') }}</div>
                    <div class="small fw-bold text-dark mt-1">
                        {{ \Carbon\Carbon::parse($class->t_start_time)->format('h:i A') }}</div>
                    <div class="badge bg-light text-dark mt-2 border">{{ $class->class_type }}</div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light border text-center text-muted small">No upcoming classes found.</div>
            </div>
        @endforelse
    </div>
</div>

<!-- Past History (Accordion) -->
<div>
    <h5 class="fw-bold text-dark mb-3"><i class="fas fa-history me-2 text-secondary"></i>Class History & Reports</h5>
    <div class="accordion" id="studentHistoryAccordion">
        @forelse($pastClasses as $index => $class)
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading{{ $index }}">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapse{{ $index }}">
                        <div class="d-flex w-100 justify-content-between align-items-center pe-3">
                            <div>
                                <span
                                    class="fw-bold text-dark">{{ \Carbon\Carbon::parse($class->t_date)->format('d M Y') }}</span>
                                <span class="text-muted small ms-2">{{ $class->class_type }}</span>
                            </div>
                            <div>
                                @if ($class->homework)
                                    <i class="fas fa-book-open text-{{ $class->homework->is_completed ? 'success' : 'warning' }} me-2"
                                        title="Homework"></i>
                                @endif
                                @if ($class->quizAssignment)
                                    <i class="fas fa-question-circle text-primary" title="Quiz"></i>
                                @endif
                            </div>
                        </div>
                    </button>
                </h2>
                <div id="collapse{{ $index }}" class="accordion-collapse collapse"
                    data-bs-parent="#studentHistoryAccordion">
                    <div class="accordion-body bg-light">
                        <div class="row">
                            <div class="col-md-6 border-end">
                                <h6 class="fw-bold small text-uppercase text-muted">Homework</h6>
                                @if ($class->homework)
                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <span
                                            class="badge {{ $class->homework->is_completed ? 'bg-success' : 'bg-warning' }}">
                                            {{ $class->homework->is_completed ? 'Completed' : 'Pending' }}
                                        </span>
                                        <a href="{{ route('homeworks.index') }}?highlight={{ $class->homework->id }}"
                                            class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 11px;">
                                            View Homework <i class="fas fa-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                    <div class="small mt-2 text-muted">
                                        {{ $class->homework->custom_instructions ?? 'No instructions' }}</div>
                                @else
                                    <span class="text-muted small fst-italic">No homework assigned.</span>
                                @endif
                            </div>
                            <div class="col-md-6 ps-4">
                                <h6 class="fw-bold small text-uppercase text-muted">Quiz</h6>
                                @if ($class->quizAssignment)
                                    <div class="mt-2">
                                        <span class="badge bg-info">Assigned</span>
                                        <a href="{{ route('quiz-assignments.index', $class->quizAssignment->id) }}?highlight={{ $class->quizAssignment->id }}"
                                            class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 11px;">
                                            View Quiz <i class="fas fa-arrow-right ms-1"></i>
                                        </a>
                                        <div class="small mt-2 text-muted">
                                            {{ $class->quizAssignment->remarks ?? 'No remarks' }}</div>
                                    </div>
                                @else
                                    <span class="text-muted small fst-italic">No quiz assigned.</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="alert alert-light border text-center text-muted small">No class history available.</div>
        @endforelse
    </div>
</div>
