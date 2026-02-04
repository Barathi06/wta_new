@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Fees Entry</h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="#">
                        <i class="icon-home"></i>
                    </a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="{{ route('fees-entry.index') }}">View Fees Entry</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="">Edit Fees Entry</a>
                </li>
            </ul>
        </div>


        <div class="page-category">
            <div class="container">
                <div class="row">
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fas fa-check-circle fa-lg pe-3 text-success"></i> {{ $message }}
                            <button type="button" class="btn btn-sm btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @elseif ($message = Session::get('Error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="fas fa-times-circle fa-lg pe-3 text-danger"></i> {{ $message }}
                            <button type="button" class="btn btn-sm btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-6">
                                    <h4 class="card-title">Edit Fees Entry</h4>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('fees-entry.update', $fees_entry->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="student" id="student" value="{{ $fees_entry->student_name }}">
                                <input type="hidden" id="editing_fee_id" value="{{ $fees_entry->id }}">
                                <input type="hidden" id="editing_notification_dt"
                                    value="{{ $fees_entry->notification_dt }}">


                                <div class="row">
                                    <!-- Left Column -->
                                    <div class="col-md-6">
                                        <!-- Student Name -->
                                        <div class="mb-3">
                                            <label class="col-form-label">Student Name <span
                                                    class="text-danger">*</span></label>
                                            <select id="parentEmailDropdown" name="parent_email"
                                                class="form-select @error('parent_email') is-invalid @enderror">
                                                <option value="">Select Parent Email</option>
                                                @foreach ($groupedParents as $email => $students)
                                                    <option value="{{ $email }}"
                                                        {{ old('parent_email', $fees_entry->parent_email) == $email ? 'selected' : '' }}>
                                                        {{ $students->pluck('student_name')->join(', ') }}
                                                        ({{ $students->first()->parent_name }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('parent_email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>


                                        <!-- Month and Notification Date -->
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="col-form-label">Fee for <span
                                                        class="text-danger">*</span></label>
                                                <select name="fee_for_month"
                                                    class="form-control @error('fee_for_month') is-invalid @enderror">
                                                    <option value="">-- Select Month --</option>
                                                    @foreach (range(1, 12) as $month)
                                                        @php $monthName = DateTime::createFromFormat('!m', $month)->format('F'); @endphp
                                                        <option value="{{ $monthName }}"
                                                            {{ old('fee_for_month', $fees_entry->fee_for_month) == $monthName ? 'selected' : '' }}>
                                                            {{ $monthName }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('fee_for_month')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="col-form-label">Notification Date <span
                                                        class="text-danger">*</span></label>
                                                <input type="date" name="notification_date"
                                                    class="form-control @error('notification_date') is-invalid @enderror"
                                                    value="{{ old('notification_date', $fees_entry->notification_dt) }}">
                                                @error('notification_date')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Remarks -->
                                        <div class="mb-3">
                                            <label class="col-form-label">Remarks</label>
                                            <input type="text" name="remarks" class="form-control"
                                                value="{{ old('remarks', $fees_entry->remarks) }}">
                                        </div>

                                        <!-- Extra Fee -->
                                        <div class="form-check mt-3 mb-2">
                                            <input class="form-check-input" name="hasExtraFee" type="checkbox"
                                                id="hasExtraFee"
                                                {{ old('hasExtraFee', $fees_entry->extra_fee_amt) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="hasExtraFee">Add Extra Fee?</label>
                                        </div>
                                        <div id="extraFeeFields"
                                            style="{{ old('hasExtraFee', $fees_entry->extra_fee_amt) ? '' : 'display:none;' }}">
                                            <div class="row">
                                                <div class="col-md-4 mb-3">
                                                    <label>Extra Fee Type</label>
                                                    <select name="extra_fee_type"
                                                        class="form-control @error('extra_fee_type') is-invalid @enderror">
                                                        <option value="">-- Select Extra Fee Type --</option>
                                                        <option value="Additional Class Fee"
                                                            {{ old('extra_fee_type', $fees_entry->extra_fee_type) == 'Additional Class Fee' ? 'selected' : '' }}>
                                                            Additional Class Fee</option>
                                                        <option value="Additional Course Fee"
                                                            {{ old('extra_fee_type', $fees_entry->extra_fee_type) == 'Additional Course Fee' ? 'selected' : '' }}>
                                                            Additional Course Fee</option>
                                                    </select>
                                                    @error('extra_fee_type')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label>Extra Amount</label>
                                                    <input type="number" name="extra_fee_amt" id="extra_fee_amt"
                                                        class="form-control @error('extra_fee_amt') is-invalid @enderror"
                                                        value="{{ old('extra_fee_amt', $fees_entry->extra_fee_amt) }}">
                                                    @error('extra_fee_amt')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label>Extra Fee Reason</label>
                                                    <input type="text" name="extra_fee_reason"
                                                        class="form-control @error('extra_fee_reason') is-invalid @enderror"
                                                        value="{{ old('extra_fee_reason', $fees_entry->extra_fee_reason) }}">
                                                    @error('extra_fee_reason')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Discount -->
                                        <div class="form-check mt-3 mb-2">
                                            <input class="form-check-input" name="hasDiscount" type="checkbox"
                                                id="hasDiscount"
                                                {{ old('hasDiscount', $fees_entry->discount_amt) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="hasDiscount">Add Discount?</label>
                                        </div>
                                        <div id="discountFields"
                                            style="{{ old('hasDiscount', $fees_entry->discount_amt) ? '' : 'display:none;' }}">
                                            <div class="row">
                                                <div class="col-md-4 mb-3">
                                                    <label>Discount Type</label>
                                                    <select name="discount_type"
                                                        class="form-control @error('discount_type') is-invalid @enderror">
                                                        <option value="">-- Select Discount --</option>
                                                        @foreach (['Referred Student', 'Referral Student', 'Absent', 'Annual Exam'] as $type)
                                                            <option value="{{ $type }}"
                                                                {{ old('discount_type', $fees_entry->discount_type) == $type ? 'selected' : '' }}>
                                                                {{ $type }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('discount_type')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label>Discount Amount</label>
                                                    <input type="number" name="discount_amt" id="discount_amt"
                                                        class="form-control @error('discount_amt') is-invalid @enderror"
                                                        value="{{ old('discount_amt', $fees_entry->discount_amt) }}">
                                                    @error('discount_amt')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label>Discount Reason</label>
                                                    <input type="text" name="discount_reason"
                                                        class="form-control @error('discount_reason') is-invalid @enderror"
                                                        value="{{ old('discount_reason', $fees_entry->discount_reason) }}">
                                                    @error('discount_reason')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Monthly Fee and Grand Total -->
                                        <div class="row mt-3">
                                            <div class="col-md-6 mb-3">
                                                <label class="col-form-label fw-bold text-primary">This Month's Fee</label>
                                                <input type="number" name="this_month" id="monthly_fee"
                                                    class="form-control"
                                                    value="{{ old('this_month', $fees_entry->this_month) }}" readonly>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="col-form-label fw-bold text-primary">Grand Total</label>
                                                <input type="number" name="grand_total" id="grand_total"
                                                    class="form-control @error('grand_total') is-invalid @enderror"
                                                    value="{{ old('grand_total', $fees_entry->pending_amt) }}" readonly>
                                                @error('grand_total')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Right Column: Student Auto-filled Details -->
                                    <div class="col-md-6">
                                        <div class="card border-secondary ">
                                            <div class="card-header bg-primary text-white fw-bold">Student Details
                                                (Auto-filled)</div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="student_id" class="col-form-label">Student ID</label>
                                                        <input type="text" class="form-control" name="student_id"
                                                            id="student_id" value="{{ old('student_id') }}" readonly>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="col-form-label">Parent Name</label>
                                                        <input type="text" class="form-control" name="parent_name"
                                                            id="parent_name" value="{{ old('parent_name') }}" readonly>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="col-form-label">Duration</label>
                                                        <input type="text" class="form-control" name="duration"
                                                            id="duration" value="{{ old('duration') }}" readonly>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="col-form-label">Class Type (வகுப்பு / வாரம்)</label>
                                                        <input type="text" class="form-control" name="class_type"
                                                            id="class_type" value="{{ old('class_type') }}" readonly>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="col-form-label">Student Type (மாணவர்கள் /
                                                            வீடு)</label>
                                                        <input type="text" class="form-control" name="stud_type"
                                                            id="stud_type" value="{{ old('stud_type') }}" readonly>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="col-form-label">Currency Format</label>
                                                        <input type="text" class="form-control" name="currency_format"
                                                            id="currency_format" value="{{ old('currency_format') }}"
                                                            readonly>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="col-form-label">Actual Amount</label>
                                                        <input type="text" class="form-control" name="actual_amt"
                                                            id="actual_amt" value="{{ old('actual_amt') }}" readonly>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="col-form-label">Pending Fee</label>
                                                        <input type="number" name="pending_amt" id="pending_amt"
                                                            class="form-control" value="{{ old('pending_amt', 0) }}"
                                                            readonly>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="col-form-label">Pending Months</label>
                                                        <input type="text" name="pending_months" class="form-control"
                                                            id="pending_months"
                                                            value="{{ old('pending_months', 'No Pending Months') }}"
                                                            readonly>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <button class="btn btn-primary mt-4" type="submit">Update</button>
                            </form>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Cache elements
                const extraFeeCheckbox = document.getElementById('hasExtraFee');
                const extraFeeFields = document.getElementById('extraFeeFields');
                const discountCheckbox = document.getElementById('hasDiscount');
                const discountFields = document.getElementById('discountFields');

                // Show/hide sections based on old input (Laravel 'old' values)
                if ("{{ old('hasExtraFee') }}" === "on") {
                    extraFeeCheckbox.checked = true;
                    extraFeeFields.style.display = 'block';
                }

                if ("{{ old('hasDiscount') }}" === "on") {
                    discountCheckbox.checked = true;
                    discountFields.style.display = 'block';
                }

                // Toggle on checkbox change
                extraFeeCheckbox.addEventListener('change', function() {
                    extraFeeFields.style.display = this.checked ? 'block' : 'none';
                });

                discountCheckbox.addEventListener('change', function() {
                    discountFields.style.display = this.checked ? 'block' : 'none';
                });
            });
        </script>

        <script>
            function calculateGrandTotal() {
                const actual = parseFloat(document.getElementById('actual_amt').value) || 0;
                const pending = parseFloat(document.getElementById('pending_amt').value) || 0;
                const extra = parseFloat(document.getElementById('extra_fee_amt').value) || 0;
                const discount = parseFloat(document.getElementById('discount_amt').value) || 0;

                const total = actual + pending + extra - discount;
                const this_total = actual + extra - discount;
                document.getElementById('grand_total').value = total.toFixed(2);
                document.getElementById('monthly_fee').value = this_total.toFixed(2);
            }

            function updateFieldBackground(input) {
                if (input.value.trim().length > 0) {
                    input.setAttribute('style', 'background-color: green !important; color: white !important;');
                } else {
                    input.setAttribute('style', 'background-color: red !important; color: white !important;');
                }
            }

            function updateAllBackgrounds() {
                // List of field IDs you want to apply this check on
                const fieldIds = [
                    'student_name', 'student_id', 'parent_name', 'class_type',
                    'stud_type', 'duration', 'currency_format', 'actual_amt',
                    'pending_amt', 'pending_months'
                ];
                fieldIds.forEach(id => {
                    const el = document.getElementById(id);
                    if (el) {
                        updateFieldBackground(el);
                    }
                });
            }

            document.addEventListener('DOMContentLoaded', function() {
                // Trigger calculation on all relevant field changes
                const fieldsToWatch = ['actual_amt', 'pending_amt', 'extra_fee_amt', 'discount_amt'];
                fieldsToWatch.forEach(id => {
                    document.getElementById(id).addEventListener('input', calculateGrandTotal);
                });

                // Also recalculate when student is selected and values are fetched

                const studentSelect = document.querySelector('[name="parent_email"]');

                function recalculate() {
                    const studentId = studentSelect.value;
                    const feeId = document.getElementById('editing_fee_id')?.value;
                    const currentNotificationDt = document.getElementById('editing_notification_dt')?.value;

                    if (studentId) {
                        let baseUrl = "{{ route('get.student.details', ':id') }}";
                        baseUrl = baseUrl.replace(':id', studentId);

                        const params = new URLSearchParams();
                        if (feeId) params.append('exclude_fee_id', feeId);
                        if (currentNotificationDt) params.append('current_notification_dt', currentNotificationDt);

                        const url = `${baseUrl}?${params.toString()}`;

                        fetch(url)
                            .then(response => response.json())
                            .then(data => {
                                if (data.error) return alert(data.error);

                                document.getElementById('student_id').value = data.student_id;
                                document.getElementById('student').value = data.student_name;
                                document.getElementById('class_type').value = data.class_type;
                                document.getElementById('stud_type').value = data.stud_type;
                                document.getElementById('duration').value = data.duration;
                                document.getElementById('currency_format').value = data.currency_format;
                                document.getElementById('actual_amt').value = data.actual_amt;
                                document.getElementById('parent_name').value = data.parent_name;

                                document.getElementById('pending_amt').value = data.pending_amt || 0;
                                document.querySelector('[name="pending_months"]').value = data.pending_months.join(
                                    ', ') || 'No Pending Months';

                                calculateGrandTotal();
                                updateAllBackgrounds();
                            });
                    }
                }


                // Trigger when changed
                studentSelect.addEventListener('change', recalculate);

                // Trigger on page load if already selected
                recalculate();



                // Toggle Extra Fee/Discount Fields visibility
                document.getElementById('hasExtraFee').addEventListener('change', function() {
                    document.getElementById('extraFeeFields').style.display = this.checked ? 'block' : 'none';
                    calculateGrandTotal();
                });

                document.getElementById('hasDiscount').addEventListener('change', function() {
                    document.getElementById('discountFields').style.display = this.checked ? 'block' : 'none';
                    calculateGrandTotal();
                });
            });
        </script>
    @endpush
@endsection
