 
 
 @if (Gate::allows('isSiteAdmin')) 
 @if(isset($approvalNotifications) && isset($deleteNotifications))
    <div class="modal fade" id="allNotificationsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 rounded-4">
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title fw-bold">System Notifications</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <ul class="nav nav-tabs nav-fill bg-light" id="notifyTabs" role="tablist">
                        <li class="nav-item"><button class="nav-link active py-3 fw-bold" data-bs-toggle="tab" data-bs-target="#modal-pending">Approvals ({{ $approvalNotifications->count() }})</button></li>
                        <li class="nav-item"><button class="nav-link py-3 fw-bold text-danger" data-bs-toggle="tab" data-bs-target="#modal-delete">Deletions ({{ $deleteNotifications->count() }})</button></li>
                    </ul>
                    <div class="tab-content" style="max-height: 450px; overflow-y: auto;">
                        <div class="tab-pane fade show active" id="modal-pending">
                            @forelse($approvalNotifications as $item)
                                <a href="{{ $item['route'] }}" class="notif-item-custom">
                                    <div class="notif-icon-circle {{ $item['submission_type'] == 'Recorrect Approval' ? 'icon-update' : 'icon-new' }}">
                                        <i class="fas {{ $item['submission_type'] == 'Recorrect Approval' ? 'fa-sync-alt' : 'fa-plus' }}"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between"><h6 class="mb-1 fw-bold">{{ $item['name'] }}</h6><small class="text-muted">{{ $item['display_date'] }}</small></div>
                                        <p class="mb-0 small text-muted">{{ $item['submission_type'] }} in <b>{{ $item['section'] }}</b></p>
                                    </div>
                                </a>
                            @empty
                                <div class="p-5 text-center text-muted">No pending approvals found.</div>
                            @endforelse
                        </div>
                        <div class="tab-pane fade" id="modal-delete">
                            @forelse($deleteNotifications as $item)
                                <a href="{{ $item['route'] }}" class="notif-item-custom">
                                    <div class="notif-icon-circle icon-delete"><i class="fas fa-trash-alt"></i></div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between"><h6 class="mb-1 fw-bold">{{ $item['name'] }}</h6><small class="text-muted">{{ $item['display_date'] }}</small></div>
                                        <p class="mb-0 small text-danger fw-bold">Reason: {{ $item['reason'] }}</p>
                                    </div>
                                </a>
                            @empty
                                 <div class="p-5 text-center text-muted">No delete requests found.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm px-4" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    @endif
 @elseif (Gate::allows('isCurriculumAdmin')) 
    @if(isset($currApproved) && isset($currDisapproved))
    <div class="modal fade" id="currNotifModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 rounded-4">
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title fw-bold">Curriculum Updates</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <ul class="nav nav-tabs nav-fill bg-light" role="tablist">
                        <li class="nav-item"><button class="nav-link active py-3 fw-bold text-success" data-bs-toggle="tab" data-bs-target="#curr-approved">Approved Today ({{ $currApproved->count() }})</button></li>
                        <li class="nav-item"><button class="nav-link py-3 fw-bold text-danger" data-bs-toggle="tab" data-bs-target="#curr-disapproved">Disapproved ({{ $currDisapproved->count() }})</button></li>
                    </ul>
                    <div class="tab-content" style="max-height: 400px; overflow-y: auto;">
                        <div class="tab-pane fade show active" id="curr-approved">
                            @forelse($currApproved as $item)
                                <div class="notif-item-custom">
                                    <div class="notif-icon-circle bg-success text-white"><i class="fas fa-check-circle"></i></div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between"><h6 class="mb-0 fw-bold">{{ $item['name'] }}</h6><small>{{ $item['time'] }}</small></div>
                                        <p class="mb-0 small text-muted">Section: {{ $item['section'] }}</p>
                                    </div>
                                </div>
                            @empty
                                <div class="p-5 text-center text-muted">No content approved today.</div>
                            @endforelse
                        </div>
                        <div class="tab-pane fade" id="curr-disapproved">
                            @forelse($currDisapproved as $item)
                                <div class="notif-item-custom">
                                    <div class="notif-icon-circle bg-danger text-white"><i class="fas fa-times-circle"></i></div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between"><h6 class="mb-0 fw-bold">{{ $item['name'] }}</h6><small>{{ $item['date'] }}</small></div>
                                        <p class="mb-0 small text-danger fw-bold">Reason: {{ $item['reason'] }}</p>
                                    </div>
                                </div>
                            @empty
                                <div class="p-5 text-center text-muted">No disapproved content.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
@endif