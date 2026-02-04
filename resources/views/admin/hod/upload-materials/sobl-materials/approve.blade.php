@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Approve SOBL Materials</h4>
            <ul class="breadcrumbs">
                <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('uploadSobl.approve') }}">Approve SOBL Materials</a></li>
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
                                <div class="col-md-2 mb-3">
                                    <label for="entriesDropdown" class="form-label">Show</label>
                                    <select name="entries" id="entriesDropdown" class="form-select">
                                        @foreach ([10, 25, 50, 100] as $entry)
                                            <option value="{{ $entry }}" {{ $perPage == $entry ? 'selected' : '' }}>{{ $entry }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label for="typeDropdown" class="form-label">Type</label>
                                    <select name="type" id="typeDropdown" class="form-select">
                                        <option value="">All Types</option>
                                        @foreach ($uniqueTypes as $type)
                                            <option value="{{ $type }}" {{ $selectedType == $type ? 'selected' : '' }}>{{ $type }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label for="categoryDropdown" class="form-label">Category</label>
                                    <select name="category" id="categoryDropdown" class="form-select">
                                        <option value="">All Categories</option>
                                        @foreach ($uniqueCategories as $category)
                                            <option value="{{ $category }}" {{ $selectedCategory == $category ? 'selected' : '' }}>{{ $category }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label for="stageDropdown" class="form-label">Stage</label>
                                    <select name="stage_name" id="stageDropdown" class="form-select">
                                        <option value="">All Stages</option>
                                        @foreach ($uniqueStages as $stage)
                                            <option value="{{ $stage }}" {{ $selectedStage == $stage ? 'selected' : '' }}>{{ $stage }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label for="syllabusDropdown" class="form-label">Syllabus</label>
                                    <select name="syllabus_name" id="syllabusDropdown" class="form-select">
                                        <option value="">All Syllabuses</option>
                                        @foreach ($uniqueSyllabuses as $syllabus)
                                            <option value="{{ $syllabus }}" {{ $selectedSyllabus == $syllabus ? 'selected' : '' }}>{{ $syllabus }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><h4 class="card-title">SOBL Material Status</h4></div>
                    <div class="card-body">
                        @include('layouts.partials.bulk-action-bar')

                        <ul class="nav nav-pills nav-secondary" id="pills-tab" role="tablist">
                            <li class="nav-item"><a class="nav-link {{ $activeTab == 'pending' ? 'active' : '' }}" id="pending_tab" data-bs-toggle="pill" href="#pending">Pending <span class="badge bg-warning ms-2">{{ $counts['pending'] }}</span></a></li>
                            <li class="nav-item"><a class="nav-link {{ $activeTab == 'approved' ? 'active' : '' }}" id="approved_tab" data-bs-toggle="pill" href="#approved">Approved <span class="badge bg-success ms-2">{{ $counts['approved'] }}</span></a></li>
                            <li class="nav-item"><a class="nav-link {{ $activeTab == 'disapproved' ? 'active' : '' }}" id="disapproved_tab" data-bs-toggle="pill" href="#disapproved">Disapproved <span class="badge bg-danger ms-2">{{ $counts['disapproved'] }}</span></a></li>
                            <li class="nav-item"><a class="nav-link {{ $activeTab == 'delete_requested' ? 'active' : '' }}" id="delete_requested_tab" data-bs-toggle="pill" href="#delete_requested">Deletion Requests <span class="badge bg-dark ms-2">{{ $counts['delete_requested'] }}</span></a></li>
                        </ul>

                        <div class="tab-content mt-3" id="pills-tabContent">
                            <div class="tab-pane fade {{ $activeTab == 'pending' ? 'show active' : '' }}" id="pending">
                                @include('layouts.partials._upload-sobl-table', ['materials' => $pendingPages, 'statusView' => 'pending'])
                            </div>
                            <div class="tab-pane fade {{ $activeTab == 'approved' ? 'show active' : '' }}" id="approved">
                                @include('layouts.partials._upload-sobl-table', ['materials' => $approvedPages, 'statusView' => 'approved'])
                            </div>
                            <div class="tab-pane fade {{ $activeTab == 'disapproved' ? 'show active' : '' }}" id="disapproved">
                                @include('layouts.partials._upload-sobl-table', ['materials' => $disapprovedPages, 'statusView' => 'disapproved'])
                            </div>
                            <div class="tab-pane fade {{ $activeTab == 'delete_requested' ? 'show active' : '' }}" id="delete_requested">
                                @include('layouts.partials._upload-sobl-table', ['materials' => $deleteRequestedPages, 'statusView' => 'delete_requested'])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('components.upload-materials.sobl-material-details')
    @include('layouts.partials.toast-container')
    @include('layouts.partials.reasonModal')
    @include('layouts.partials.deleteConfirmModal')
    
@endsection

@push('scripts')
    @include('layouts.partials.approval-page-script', [
        'updateRoute' => route('uploadSobl.updateStatus', ['soblMaterial' => '__ID__']),
        'destroyRoute' => route('uploadSobl.destroy', ['soblMaterial' => '__ID__']),
        'bulkUpdateRoute' => route('uploadSobl.bulkUpdateStatus'),
        'applyFiltersRoute' => route('uploadSobl.applyFilters'),
        'filterDropdowns' => '#entriesDropdown, #typeDropdown, #categoryDropdown, #stageDropdown, #syllabusDropdown'
    ])
@endpush