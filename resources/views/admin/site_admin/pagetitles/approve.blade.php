@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Approve Page Titles</h4>
            <ul class="breadcrumbs">
                <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('pagetitles.approve') }}">Approve Page Titles</a></li>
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
                                <div class="col-md-3 mb-3">
                                    <label for="entriesDropdown" class="form-label">Show Entries</label>
                                    <select name="entries" id="entriesDropdown" class="form-select">
                                        @foreach ([10, 25, 50, 100] as $entry)
                                            <option value="{{ $entry }}" {{ $perPage == $entry ? 'selected' : '' }}>{{ $entry }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="pageNameDropdown" class="form-label">Page Name</label>
                                    <select name="name" id="pageNameDropdown" class="form-select">
                                        <option value="">All Names</option>
                                        @foreach ($uniquePageNames as $name)
                                            <option value="{{ $name }}" {{ $selectedName == $name ? 'selected' : '' }}>{{ $name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="pageTitleDropdown" class="form-label">Page Title</label>
                                    <select name="title" id="pageTitleDropdown" class="form-select">
                                        <option value="">All Titles</option>
                                        @if ($selectedName)
                                            @foreach (App\Models\Admin\PageTitle::where('name', $selectedName)->pluck('title') as $title)
                                                <option value="{{ $title }}" {{ $selectedTitle == $title ? 'selected' : '' }}>{{ $title }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Page Title Status</h4>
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
                                @include('admin.site_admin.pagetitles._table', ['items' => $pendingPages, 'statusView' => 'pending'])
                            </div>
                            <div class="tab-pane fade {{ $activeTab == 'approved' ? 'show active' : '' }}" id="approved" role="tabpanel">
                                @include('admin.site_admin.pagetitles._table', ['items' => $approvedPages, 'statusView' => 'approved'])
                            </div>
                            <div class="tab-pane fade {{ $activeTab == 'disapproved' ? 'show active' : '' }}" id="disapproved" role="tabpanel">
                                @include('admin.site_admin.pagetitles._table', ['items' => $disapprovedPages, 'statusView' => 'disapproved'])
                            </div>
                            <div class="tab-pane fade {{ $activeTab == 'delete_requested' ? 'show active' : '' }}" id="delete_requested" role="tabpanel">
                                @include('admin.site_admin.pagetitles._table', ['items' => $deleteRequestedPages, 'statusView' => 'delete_requested'])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('components.site_menus.pagetitle-details')
    @include('layouts.partials.reasonModal')
    @include('layouts.partials.deleteConfirmModal')
    @include('layouts.partials.toast-container')
@endsection

@push('scripts')
    @include('layouts.partials.approval-page-script', [
        'updateRoute' => route('pagetitles.updateStatus', ['pagetitle' => '__ID__']),
        'destroyRoute' => route('pagetitles.destroy', ['pagetitle' => '__ID__']),
        'bulkUpdateRoute' => route('pagetitles.bulkUpdateStatus'),
        'applyFiltersRoute' => route('pagetitles.applyFilters'),
        'filterDropdowns' => '#entriesDropdown, #pageNameDropdown, #pageTitleDropdown',
    ])

    <script>
        $(document).ready(function() {
            $('#pageNameDropdown').change(function() {
                let pageName = $(this).val();
                $('#pageTitleDropdown').html('<option value="">All Titles</option>');

                if (pageName) {
                    $.get("{{ route('pagetitles.applyFilters') }}", {
                        name: pageName
                    }, function(response) {
                        let options = '<option value="">All Titles</option>';
                        if(response.titles) {
                            response.titles.forEach(title => options += `<option value="${title}">${title}</option>`);
                        }
                        $('#pageTitleDropdown').html(options);
                    });
                }
            });
        });
    </script>
@endpush