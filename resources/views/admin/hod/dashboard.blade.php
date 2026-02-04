@extends('layouts.admin')

@section('content')
    <style>
        .card-custom {
            background: #fff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            height: 100%;
            transition: transform 0.3s;
            border: 1px solid #f1f5f9;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .card-custom:hover {
            transform: translateY(-5px);
        }

        .card-custom::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 4px;
        }

        .border-blue::after {
            background: #3b82f6;
        }

        .border-green::after {
            background: #10b981;
        }

        .border-purple::after {
            background: #8b5cf6;
        }

        .border-orange::after {
            background: #f59e0b;
        }

        .border-red::after {
            background: #ef4444;
        }

        .card-title-text {
            color: #94a3b8;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .total-count {
            font-size: 36px;
            font-weight: 700;
            color: #334155;
            line-height: 1;
        }

        .card-icon {
            color: #e2e8f0;
            font-size: 24px;
        }

        .dashed-separator {
            border-top: 1px dashed #e2e8f0;
            margin: 20px 0;
        }

        .status-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 13px;
            color: #64748b;
            font-weight: 500;
        }

        .status-count {
            font-weight: 700;
            color: #334155;
        }
    </style>

    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">HOD Dashboard</h4>
            <ul class="breadcrumbs">
                <li class="nav-home"><a href="#"><i class="fas fa-home"></i></a></li>
                <li class="separator"><i class="fas fa-chevron-right"></i></li>
                <li class="nav-item"><a href="#">HOD Panel</a></li>
            </ul>
        </div>

        <div class="row g-4 mb-5">

            <div class="col-md-6 col-lg-4">
                <a href="{{ route('uploadBooks.approve') }}" class="text-decoration-none">
                    <div class="card-custom border-blue">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="card-title-text">TOTAL BOOKS</div>
                                <div class="total-count">{{ sprintf('%02d', $stats['books_total']) }}</div>
                            </div>
                            <div class="card-icon"><i class="fas fa-book"></i></div>
                        </div>
                        <div class="dashed-separator"></div>
                        <div>
                            <div class="status-row"><span>New Approvals</span><span
                                    class="status-count">{{ $stats['books_new'] }}</span></div>
                            <div class="status-row"><span>Recorrect Req</span><span
                                    class="status-count">{{ $stats['books_recorrect'] }}</span></div>
                            <div class="status-row text-danger"><span>Rejected</span><span
                                    class="status-count">{{ $stats['books_rejected'] }}</span></div>
                            <div class="status-row text-success"><span>Approved contents</span><span
                                    class="status-count">{{ $stats['books_approved'] }}</span></div>
                            <div class="status-row text-muted"><span>Delete Requests</span><span
                                    class="status-count">{{ $stats['books_delete'] }}</span></div>
                        </div>
                    </div>
                </a>
            </div>


            <div class="col-md-6 col-lg-4">
                <a href="{{ route('uploadStageContents.approve') }}" class="text-decoration-none">
                    <div class="card-custom border-green">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="card-title-text">OUR STAGES</div>
                                <div class="total-count">{{ sprintf('%02d', $stats['stages_total']) }}</div>
                            </div>
                            <div class="card-icon"><i class="fas fa-layer-group"></i></div>
                        </div>
                        <div class="dashed-separator"></div>
                        <div>
                            <div class="status-row"><span>New Approvals</span><span
                                    class="status-count">{{ $stats['stages_new'] }}</span></div>
                            <div class="status-row"><span>Recorrect Req</span><span
                                    class="status-count">{{ $stats['stages_recorrect'] }}</span></div>
                            <div class="status-row text-danger"><span>Rejected</span><span
                                    class="status-count">{{ $stats['stages_rejected'] }}</span></div>
                            <div class="status-row text-success"><span>Approved contents</span><span
                                    class="status-count">{{ $stats['stages_approved'] }}</span></div>
                            <div class="status-row text-muted"><span>Delete Requests</span><span
                                    class="status-count">{{ $stats['stages_delete'] }}</span></div>
                        </div>
                    </div>
                </a>
            </div>


            <div class="col-md-6 col-lg-4">
                <a href="{{ route('uploadSamacheer.approve') }}" class="text-decoration-none">
                    <div class="card-custom border-purple">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="card-title-text">SAMACHEER</div>
                                <div class="total-count">{{ sprintf('%02d', $stats['samacheer_total']) }}</div>
                            </div>
                            <div class="card-icon"><i class="fas fa-university"></i></div>
                        </div>
                        <div class="dashed-separator"></div>
                        <div>
                            <div class="status-row"><span>New Approvals</span><span
                                    class="status-count">{{ $stats['samacheer_new'] }}</span></div>
                            <div class="status-row"><span>Recorrect Req</span><span
                                    class="status-count">{{ $stats['samacheer_recorrect'] }}</span></div>
                            <div class="status-row text-danger"><span>Rejected</span><span
                                    class="status-count ">{{ $stats['samacheer_rejected'] }}</span></div>
                            <div class="status-row text-success"><span>Approved contents</span><span
                                    class="status-count">{{ $stats['samacheer_approved'] }}</span></div>
                            <div class="status-row text-muted"><span>Delete Requests</span><span
                                    class="status-count">{{ $stats['samacheer_delete'] }}</span></div>
                        </div>
                    </div>
                </a>
            </div>


            <div class="col-md-6 col-lg-4">
                <a href="{{ route('uploadSobl.approve') }}" class="text-decoration-none">
                    <div class="card-custom border-orange">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="card-title-text">SEAL OF BILITERACY</div>
                                <div class="total-count">{{ sprintf('%02d', $stats['sobl_total']) }}</div>
                            </div>
                            <div class="card-icon"><i class="fas fa-certificate"></i></div>
                        </div>
                        <div class="dashed-separator"></div>
                        <div>
                            <div class="status-row"><span>New Approvals</span><span
                                    class="status-count">{{ $stats['sobl_new'] }}</span></div>
                            <div class="status-row"><span>Recorrect Req</span><span
                                    class="status-count">{{ $stats['sobl_recorrect'] }}</span></div>
                            <div class="status-row text-danger"><span>Rejected</span><span
                                    class="status-count">{{ $stats['sobl_rejected'] }}</span></div>
                            <div class="status-row text-success"><span>Approved contents</span><span
                                    class="status-count">{{ $stats['sobl_approved'] }}</span></div>
                            <div class="status-row text-muted"><span>Delete Requests</span><span
                                    class="status-count">{{ $stats['sobl_delete'] }}</span></div>
                        </div>
                    </div>
                </a>
            </div>


            <div class="col-md-6 col-lg-4">
                <a href="{{ route('uploadQuiz.approve') }}" class="text-decoration-none">
                    <div class="card-custom border-red">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="card-title-text">QUIZZES</div>
                                <div class="total-count">{{ sprintf('%02d', $stats['quiz_total']) }}</div>
                            </div>
                            <div class="card-icon"><i class="fas fa-question-circle"></i></div>
                        </div>
                        <div class="dashed-separator"></div>
                        <div>
                            <div class="status-row"><span>New Approvals</span><span
                                    class="status-count">{{ $stats['quiz_new'] }}</span></div>
                            <div class="status-row"><span>Recorrect Req</span><span
                                    class="status-count">{{ $stats['quiz_recorrect'] }}</span></div>
                            <div class="status-row text-danger"><span>Rejected</span><span
                                    class="status-count">{{ $stats['quiz_rejected'] }}</span></div>
                            <div class="status-row text-success"><span>Approved contents</span><span
                                    class="status-count">{{ $stats['quiz_approved'] }}</span></div>
                            <div class="status-row text-muted"><span>Delete Requests</span><span
                                    class="status-count">{{ $stats['quiz_delete'] }}</span></div>
                        </div>
                    </div>
                </a>
            </div>

        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card action-center-card">
                    <div
                        class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="fw-bold mb-1">Action Center</h5>
                            <p class="text-muted mb-0 small">Review and approve teacher submissions</p>
                        </div>
                        <ul class="nav nav-pills nav-pills-custom" id="actionTab" role="tablist">
                            <li class="nav-item"><button class="nav-link active" id="approvals-tab" data-bs-toggle="tab"
                                    data-bs-target="#approvals" type="button">Approvals</button></li>
                            <li class="nav-item"><button class="nav-link" id="requests-tab" data-bs-toggle="tab"
                                    data-bs-target="#requests" type="button">Delete Req</button></li>
                        </ul>
                    </div>
                    <div class="card-body p-0 mt-3">
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="approvals">
                                @if ($approvalNotifications->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-custom mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Content Details</th>
                                                    <th>Type</th>
                                                    <th>Status</th>
                                                    <th>Date</th>
                                                    <th class="text-end">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($approvalNotifications->take(5) as $item)
                                                    <tr>
                                                        <td>
                                                            <div class="fw-bold text-dark">{{ $item['name'] }}</div>
                                                            <div class="text-muted" style="font-size:12px;">
                                                                {{ $item['section'] }}</div>
                                                        </td>
                                                        <td>
                                                            @if ($item['submission_type'] == 'Recorrect Approval')
                                                                <span class="badge-soft-info"><i
                                                                        class="fas fa-sync-alt me-1"></i> Recorrect</span>
                                                            @else
                                                                <span class="badge-soft-success"><i
                                                                        class="fas fa-plus-circle me-1"></i> New</span>
                                                            @endif
                                                        </td>
                                                        <td><span class="badge-soft-pending">Pending</span></td>
                                                        <td>
                                                            <div class="fw-bold" style="font-size:13px;">
                                                                {{ $item['display_date'] }}</div>
                                                        </td>
                                                        <td class="text-end"><a href="{{ $item['route'] }}"
                                                                class="btn-review">Review</a></td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-center py-5">
                                        <p class="text-muted">No pending approvals found.</p>
                                    </div>
                                @endif
                            </div>
                            <div class="tab-pane fade" id="requests">
                                @if ($deleteNotifications->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-custom mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Content Details</th>
                                                    <th>Reason</th>
                                                    <th>Date</th>
                                                    <th class="text-end">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($deleteNotifications->take(5) as $item)
                                                    <tr>
                                                        <td>
                                                            <div class="fw-bold text-dark">{{ $item['name'] }}</div>
                                                            <div class="text-muted" style="font-size:12px;">
                                                                {{ $item['section'] }}</div>
                                                        </td>
                                                        <td><span class="badge-soft-danger">{{ $item['reason'] }}</span>
                                                        </td>
                                                        <td>
                                                            <div class="fw-bold" style="font-size:13px;">
                                                                {{ $item['display_date'] }}</div>
                                                        </td>
                                                        <td class="text-end"><a href="{{ $item['route'] }}"
                                                                class="btn-view">View</a></td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-center py-5">
                                        <p class="text-muted">No delete requests found.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card action-center-card h-100">
                    <div class="card-header bg-transparent border-0 pt-4 px-4">
                        <h5 class="fw-bold mb-0">Quick Access</h5>
                    </div>
                    <div class="card-body p-0 mt-2">
                        <div class="list-group list-group-flush">
                            <a href="{{ route('uploadBooks.approve') }}"
                                class="list-group-item list-group-item-action quick-access-item d-flex align-items-center">
                                <div class="stats-icon-box bg-blue" style="width:32px; height:32px; font-size:14px;"><i
                                        class="fas fa-book"></i></div>
                                <div class="flex-grow-1 fw-bold text-dark">Books Management</div><i
                                    class="fas fa-chevron-right text-muted"></i>
                            </a>
                            <a href="{{ route('uploadStageContents.approve') }}"
                                class="list-group-item list-group-item-action quick-access-item d-flex align-items-center">
                                <div class="stats-icon-box bg-green" style="width:32px; height:32px; font-size:14px;"><i
                                        class="fas fa-layer-group"></i></div>
                                <div class="flex-grow-1 fw-bold text-dark">Our Stages</div><i
                                    class="fas fa-chevron-right text-muted"></i>
                            </a>
                            <a href="{{ route('uploadSamacheer.approve') }}"
                                class="list-group-item list-group-item-action quick-access-item d-flex align-items-center">
                                <div class="stats-icon-box bg-purple" style="width:32px; height:32px; font-size:14px;"><i
                                        class="fas fa-university"></i></div>
                                <div class="flex-grow-1 fw-bold text-dark">Samacheer Kalvi</div><i
                                    class="fas fa-chevron-right text-muted"></i>
                            </a>
                            <a href="{{ route('uploadSobl.approve') }}"
                                class="list-group-item list-group-item-action quick-access-item d-flex align-items-center">
                                <div class="stats-icon-box bg-orange" style="width:32px; height:32px; font-size:14px;"><i
                                        class="fas fa-certificate"></i></div>
                                <div class="flex-grow-1 fw-bold text-dark">Seal of Biliteracy</div><i
                                    class="fas fa-chevron-right text-muted"></i>
                            </a>
                            <a href="{{ route('uploadQuiz.approve') }}"
                                class="list-group-item list-group-item-action quick-access-item d-flex align-items-center">
                                <div class="stats-icon-box bg-red" style="width:32px; height:32px; font-size:14px;"><i
                                        class="fas fa-question-circle"></i></div>
                                <div class="flex-grow-1 fw-bold text-dark">Quizzes</div><i
                                    class="fas fa-chevron-right text-muted"></i>
                            </a>
                        </div>
                    </div>
                    <div class="p-4 mt-auto"><button class="btn btn-primary w-100 rounded-pill fw-bold"
                            data-bs-toggle="modal" data-bs-target="#hodNotifModal">View All History</button></div>
                </div>
            </div>
        </div>
    </div>


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('tab') === 'delete_requested') {
                const deleteTabTrigger = document.querySelector('#requests-tab');
                if (deleteTabTrigger) {
                    new bootstrap.Tab(deleteTabTrigger).show();
                }
            }
        });
    </script>
@endsection
