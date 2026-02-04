@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Approve Samacheer Syllabuses</h4>
            <ul class="breadcrumbs">
                <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('samacheer_syllabuses.approve') }}">Approve Syllabuses</a></li>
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
                                    <label for="classNameDropdown" class="form-label">Class Name</label>
                                    <select name="class_name" id="classNameDropdown" class="form-select">
                                        <option value="">All Classes</option>
                                        @foreach ($uniqueClassNames as $class_name)
                                            <option value="{{ $class_name }}" {{ $selectedClassName == $class_name ? 'selected' : '' }}>{{ $class_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="subjectNameDropdown" class="form-label">Subject Name</label>
                                    <select name="subject_name" id="subjectNameDropdown" class="form-select">
                                        <option value="">All Subjects</option>
                                        @if ($selectedClassName)
                                            @foreach (App\Models\Admin\LearningCategory\SamacheerSubject::where('class_name', $selectedClassName)->where('status', 'approved')->pluck('subject_name') as $subject_name)
                                                <option value="{{ $subject_name }}" {{ $selectedSubjectName == $subject_name ? 'selected' : '' }}>{{ $subject_name }}</option>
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
                        <h4 class="card-title">Syllabus Status</h4>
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
                                @include('admin.site_admin.learning_categories.samacheer_syllabuses._table', ['items' => $pendingPages, 'statusView' => 'pending'])
                            </div>
                            <div class="tab-pane fade {{ $activeTab == 'approved' ? 'show active' : '' }}" id="approved" role="tabpanel">
                                @include('admin.site_admin.learning_categories.samacheer_syllabuses._table', ['items' => $approvedPages, 'statusView' => 'approved'])
                            </div>
                            <div class="tab-pane fade {{ $activeTab == 'disapproved' ? 'show active' : '' }}" id="disapproved" role="tabpanel">
                                @include('admin.site_admin.learning_categories.samacheer_syllabuses._table', ['items' => $disapprovedPages, 'statusView' => 'disapproved'])
                            </div>
                            <div class="tab-pane fade {{ $activeTab == 'delete_requested' ? 'show active' : '' }}" id="delete_requested" role="tabpanel">
                                @include('admin.site_admin.learning_categories.samacheer_syllabuses._table', ['items' => $deleteRequestedPages, 'statusView' => 'delete_requested'])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('components.learning_categories.samacheer-syllabus-details')
    @include('layouts.partials.reasonModal')
    @include('layouts.partials.deleteConfirmModal')
    @include('layouts.partials.toast-container')
@endsection

@push('scripts')
    @include('layouts.partials.approval-page-script', [
        'updateRoute' => route('samacheer_syllabuses.updateStatus', ['samacheer_syllabus' => '__ID__']),
        'destroyRoute' => route('samacheer_syllabuses.destroy', ['samacheer_syllabus' => '__ID__']),
        'bulkUpdateRoute' => route('samacheer_syllabuses.bulkUpdateStatus'),
        'applyFiltersRoute' => route('samacheer_syllabuses.applyFilters'),
        'filterDropdowns' => '#entriesDropdown, #classNameDropdown, #subjectNameDropdown',
    ])

    <script>
        $(document).ready(function() {
            $('#classNameDropdown').change(function() {
                let className = $(this).val();
                $('#subjectNameDropdown').html('<option value="">Select Subject Name</option>');

                if (className) {
                    $.get("{{ route('samacheer_syllabuses.applyFilters') }}", {
                        class_name: className
                    }, function(response) {
                        if (response.subjectNames) {
                            let options = '<option value="">All Subjects</option>';
                            response.subjectNames.forEach(subjectName => options += `<option value="${subjectName}">${subjectName}</option>`);
                            $('#subjectNameDropdown').html(options);
                        }
                    });
                }
            });
        });
    </script>
@endpush