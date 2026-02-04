@extends('layouts.admin')
@section('title', 'Curriculum Dashboard')

@section('content')
<style>
    .dashboard-card { background: #fff; border-radius: 15px; border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.05); margin-bottom: 25px; transition: all 0.3s ease; overflow: hidden; height: 100%; display: flex; flex-direction: column; justify-content: space-between; cursor: pointer; }
    .dashboard-card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
    .card-content { padding: 25px; display: flex; align-items: flex-start; }
    .card-icon-box { width: 55px; height: 55px; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-right: 20px; flex-shrink: 0; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    .card-icon-box i { font-size: 24px; color: #fff; }
    .bg-blue { background: linear-gradient(135deg, #1572e8 0%, #1d2cf3 100%); }
    .bg-cyan { background: linear-gradient(135deg, #00d3e0 0%, #00b4d8 100%); }
    .bg-green { background: linear-gradient(135deg, #31ce36 0%, #2bb930 100%); }
    .bg-purple { background: linear-gradient(135deg, #6861ce 0%, #5c55bf 100%); }
    .bg-orange { background: linear-gradient(135deg, #ffad46 0%, #ff9e27 100%); }
    .bg-red { background: linear-gradient(135deg, #ef4444, #f87171); }
    .card-info { flex-grow: 1;background-color: white !important; }
    .card-title-text { font-size: 14px; font-weight: 700; color: #575962; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 15px; display: block; }
    .stats-container { display: flex; justify-content: space-between; padding-right: 10px; }
    .stat-box { display: flex; flex-direction: column; }
    .stat-label { font-size: 11px; font-weight: 600; text-transform: uppercase; color: #a1aab2; margin-bottom: 4px; }
    .stat-value { font-size: 20px; font-weight: 800; line-height: 1; }
    .card-footer-link { padding: 15px 25px; background-color: #f8f9fa; border-top: 1px solid #ebecec; display: flex; justify-content: space-between; align-items: center; color: #6c757d; font-size: 13px; font-weight: 600; }
    .dashboard-card:hover .card-footer-link { background-color: #f1f2f4; color: #1572e8; }
    
    /* Modal Styles */
    .table-details thead th { background: #f8f9fa; text-transform: uppercase; font-size: 11px; font-weight: 700; color: #64748b; padding: 15px; border-bottom: 1px solid #ebecec; }
    .table-details tbody td { vertical-align: middle; padding: 12px 15px; border-bottom: 1px solid #f1f5f9; }
    .badge-pill-soft { padding: 4px 10px; border-radius: 50rem; font-size: 11px; font-weight: 600; }
    .badge-pending { background: #fffbeb; color: #d97706; }
    .badge-approved { background: #ecfdf5; color: #059669; }
    .badge-reject { background: #fef2f2; color: #dc2626; }
    .badge-delete { background: #f1f5f9; color: #475569; }
</style>

<div class="page-inner">
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
        <div>
            <h3 class="fw-bold mb-1 text-dark">Curriculum Dashboard</h3>
            <h6 class="text-muted mb-2">Overview of approved and pending content</h6>
        </div>
    </div>
    
    <!-- STATS CARDS ROW -->
    <div class="row" style="row-gap: 2rem;">
        @if(isset($sectionStats) && count($sectionStats) > 0)
            @foreach($sectionStats as $sectionName => $data)
            <div class="col-sm-6 col-md-4">
                <div class="dashboard-card" data-bs-toggle="modal" data-bs-target="#modal-{{ Str::slug($sectionName) }}">
                    <div class="card-content">
                        <div class="card-icon-box {{ $data['color'] ?? 'bg-blue' }}">
                            <i class="fas {{ $data['icon'] ?? 'fa-circle' }}"></i>
                        </div>
                        <div class="card-info">
                            <span class="card-title-text">{{ $sectionName }}</span>
                            <div class="stats-container">
                                <div class="stat-box">
                                    <span class="stat-label">Pending</span>
                                    <span class="stat-value text-warning">{{ $data['total']['pending'] ?? 0 }}</span>
                                </div>
                                <div class="stat-box">
                                    <span class="stat-label">Active</span>
                                    <span class="stat-value text-success">{{ $data['total']['approved'] ?? 0 }}</span>
                                </div>
                                <div class="stat-box">
                                    <span class="stat-label">Reject</span>
                                    <span class="stat-value text-danger">{{ $data['total']['disapproved'] ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer-link">
                        View Breakdown <i class="fas fa-chevron-right"></i>
                    </div>
                </div>
            </div>

            <!-- Modal for Each Section -->
            <div class="modal fade" id="modal-{{ Str::slug($sectionName) }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content border-0">
                        <div class="modal-header border-0 pb-0 pt-4 px-4">
                            <h5 class="modal-title fw-bold">{{ $sectionName }} Breakdown</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="table-responsive">
                                <table class="table table-details mb-0">
                                    <thead>
                                        <tr>
                                            <th>Module</th>
                                            <th class="text-center">Pending</th>
                                            <th class="text-center">Approved</th>
                                            <th class="text-center">Rejected</th>
                                            <th class="text-center">Del Req</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Error fix: Ensure details exists -->
                                        @if(isset($data['details']))
                                            @foreach($data['details'] as $detail)
                                            <tr>
                                                <td><span class="fw-bold text-dark">{{ $detail['label'] }}</span></td>
                                                <td class="text-center"><span class="badge-pill-soft badge-pending">{{ $detail['counts']['pending'] }}</span></td>
                                                <td class="text-center"><span class="badge-pill-soft badge-approved">{{ $detail['counts']['approved'] }}</span></td>
                                                <td class="text-center"><span class="badge-pill-soft badge-reject">{{ $detail['counts']['disapproved'] }}</span></td>
                                                <td class="text-center"><span class="badge-pill-soft badge-delete">{{ $detail['counts']['delete'] }}</span></td>
                                            </tr>
                                            @endforeach
                                        @else
                                            <tr><td colspan="5">No details available</td></tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        @else
            <div class="col-12 text-center">
                <div class="alert alert-info">No dashboard statistics available.</div>
            </div>
        @endif
    </div>

    <!-- ACTION CENTER -->
    <div class="row mt-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="card-title fw-bold mb-0">Needs Attention</h4>
                        <small class="text-muted">Items requiring correction</small>
                    </div>
                    @if(isset($currDisapproved) && $currDisapproved->count() > 0)
                    <span class="badge bg-danger rounded-pill px-3 py-2">
                        {{ $currDisapproved->count() }} Pending
                    </span>
                    @endif
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0 table-hover">
                            <thead class="bg-light text-uppercase small text-muted">
                                <tr>
                                    <th class="ps-4 py-3">Content Name</th>
                                    <th>Section</th>
                                    <th>Reason</th>
                                    <th>Date</th>
                                    <th class="text-end pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($currDisapproved))
                                    @forelse($currDisapproved as $item)
                                    <tr>
                                        <td class="ps-4 fw-bold text-dark">{{ $item['name'] }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ $item['section'] }}</span></td>
                                        <td><span class="text-danger fw-semibold"><i class="fas fa-info-circle me-1"></i> {{ $item['reason'] }}</span></td>
                                        <td class="text-muted small">{{ $item['display_date'] }}</td>
                                        <td class="text-end pe-4">
                                            <a href="{{ $item['route'] }}" class="btn btn-primary btn-sm rounded-pill px-3">Fix</a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <div class="text-muted opacity-50">
                                                <i class="fas fa-check-circle fa-4x mb-3 text-success"></i>
                                                <h5>All clear!</h5>
                                                <p class="mb-0">No corrections needed at the moment.</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        
        
        <div class="col-lg-4">
            <div class="card action-center-card">
                <div class="card-header bg-transparent border-0 pt-4 px-4"><h5 class="fw-bold mb-0">Quick Access</h5></div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <a href="{{ route('mainmenus.index') }}" class="list-group-item list-group-item-action quick-access-item d-flex align-items-center"><div class="card-icon-box bg-blue" style="width:32px; height:32px; font-size:14px;"><i class="fas fa-bars" style="font-size:14px;"></i></div><div class="flex-grow-1 fw-bold text-dark">Header Section</div><i class="fas fa-chevron-right text-muted"></i></a>
                        <a href="{{ route('banners.index') }}" class="list-group-item list-group-item-action quick-access-item d-flex align-items-center"><div class="card-icon-box bg-cyan" style="width:32px; height:32px; font-size:14px;"><i class="fas fa-layer-group" style="font-size:14px;"></i></div><div class="flex-grow-1 fw-bold text-dark">Main Section</div><i class="fas fa-chevron-right text-muted"></i></a>
                        <a href="{{ route('librarytypes.index') }}" class="list-group-item list-group-item-action quick-access-item d-flex align-items-center"><div class="card-icon-box bg-green" style="width:32px; height:32px; font-size:14px;"><i class="fas fa-book-reader" style="font-size:14px;"></i></div><div class="flex-grow-1 fw-bold text-dark">Library Content</div><i class="fas fa-chevron-right text-muted"></i></a>
                        <a href="{{ route('our_syllabuses.index') }}" class="list-group-item list-group-item-action quick-access-item d-flex align-items-center"><div class="card-icon-box bg-purple" style="width:32px; height:32px; font-size:14px;"><i class="fas fa-graduation-cap" style="font-size:14px;"></i></div><div class="flex-grow-1 fw-bold text-dark">Learning Category</div><i class="fas fa-chevron-right text-muted"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection