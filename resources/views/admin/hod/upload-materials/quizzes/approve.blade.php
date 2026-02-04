@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Approve Quizzes</h4>
            <ul class="breadcrumbs">
                <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('uploadQuiz.approve') }}">Approve Quizzes</a></li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header"><h4 class="card-title">Filter Options</h4></div>
                    <div class="card-body">
                        <form id="filterForm">
                            <input type="hidden" name="tab" id="activeTabInput" value="{{ $activeTab }}">
                            <div class="row align-items-end">
                                <div class="col-md-3 mb-3">
                                    <label for="entriesDropdown" class="form-label">Show</label>
                                    <select name="entries" id="entriesDropdown" class="form-select">
                                        @foreach ([10, 25, 50, 100] as $entry)
                                            <option value="{{ $entry }}" {{ $perPage == $entry ? 'selected' : '' }}>{{ $entry }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="typeDropdown" class="form-label">Associated Material Type</label>
                                    <select name="quizzable_type" id="typeDropdown" class="form-select">
                                        <option value="">All Types</option>
                                        @foreach ($uniqueTypes as $type)
                                            <option value="{{ $type }}" {{ $selectedType == $type ? 'selected' : '' }}>{{ $type }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><h4 class="card-title">Quiz Status</h4></div>
                    <div class="card-body">
                        @include('layouts.partials.bulk-action-bar')
                        <ul class="nav nav-pills nav-secondary" id="pills-tab" role="tablist">
                            <li class="nav-item"><a class="nav-link {{ $activeTab == 'pending' ? 'active' : '' }}" id="pending_tab" data-bs-toggle="pill" href="#pending">Pending <span class="badge bg-warning ms-2">{{ $counts['pending'] }}</span></a></li>
                            <li class="nav-item"><a class="nav-link {{ $activeTab == 'approved' ? 'active' : '' }}" id="approved_tab" data-bs-toggle="pill" href="#approved">Approved <span class="badge bg-success ms-2">{{ $counts['approved'] }}</span></a></li>
                            <li class="nav-item"><a class="nav-link {{ $activeTab == 'disapproved' ? 'active' : '' }}" id="disapproved_tab" data-bs-toggle="pill" href="#disapproved">Disapproved <span class="badge bg-danger ms-2">{{ $counts['disapproved'] }}</span></a></li>
                            <li class="nav-item"><a class="nav-link {{ $activeTab == 'delete_requested' ? 'active' : '' }}" id="delete_requested_tab" data-bs-toggle="pill" href="#delete_requested">Deletion Requests <span class="badge bg-dark ms-2">{{ $counts['delete_requested'] }}</span></a></li>
                        </ul>
                        <div class="tab-content mt-3" id="pills-tabContent">
                             <div class="tab-pane fade {{ $activeTab == 'pending' ? 'show active' : '' }}" id="pending" role="tabpanel">
                                @include('layouts.partials._upload-quiz-table', ['quizzes' => $pendingPages, 'statusView' => 'pending'])
                            </div>
                            <div class="tab-pane fade {{ $activeTab == 'approved' ? 'show active' : '' }}" id="approved" role="tabpanel">
                                @include('layouts.partials._upload-quiz-table', ['quizzes' => $approvedPages, 'statusView' => 'approved'])
                            </div>
                            <div class="tab-pane fade {{ $activeTab == 'disapproved' ? 'show active' : '' }}" id="disapproved" role="tabpanel">
                                @include('layouts.partials._upload-quiz-table', ['quizzes' => $disapprovedPages, 'statusView' => 'disapproved'])
                            </div>
                            <div class="tab-pane fade {{ $activeTab == 'delete_requested' ? 'show active' : '' }}" id="delete_requested" role="tabpanel">
                                @include('layouts.partials._upload-quiz-table', ['quizzes' => $deleteRequestedPages, 'statusView' => 'delete_requested'])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('components.upload-materials.quiz-details')
    @include('layouts.partials.reasonModal')
    @include('layouts.partials.deleteConfirmModal')
    @include('layouts.partials.toast-container')
@endsection

@push('scripts')
    @include('layouts.partials.approval-page-script', [
        'updateRoute' => route('uploadQuiz.updateStatus', ['quiz' => '__ID__']),
        'destroyRoute' => route('uploadQuiz.destroy', ['quiz' => '__ID__']),
        'bulkUpdateRoute' => route('uploadQuiz.bulkUpdateStatus'),
        'applyFiltersRoute' => route('uploadQuiz.applyFilters'),
        'filterDropdowns' => '#entriesDropdown, #typeDropdown'
    ])
@endpush