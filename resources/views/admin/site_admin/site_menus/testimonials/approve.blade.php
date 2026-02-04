@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Approve Testimonials</h4>
            <ul class="breadcrumbs">
                <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('testimonials.approve') }}">Approve Testimonials</a></li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Filter Options</h4>
                    </div>
                    <div class="card-body">
                        <form id="filterForm">
                            <input type="hidden" name="tab" id="activeTabInput" value="{{ $activeTab }}">
                            <div class="row align-items-end">
                                <div class="col-md-2 mb-3">
                                    <label for="entriesDropdown" class="form-label">Show Entries</label>
                                    <select name="entries" id="entriesDropdown" class="form-select">
                                        @foreach ([10, 25, 50, 100] as $entry)
                                            <option value="{{ $entry }}" {{ $perPage == $entry ? 'selected' : '' }}>{{ $entry }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="nameDropdown" class="form-label">Name</label>
                                    <select name="name" id="nameDropdown" class="form-select">
                                        <option value="">All Names</option>
                                        @foreach ($uniquename as $name)
                                            <option value="{{ $name }}" {{ $selectedName == $name ? 'selected' : '' }}>{{ $name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="studentNameDropdown" class="form-label">Student Name</label>
                                    <select name="student_name" id="studentNameDropdown" class="form-select">
                                        <option value="">All Student Names</option>
                                        @foreach ($uniquestudentName as $sName)
                                            <option value="{{ $sName }}" {{ $selectedStudentName == $sName ? 'selected' : '' }}>{{ $sName }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label for="countryDropdown" class="form-label">Country</label>
                                    <select name="country" id="countryDropdown" class="form-select">
                                        <option value="">All Countries</option>
                                        @foreach ($uniquecountry as $country)
                                            <option value="{{ $country }}" {{ $selectedCountry == $country ? 'selected' : '' }}>{{ $country }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Testimonial Status</h4>
                    </div>
                    <div class="card-body">
                        @include('layouts.partials.bulk-action-bar')

                        <ul class="nav nav-pills nav-secondary" id="pills-tab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab == 'pending' ? 'active' : '' }}" id="pending_tab" data-bs-toggle="pill" href="#pending" role="tab">
                                    <i class="fas fa-clock me-2"></i> Pending
                                    <span class="badge bg-warning ms-2">{{ $counts['pending'] }}</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab == 'approved' ? 'active' : '' }}" id="approved_tab" data-bs-toggle="pill" href="#approved" role="tab">
                                    <i class="fas fa-check-circle me-2"></i> Approved
                                    <span class="badge bg-success ms-2">{{ $counts['approved'] }}</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab == 'disapproved' ? 'active' : '' }}" id="disapproved_tab" data-bs-toggle="pill" href="#disapproved" role="tab">
                                    <i class="fas fa-times-circle me-2"></i> Disapproved
                                    <span class="badge bg-danger ms-2">{{ $counts['disapproved'] }}</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab == 'delete_requested' ? 'active' : '' }}" id="delete_requested_tab" data-bs-toggle="pill" href="#delete_requested" role="tab">
                                    <i class="fas fa-trash-alt me-2"></i> Deletion Requests
                                    <span class="badge bg-dark ms-2">{{ $counts['delete_requested'] }}</span>
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content mt-3" id="pills-tabContent">
                            <div class="tab-pane fade {{ $activeTab == 'pending' ? 'show active' : '' }}" id="pending" role="tabpanel">
                                @include('admin.site_admin.site_menus.testimonials._table', ['items' => $pendingPages, 'statusView' => 'pending'])
                            </div>
                            <div class="tab-pane fade {{ $activeTab == 'approved' ? 'show active' : '' }}" id="approved" role="tabpanel">
                                @include('admin.site_admin.site_menus.testimonials._table', ['items' => $approvedPages, 'statusView' => 'approved'])
                            </div>
                            <div class="tab-pane fade {{ $activeTab == 'disapproved' ? 'show active' : '' }}" id="disapproved" role="tabpanel">
                                @include('admin.site_admin.site_menus.testimonials._table', ['items' => $disapprovedPages, 'statusView' => 'disapproved'])
                            </div>
                            <div class="tab-pane fade {{ $activeTab == 'delete_requested' ? 'show active' : '' }}" id="delete_requested" role="tabpanel">
                                @include('admin.site_admin.site_menus.testimonials._table', ['items' => $deleteRequestedPages, 'statusView' => 'delete_requested'])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('components.site_menus.testimonial-details')
    @include('layouts.partials.reasonModal')
    @include('layouts.partials.deleteConfirmModal')
    @include('layouts.partials.toast-container')
@endsection

@push('scripts')
    @include('layouts.partials.approval-page-script', [
        'updateRoute' => route('testimonials.updateStatus', ['testimonial' => '__ID__']),
        'destroyRoute' => route('testimonials.destroy', ['testimonial' => '__ID__']),
        'bulkUpdateRoute' => route('testimonials.bulkUpdateStatus'),
        'applyFiltersRoute' => route('testimonials.applyFilters'),
        'filterDropdowns' => '#entriesDropdown, #nameDropdown, #studentNameDropdown, #countryDropdown',
    ])
@endpush