@extends('layouts.app')

@section('title', 'Student Attendance')

@section('content')
    <style>
        :root {
            /* Status Dot Colors */
            --dot-present: #00e676;
            --dot-absent: #ff1744;
            --dot-leave: #2979ff;
            --dot-rescheduled: #ff9100;
            --bg-regular: #e3f2fd;
            --bg-trial: #f3e5f5;
            --bg-special: #fff3e0;
            --bg-exam-monthly: #fffde7;
            --bg-exam-annual: #ffebee;
            --bg-resch-class: #ccf2f0;
            --bg-resch-exam: #efebe9;
            --text-dark: #37474f;
            --shadow-soft: 0 8px 30px rgba(0, 0, 0, 0.08);
             --header-main-title: #FFFFFF; /* White */
             --header-sub-title:  #BBDEFB; /* Light Blue */
            --primary-gradient: linear-gradient(135deg, var(--icon-bg-blue) 0%, #84bbf2 100%);
        }

        .assignment-main-icon {
            color: var(--icon-bg-blue);
        }


        /* --- Stats Cards --- */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #fff;
            border-radius: 20px;
            padding: 20px;
            box-shadow: var(--shadow-soft);
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            border-bottom: 4px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .card-total {
            border-bottom-color: #607d8b;
        }

        .card-present {
            border-bottom-color: var(--dot-present);
        }

        .card-absent {
            border-bottom-color: var(--dot-absent);
        }

        .card-leave {
            border-bottom-color: var(--dot-leave);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-label {
            font-size: 0.8rem;
            font-weight: 800;
            color: #90a4ae;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            color: var(--text-dark);
        }

        .stat-icon {
            font-size: 1.5rem;
            opacity: 0.2;
        }

        .stat-details {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
            margin-top: 0;
        }

        .stat-card.open .stat-details {
            max-height: 200px;
            margin-top: 15px;
            border-top: 1px dashed #eee;
            padding-top: 10px;
        }

        .sub-stat-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.85rem;
            margin-bottom: 5px;
            color: #546e7a;
        }

        .sub-val {
            font-weight: 700;
        }

        /* --- Calendar --- */
        .calendar-wrapper {
            background: #fff;
            border-radius: 24px;
            box-shadow: var(--shadow-soft);
            padding: 30px;
            min-height: 550px;
        }

        .cal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .cal-month {
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--text-dark);
        }

        .cal-nav-btn {
            background: #f0f4f8;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            color: #555;
            cursor: pointer;
            transition: 0.2s;
        }

        .cal-nav-btn:hover {
            background: #e1e8ed;
            color: #000;
        }

        .cal-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 12px;
            text-align: center;
        }

        .cal-day-label {
            font-size: 0.75rem;
            font-weight: 800;
            color: #b0bec5;
            margin-bottom: 10px;
        }

        .cal-date {
            height: 85px;
            border-radius: 16px;
            border: 2px solid transparent;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 8px;
            cursor: default;
            transition: all 0.2s;
            position: relative;
            background-color: #fff;
            /* Default */
        }

        .cal-date.selected {
            border-color: #2979ff !important;
            transform: scale(1.05);
            z-index: 10;
            box-shadow: 0 10px 20px rgba(41, 121, 255, 0.15);
        }

        .cal-date:hover {
            filter: brightness(0.95);
        }

        .date-num {
            font-weight: 700;
            font-size: 0.95rem;
            color: #455a64;
            margin-bottom: 4px;
        }

        /* --- TYPE CLASSES (Matches Controller Keys) --- */
        .type-regular {
            background: var(--bg-regular);
        }

        .type-trial {
            background: var(--bg-trial);
        }

        .type-special {
            background: var(--bg-special);
        }

        .type-exam-monthly {
            background: var(--bg-exam-monthly);
        }

        .type-exam-annual {
            background: var(--bg-exam-annual);
        }

        .type-resch-class {
            background: var(--bg-resch-class);
        }

        .type-resch-exam {
            background: var(--bg-resch-exam);
        }

        .type-none {
            background: #fff;
        }

        /* Dots */
        .status-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            display: inline-block;
            margin-top: auto;
            margin-bottom: 12px;
        }

        .dot-present {
            background: var(--dot-present);
            box-shadow: 0 0 8px var(--dot-present);
        }

        .dot-absent {
            background: var(--dot-absent);
            box-shadow: 0 0 8px var(--dot-absent);
        }

        .dot-leave {
            background: var(--dot-leave);
        }

        .dot-rescheduled {
            background: var(--dot-rescheduled);
        }

        /* --- Details Panel --- */
        .details-wrapper {
            position: sticky;
            top: 20px;
        }

        .class-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: var(--shadow-soft);
            overflow: hidden;
            display: none;
        }

        .class-card.active {
            display: block;
            animation: slideUp 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        /* --- Header Gradients --- */
        .class-header {
            padding: 20px;
            color: var(--dark-blue);
            text-align: center;
            transition: background 0.3s ease;
            border-radius: 8px;
        }

        /* .header-regular { background: linear-gradient(135deg, #64b5f6, #1976d2); }
                                .header-trial { background: linear-gradient(135deg, #ba68c8, #7b1fa2); }
                                .header-special { background: linear-gradient(135deg, #ffb74d, #f57c00); }
                                .header-exam-monthly { background: linear-gradient(135deg, #e57373, #c62828); }
                                .header-exam-annual { background: linear-gradient(135deg, #ef5350, #b71c1c); }
                                .header-resch-class { background: linear-gradient(135deg, #4db6ac, #00695c); }
                                .header-resch-exam { background: linear-gradient(135deg, #8d6e63, #4e342e); } */

        .header-regular {
            background: var(--bg-regular);
        }

        .header-trial {
            background: var(--bg-trial);
        }

        .header-special {
            background: var(--bg-special);
        }

        .header-exam-monthly {
            background: var(--bg-exam-monthly);
        }

        .header-exam-annual {
            background: var(--bg-exam-annual);
        }

        .header-resch-class {
            background: var(--bg-resch-class);
        }

        .header-resch-exam {
            background: var(--bg-resch-exam);
        }

        .header-none {
            background: #fff;
        }

        .class-body {
            padding: 20px;
            max-height: 600px;
            overflow-y: auto;
            background: #fafafa;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #cfd8dc;
            background: #fff;
            border-radius: 24px;
            box-shadow: var(--shadow-soft);
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <div class="hero-header mb-5">
        <!-- Floating icons updated to fit the Assignment theme (Book, Clock, Pencil) -->
        <i class="fas fa-calendar-alt floating-shape" style="top: 15%; left: 8%; font-size: 80px;"></i>
        <i class="fas fa-check-circle floating-shape" style="bottom: 20%; right: 15%; font-size: 40px; animation-delay: 1s;"></i>
        <i class="fas fa-history floating-shape" style="top: 20%; right: 40%; font-size: 50px; animation-delay: 2s;"></i>

        <div class="header-content">
            <div class="header-text-box">
                <a href="{{ route('dashboard') }}" class="back-btn">
                    <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                </a>
                <div class="title-wrapper">
                    <div class="assignment-main-icon">
                        <!-- Icon updated to Clipboard List -->
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div>
                        <!-- Title and Subtitle updated -->
                        <h5 class="main-title">Attendance Tracker</h5>
                        <p class="sub-title">Consistency is the key to mastering new skills!</p>
                    </div>
                </div>
            </div>

            <div class="mascot-area">
                <div class="chat-bubble">
                    <!-- Mascot Message updated -->
                    <h6 style="color:#23a6d5; font-weight:800; margin-bottom:5px;">Stay on track! 📅</h6>
                    <p style="margin:0; font-size:0.9rem; color:#555;">
                        Hello <b>{{ Auth::user()->student_name ?? 'Friend' }}</b>! Check the calendar to see your past
                            and upcoming classes.
                    </p>
                </div>
                <img src="{{ asset('student-portal/demo.png') }}" alt="Mascot" class="mascot-image">
            </div>
        </div>
    </div>

    <!-- Stats Row -->
    <div class="stats-container px-lg-5">
        <div class="stat-card card-total" onclick="toggleStat(this)">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Total Classes</div>
                    <div class="stat-value" id="countTotal">0</div>
                </div>
                <div class="stat-icon"><i class="fas fa-layer-group"></i></div>
            </div>
            <div class="stat-details" id="detailTotal"></div>
        </div>

        <div class="stat-card card-present" onclick="toggleStat(this)">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Attended</div>
                    <div class="stat-value text-success" id="countPresent">0</div>
                </div>
                <div class="stat-icon text-success"><i class="fas fa-check-circle"></i></div>
            </div>
            <div class="stat-details" id="detailPresent"></div>
        </div>

        <div class="stat-card card-absent" onclick="toggleStat(this)">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Absent</div>
                    <div class="stat-value text-danger" id="countAbsent">0</div>
                </div>
                <div class="stat-icon text-danger"><i class="fas fa-times-circle"></i></div>
            </div>
            <div class="stat-details" id="detailAbsent"></div>
        </div>

        <div class="stat-card card-leave" onclick="toggleStat(this)">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Leave</div>
                    <div class="stat-value text-primary" id="countLeave">0</div>
                </div>
                <div class="stat-icon text-primary"><i class="fas fa-user-clock"></i></div>
            </div>
            <div class="stat-details" id="detailLeave"></div>
        </div>
    </div>

    <div class="row px-lg-5">
        <div class="col-lg-8 mb-4">
            <div class="calendar-wrapper">
                <div class="cal-header">
                    <div class="cal-month" id="monthDisplay"></div>
                    <div class="d-flex gap-2">
                        <button class="cal-nav-btn" id="btnPrev"><i class="fas fa-chevron-left"></i></button>
                        <button class="cal-nav-btn" id="btnNext"><i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-3 mb-3 small text-muted">
                    <span class="d-flex align-items-center"><span class="legend-box type-trial rounded me-1"
                            style="width:12px;height:12px;"></span> Trial</span>
                    <span class="d-flex align-items-center"><span class="legend-box type-regular rounded me-1"
                            style="width:12px;height:12px;"></span> Regular</span>
                    <span class="d-flex align-items-center"><span class="legend-box type-special rounded me-1"
                            style="width:12px;height:12px;"></span> Special</span>
                    <span class="d-flex align-items-center"><span class="legend-box type-exam-monthly rounded me-1"
                            style="width:12px;height:12px;"></span> Exam</span>
                    <span class="d-flex align-items-center"><span class="legend-box type-exam-annual rounded me-1"
                            style="width:12px;height:12px;"></span> Annual Exam</span>
                    <span class="d-flex align-items-center"><span class="legend-box type-resch-class rounded me-1"
                            style="width:12px;height:12px;"></span> Resch. Class</span>
                    <span class="d-flex align-items-center"><span class="legend-box type-resch-exam rounded me-1"
                            style="width:12px;height:12px;"></span> Resch. Exam</span>
                </div>

                <div class="cal-grid">
                    <div class="cal-day-label">SUN</div>
                    <div class="cal-day-label">MON</div>
                    <div class="cal-day-label">TUE</div>
                    <div class="cal-day-label">WED</div>
                    <div class="cal-day-label">THU</div>
                    <div class="cal-day-label">FRI</div>
                    <div class="cal-day-label">SAT</div>
                </div>

                <div id="calendarGrid" class="cal-grid"></div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="details-wrapper">
                <div id="emptyState" class="empty-state">
                    <img src="https://cdn-icons-png.flaticon.com/512/2693/2693507.png" width="60"
                        class="mb-3 opacity-50">
                    <p class="fw-bold">Pick a date to see the fun!</p>
                </div>

                <div id="detailsCard" class="class-card">
                    <div id="cardHeader" class="class-header">
                        <h2 class="mb-0 fw-bold" id="detailDate" style="color: var(--primary-color);"></h2>
                        <span id="detailMonth" class="opacity-75"></span>
                    </div>
                    <div class="class-body" id="detailsContent"></div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function toggleStat(card) {
                card.classList.toggle('open');
            }

            document.addEventListener('DOMContentLoaded', function() {
                const grid = document.getElementById('calendarGrid');
                const monthLabel = document.getElementById('monthDisplay');
                const emptyState = document.getElementById('emptyState');
                const detailsCard = document.getElementById('detailsCard');
                const detailsContent = document.getElementById('detailsContent');
                const cardHeader = document.getElementById('cardHeader');

                let currentDate = new Date();
                const allEvents = @json($allEvents);
                const calendarData = @json($calendarData);

                function renderCalendar(date) {
                    grid.innerHTML = '';
                    const year = date.getFullYear();
                    const month = date.getMonth();

                    const monthNames = ["January", "February", "March", "April", "May", "June", "July", "August",
                        "September", "October", "November", "December"
                    ];
                    monthLabel.textContent = `${monthNames[month]} ${year}`;

                    calculateMonthlyStats(month + 1, year);

                    const firstDay = new Date(year, month, 1).getDay();
                    const daysInMonth = new Date(year, month + 1, 0).getDate();

                    for (let i = 0; i < firstDay; i++) {
                        const cell = document.createElement('div');
                        cell.className = 'cal-date type-none';
                        grid.appendChild(cell);
                    }

                    for (let d = 1; d <= daysInMonth; d++) {
                        const dateKey = `${year}-${String(month+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
                        const data = calendarData[dateKey];
                        const cell = document.createElement('div');
                        let className = 'cal-date';

                        // Fallback type if logic misses
                        let type = data ? data.type : 'none';
                        if (type === 'none' || !type) type = 'none'; // Keeps empty cells white

                        if (data) {
                            className += ` type-${type}`;
                            cell.style.cursor = 'pointer';
                            cell.onclick = () => fetchDetails(dateKey, d, monthNames[month], year, cell, type);
                        } else {
                            className += ' type-none';
                        }

                        cell.className = className;
                        let html = `<span class="date-num">${d}</span>`;

                        if (data && data.status) {
                            let dotClass = '';
                            if (data.status === 'present') dotClass = 'dot-present';
                            else if (data.status === 'absent') dotClass = 'dot-absent';
                            else if (data.status === 'leave') dotClass = 'dot-leave';
                            else if (data.status === 'rescheduled') dotClass = 'dot-rescheduled';

                            if (dotClass) html += `<span class="status-dot ${dotClass}"></span>`;
                        }
                        cell.innerHTML = html;
                        grid.appendChild(cell);
                    }
                }

                function calculateMonthlyStats(month, year) {
                    const monthlyEvents = allEvents.filter(ev => {
                        const d = new Date(ev.date);
                        return (d.getMonth() + 1) === month && d.getFullYear() === year;
                    });

                    let stats = {
                        total: {
                            count: 0,
                            types: {}
                        },
                        present: {
                            count: 0,
                            types: {}
                        },
                        absent: {
                            count: 0,
                            types: {}
                        },
                        leave: {
                            count: 0,
                            types: {}
                        }
                    };

                    monthlyEvents.forEach(ev => {
                        stats.total.count++;
                        incrementType(stats.total.types, ev.class_type);

                        let isPresent = (ev.class_held_status === 'held' || ev.status === 'taken');
                        let isLeave = (ev.class_held_status === 'not_held' && ev.reason_not_held && ev
                            .reason_not_held.toLowerCase().includes('leave'));
                        let isAbsent = (ev.class_held_status === 'not_held' && !isLeave);

                        if (isPresent) {
                            stats.present.count++;
                            incrementType(stats.present.types, ev.class_type);
                        } else if (isLeave) {
                            stats.leave.count++;
                            incrementType(stats.leave.types, ev.class_type);
                        } else if (isAbsent) {
                            stats.absent.count++;
                            incrementType(stats.absent.types, ev.class_type);
                        }
                    });

                    updateStatUI('countTotal', 'detailTotal', stats.total);
                    updateStatUI('countPresent', 'detailPresent', stats.present);
                    updateStatUI('countAbsent', 'detailAbsent', stats.absent);
                    updateStatUI('countLeave', 'detailLeave', stats.leave);
                }

                function incrementType(obj, type) {
                    if (!type) type = 'Regular';
                    obj[type] = (obj[type] || 0) + 1;
                }

                function updateStatUI(countId, detailId, data) {
                    document.getElementById(countId).innerText = String(data.count).padStart(2, '0');
                    let html = '';
                    for (const [type, count] of Object.entries(data.types)) {
                        html +=
                            `<div class="sub-stat-row"><span>${type}</span><span class="sub-val">${count}</span></div>`;
                    }
                    if (html === '') html = '<div class="text-muted small">No data</div>';
                    document.getElementById(detailId).innerHTML = html;
                }

                function fetchDetails(fullDateStr, day, month, year, cellElement, type) {
                    document.querySelectorAll('.cal-date').forEach(c => c.classList.remove('selected'));
                    cellElement.classList.add('selected');

                    emptyState.style.display = 'none';
                    detailsCard.classList.add('active');
                    detailsCard.style.display = 'block';
                    document.getElementById('detailDate').textContent = String(day).padStart(2, '0');
                    document.getElementById('detailMonth').textContent = `${month} ${year}`;

                    // Dynamic Header
                    cardHeader.className = `class-header header-${type}`;

                    detailsContent.innerHTML =
                        '<div class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x text-muted"></i></div>';

                    fetch(`{{ route('student.get-events') }}?date=${fullDateStr}`)
                        .then(response => response.json())
                        .then(data => {
                            detailsContent.innerHTML = data.html;
                        })
                        .catch(err => {
                            detailsContent.innerHTML =
                                '<p class="text-danger text-center">Failed to load data.</p>';
                        });
                }

                document.getElementById('btnPrev').addEventListener('click', () => {
                    currentDate.setMonth(currentDate.getMonth() - 1);
                    renderCalendar(currentDate);
                });
                document.getElementById('btnNext').addEventListener('click', () => {
                    currentDate.setMonth(currentDate.getMonth() + 1);
                    renderCalendar(currentDate);
                });

                renderCalendar(currentDate);
            });
        </script>
    @endpush
@endsection
