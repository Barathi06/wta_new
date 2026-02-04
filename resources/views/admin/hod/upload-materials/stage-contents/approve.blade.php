@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Approve Stage Contents</h4>
            <ul class="breadcrumbs">
                <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('uploadStageContents.approve') }}">View Stage Contents</a></li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Filter Options</h4>
                    </div>
                    <div class="card-body">
                        <form id="filterForm" method="GET" action="{{ route('uploadStageContents.approve') }}">
                            <input type="hidden" name="tab" id="activeTabInput" value="{{ $activeTab }}">
                            <div class="row align-items-end">
                                <div class="col-md-2 mb-3">
                                    <label for="entriesDropdown" class="form-label">Show Entries</label>
                                    <select name="entries" id="entriesDropdown" class="form-select">
                                        @foreach ([10, 25, 50, 100] as $entry)
                                            <option value="{{ $entry }}" {{ $perPage == $entry ? 'selected' : '' }}>
                                                {{ $entry }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label for="categoryDropdown" class="form-label">Category</label>
                                    <select name="category" id="categoryDropdown" class="form-select">
                                        <option value="">All Categories</option>
                                        @foreach ($uniqueCategories as $category)
                                            <option value="{{ $category }}"
                                                {{ $selectedCategory == $category ? 'selected' : '' }}>{{ $category }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="stageNameDropdown" class="form-label">Stage Name</label>
                                    <select name="stage_name" id="stageNameDropdown" class="form-select">
                                        <option value="">All Stage Names</option>
                                        @foreach ($uniqueStageNames as $stageName)
                                            <option value="{{ $stageName }}"
                                                {{ $selectedStageName == $stageName ? 'selected' : '' }}>
                                                {{ $stageName }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="syllabusDropdown" class="form-label">Syllabus</label>
                                    <select name="syllabus" id="syllabusDropdown" class="form-select">
                                        <option value="">All Syllabuses</option>
                                        @foreach ($uniqueSyllabuses as $syllabus)
                                            <option value="{{ $syllabus }}"
                                                {{ $selectedSyllabus == $syllabus ? 'selected' : '' }}>{{ $syllabus }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Stage Content Status</h4>
                    </div>
                    <div class="card-body">
                        @include('layouts.partials.bulk-action-bar')
                        <ul class="nav nav-pills nav-secondary" id="pills-tab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab == 'pending' ? 'active' : '' }}" id="pending_tab"
                                    data-bs-toggle="pill" href="#pending" role="tab" aria-controls="pending"
                                    aria-selected="true">
                                    <i class="fas fa-clock me-2"></i> Pending
                                    <span class="badge bg-warning ms-2">{{ $counts['pending'] }}</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab == 'approved' ? 'active' : '' }}" id="approved_tab"
                                    data-bs-toggle="pill" href="#approved" role="tab" aria-controls="approved"
                                    aria-selected="false">
                                    <i class="fas fa-check-circle me-2"></i> Approved
                                    <span class="badge bg-success ms-2">{{ $counts['approved'] }}</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab == 'disapproved' ? 'active' : '' }}"
                                    id="disapproved_tab" data-bs-toggle="pill" href="#disapproved" role="tab"
                                    aria-controls="disapproved" aria-selected="false">
                                    <i class="fas fa-times-circle me-2"></i> Disapproved
                                    <span class="badge bg-danger ms-2">{{ $counts['disapproved'] }}</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab == 'delete_requested' ? 'active' : '' }}"
                                    id="delete_requested_tab" data-bs-toggle="pill" href="#delete_requested"
                                    role="tab" aria-controls="delete_requested" aria-selected="false">
                                    <i class="fas fa-trash-alt me-2"></i> Deletion Requests
                                    <span class="badge bg-dark ms-2">{{ $counts['delete_requested'] }}</span>
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content mt-3" id="pills-tabContent">
                            <div class="tab-pane fade {{ $activeTab == 'pending' ? 'show active' : '' }}" id="pending"
                                role="tabpanel" aria-labelledby="pending_tab">
                                @include('layouts.partials._upload-stage-contents-table', [
                                    'stages' => $pendingPages,
                                    'statusView' => 'pending',
                                ])
                            </div>
                            <div class="tab-pane fade {{ $activeTab == 'approved' ? 'show active' : '' }}" id="approved"
                                role="tabpanel" aria-labelledby="approved_tab">
                                @include('layouts.partials._upload-stage-contents-table', [
                                    'stages' => $approvedPages,
                                    'statusView' => 'approved',
                                ])
                            </div>
                            <div class="tab-pane fade {{ $activeTab == 'disapproved' ? 'show active' : '' }}"
                                id="disapproved" role="tabpanel" aria-labelledby="disapproved_tab">
                                @include('layouts.partials._upload-stage-contents-table', [
                                    'stages' => $disapprovedPages,
                                    'statusView' => 'disapproved',
                                ])
                            </div>
                            <div class="tab-pane fade {{ $activeTab == 'delete_requested' ? 'show active' : '' }}"
                                id="delete_requested" role="tabpanel" aria-labelledby="delete_requested_tab">
                                @include('layouts.partials._upload-stage-contents-table', [
                                    'stages' => $deleteRequestedPages,
                                    'statusView' => 'delete_requested',
                                ])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('components.upload-materials.stage-content-details')
    @include('layouts.partials.toast-container')
    @include('layouts.partials.reasonModal')
    @include('layouts.partials.deleteConfirmModal')

   
@endsection

@push('scripts')
    @include('layouts.partials.approval-page-script', [
        'updateRoute' => route('uploadStageContents.updateStatus', ['stageContent' => '__ID__']),
        'destroyRoute' => route('uploadStageContents.destroy', ['stageContent' => '__ID__']),
        'bulkUpdateRoute' => route('uploadStageContents.bulkUpdateStatus'),
        'applyFiltersRoute' => route('uploadStageContents.applyFilters'),
        'filterDropdowns' => '#entriesDropdown, #categoryDropdown,  #stageNameDropdown, #syllabusDropdown'
    ])
@endpush