@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Quiz Hub</h4>
            <ul class="breadcrumbs">
                <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('quizzes.index') }}">View Quizzes</a></li>
            </ul>
        </div>

        <div class="page-category">
            <div class="container-fluid">
                @if ($message = Session::get('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle fa-lg pe-3"></i> {{ $message }}
                        <button type="button" class="btn btn-sm btn-close" data-bs-dismiss="alert"
                            aria-label="Close"></button>
                    </div>
                @endif

                <div class="row">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <h4 class="card-title">Quiz List</h4>
                                <div style="display: flex; justify-content: end;">
                                    <button type="button" class="btn btn-black btn-round me-2" data-bs-toggle="modal"
                                        data-bs-target="#importQuizModal">
                                        <i class="fas fa-file-upload"></i> Import Bulk
                                    </button>
                                    <a href="{{ route('quizzes.create') }}" class="btn btn-primary btn-round me-2">
                                        <i class="fa fa-plus"></i> Create Quiz
                                    </a>
                                    <a href="{{ route('quizzes.reorder') }}" class="btn btn-secondary btn-round">
                                        <i class="fas fa-sort"></i> Reorder Quizzes
                                    </a>
                                </div>
                            </div>

                            {{-- AJAX Filters --}}
                            <div class="row align-items-end mt-3">
                                {{-- Category Filter --}}
                                <div class="col-md-3 mb-3">
                                    <select id="categoryFilter" class="form-control">
                                        <option value="">All Categories</option>
                                        <option value="OurSyllabus"
                                            {{ session('quiz_filters.category') == 'OurSyllabus' ? 'selected' : '' }}>Our
                                            Stages</option>
                                        <option value="SamacheerSyllabus"
                                            {{ session('quiz_filters.category') == 'SamacheerSyllabus' ? 'selected' : '' }}>
                                            Samacheer</option>
                                        <option value="SoblSyllabus"
                                            {{ session('quiz_filters.category') == 'SoblSyllabus' ? 'selected' : '' }}>SOBL
                                        </option>
                                    </select>
                                </div>

                                {{-- Status Filter --}}
                                <div class="col-md-3 mb-3">
                                    <select id="statusFilter" class="form-control">
                                        <option value="">All Statuses</option>
                                        <option value="pending"
                                            {{ session('quiz_filters.status') == 'pending' ? 'selected' : '' }}>Pending
                                        </option>
                                        <option value="approved"
                                            {{ session('quiz_filters.status') == 'approved' ? 'selected' : '' }}>Approved
                                        </option>
                                        <option value="disapproved"
                                            {{ session('quiz_filters.status') == 'disapproved' ? 'selected' : '' }}>
                                            Disapproved</option>
                                    </select>
                                </div>

                                {{-- Question Type Filter --}}
                                <div class="col-md-3 mb-3">
                                    <select id="questionTypeFilter" class="form-control">
                                        <option value="">All Question Types</option>
                                        <option value="txt"
                                            {{ session('quiz_filters.question_type') == 'txt' ? 'selected' : '' }}>Choose -
                                            Text & Text</option>
                                        <option value="img"
                                            {{ session('quiz_filters.question_type') == 'img' ? 'selected' : '' }}>Choose -
                                            Image & Image</option>
                                        <option value="imgtxt"
                                            {{ session('quiz_filters.question_type') == 'imgtxt' ? 'selected' : '' }}>
                                            Choose - Image & Text</option>
                                        <option value="txtimg"
                                            {{ session('quiz_filters.question_type') == 'txtimg' ? 'selected' : '' }}>
                                            Choose - Text & Image</option>
                                        <option value="audtxt"
                                            {{ session('quiz_filters.question_type') == 'audtxt' ? 'selected' : '' }}>
                                            Choose - Audio & Text</option>
                                        <option value="audimg"
                                            {{ session('quiz_filters.question_type') == 'audimg' ? 'selected' : '' }}>
                                            Choose - Audio & Image</option>
                                        <option value="txtinput"
                                            {{ session('quiz_filters.question_type') == 'txtinput' ? 'selected' : '' }}>
                                            Input - Text & Text</option>
                                        <option value="imginput"
                                            {{ session('quiz_filters.question_type') == 'imginput' ? 'selected' : '' }}>
                                            Input - Image & Text</option>
                                        <option value="audinput"
                                            {{ session('quiz_filters.question_type') == 'audinput' ? 'selected' : '' }}>
                                            Input - Audio & Text</option>
                                    </select>
                                </div>

                                {{-- Entries Dropdown --}}
                                <div class="col-md-3 mb-3 d-flex align-items-center">
                                    <label class="me-2">Show</label>
                                    <select id="entriesDropdown" class="form-control w-auto">
                                        @foreach ([10, 25, 50, 100] as $entry)
                                            <option value="{{ $entry }}"
                                                {{ (session('quiz_filters.per_page') ?? 10) == $entry ? 'selected' : '' }}>
                                                {{ $entry }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="basic-datatables" class="table table-striped table-hover">
                                    <thead class="table-dark text-white">
                                        <tr class="text-center">
                                            <th>#</th>
                                            <th>Quiz Title</th>
                                            <th>Category</th>
                                            <th>Details</th>
                                            <th>Questions</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($quizzes as $quiz)
                                            <tr class="text-center">
                                                <td>{{ ($quizzes->currentPage() - 1) * $quizzes->perPage() + $loop->iteration }}
                                                </td>
                                                <td>{{ $quiz->quiz_title }}</td>
                                                <td>
                                                    @if (str_contains($quiz->quizzable_type, 'OurSyllabus'))
                                                        <span class="badge bg-info">Our Stages</span>
                                                    @elseif(str_contains($quiz->quizzable_type, 'SamacheerSyllabus'))
                                                        <span class="badge bg-success">Samacheer</span>
                                                    @elseif(str_contains($quiz->quizzable_type, 'SoblSyllabus'))
                                                        <span class="badge bg-secondary">SOBL</span>
                                                    @endif
                                                </td>
                                                <td class="text-start">
                                                    <small>
                                                        @if (str_contains($quiz->quizzable_type, 'OurSyllabus'))
                                                            {{ $quiz->quizzable->stage_name ?? '-' }} <i
                                                                class="fas fa-arrow-right mx-1 text-muted"></i>
                                                            {{ $quiz->quizzable->syllabus_name ?? '-' }}
                                                        @elseif(str_contains($quiz->quizzable_type, 'SamacheerSyllabus'))
                                                            {{ $quiz->quizzable->class_name ?? '-' }} <i
                                                                class="fas fa-arrow-right mx-1 text-muted"></i>
                                                            {{ $quiz->quizzable->subject_name ?? '-' }}
                                                        @elseif(str_contains($quiz->quizzable_type, 'SoblSyllabus'))
                                                            {{ $quiz->quizzable->stage_name ?? '-' }} <i
                                                                class="fas fa-arrow-right mx-1 text-muted"></i>
                                                            {{ $quiz->quizzable->syllabus_name ?? '-' }}
                                                        @endif
                                                    </small>
                                                </td>
                                                <td><span
                                                        class="badge bg-primary rounded-pill">{{ $quiz->questions->count() }}</span>
                                                </td>
                                                <td>
                                                    @if ($quiz->status == 'disapproved' && $quiz->reason)
                                                        <x-status-badge :status="$quiz->status" />
                                                        <i class="fas fa-info-circle text-primary ms-1"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Reason: {{ $quiz->reason }}"></i>
                                                    @else
                                                        <x-status-badge :status="$quiz->status" />
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="dropdown">
                                                        <button class="btn btn-secondary btn-sm dropdown-toggle"
                                                            type="button" id="actionMenuButton" data-bs-toggle="dropdown"
                                                            aria-expanded="false">
                                                            <i class="fas fa-cog"></i>
                                                        </button>
                                                        <ul class="dropdown-menu" aria-labelledby="actionMenuButton">
                                                            {{-- View Button --}}
                                                            <li>
                                                                <button type="button" class="dropdown-item view-quiz-btn"
                                                                    data-bs-toggle="offcanvas"
                                                                    data-bs-target="#viewOffcanvas"
                                                                    data-url="{{ route('quizzes.show', $quiz->id) }}">
                                                                    <i class="fas fa-eye me-2 text-primary"></i> View
                                                                    Details
                                                                </button>
                                                            </li>

                                                            {{-- Reorder Questions Button --}}
                                                            <li>
                                                                <a class="dropdown-item"
                                                                    href="{{ route('quizzes.reorder-questions', $quiz->id) }}">
                                                                    <i class="fas fa-list-ol me-2 text-info"></i> Reorder
                                                                    Questions
                                                                </a>
                                                            </li>

                                                            @if ($quiz->status != 'delete_requested')
                                                                {{-- Edit Button --}}
                                                                <li>
                                                                    <a class="dropdown-item"
                                                                        href="{{ route('quizzes.edit', $quiz->id) }}">
                                                                        <i class="fas fa-edit me-2 text-warning"></i> Edit
                                                                        Quiz
                                                                    </a>
                                                                </li>

                                                                {{-- Delete Request Button --}}
                                                                <li>
                                                                    <button type="button"
                                                                        class="dropdown-item delete-request-btn text-danger"
                                                                        data-url="{{ route('quizzes.request-delete', $quiz->id) }}">
                                                                        <i class="fas fa-trash-alt me-2"></i> Request
                                                                        Delete
                                                                    </button>
                                                                </li>
                                                            @endif
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-muted p-5">No quizzes found.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                <div class="mt-3">{{ $quizzes->links() }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('components.upload-materials.quiz-details')
    @include('layouts.partials.deleteReasonModal')

    {{-- Import Modal (Same as before) --}}
    <div class="modal fade" id="importQuizModal" tabindex="-1" aria-labelledby="importQuizModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="importQuizModalLabel">Bulk Import Quizzes</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('quizzes.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <strong>Instructions:</strong>
                            <ol class="mb-0 ps-3">
                                <li>Download the template file.</li>
                                <li>Same <strong>quiz_title</strong> groups questions together.</li>
                                <li>Upload a .zip file for images/audio.</li>
                            </ol>
                        </div>
                        <div class="mb-3">
                            <label for="import_file" class="form-label">Upload Excel/CSV File <span
                                    class="text-danger">*</span></label>
                            <input class="form-control" type="file" id="import_file" name="import_file" required
                                accept=".xlsx, .csv">
                        </div>
                        <div class="mb-3">
                            <label for="media_zip_file" class="form-label">Upload Media ZIP File (Optional)</label>
                            <input class="form-control" type="file" id="media_zip_file" name="media_zip_file"
                                accept=".zip">
                        </div>
                        <a href="{{ route('quizzes.exportTemplate') }}" class="btn btn-link px-0"><i
                                class="fas fa-file-download"></i> Download Template</a>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Start Import</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @include('layouts.partials.delete-request-script')
    <script>
        $(document).ready(function() {
            function applyFilters() {
                let category = $('#categoryFilter').val();
                let status = $('#statusFilter').val();
                let questionType = $('#questionTypeFilter').val();
                let entries = $('#entriesDropdown').val();
                let currentPage = '{{ request()->input('page', 1) }}';

                $.post("{{ route('quizzes.filter') }}", {
                    _token: "{{ csrf_token() }}",
                    category: category,
                    status: status,
                    question_type: questionType,
                    per_page: entries,
                    page: currentPage
                }, function() {
                    location.reload();
                });
            }

            $('#categoryFilter, #statusFilter, #questionTypeFilter, #entriesDropdown').change(applyFilters);
        });
    </script>
@endpush
