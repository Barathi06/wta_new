<style>
    .event-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        border: 1px solid #f1f5f9;
        margin-bottom: 15px;
        overflow: hidden;
        transition: transform 0.2s, box-shadow 0.2s;
        position: relative;
        padding-left: 6px; 
    }
    .event-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    }

    .accent-line {
        position: absolute; left: 0; top: 0; bottom: 0; width: 6px;
    }
    
    .line-regular { background: #1976d2; }
    .line-trial { background: #d81b60; }
    .line-special { background: #ef6c00; }
    .line-exam { background: #c62828; }
    .line-annual-exam { background: #4527a0; }
    .line-rescheduled { background: #00695c; }

    .event-header {
        padding: 15px 18px;
        border-bottom: 1px dashed #eff2f5;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .class-title {
        font-size: 1rem;
        font-weight: 700;
        color: #263238;
        margin: 0;
        text-transform: capitalize;
    }
    .class-time {
        font-size: 0.8rem;
        color: #78909c;
        font-weight: 600;
        margin-top: 2px;
    }

    .event-body { padding: 15px 18px; }

    .info-group { margin-bottom: 12px; }
    .info-group:last-child { margin-bottom: 0; }
    
    .info-label {
        font-size: 0.65rem;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #90a4ae;
        font-weight: 700;
        margin-bottom: 3px;
        display: flex; align-items: center; gap: 5px;
    }
    .info-value { font-size: 0.9rem; font-weight: 600; color: #455a64; }

    .syllabus-wrapper {
        margin-top: 15px;
        background: #f8f9fa;
        border-radius: 8px;
        border: 1px solid #e9ecef;
    }
    .syllabus-toggle {
        width: 100%;
        background: transparent;
        border: none;
        padding: 10px 15px;
        text-align: left;
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--secondary-color);
        display: flex; justify-content: space-between; align-items: center;
    }
    .syllabus-toggle:hover { background: #f1f3f5; border-radius: 8px; }
    
    .syllabus-list { padding: 0 15px 15px 15px; }
    .syl-item { padding: 8px 0; border-bottom: 1px solid #dee2e6; }
    .syl-item:last-child { border-bottom: none; }

    .syl-tag { font-size: 0.65rem; padding: 2px 6px; border-radius: 4px; font-weight: 700; display: inline-block; margin-bottom: 3px; text-transform: uppercase; }
    .tag-green { background: #e8f5e9; color: #2e7d32; }
    .tag-blue { background: #e3f2fd; color: #1565c0; }
    .tag-purple { background: #f3e5f5; color: #7b1fa2; }
    .tag-orange { background: #fff3e0; color: #ef6c00; }
    
    .syl-text { font-size: 0.85rem; color: #37474f; line-height: 1.35; }
    .syl-crumb { font-size: 0.75rem; color: #78909c; }
</style>

@if($events->isEmpty())
    <div class="text-center py-5">
        <i class="far fa-calendar-times fa-2x text-muted mb-3 opacity-25"></i>
        <p class="text-muted fw-bold small">No classes scheduled.</p>
    </div>
@else
    @foreach($events as $event)
        @php
            $typeClass = Str::slug($event->class_type ?? 'regular'); 

            $statusBadge = '<span class="badge bg-light text-secondary border">Upcoming</span>';
            if($event->status == 'rescheduled') $statusBadge = '<span class="badge bg-warning text-dark">Rescheduled</span>';
            elseif($event->class_held_status == 'not_held') $statusBadge = '<span class="badge bg-danger">Absent</span>';
            elseif($event->class_held_status == 'held' || $event->status == 'taken') $statusBadge = '<span class="badge bg-success">Present</span>';
            
            $hasSyllabus = ($event->samacheer->count() > 0 || $event->stage->count() > 0 || $event->sobl->count() > 0 || $event->book->count() > 0);
        @endphp

        <div class="event-card">
            <div class="accent-line line-{{ $typeClass }}"></div>

            <div class="event-header">
                <div>
                    <h5 class="class-title">{{ $event->class_type }}</h5>
                    <div class="class-time">
                        <i class="far fa-clock me-1"></i> 
                        {{ \Carbon\Carbon::parse($event->start_time)->format('h:i A') }} - 
                        {{ \Carbon\Carbon::parse($event->end_time)->format('h:i A') }}
                    </div>
                </div>
                <div>{!! $statusBadge !!}</div>
            </div>

            <div class="event-body">
                
                <div class="info-group">
                    <div class="info-label"><i class="fas fa-chalkboard-teacher"></i> Tutor</div>
                    <div class="info-value">{{ $event->teacher_name ?? 'Not Assigned' }}</div>
                </div>

                @if($event->status == 'rescheduled')
                    <div class="info-group">
                         <div class="info-label text-warning"><i class="fas fa-exchange-alt"></i> New Date</div>
                         <div class="info-value">{{ $event->rescheduled_date ?? 'To be announced' }}</div>
                    </div>
                @endif

                @if($event->class_held_status == 'not_held' && $event->status != 'rescheduled')
                    <div class="info-group">
                        <div class="info-label text-danger"><i class="fas fa-exclamation-circle"></i> Reason</div>
                        <div class="info-value text-danger">{{ $event->reason_not_held ?? 'N/A' }}</div>
                    </div>
                @endif

                @if($hasSyllabus)
                    <div class="syllabus-wrapper">
                        <button class="syllabus-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#sylList_{{ $event->id }}">
                            <span><i class="fas fa-book-open me-2"></i>Syllabus Covered</span>
                            <i class="fas fa-chevron-down small"></i>
                        </button>

                        <div class="collapse" id="sylList_{{ $event->id }}">
                            <div class="syllabus-list">
                                @foreach($event->samacheer as $sam)
                                    <div class="syl-item">
                                        <span class="syl-tag tag-green">Samacheer</span>
                                        <div class="syl-text">
                                            <span class="syl-crumb">{{ $sam->class_name }} &rsaquo; {{ $sam->subject_name }} &rsaquo;</span>
                                            <strong>{{ $sam->syllabus_name }}</strong>
                                        </div>
                                    </div>
                                @endforeach

                                @foreach($event->stage as $st)
                                    <div class="syl-item">
                                        <span class="syl-tag tag-blue">Stages</span>
                                        <div class="syl-text">
                                            <span class="syl-crumb">{{ $st->stage_name }} &rsaquo;</span>
                                            <strong>{{ $st->syllabus_name }}</strong>
                                        </div>
                                    </div>
                                @endforeach

                                @foreach($event->sobl as $sb)
                                    <div class="syl-item">
                                        <span class="syl-tag tag-purple">SOBL</span>
                                        <div class="syl-text">
                                            <span class="syl-crumb">{{ $sb->stage_name }} &rsaquo;</span>
                                            <strong>{{ $sb->syllabus_name }}</strong>
                                        </div>
                                    </div>
                                @endforeach

                                @foreach($event->book as $bk)
                                    <div class="syl-item">
                                        <span class="syl-tag tag-orange">Library</span>
                                        <div class="syl-text">
                                            <i class="fas fa-book me-1 opacity-50"></i> <strong>{{ $bk->book_name }}</strong>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endforeach
@endif