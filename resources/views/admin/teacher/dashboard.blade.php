@extends('layouts.admin')

@section('content')
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
        }

        /* Top Stats Cards */
        .card-custom {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid #f1f5f9;
            transition: transform 0.3s;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .card-custom:hover {
            transform: translateY(-5px);
        }

        .border-blue {
            border-top: 4px solid #3b82f6;
        }

        .border-green {
            border-top: 4px solid #10b981;
        }

        .border-purple {
            border-top: 4px solid #8b5cf6;
        }

        .border-orange {
            border-top: 4px solid #f59e0b;
        }

        .border-red {
            border-top: 4px solid #ef4444;
        }

        .card-title-text {
            font-size: 11px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .total-count {
            font-size: 32px;
            font-weight: 700;
            color: #1e293b;
        }

        .status-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-size: 12px;
            color: #64748b;
        }

        .status-count {
            font-weight: 700;
            color: #334155;
        }

        /* Needs Attention Table */
        .needs-attention-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .na-header {
            padding: 15px 20px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .na-title {
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
        }

        .na-badge {
            background: #ef4444;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .table-custom th {
            font-size: 11px;
            text-transform: uppercase;
            color: #64748b;
            font-weight: 700;
            padding: 12px 20px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .table-custom td {
            padding: 15px 20px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
        }

        .btn-fix {
            background: #3b82f6;
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-fix:hover {
            background: #2563eb;
            color: white;
        }

        .reason-text {
            color: #ef4444;
            font-weight: 500;
            font-size: 12px;
        }

        .section-tag {
            background: #f1f5f9;
            padding: 4px 10px;
            border-radius: 6px;
            color: #475569;
            font-size: 11px;
            font-weight: 600;
        }

        /* Student Selector */
        .student-select-wrapper {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            padding: 25px;
            border-radius: 15px;
            color: white;
            margin-bottom: 25px;
        }

        .student-select-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #94a3b8;
            margin-bottom: 10px;
            display: block;
        }

        .form-select-custom {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            border-radius: 8px;
            padding: 10px 15px;
        }

        .form-select-custom:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: #3b82f6;
            box-shadow: none;
            color: white;
        }

        .form-select-custom option {
            background: #1e293b;
            color: white;
        }

        /* Loading Spinner */
        #loading-spinner {
            display: none;
            text-align: center;
            padding: 40px;
        }

        .spinner-border {
            width: 3rem;
            height: 3rem;
            color: #3b82f6;
        }

        .status-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 6px 0;
            font-size: 0.85rem;
            color: #6b7280;
            /* muted gray */
        }

        .status-label {
            font-weight: 500;
        }

        .status-count {
            font-weight: 600;
            color: #374151;
        }

        /* Status colors */
        .status-approved .status-label,
        .status-approved .status-count {
            color: #16a34a;
        }

        .status-rejected .status-label,
        .status-rejected .status-count {
            color: #dc2626;
        }

        .status-muted .status-label,
        .status-muted .status-count {
            color: #9ca3af;
        }
    </style>

    <div class="page-inner">
        <div class="page-header mb-4">
            <h4 class="page-title fw-bold">Teacher Dashboard</h4>
        </div>

        <!-- Top Stats Row -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <a href="{{ route('books.index') }}" class="card-custom border-blue d-block text-decoration-none">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="card-title-text">My Books</div>
                            <div class="total-count">{{ $stats['books_total'] }}</div>
                        </div>
                        <i class="fas fa-book fs-3 text-primary opacity-50"></i>
                    </div>
                    <hr class="my-3 opacity-25">

                    <div class="status-row">
                        <span class="status-label">New Approvals</span>
                        <span class="status-count">{{ $stats['books_new'] }}</span>
                    </div>

                    <div class="status-row">
                        <span class="status-label">Recorrect Requests</span>
                        <span class="status-count">{{ $stats['books_recorrect'] }}</span>
                    </div>

                    <div class="status-row status-approved">
                        <span class="status-label">Approved Contents</span>
                        <span class="status-count">{{ $stats['books_approved'] }}</span>
                    </div>

                    <div class="status-row status-rejected">
                        <span class="status-label">Rejected Contents</span>
                        <span class="status-count">{{ $stats['books_rejected'] }}</span>
                    </div>

                    <div class="status-row status-muted">
                        <span class="status-label">Request Delete</span>
                        <span class="status-count">{{ $stats['books_delete_req'] }}</span>
                    </div>

                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('stage-contents.index') }}" class="card-custom border-green d-block text-decoration-none">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="card-title-text">Stage Contents</div>
                            <div class="total-count">{{ $stats['stages_total'] }}</div>
                        </div>
                        <i class="fas fa-layer-group fs-3 text-success opacity-50"></i>
                    </div>
                    <hr class="my-3 opacity-25">

                    <div class="status-row">
                        <span class="status-label">New Approvals</span>
                        <span class="status-count">{{ $stats['stages_new'] }}</span>
                    </div>

                    <div class="status-row">
                        <span class="status-label">Recorrect Requests</span>
                        <span class="status-count">{{ $stats['stages_recorrect'] }}</span>
                    </div>

                    <div class="status-row status-approved">
                        <span class="status-label">Approved Contents</span>
                        <span class="status-count">{{ $stats['stages_approved'] }}</span>
                    </div>

                    <div class="status-row status-rejected">
                        <span class="status-label">Rejected Contents</span>
                        <span class="status-count">{{ $stats['stages_rejected'] }}</span>
                    </div>

                    <div class="status-row status-muted">
                        <span class="status-label">Request Delete</span>
                        <span class="status-count">{{ $stats['stages_delete_req'] }}</span>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('samacheer-materials.index') }}" class="card-custom border-purple d-block text-decoration-none">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="card-title-text">Samacheer</div>
                            <div class="total-count">{{ $stats['samacheer_total'] }}</div>
                        </div>
                        <i class="fas fa-university fs-3 text-info opacity-50"></i>
                    </div>
                     <hr class="my-3 opacity-25">

                    <div class="status-row">
                        <span class="status-label">New Approvals</span>
                        <span class="status-count">{{ $stats['samacheer_new'] }}</span>
                    </div>

                    <div class="status-row">
                        <span class="status-label">Recorrect Requests</span>
                        <span class="status-count">{{ $stats['samacheer_recorrect'] }}</span>
                    </div>

                    <div class="status-row status-approved">
                        <span class="status-label">Approved Contents</span>
                        <span class="status-count">{{ $stats['samacheer_approved'] }}</span>
                    </div>

                    <div class="status-row status-rejected">
                        <span class="status-label">Rejected Contents</span>
                        <span class="status-count">{{ $stats['samacheer_rejected'] }}</span>
                    </div>

                    <div class="status-row status-muted">
                        <span class="status-label">Request Delete</span>
                        <span class="status-count">{{ $stats['samacheer_delete_req'] }}</span>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('sobl-materials.index') }}" class="card-custom border-orange d-block text-decoration-none">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="card-title-text">Sobl</div>
                            <div class="total-count">{{ $stats['sobl_total'] }}</div>
                        </div>
                        <i class="fas fa-certificate fs-3 text-warning opacity-50"></i>
                    </div>
                     <hr class="my-3 opacity-25">

                    <div class="status-row">
                        <span class="status-label">New Approvals</span>
                        <span class="status-count">{{ $stats['sobl_new'] }}</span>
                    </div>

                    <div class="status-row">
                        <span class="status-label">Recorrect Requests</span>
                        <span class="status-count">{{ $stats['sobl_recorrect'] }}</span>
                    </div>

                    <div class="status-row status-approved">
                        <span class="status-label">Approved Contents</span>
                        <span class="status-count">{{ $stats['sobl_approved'] }}</span>
                    </div>

                    <div class="status-row status-rejected">
                        <span class="status-label">Rejected Contents</span>
                        <span class="status-count">{{ $stats['sobl_rejected'] }}</span>
                    </div>

                    <div class="status-row status-muted">
                        <span class="status-label">Request Delete</span>
                        <span class="status-count">{{ $stats['sobl_delete_req'] }}</span>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('quizzes.index') }}" class="card-custom border-red d-block text-decoration-none">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="card-title-text">Quizzes</div>
                            <div class="total-count">{{ $stats['quiz_total'] }}</div>
                        </div>
                        <i class="fas fa-question-circle fs-3 text-danger opacity-50"></i>
                    </div>
                     <hr class="my-3 opacity-25">

                    <div class="status-row">
                        <span class="status-label">New Approvals</span>
                        <span class="status-count">{{ $stats['quiz_new'] }}</span>
                    </div>

                    <div class="status-row">
                        <span class="status-label">Recorrect Requests</span>
                        <span class="status-count">{{ $stats['quiz_recorrect'] }}</span>
                    </div>

                    <div class="status-row status-approved">
                        <span class="status-label">Approved Contents</span>
                        <span class="status-count">{{ $stats['quiz_approved'] }}</span>
                    </div>

                    <div class="status-row status-rejected">
                        <span class="status-label">Rejected Contents</span>
                        <span class="status-count">{{ $stats['quiz_rejected'] }}</span>
                    </div>

                    <div class="status-row status-muted">
                        <span class="status-label">Request Delete</span>
                        <span class="status-count">{{ $stats['quiz_delete_req'] }}</span>
                    </div>
                </a>
            </div>
        </div>

        <div class="row">
            <!-- Left Side: Student Performance -->
            <div class="col-lg-7">
                <div class="student-select-wrapper">
                    <label class="student-select-label"><i class="fas fa-user-graduate me-2"></i>Select Student to View
                        Progress</label>
                    <select id="studentSelector" class="form-select form-select-custom">
                        <option value="" selected disabled>-- Choose a Student --</option>
                        @foreach ($studentList as $student)
                            <option value="{{ $student->student_id }}">{{ $student->student_name }}
                                ({{ $student->student_id }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div id="loading-spinner">
                    <div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>
                    <p class="mt-3 text-muted">Fetching student data...</p>
                </div>

                <div id="studentDataContainer">
                    <div class="text-center py-5 bg-white rounded-3 border border-light">
                        <img src="https://cdn-icons-png.flaticon.com/512/2995/2995620.png" width="80"
                            class="mb-3 opacity-50">
                        <h5 class="text-muted fw-bold">No Student Selected</h5>
                        <p class="text-muted small">Please select a student from the dropdown above to view their classes
                            and performance.</p>
                    </div>
                </div>
            </div>

            <!-- Right Side: Needs Attention -->
            <div class="col-lg-5">
                <div class="needs-attention-card mb-4">
                    <div class="na-header">
                        <div class="na-title">Needs Attention</div>
                        <div class="na-badge">{{ $needsAttention->count() }} Rejected</div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-custom mb-0">
                            <thead>
                                <tr>
                                    <th>Content Name</th>
                                    <th>Reason</th>
                                    <th>Action</th>
                                </tr>

                            </thead>
                            <tbody>
                                @forelse($needsAttention as $item)
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark">{{ Str::limit($item['name'], 30) }}</div>
                                            <span class="section-tag mt-1 d-inline-block">{{ $item['section'] }}</span>
                                            <div class="text-muted small mt-1">{{ $item['date'] }}</div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-start">
                                                <i class="fas fa-info-circle text-danger me-2 mt-1"></i>
                                                <span class="reason-text">{{ $item['reason'] }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="{{ $item['action_url'] }}" class="btn-fix">Fix</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted">No items requiring
                                            attention.
                                            Great job!</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#studentSelector').change(function() {
                var studentId = $(this).val();
                if (studentId) {
                    $('#studentDataContainer').hide();
                    $('#loading-spinner').show();

                    $.ajax({
                        url: "{{ route('teacher.student.stats') }}",
                        type: "GET",
                        data: {
                            student_id: studentId
                        },
                        success: function(response) {
                            $('#loading-spinner').hide();
                            $('#studentDataContainer').html(response.html).fadeIn();
                        },
                        error: function() {
                            $('#loading-spinner').hide();
                            alert('Something went wrong. Please try again.');
                        }
                    });
                }
            });
        });
    </script>
@endsection

