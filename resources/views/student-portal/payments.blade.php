@extends('layouts.app')

@section('title', 'Fee Details')

@section('content')

    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, var(--icon-bg-green) 0%, #00bfa5 100%);
            --dark-green: #00695c;
            --light-bg: #e0f2f1;
            --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            --header-main-title: #FFFFFF; /* White */
            --header-sub-title:  #DCEDC8; /* Pale Green */
        }

        .assignment-main-icon {
            color: var(--icon-bg-green);
        }

        .section-header-modern {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--border-color);
            margin-top: 40px;
        }

        .section-header-modern h4 {
            font-weight: 800;
            color: var(--color-dark-blue);
            margin: 0;
            font-size: 1.4rem;
        }

        .modern-card {
            background: var(--white-color);
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            border: 1px solid var(--border-color);
            margin-bottom: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
            position: relative;
        }

        .modern-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .card-header-custom {
            background: var(--white-color);
            padding: 20px 25px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .month-title {
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--color-dark-blue);
            margin-bottom: 5px;
        }

        .date-box {
            background: #ffedd5;
            color: var(--secondary-color);
            padding: 10px;
            border-radius: 10px;
            text-align: center;
            min-width: 60px;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .date-box i {
            font-size: 1.2rem;
            display: block;
            margin-bottom: 3px;
        }

        .fee-breakdown {
            padding: 25px;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .fee-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 0.95rem;
            color: var(--text-light);
        }

        .fee-row.total {
            border-top: 2px solid var(--border-color);
            padding-top: 15px;
            margin-top: 15px;
            font-weight: 800;
            color: var(--color-dark-blue);
            font-size: 1.1rem;
        }

        .status-badge {
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-pending {
            background-color: #fee2e2;
            color: #ef4444;
        }

        .status-partial {
            background-color: #ffedd5;
            color: #ea580c;
        }

        .status-paid {
            background-color: #dcfce7;
            color: #16a34a;
        }

        .summary-container {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .summary-item {
            flex: 1;
            min-width: 250px;
            max-width: 400px;
            background: var(--white-color);
            padding: 25px 30px;
            border-radius: 25px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .summary-item::before {
            content: '';
            position: absolute;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            top: -50px;
            right: -50px;
            opacity: 0.1;
        }

        .summary-net {
            background: linear-gradient(135deg, #fff5f5 0%, #ffffff 100%);
            border-left: 5px solid var(--color-orange);
        }

        .summary-net::before {
            background: var(--color-orange);
        }

        .summary-advance {
            background: linear-gradient(135deg, #f0fdfa 0%, #ffffff 100%);
            border-left: 5px solid var(--color-teal);
        }

        .summary-advance::before {
            background: var(--color-teal);
        }

        .summary-label {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .summary-value {
            font-size: 2.2rem;
            font-weight: 900;
            line-height: 1;
        }

        .summary-icon{
            opacity: 0.2;
            font-size: 2.5rem;
        }

        .text-gradient-orange {
            background: linear-gradient(to right, var(--color-orange), #ff5722);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .text-gradient-teal {
            background: linear-gradient(to right, var(--color-teal), var(--color-green));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .modal-content {
            border-radius: 20px;
            border: none;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            background: var(--light-gray-bg);
            border-bottom: 1px solid var(--border-color);
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
            padding: 20px 30px;
        }

        .modal-title {
            font-weight: 800;
            color: var(--color-dark-blue);
        }

        .btn-view-details {
            width: 100%;
            background: var(--color-teal);
            ;
            color: white;
            font-weight: 700;
            border: none;
            padding: 12px;
            border-radius: 12px;
            transition: all 0.2s;
            margin-top: auto;
        }

        .btn-view-details:hover {
            background: var(--secondary-color);
            color: white;
            transform: translateY(-2px);
        }
        .accordion-button {
            
            color: var(--color-dark-blue);
            font-weight: 700;
            border-radius: 10px !important;
            box-shadow: none;
            margin-bottom: 10px;
            border: none;
        }

        .accordion-button:not(.collapsed) {
            background-color: var(--color-teal);
            color: white;
        }

        .accordion-item {
            border: none;
            background: transparent;
        }

        .class-meta-info {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            margin-right: 15px;
        }

        .meta-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .meta-date {
            font-weight: 700;
        }

        .syllabus-content {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            margin-top: -5px;
        }

        .syllabus-type-badge {
            font-size: 0.7rem;
            text-transform: uppercase;
            font-weight: 800;
            padding: 4px 8px;
            border-radius: 4px;
            margin-bottom: 8px;
            display: inline-block;
        }

        .type-book {
            background: #e0f2f1;
            color: var(--color-teal);
        }

        .type-samacheer {
            background: #fff3e0;
            color: var(--color-orange);
        }

        .type-sobl {
            background: #e3f2fd;
            color: var(--secondary-color);
        }

        .type-stage {
            background: #f3e5f5;
            color: var(--icon-bg-purple);
        }

        .type-exam {
            background: #ffebee;
            color: var(--icon-bg-red);
        }

        .rating-star {
            color: var(--icon-bg-amber);
            font-size: 1rem;
            margin-right: 2px;
        }

        .rating-star-empty {
            color: #e0e0e0;
            font-size: 1rem;
            margin-right: 2px;
        }

        .year-slider-header {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 20px;
            background: var(--white-color);
            padding: 10px;
            border-radius: 50px;
            display: inline-flex;
            box-shadow: var(--card-shadow);
        }

        .carousel-control-prev,
        .carousel-control-next {
            position: relative;
            width: 40px;
            height: 40px;
            background: #ffedd5;
            border-radius: 50%;
            opacity: 1;
            color: var(--secondary-color);
        }

        .carousel-control-prev:hover,
        .carousel-control-next:hover {
            background: var(--secondary-color);
            color: white;
        }

        .year-display {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--color-dark-blue);
            margin: 0 20px;
            min-width: 100px;
            text-align: center;
        }

        .class-status-badge {
            font-size: 0.75rem;
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-badge-taken {
            background-color: #dcfce7;
            color: #16a34a;
        }

        .status-badge-assign {
            background-color: #e0f2f1;
            color: #00897b;
        }

        .status-badge-rescheduled {
            background-color: #fff7ed;
            color: #f97316;
        }

        .status-badge-absent {
            background-color: #fee2e2;
            color: #ef4444;
        }

        .class-status-dot {
            height: 10px;
            width: 10px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 5px;
        }

        .status-dot-taken {
            background-color: #22c55e;
        }

        .status-dot-other {
            background-color: #ef4444;
        }

        /* --- Payment History UI Changes --- */
        .history-container-fixed {
            min-height: 650px;
            /* Fixed minimum height to prevent glitching */
            max-height: 1000px;
            overflow-y: auto;
            padding: 5px;
        }

        .history-card {
            background: var(--white-color);
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 15px;
            border: 1px solid transparent;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .history-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        /* Paid Status Styles - Pastel Green */
        .history-card.card-paid {
            background-color: #f0fdf4;
            border-color: #bbf7d0;
        }

        .history-card.card-paid .icon-box {
            background-color: var(--white-color);
            color: var(--color-green);
        }

        /* Partial Status Styles - Pastel Orange */
        .history-card.card-partial {
            background-color: #fff7ed;
            border-color: #fed7aa;
        }

        .history-card.card-partial .icon-box {
            background-color: var(--white-color);
            color: var(--color-orange);
        }

        .icon-box {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        .history-details h6 {
            font-size: 1rem;
            margin-bottom: 2px;
            font-weight: 800;
            color: var(--color-dark-blue);
        }

        .history-details p {
            font-size: 0.8rem;
            margin-bottom: 0;
            color: var(--text-muted);
        }

        .history-amount {
            text-align: right;
        }

        .amount-val {
            font-size: 1.1rem;
            font-weight: 800;
            display: block;
        }

        .card-paid .amount-val {
            color: var(--color-green);
        }

        .card-partial .amount-val {
            color: var(--color-orange);
        }

        .status-pill {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            padding: 3px 10px;
            border-radius: 20px;
            display: inline-block;
            margin-top: 4px;
        }

        .card-paid .status-pill {
            background: #dcfce7;
            color: #16a34a;
        }

        .card-partial .status-pill {
            background: #ffedd5;
            color: #ea580c;
        }
    </style>

    <div class="hero-header mb-5">
        <i class="fas fa-coins floating-shape" style="top: 15%; left: 8%; font-size: 80px;"></i>
        <i class="fas fa-wallet floating-shape" style="bottom: 20%; right: 15%; font-size: 40px; animation-delay: 1s;"></i>
        <i class="fas fa-credit-card floating-shape" style="top: 20%; right: 40%; font-size: 50px; animation-delay: 2s;"></i>

        <div class="header-content">
            <div class="header-text-box">
                <a href="{{ route('dashboard') }}" class="back-btn">
                    <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                </a>
                <div class="title-wrapper">
                    <div class="assignment-main-icon">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                    <div>
                        <h5 class="main-title">Fee Details</h5>
                        <p class="sub-title">Manage your payments and view class entries.</p>
                    </div>
                </div>
            </div>

            <div class="mascot-area">
                <div class="chat-bubble">
                    <h6 style="color:#23a6d5; font-weight:800; margin-bottom:5px;">Payment Update! 💳</h6>
                    <p style="margin:0; font-size:0.9rem; color:#555;">
                        Hello <b>{{ Auth::user()->student_name }}</b>! Please check your dues below.
                    </p>
                </div>
                <img src="{{ asset('student-portal/demo.png') }}" alt="Mascot" class="mascot-image">
            </div>
        </div>
    </div>

    <div class="container px-4 mb-5">

        <div class="summary-container">
            <div class="summary-item summary-net">
                <div>
                    <div class="summary-label">Net Payable Amount</div>
                    <div class="summary-value text-gradient-orange">₹ {{ number_format($netPayable, 2) }}</div>
                </div>
                <div class="summary-icon text-danger">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>
            </div>

            <div class="summary-item summary-advance">
                <div>
                    <div class="summary-label">Advance Available</div>
                    <div class="summary-value text-gradient-teal">₹ {{ number_format($advanceAmount, 2) }}</div>
                </div>
                <div class="summary-icon text-success">
                    <i class="fas fa-coins"></i>
                </div>
            </div>
        </div>

        @if ($netPayable > 0)
            <div class="row justify-content-center mb-5">
                <div class="col-lg-6 text-center">
                    <button class="btn btn-lg w-50"
                        style="background: linear-gradient(135deg, var(--color-orange), #ff5722); color: white; border-radius: 50px; font-weight: 700; box-shadow: 0 10px 20px rgba(255, 133, 82, 0.4);">
                        <i class="fas fa-lock me-2"></i> Pay Now
                    </button>
                </div>
            </div>
        @endif

        <div class="section-header-modern">
            <h4><i class="fas fa-calendar-check me-2" style="color: var(--secondary-color);"></i> Monthly Fee Breakdown</h4>
        </div>

        <div class="row">
            @forelse($pendingFees as $fee)
                <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
                    <div class="modern-card w-100 d-flex flex-column">
                        <div class="card-header-custom">
                            <div>
                                <div class="month-title">{{ $fee->fee_for_month }}</div>
                                <small
                                    class="text-muted fw-bold">{{ \Carbon\Carbon::parse($fee->notification_dt)->format('Y') }}</small>
                                <div class="mt-2">
                                    @if ($fee->status == 'partially paid')
                                        <span class="status-badge status-partial">Partial</span>
                                    @else
                                        <span class="status-badge status-pending">Pending</span>
                                    @endif
                                </div>
                            </div>
                            <div class="date-box">
                                <i class="far fa-calendar-alt"></i>
                                <div>{{ \Carbon\Carbon::parse($fee->notification_dt)->format('d') }}</div>
                                <div>{{ \Carbon\Carbon::parse($fee->notification_dt)->format('M') }}</div>
                            </div>
                        </div>
                        <div class="fee-breakdown flex-grow-1">
                            <div class="fee-row">
                                <span>Actual Fee</span>
                                <span class="fw-bold" style="color: var(--color-dark-blue);">₹
                                    {{ number_format($fee->actual_amt, 2) }}</span>
                            </div>

                            @if ($fee->extra_fee_amt > 0)
                                <div class="fee-row">
                                    <span>Extra ({{ $fee->extra_fee_type }})</span>
                                    <span class="text-danger fw-bold">+ ₹
                                        {{ number_format($fee->extra_fee_amt, 2) }}</span>
                                </div>
                            @endif

                            @if ($fee->discount_amt > 0)
                                <div class="fee-row">
                                    <span>Discount ({{ $fee->discount_type }})</span>
                                    <span class="text-success fw-bold">- ₹
                                        {{ number_format($fee->discount_amt, 2) }}</span>
                                </div>
                            @endif

                            <div class="fee-row total">
                                <span>Grand Total</span>
                                <span>₹ {{ number_format($fee->calculated_grand_total, 2) }}</span>
                            </div>

                            @if ($fee->paid_amt > 0)
                                <div class="fee-row mt-2">
                                    <span>Paid</span>
                                    <span class="text-success">₹ {{ number_format($fee->paid_amt, 2) }}</span>
                                </div>
                            @endif

                            <div class="fee-row mt-2 pt-2 border-top">
                                <span class="text-danger fw-bold">Balance Due</span>
                                <span class="text-danger fw-bold" style="font-size: 1.2rem;">₹
                                    {{ number_format($fee->balance_due, 2) }}</span>
                            </div>

                            <button type="button" class="btn-view-details" data-bs-toggle="modal"
                                data-bs-target="#classModal-{{ $fee->id }}">
                                <i class="fas fa-list-ul me-2"></i> View Class Details
                            </button>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="classModal-{{ $fee->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <div>
                                    <h5 class="modal-title">{{ $fee->fee_for_month }} - Class & Syllabus</h5>
                                    <p class="mb-0 text-muted small">Complete breakdown of classes, syllabus, and exams.</p>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4" style="background: #fdfdfd;">

                                @if (count($fee->class_details) > 0)
                                    <div class="accordion" id="accordionClasses-{{ $fee->id }}">
                                        @foreach ($fee->class_details as $index => $class)
                                            @php
                                                $examTypes = [
                                                    'thervu',
                                                    'aandu thervu',
                                                    'maatru thervu',
                                                    'maatru aandu thervu',
                                                    'Exam',
                                                    'Annual Exam',
                                                ];
                                                $isExam =
                                                    in_array(
                                                        strtolower($class->class_type),
                                                        array_map('strtolower', $examTypes),
                                                    ) || $class->examDetail;

                                                $statusClass = 'status-badge-assign';
                                                $statusText = 'Assigned';
                                                $dotClass = 'status-dot-other';

                                                if ($class->status == 'taken') {
                                                    $statusClass = 'status-badge-taken';
                                                    $statusText = 'Taken';
                                                    $dotClass = 'status-dot-taken';
                                                } elseif ($class->status == 'rescheduled') {
                                                    $statusClass = 'status-badge-rescheduled';
                                                    $statusText = 'Rescheduled';
                                                    $dotClass = 'status-dot-other';
                                                } elseif ($class->status == 'student_absent') {
                                                    $statusClass = 'status-badge-absent';
                                                    $statusText = 'Absent';
                                                    $dotClass = 'status-dot-other';
                                                }
                                            @endphp
                                            <div class="accordion-item mb-3">
                                                <h2 class="accordion-header"
                                                    id="heading-{{ $fee->id }}-{{ $index }}">
                                                    <button class="accordion-button collapsed" type="button"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#collapse-{{ $fee->id }}-{{ $index }}"
                                                        aria-expanded="false">
                                                        <div class="class-meta-info">
                                                            <div class="meta-left">
                                                                <span class="class-status-dot {{ $dotClass }}"></span>
                                                                <span class="meta-date"
                                                                    style="color: var(--secondary-color);">
                                                                    {{ \Carbon\Carbon::parse($class->date)->format('d M') }}
                                                                </span>
                                                                <span
                                                                    class="text-dark fw-bold ms-3">{{ \Carbon\Carbon::parse($class->start_time)->format('h:i A') }}</span>
                                                            </div>
                                                            <div class="d-flex align-items-center gap-2">
                                                                <span
                                                                    class="class-status-badge {{ $statusClass }}">{{ $statusText }}</span>
                                                                <span
                                                                    class="text-muted small ms-2">{{ $class->class_type }}</span>
                                                            </div>
                                                        </div>
                                                    </button>
                                                </h2>
                                                <div id="collapse-{{ $fee->id }}-{{ $index }}"
                                                    class="accordion-collapse collapse"
                                                    data-bs-parent="#accordionClasses-{{ $fee->id }}">
                                                    <div class="accordion-body">
                                                        <div class="syllabus-content"
                                                            style="border-top: 4px solid var(--color-teal);">

                                                            @if ($isExam)
                                                                <span class="syllabus-type-badge type-exam">EXAM</span>
                                                                @if ($class->status == 'taken' && $class->examDetail)
                                                                    <h5 class="fw-bold text-dark mt-2">Exam Performance
                                                                    </h5>
                                                                    <div class="mt-3">
                                                                        <p class="mb-1 text-dark fw-bold">Valuation: <span
                                                                                class="fw-normal">{{ $class->examDetail->performance ?? 'Pending' }}</span>
                                                                        </p>
                                                                        <div class="d-flex align-items-center">
                                                                            <strong class="me-2">Rating:</strong>
                                                                            @for ($i = 1; $i <= 5; $i++)
                                                                                <i
                                                                                    class="fas fa-star {{ $i <= ($class->examDetail->rating ?? 0) ? 'rating-star' : 'rating-star-empty' }}"></i>
                                                                            @endfor
                                                                        </div>
                                                                    </div>
                                                                @else
                                                                    <p class="text-muted mt-2 mb-0">Exam Syllabus
                                                                        Scheduled.</p>
                                                                @endif
                                                            @else
                                                                @foreach ($class->book as $book)
                                                                    <div class="mb-3">
                                                                        <span class="syllabus-type-badge type-book">Book
                                                                            Reading</span>
                                                                        <h6 class="fw-bold mb-1"
                                                                            style="color: var(--color-teal);">
                                                                            {{ $book->book_name }}</h6>
                                                                        @if ($class->status == 'taken')
                                                                            <div class="progress mt-2"
                                                                                style="height: 6px; background-color: #e9ecef;">
                                                                                @php
                                                                                    $width = '0%';
                                                                                    $color = 'bg-secondary';
                                                                                    if (
                                                                                        $book->progress == 'completed'
                                                                                    ) {
                                                                                        $width = '100%';
                                                                                        $color = 'bg-success';
                                                                                    } elseif (
                                                                                        $book->progress == 'in_progress'
                                                                                    ) {
                                                                                        $width = '50%';
                                                                                        $color = 'bg-info';
                                                                                    } elseif (
                                                                                        $book->progress == 'started'
                                                                                    ) {
                                                                                        $width = '25%';
                                                                                        $color = 'bg-warning';
                                                                                    }
                                                                                @endphp
                                                                                <div class="progress-bar {{ $color }}"
                                                                                    role="progressbar"
                                                                                    style="width: {{ $width }}">
                                                                                </div>
                                                                            </div>
                                                                            <div
                                                                                class="mt-1 d-flex justify-content-between align-items-center">
                                                                                <span class="text-muted small">Progress:
                                                                                    {{ str_replace('_', ' ', $book->progress) }}</span>
                                                                                <div>
                                                                                    @for ($i = 1; $i <= 5; $i++)
                                                                                        <i
                                                                                            class="fas fa-star {{ $i <= $book->rating ? 'rating-star' : 'rating-star-empty' }}"></i>
                                                                                    @endfor
                                                                                </div>
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                @endforeach

                                                                @foreach ($class->samacheer as $sama)
                                                                    <div class="mb-3">
                                                                        <span
                                                                            class="syllabus-type-badge type-samacheer">Samacheer</span>
                                                                        <h6 class="fw-bold mb-1"
                                                                            style="color: var(--color-dark-blue);">
                                                                            {{ $sama->subject_name }} »
                                                                            {{ $sama->syllabus_name }}</h6>
                                                                        @if ($class->status == 'taken')
                                                                            <div class="progress mt-2"
                                                                                style="height: 6px; background-color: #e9ecef;">
                                                                                @php
                                                                                    $width = '0%';
                                                                                    $color = 'bg-secondary';
                                                                                    if (
                                                                                        $sama->progress == 'completed'
                                                                                    ) {
                                                                                        $width = '100%';
                                                                                        $color = 'bg-success';
                                                                                    } elseif (
                                                                                        $sama->progress == 'in_progress'
                                                                                    ) {
                                                                                        $width = '50%';
                                                                                        $color = 'bg-info';
                                                                                    } elseif (
                                                                                        $sama->progress == 'started'
                                                                                    ) {
                                                                                        $width = '25%';
                                                                                        $color = 'bg-warning';
                                                                                    }
                                                                                @endphp
                                                                                <div class="progress-bar {{ $color }}"
                                                                                    role="progressbar"
                                                                                    style="width: {{ $width }}">
                                                                                </div>
                                                                            </div>
                                                                            <div
                                                                                class="mt-1 d-flex justify-content-between align-items-center">
                                                                                <span class="text-muted small">Progress:
                                                                                    {{ str_replace('_', ' ', $sama->progress) }}</span>
                                                                                <div>
                                                                                    @for ($i = 1; $i <= 5; $i++)
                                                                                        <i
                                                                                            class="fas fa-star {{ $i <= $sama->rating ? 'rating-star' : 'rating-star-empty' }}"></i>
                                                                                    @endfor
                                                                                </div>
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                @endforeach

                                                                @foreach ($class->sobl as $sobl)
                                                                    <div class="mb-3">
                                                                        <span
                                                                            class="syllabus-type-badge type-sobl">SOBL</span>
                                                                        <h6 class="fw-bold mb-1">{{ $sobl->stage_name }} »
                                                                            {{ $sobl->syllabus_name }}</h6>
                                                                        @if ($class->status == 'taken')
                                                                            <div class="progress mt-2"
                                                                                style="height: 6px; background-color: #e9ecef;">
                                                                                @php
                                                                                    $width = '0%';
                                                                                    $color = 'bg-secondary';
                                                                                    if (
                                                                                        $sobl->progress == 'completed'
                                                                                    ) {
                                                                                        $width = '100%';
                                                                                        $color = 'bg-success';
                                                                                    } elseif (
                                                                                        $sobl->progress == 'in_progress'
                                                                                    ) {
                                                                                        $width = '50%';
                                                                                        $color = 'bg-info';
                                                                                    } elseif (
                                                                                        $sobl->progress == 'started'
                                                                                    ) {
                                                                                        $width = '25%';
                                                                                        $color = 'bg-warning';
                                                                                    }
                                                                                @endphp
                                                                                <div class="progress-bar {{ $color }}"
                                                                                    role="progressbar"
                                                                                    style="width: {{ $width }}">
                                                                                </div>
                                                                            </div>
                                                                            <div
                                                                                class="mt-1 d-flex justify-content-between align-items-center">
                                                                                <span class="text-muted small">Progress:
                                                                                    {{ str_replace('_', ' ', $sobl->progress) }}</span>
                                                                                <div>
                                                                                    @for ($i = 1; $i <= 5; $i++)
                                                                                        <i
                                                                                            class="fas fa-star {{ $i <= $sobl->rating ? 'rating-star' : 'rating-star-empty' }}"></i>
                                                                                    @endfor
                                                                                </div>
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                @endforeach

                                                                @foreach ($class->stage as $stg)
                                                                    <div class="mb-3">
                                                                        <span class="syllabus-type-badge type-stage">Katral
                                                                            Nilaigal</span>
                                                                        <h6 class="fw-bold mb-1">{{ $stg->stage_name }} »
                                                                            {{ $stg->syllabus_name }}</h6>
                                                                        @if ($class->status == 'taken')
                                                                            <div class="progress mt-2"
                                                                                style="height: 6px; background-color: #e9ecef;">
                                                                                @php
                                                                                    $width = '0%';
                                                                                    $color = 'bg-secondary';
                                                                                    if ($stg->progress == 'completed') {
                                                                                        $width = '100%';
                                                                                        $color = 'bg-success';
                                                                                    } elseif (
                                                                                        $stg->progress == 'in_progress'
                                                                                    ) {
                                                                                        $width = '50%';
                                                                                        $color = 'bg-info';
                                                                                    } elseif (
                                                                                        $stg->progress == 'started'
                                                                                    ) {
                                                                                        $width = '25%';
                                                                                        $color = 'bg-warning';
                                                                                    }
                                                                                @endphp
                                                                                <div class="progress-bar {{ $color }}"
                                                                                    role="progressbar"
                                                                                    style="width: {{ $width }}">
                                                                                </div>
                                                                            </div>
                                                                            <div
                                                                                class="mt-1 d-flex justify-content-between align-items-center">
                                                                                <span class="text-muted small">Progress:
                                                                                    {{ str_replace('_', ' ', $stg->progress) }}</span>
                                                                                <div>
                                                                                    @for ($i = 1; $i <= 5; $i++)
                                                                                        <i
                                                                                            class="fas fa-star {{ $i <= $stg->rating ? 'rating-star' : 'rating-star-empty' }}"></i>
                                                                                    @endfor
                                                                                </div>
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                @endforeach
                                                            @endif

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center py-5">
                                        <i
                                            class="fas fa-folder-open fa-3x text-muted mb-3 opacity-50 default_cursor_land"></i>
                                        <p class="text-muted">No class entries recorded for this month.</p>
                                    </div>
                                @endif

                            </div>
                            <div class="modal-footer" style="background: var(--light-gray-bg); border-top: none;">
                                <button type="button" class="btn btn-secondary rounded-pill px-4"
                                    data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>

            @empty
                <div class="col-12">
                    <div class="alert text-center py-5"
                        style="background: var(--white-color); border-radius: 20px; box-shadow: var(--card-shadow);">
                        <i class="fas fa-check-circle fs-1 mb-3 text-success"></i>
                        <h5 class="fw-bold">No Pending Dues</h5>
                        <p class="text-muted">You are all caught up! There are no pending fee records.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="section-header-modern mt-5">
            <h4><i class="fas fa-history me-2" style="color: var(--color-purple);"></i> Payment History</h4>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div id="paymentHistoryCarousel" class="carousel slide" data-bs-interval="false">
                    <div class="year-slider-header">
                        <button class="carousel-control-prev" type="button" data-bs-target="#paymentHistoryCarousel"
                            data-bs-slide="prev">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <span class="year-display" id="currentYearDisplay">
                            {{ $paymentHistory->keys()->first() ?? date('Y') }}
                        </span>
                        <button class="carousel-control-next" type="button" data-bs-target="#paymentHistoryCarousel"
                            data-bs-slide="next">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>

                    <div class="carousel-inner">
                        @foreach ($paymentHistory as $year => $records)
                            <div class="carousel-item {{ $loop->first ? 'active' : '' }}"
                                data-year="{{ $year }}">
                                <div class="history-container-fixed">
                                    @foreach ($records as $history)
                                        @php
                                            $isPartial = $history->status == 'partially paid';
                                            $cardClass = $isPartial ? 'card-partial' : 'card-paid';
                                        @endphp
                                        <div class="history-card {{ $cardClass }}">
                                            <div class="d-flex align-items-center">
                                                <div class="icon-box">
                                                    <i
                                                        class="{{ $isPartial ? 'fas fa-hourglass-half' : 'fas fa-check-circle' }}"></i>
                                                </div>
                                                <div class="ms-3 history-details">
                                                    <h6>{{ \Carbon\Carbon::parse($history->notification_dt)->format('F Y') }}
                                                        Fee</h6>
                                                    <p>Paid:
                                                        {{ \Carbon\Carbon::parse($history->paid_dt)->format('d M, Y') }}
                                                    </p>
                                                    <p>{{ $history->paid_notify ?? 'No Email' }}</p>
                                                </div>
                                            </div>
                                            <div class="history-amount">
                                                <span class="amount-val">₹
                                                    {{ number_format($history->paid_amt, 2) }}</span>
                                                <span class="status-pill">{{ $history->status }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                        @if ($paymentHistory->isEmpty())
                            <div class="carousel-item active">
                                <div class="alert text-center text-muted py-5">No payment history found.</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        var myCarousel = document.getElementById('paymentHistoryCarousel')
        myCarousel.addEventListener('slid.bs.carousel', function(e) {
            var activeItem = e.relatedTarget;
            var year = activeItem.getAttribute('data-year');
            if (year) {
                document.getElementById('currentYearDisplay').innerText = year;
            }
        })
    </script>

@endsection
