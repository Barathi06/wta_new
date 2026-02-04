@extends('layouts.admin')

@section('content')
<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">Site Management Dashboard</h4>
        <ul class="breadcrumbs">
            <li class="nav-home"><a href="#"><i class="fas fa-home"></i></a></li>
            <li class="separator"><i class="fas fa-chevron-right"></i></li>
            <li class="nav-item"><a href="#">Admin Panel</a></li>
        </ul>
    </div>

    <!-- Cards Section -->
    <div class="row g-4 mb-5">
        @foreach($sectionStats as $sectionName => $data)
        <div class="col-md-6 col-lg-4">
            <div class="card-stats" data-bs-toggle="modal" data-bs-target="#modal-{{ Str::slug($sectionName) }}">
                <div class="card-stats-body">
                    <div class="stats-icon-box {{ $data['color'] }}"><i class="fas {{ $data['icon'] }}"></i></div>
                    <div class="stats-content w-100">
                        <div class="stats-category">{{ $sectionName }}</div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <div>
                                <small class="text-muted d-block mb-1" style="font-size: 10px; font-weight:700;">PENDING</small>
                                <span class="stat-value text-warning">{{ $data['total']['pending'] }}</span>
                            </div>
                            <div class="px-3 border-start border-end text-center">
                                <small class="text-muted d-block mb-1" style="font-size: 10px; font-weight:700;">ACTIVE</small>
                                <span class="stat-value text-success">{{ $data['total']['approved'] }}</span>
                            </div>
                            <div class="text-end">
                                <small class="text-muted d-block mb-1" style="font-size: 10px; font-weight:700;">DEL REQ</small>
                                <span class="stat-value text-danger">{{ $data['total']['delete'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-stats-footer">
                    View Detailed Breakdown <i class="fas fa-arrow-right ms-auto"></i>
                </div>
            </div>
        </div>

        <!-- Modal for Each Section -->
        <div class="modal fade" id="modal-{{ Str::slug($sectionName) }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold">{{ $sectionName }} - Statistics</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive">
                            <table class="table table-custom mb-0">
                                <thead>
                                    <tr>
                                        <th>Module Name</th>
                                        <th class="text-center">Pending</th>
                                        <th class="text-center">Approved</th>
                                        <th class="text-center">Reject</th>
                                        <th class="text-center">Delete</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($data['details'] as $detail)
                                    <tr>
                                        <td><div class="fw-bold text-dark">{{ $detail['label'] }}</div></td>
                                        <td class="text-center"><span class="badge-soft-pending">{{ $detail['counts']['pending'] }}</span></td>
                                        <td class="text-center"><span class="badge-soft-success">{{ $detail['counts']['approved'] }}</span></td>
                                        <td class="text-center"><span class="badge-soft-danger">{{ $detail['counts']['disapproved'] }}</span></td>
                                        <td class="text-center"><span class="badge-soft-dark">{{ $detail['counts']['delete'] }}</span></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Action Center -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card action-center-card">
                <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-1">Action Center</h5>
                        <p class="text-muted mb-0 small">Review and approve system-wide changes</p>
                    </div>
                    <ul class="nav nav-pills nav-pills-custom" id="actionTab" role="tablist">
                        <li class="nav-item"><button class="nav-link active" id="approvals-tab" data-bs-toggle="tab" data-bs-target="#approvals" type="button">Approvals</button></li>
                        <li class="nav-item"><button class="nav-link" id="requests-tab" data-bs-toggle="tab" data-bs-target="#requests" type="button">Delete Req</button></li>
                    </ul>
                </div>
                <div class="card-body p-0 mt-3">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="approvals">
                            @if($approvalNotifications->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-custom mb-0">
                                        <thead><tr><th>Content Details</th><th>Type</th><th>Status</th><th>Date</th><th class="text-end">Action</th></tr></thead>
                                        <tbody>
                                            @foreach($approvalNotifications->take(5) as $item)
                                            <tr>
                                                <td><div class="fw-bold text-dark">{{ $item['name'] }}</div><div class="text-muted" style="font-size:12px;">{{ $item['section'] }}</div></td>
                                                <td>
                                                    @if($item['submission_type'] == 'Recorrect Approval') <span class="badge-soft-info"><i class="fas fa-sync-alt me-1"></i> Recorrect</span>
                                                    @else <span class="badge-soft-success"><i class="fas fa-plus-circle me-1"></i> New</span> @endif
                                                </td>
                                                <td><span class="badge-soft-pending">Pending</span></td>
                                                <td><div class="fw-bold" style="font-size:13px;">{{ $item['display_date'] }}</div></td>
                                                <td class="text-end"><a href="{{ $item['route'] }}" class="btn-review">Review</a></td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-5"><p class="text-muted">No pending approvals found.</p></div>
                            @endif
                        </div>
                        <div class="tab-pane fade" id="requests">
                            @if($deleteNotifications->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-custom mb-0">
                                        <thead><tr><th>Content Details</th><th>Reason</th><th>Date</th><th class="text-end">Action</th></tr></thead>
                                        <tbody>
                                            @foreach($deleteNotifications->take(5) as $item)
                                            <tr>
                                                <td><div class="fw-bold text-dark">{{ $item['name'] }}</div><div class="text-muted" style="font-size:12px;">{{ $item['section'] }}</div></td>
                                                <td><span class="badge-soft-danger">{{ $item['reason'] }}</span></td>
                                                <td><div class="fw-bold" style="font-size:13px;">{{ $item['display_date'] }}</div></td>
                                                <td class="text-end"><a href="{{ $item['route'] }}" class="btn-view">View</a></td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-5"><p class="text-muted">No delete requests found.</p></div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card action-center-card">
                <div class="card-header bg-transparent border-0 pt-4 px-4"><h5 class="fw-bold mb-0">Quick Access</h5></div>
                <div class="card-body p-0 mt-2">
                    <div class="list-group list-group-flush">
                        <a href="{{ route('mainmenus.approve') }}" class="list-group-item list-group-item-action quick-access-item d-flex align-items-center"><div class="stats-icon-box bg-blue" style="width:32px; height:32px; font-size:14px;"><i class="fas fa-bars"></i></div><div class="flex-grow-1 fw-bold text-dark">Header Section</div><i class="fas fa-chevron-right text-muted"></i></a>
                        <a href="{{ route('banners.approve') }}" class="list-group-item list-group-item-action quick-access-item d-flex align-items-center"><div class="stats-icon-box bg-cyan" style="width:32px; height:32px; font-size:14px;"><i class="fas fa-layer-group"></i></div><div class="flex-grow-1 fw-bold text-dark">Main Section</div><i class="fas fa-chevron-right text-muted"></i></a>
                        <a href="{{ route('librarytypes.approve') }}" class="list-group-item list-group-item-action quick-access-item d-flex align-items-center"><div class="stats-icon-box bg-green" style="width:32px; height:32px; font-size:14px;"><i class="fas fa-book-reader"></i></div><div class="flex-grow-1 fw-bold text-dark">Library Content</div><i class="fas fa-chevron-right text-muted"></i></a>
                        <a href="{{ route('our_syllabuses.approve') }}" class="list-group-item list-group-item-action quick-access-item d-flex align-items-center"><div class="stats-icon-box bg-purple" style="width:32px; height:32px; font-size:14px;"><i class="fas fa-graduation-cap"></i></div><div class="flex-grow-1 fw-bold text-dark">Learning Category</div><i class="fas fa-chevron-right text-muted"></i></a>
                        <a href="{{ route('users.index') }}" class="list-group-item list-group-item-action quick-access-item d-flex align-items-center"><div class="stats-icon-box bg-red" style="width:32px; height:32px; font-size:14px;"><i class="fas fa-user-clock"></i></div><div class="flex-grow-1 fw-bold text-dark">User Management</div><i class="fas fa-chevron-right text-muted"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('tab') === 'delete_requested') {
            const deleteTabTrigger = document.querySelector('#requests-tab');
            if (deleteTabTrigger) { new bootstrap.Tab(deleteTabTrigger).show(); }
        }
    });
</script>
@endsection