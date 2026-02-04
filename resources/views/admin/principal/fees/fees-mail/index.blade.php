@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">View Send Fee Mails</h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="#"><i class="icon-home"></i></a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="{{ route('fees-mail.options') }}">Fee Mail Actions</a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('fees-mail.index') }}">View Send Fee Mails</a></li>
            </ul>
        </div>

        <div class="page-category">
            <div class="container-fluid">
                <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055">
                    <div id="toast-success" class="toast align-items-center border-0" role="alert" aria-live="assertive"
                        aria-atomic="true">
                        <div class="d-flex">
                            <div class="toast-body d-flex align-items-center">
                                <i id="toast-icon" class="fas fa-check-circle fa-lg me-2"></i>
                                <span id="toast-success-message">Success</span>
                            </div>
                            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast"
                                aria-label="Close"></button>
                        </div>
                    </div>
                </div>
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
                            <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055">
                                <div id="toast-success" class="toast align-items-center border-0" role="alert"
                                    aria-live="assertive" aria-atomic="true">
                                    <div class="d-flex">
                                        <div class="toast-body d-flex align-items-center">
                                            <i id="toast-icon" class="fas fa-check-circle fa-lg me-2"></i>
                                            <span id="toast-success-message">Success</span>
                                        </div>
                                        <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast"
                                            aria-label="Close"></button>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 col-md-6 mb-2 mb-md-0">
                                    <h4 class="card-title">View Send Fee Mails</h4>
                                </div>

                                <div class="col-12 col-md-6 d-flex justify-content-md-end justify-content-start">
                                    <div class="d-flex align-items-center gap-2 w-auto">
                                        <label class="mb-0">Show Entries</label>
                                        <select id="entriesDropdown" class="form-control w-auto">
                                            @foreach ([10, 25, 50, 100] as $entry)
                                                <option value="{{ $entry }}"
                                                    {{ session('fees_mail_entries', 10) == $entry ? 'selected' : '' }}>
                                                    {{ $entry }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                            </div>


                            <div class="row justify-content-start text-end mt-3">
                                <div class="col-md-3 col-sm-6">
                                    <select id="parentEmailDropdown" class="form-select">
                                        <option value="">Select Parent Email</option>
                                        @foreach ($groupedParents as $email => $students)
                                            <option value="{{ $email }}"
                                                {{ session('fees_mail_email') == $email ? 'selected' : '' }}>
                                                {{ $students->pluck('student_name')->join(', ') }}
                                                ({{ $students->first()->parent_name }})
                                            </option>
                                        @endforeach
                                    </select>

                                </div>
                            </div>
                        </div>



                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="basic-datatables" class="table table-hover">
                                    <thead class="table-dark text-white">
                                        <tr class="text-center">
                                            <th>#</th>
                                            <th>Notification Date</th>
                                            <th>Fee for</th>
                                            <th>Parent Email</th>
                                            <th>Student Name</th>
                                            <th>Parent Name</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($fees_entries as $fees_mail)
                                            @php
                                                $updatedRecordId = session('fees_mail_updated_record_id', null);
                                                $isUpdated = $updatedRecordId == $fees_mail->id ? 'updated-row' : '';

                                                // Determine row color class based on status
                                                $statusClass = '';
                                                switch (strtolower($fees_mail->status)) {
                                                    case 'pending':
                                                        $statusClass = 'bg-warning-subtle'; // yellow-ish
                                                        break;
                                                    case 'partially paid':
                                                        $statusClass = 'bg-info-subtle'; // blue-ish
                                                        break;
                                                    case 'paid':
                                                        $statusClass = 'bg-success-subtle'; // green-ish
                                                        break;
                                                }
                                            @endphp
                                            <tr class="text-center {{ $isUpdated }}" data-id="{{ $fees_mail->id }}">
                                                <td class="{{ $statusClass }}">
                                                    {{ ($fees_entries->currentPage() - 1) * $fees_entries->perPage() + $loop->iteration }}
                                                </td>
                                                <td class="{{ $statusClass }}">{{ $fees_mail->notification_dt }}</td>
                                                <td class="{{ $statusClass }}">{{ $fees_mail->fee_for_month }}</td>
                                                <td class="{{ $statusClass }}">{{ $fees_mail->parent_email }}</td>
                                                <td class="{{ $statusClass }}">
                                                    {{ \App\Models\Admin\Student\Student::where('email', $fees_mail->parent_email)->pluck('student_name')->join(', ') }}
                                                </td>
                                                <td class="{{ $statusClass }}">{{ $fees_mail->parent_name }}</td>
                                                <td class="{{ $statusClass }}">
                                                    <x-status-badge :status="$fees_mail->status" />
                                                </td>
                                                <td class="{{ $statusClass }}" width="200px">
                                                    <div class="form-button-action">
                                                        <a href="{{ route('fees-mail.preview', ['id' => $fees_mail->id]) }}"
                                                            class="btn btn-primary btn-sm me-2" title="Add Fee Mail"><i
                                                                class="fas fa-envelope me-2"></i>Add
                                                            Fee Mail</a>

                                                    </div>
                                                </td>


                                            </tr>
                                        @endforeach
                                    </tbody>

                                </table>
                                {{ $fees_entries->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>



            <script>
                $(document).ready(function() {
                    $("#basic-datatables").DataTable({
                        paging: false,
                        searching: true,
                        ordering: true,
                        dom: '<"d-flex justify-content-end mb-3"<"search-box"f>>rt<"clear">',
                    });
                });

                $(document).ready(function() {
                    function applyFilters() {
                        let email = $('#parentEmailDropdown').val();
                        let currentPage = '{{ request()->input('page', 1) }}';

                        $.post("{{ route('fees-mail.filter') }}", {
                            _token: "{{ csrf_token() }}",
                            entries: $('#entriesDropdown').val(),
                            email: email,
                            page: currentPage
                        }, function() {
                            location.reload();
                        });
                    }


                    $('#entriesDropdown').change(applyFilters);
                    $('#parentEmailDropdown').change(applyFilters);
                });
            </script>

        </div>
    </div>
@endsection
