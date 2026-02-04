<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title')</title>

    <link rel="icon" href="{{ $schoolDtl && $schoolDtl->logo ? asset($schoolDtl->logo) : asset('logo/logo.png') }}"
        type="image/x-icon" />

    <link rel="preload" href="{{ asset('admin/fonts/fontawesome/fa-solid-900.woff2') }}" as="font"
        type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('admin/fonts/fontawesome/fa-regular-400.woff2') }}" as="font"
        type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('admin/fonts/fontawesome/fa-brands-400.woff2') }}" as="font"
        type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('admin/fonts/simple-line-icons/Simple-Line-Icons.woff2?v=2.4.0') }}"
        as="font" type="font/woff2" crossorigin>

    <script src="{{ asset('admin/js/plugin/webfont/webfont.min.js') }}"></script>
    <script>
        WebFont.load({
            google: {
                families: ["Public Sans:300,400,500,600,700"]
            },
            custom: {
                families: [
                    "Font Awesome 5 Solid",
                    "Font Awesome 5 Regular",
                    "Font Awesome 5 Brands",
                    "simple-line-icons",
                ],
                urls: ["{!! asset('admin/css/fonts.min.css') !!}"],
            },
            active: function() {
                sessionStorage.fonts = true;
            },
        });
    </script>

    <link rel="stylesheet" href="{{ asset('admin/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/css/scintroadmin.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/css/flatpickr.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/css/tex.min.css') }}" />
    <script src="{{ asset('admin/js/core/jquery-3.7.1.min.js') }}"></script>

    <style>
        .modal-body-custom {
            background-color: #f7f9fc;
            padding: 20px;
        }

        .notify-item {
            display: flex;
            align-items: center;
            background: #ffffff;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 12px;
            text-decoration: none !important;
            color: #333 !important;
            border: 1px solid #edf2f9;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.02);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .notify-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.08);
            border-color: #dbeafe;
        }

        .notify-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: transparent;
            transition: 0.3s;
        }

        .notify-item:hover::before {
            background: #4e73df;
        }

        /* 1. Main Container Layout */
        .notify-icon-box {
            display: inline-flex;
            /* Keeps box tight to content */
            align-items: center;
            /* Vertically centers icon and text */
            justify-content: center;
            padding: 17px 17px;
            border-radius: 8px;
            border: none;
            margin-right: 1rem;

            font-size: 13px;
            font-weight: 600;
            line-height: 1.2;
            text-decoration: none;
            white-space: nowrap;
            /* Prevents text breaking */
            transition: all 0.2s ease;
            /* Smooth hover effect */
            cursor: pointer;
        }

        /* 2. Optical Alignment for Icons */
        /* This ensures icons (<i> or <svg>) are chemically centered */
        .notify-icon-box i,
        .notify-icon-box svg {
            font-size: 15px;
            /* Slightly larger than text */
            display: block;
            /* Removes font line-height issues */
            margin-top: -1px;
            /* Tiny optical fix to lift icon */
        }

        /* 3. Your Existing Color Classes */

        /* Note: In your code, "blue" has green colors. I kept your code as is. */
        .icon-grad-blue {
            background-color: #ecfdf5;
            /* Mint Green Background */
            color: #10b981;
            /* Emerald Text */
        }

        /* Note: In your code, "green" has blue colors. I kept your code as is. */
        .icon-grad-green {
            background-color: #eff6ff;
            /* Light Blue Background */
            color: #3b82f6;
            /* Royal Blue Text */
        }

        .icon-grad-red {
            background-color: #fffbeb;
            /* Light Amber Background */
            color: #d97706;
            /* Amber Text */
        }

        .icon-grad-orange {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: #fff;
            box-shadow: 0 4px 10px rgba(245, 158, 11, 0.2);
            /* Added soft shadow */
        }

        /* Optional: Hover effect for better UX */
        .notify-icon-box:hover {
            transform: translateY(-1px);
            filter: brightness(0.97);
        }

        .notify-content {
            flex-grow: 1;
        }

        .notify-title {
            font-weight: 700;
            font-size: 15px;
            margin-bottom: 2px;
            color: #2e384d;
        }

        .notify-meta {
            font-size: 12px;
            color: #8795a1;
            margin-bottom: 4px;
            display: block;
        }

        .notify-desc {
            font-size: 13px;
            color: #5e6e82;
            margin: 0;
        }

        .notify-desc b {
            color: #4e73df;
        }

        .notify-action {
            margin-left: 10px;
            color: #cbd5e0;
            transition: 0.3s;
        }

        .notify-item:hover .notify-action {
            color: #4e73df;
            transform: translateX(3px);
        }

        /* Container Variables for easy theming */
        .nav-pills-custom {
            --primary-color: #4e73df;
            --primary-dark: #224abe;
            --danger-start: #e74a3b;
            --danger-end: #c0392b;
            --text-muted: #64748b;
            --bg-inactive: #f8f9fc;
            --border-color: #e2e8f0;
        }

        /* Base Nav Link Style */
        .nav-pills-custom .nav-link {
            position: relative;
            padding: 12px 24px;
            margin: 0 6px;

            font-weight: 600;
            font-size: 0.95rem;
            letter-spacing: 0.3px;

            color: var(--text-muted);
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 12px;

            /* Smooth Transition for all interactive properties */
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            z-index: 1;
        }

        /* Hover State (Not Active) */
        .nav-pills-custom .nav-link:not(.active):hover {
            color: var(--primary-color);
            background: rgba(78, 115, 223, 0.04);
            border-color: rgba(78, 115, 223, 0.3);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        /* Focus State (For Accessibility) */
        .nav-pills-custom .nav-link:focus-visible {
            outline: 2px solid var(--primary-color);
            outline-offset: 2px;
        }

        /* Active State */
        .nav-pills-custom .nav-link.active {
            color: #fff;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            border-color: transparent;

            /* Refined Shadow: Soft, colored glow */
            box-shadow: 0 8px 20px -6px rgba(78, 115, 223, 0.6);
            transform: translateY(-2px) scale(1.02);
        }

        /* Active State for Danger/Alert Tabs */
        .nav-pills-custom .nav-link.danger-tab.active {
            background: linear-gradient(135deg, var(--danger-start) 0%, var(--danger-end) 100%);
            box-shadow: 0 8px 20px -6px rgba(231, 74, 59, 0.6);
        }

        /* Optional: Icon spacing if you use icons inside tabs */
        .nav-pills-custom .nav-link i {
            margin-right: 8px;
            font-size: 1.1em;
            vertical-align: middle;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        @include('layouts.partials.sidebar')
        <div class="main-panel">
            @include('layouts.partials.navbar')
            <div class="container">@yield('content')</div>
        </div>
    </div>

    @can('isSiteAdmin')
        <div class="modal fade" id="allNotificationsModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 rounded-4">
                    <div class="modal-header border-0 pb-0 pt-4 px-4 bg-white">
                        <h5 class="modal-title fw-bold text-dark">Administrative Actions</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body modal-body-custom rounded-bottom-4">
                        <ul class="nav nav-pills nav-pills-custom justify-content-center mb-4" role="tablist">
                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#modal-pending">
                                    <i class="fas fa-clipboard-check me-2"></i>Approvals
                                    ({{ $approvalNotifications->count() }})
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link danger-tab" data-bs-toggle="tab" data-bs-target="#modal-delete">
                                    <i class="fas fa-trash-alt me-2"></i>Delete Requests
                                    ({{ $deleteNotifications->count() }})
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" style="max-height: 500px; overflow-y: auto; padding-right: 5px;">
                            <div class="tab-pane fade show active" id="modal-pending">
                                @forelse($approvalNotifications as $item)
                                    <a href="{{ $item['route'] }}" class="notify-item">
                                        <div
                                            class="notify-icon-box {{ $item['submission_type'] == 'Recorrect Approval' ? 'icon-grad-blue' : 'icon-grad-green' }}">
                                            <i
                                                class="fas {{ $item['submission_type'] == 'Recorrect Approval' ? 'fa-sync' : 'fa-plus' }}"></i>
                                        </div>
                                        <div class="notify-content">
                                            <div class="notify-title">{{ $item['name'] }}</div>
                                            <span class="notify-meta"><i class="far fa-clock me-1"></i>
                                                {{ $item['display_date'] }}</span>
                                            <p class="notify-desc">{{ $item['submission_type'] }} in
                                                <b>{{ $item['section'] }}</b>
                                            </p>
                                        </div>
                                        <div class="notify-action"><i class="fas fa-chevron-right"></i></div>
                                    </a>
                                @empty
                                    <div class="text-center py-5">
                                        <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80"
                                            class="mb-3 opacity-50" alt="empty">
                                        <h6 class="text-muted">No pending approvals</h6>
                                    </div>
                                @endforelse
                            </div>

                            <div class="tab-pane fade" id="modal-delete">
                                @forelse($deleteNotifications as $item)
                                    <a href="{{ $item['route'] }}" class="notify-item">
                                        <div class="notify-icon-box icon-grad-red"><i class="fas fa-trash"></i></div>
                                        <div class="notify-content">
                                            <div class="notify-title">{{ $item['name'] }}</div>
                                            <span class="notify-meta"><i class="far fa-calendar-alt me-1"></i>
                                                {{ $item['display_date'] }}</span>
                                            <p class="notify-desc text-danger">Reason: {{ $item['reason'] }}</p>
                                        </div>
                                        <div class="notify-action"><i class="fas fa-arrow-right"></i></div>
                                    </a>
                                @empty
                                    <div class="text-center py-5">
                                        <img src="https://cdn-icons-png.flaticon.com/512/7486/7486754.png" width="80"
                                            class="mb-3 opacity-50" alt="empty">
                                        <h6 class="text-muted">No delete requests</h6>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endcan

    @can('isCurriculumAdmin')
        <div class="modal fade" id="currNotifModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 rounded-4">
                    <div class="modal-header border-0 pb-0 pt-4 px-4 bg-white">
                        <h5 class="modal-title fw-bold text-dark">Curriculum Status</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body modal-body-custom rounded-bottom-4">
                        <ul class="nav nav-pills nav-pills-custom justify-content-center mb-4" role="tablist">
                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#curr-approved">
                                    <i class="fas fa-check-circle me-2"></i>Approved ({{ $currApproved->count() }})
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link danger-tab" data-bs-toggle="tab"
                                    data-bs-target="#curr-disapproved">
                                    <i class="fas fa-exclamation-circle me-2"></i>Action Needed
                                    ({{ $currDisapproved->count() }})
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" style="max-height: 500px; overflow-y: auto; padding-right: 5px;">
                            <div class="tab-pane fade show active" id="curr-approved">
                                @forelse($currApproved as $item)
                                    <a href="{{ $item['route'] }}" class="notify-item">
                                        <div class="notify-icon-box icon-grad-green"><i class="fas fa-check"></i></div>
                                        <div class="notify-content">
                                            <div class="notify-title">{{ $item['name'] }}</div>
                                            <span class="notify-meta"><i class="far fa-clock me-1"></i>
                                                {{ $item['display_date'] }}</span>
                                            <p class="notify-desc">Approved in <b>{{ $item['section'] }}</b></p>
                                        </div>
                                        <div class="notify-action"><i class="fas fa-eye"></i></div>
                                    </a>
                                @empty
                                    <div class="text-center py-5">
                                        <img src="https://cdn-icons-png.flaticon.com/512/11433/11433306.png"
                                            width="80" class="mb-3 opacity-50" alt="empty">
                                        <h6 class="text-muted">Nothing approved today</h6>
                                    </div>
                                @endforelse
                            </div>

                            <div class="tab-pane fade" id="curr-disapproved">
                                @forelse($currDisapproved as $item)
                                    <a href="{{ $item['route'] }}" class="notify-item"
                                        style="border-left: 4px solid #ff4b2b;">
                                        <div class="notify-icon-box icon-grad-orange"><i class="fas fa-wrench"></i></div>
                                        <div class="notify-content">
                                            <div class="notify-title">{{ $item['name'] }}</div>
                                            <span class="notify-meta"><i class="far fa-calendar-alt me-1"></i>
                                                {{ $item['display_date'] }}</span>
                                            <p class="notify-desc text-danger"><b>Fix:</b> {{ $item['reason'] }}</p>
                                        </div>
                                        <div class="notify-action btn btn-sm btn-primary px-3 py-1 text-white"
                                            style="border-radius: 20px;">Edit</div>
                                    </a>
                                @empty
                                    <div class="text-center py-5">
                                        <img src="https://cdn-icons-png.flaticon.com/512/14876/14876752.png"
                                            width="80" class="mb-3 opacity-50" alt="empty">
                                        <h6 class="text-muted text-success">Great! No corrections pending.</h6>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endcan

    @can('isHod')
        <div class="modal fade" id="hodNotifModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 rounded-4">
                    <div class="modal-header border-0 pb-0 pt-4 px-4 bg-white">
                        <h5 class="modal-title fw-bold text-dark">Teacher Submissions</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body modal-body-custom rounded-bottom-4">
                        <ul class="nav nav-pills nav-pills-custom justify-content-center mb-4" role="tablist">
                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#hod-pending">
                                    <i class="fas fa-clipboard-check me-2"></i>Approvals
                                    ({{ $hodApprovalNotifications->count() }})
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link danger-tab" data-bs-toggle="tab" data-bs-target="#hod-delete">
                                    <i class="fas fa-trash-alt me-2"></i>Delete Requests
                                    ({{ $hodDeleteNotifications->count() }})
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" style="max-height: 500px; overflow-y: auto; padding-right: 5px;">
                            <div class="tab-pane fade show active" id="hod-pending">
                                @forelse($hodApprovalNotifications as $item)
                                    <a href="{{ $item['route'] }}" class="notify-item">
                                        <div
                                            class="notify-icon-box {{ $item['submission_type'] == 'Recorrect Approval' ? 'icon-grad-blue' : 'icon-grad-green' }}">
                                            <i
                                                class="fas {{ $item['submission_type'] == 'Recorrect Approval' ? 'fa-sync' : 'fa-plus' }}"></i>
                                        </div>
                                        <div class="notify-content">
                                            <div class="notify-title">{{ $item['name'] }}</div>
                                            <span class="notify-meta"><i class="far fa-clock me-1"></i>
                                                {{ $item['display_date'] }}</span>
                                            <p class="notify-desc">{{ $item['submission_type'] }} in
                                                <b>{{ $item['section'] }}</b>
                                            </p>
                                        </div>
                                        <div class="notify-action btn btn-sm btn-success px-3 py-1 text-white"
                                            style="border-radius: 20px;">Review</div>
                                    </a>
                                @empty
                                    <div class="text-center py-5">
                                        <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80"
                                            class="mb-3 opacity-50" alt="empty">
                                        <h6 class="text-muted">No pending approvals from teachers</h6>
                                    </div>
                                @endforelse
                            </div>

                            <div class="tab-pane fade" id="hod-delete">
                                @forelse($hodDeleteNotifications as $item)
                                    <a href="{{ $item['route'] }}" class="notify-item">
                                        <div class="notify-icon-box icon-grad-red"><i class="fas fa-trash"></i></div>
                                        <div class="notify-content">
                                            <div class="notify-title">{{ $item['name'] }}</div>
                                            <span class="notify-meta"><i class="far fa-calendar-alt me-1"></i>
                                                {{ $item['display_date'] }}</span>
                                            <p class="notify-desc text-danger">Reason: {{ $item['reason'] }}</p>
                                        </div>
                                        <div class="notify-action"><i class="fas fa-arrow-right"></i></div>
                                    </a>
                                @empty
                                    <div class="text-center py-5">
                                        <img src="https://cdn-icons-png.flaticon.com/512/7486/7486754.png" width="80"
                                            class="mb-3 opacity-50" alt="empty">
                                        <h6 class="text-muted">No delete requests from teachers</h6>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endcan

    <script src="{{ asset('admin/js/core/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>
    <script src="{{ asset('admin/js/plugin/datatables/datatables.min.js') }}"></script>
    <script src="{{ asset('admin/js/kaiadmin.js') }}"></script>
    <script src="{{ asset('admin/js/kaiadmin.min.js') }}"></script>
    <script src="{{ asset('admin/js/core/flatpickr.js') }}"></script>
    <script src="{{ asset('admin/js/core/tex.min.js') }}"></script>
    <script src="{{ asset('admin/js/core/sweetalert.min.js') }}"></script>
    <script src="{{ asset('admin/js/core/sortable.min.js') }}"></script>
    @stack('scripts')
</body>

</html>
