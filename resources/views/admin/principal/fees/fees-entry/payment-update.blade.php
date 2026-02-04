@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Fees Entry</h4>
            <ul class="breadcrumbs">
                <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('fees-entry.index') }}">View Fees Entry</a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="#">Update Payment Details</a></li>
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

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Update Payment Details</h4>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="col-form-label">Parent Email <span class="text-danger">*</span></label>
                                <select id="parentEmailDropdown" name="parent_email"
                                    class="form-select @error('parent_email') is-invalid @enderror">
                                    <option value="">Select Parent Email</option>
                                    @foreach ($groupedParents as $email => $students)
                                        <option value="{{ $email }}"
                                            {{ old('parent_email', session('update_fees_entry_email')) == $email ? 'selected' : '' }}>
                                            {{ $students->pluck('student_name')->join(', ') }}
                                            ({{ $students->first()->parent_name }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('parent_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div id="fee-form-container"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            const fetchFeeFormUrl = "{{ route('fees-entry.fetch-fee-form', ['parent_email' => 'PARENT_EMAIL']) }}";

            document.addEventListener('DOMContentLoaded', function() {
                const studentDropdown = document.getElementById('parentEmailDropdown');
                const feeFormContainer = document.getElementById('fee-form-container');

                studentDropdown.addEventListener('change', function() {
                    const selectedEmail = this.value;
                    if (!selectedEmail) {
                        feeFormContainer.innerHTML = '';
                        return;
                    }

                    const url = fetchFeeFormUrl.replace('PARENT_EMAIL', encodeURIComponent(selectedEmail));

                    fetch(url)
                        .then(response => response.json())
                        .then(data => {
                            feeFormContainer.innerHTML = data.html;
                            attachOverallPaidListener();
                        })
                        .catch(error => {
                            feeFormContainer.innerHTML =
                                '<div class="alert alert-danger">Error loading form.</div>';
                            console.error('Error:', error);
                        });
                });

                function attachOverallPaidListener() {
                    const overallPaidInput = document.getElementById('overall_paid');
                    const advanceAmt = parseFloat(document.getElementById('student_advance_amt')?.value || 0);

                    if (!overallPaidInput) return;

                    overallPaidInput.addEventListener('input', function() {
                        const newPaid = parseFloat(this.value) || 0;
                        let distributable = advanceAmt + newPaid;

                        console.log('Total distributable: ', distributable);

                        const rows = document.querySelectorAll('tbody tr');
                        rows.forEach(row => {
                            const paidInput = row.querySelector('.paid-amount');
                            const amountInput = row.querySelector('input[name$="[amount]"]');
                            const statusSelect = row.querySelector('select');
                            const originalPaid = parseFloat(paidInput.dataset.original || 0); // Read original paid from dataset

                            const fullAmount = parseFloat(amountInput.value) || 0;
                            const remainingDue = fullAmount - originalPaid;

                            let paidNow = originalPaid;
                            if (distributable >= remainingDue && remainingDue > 0) {
                                paidNow = fullAmount;
                                statusSelect.value = 'paid';
                                distributable -= remainingDue;
                            } else if (distributable > 0 && remainingDue > 0) {
                                paidNow = originalPaid + distributable;
                                statusSelect.value = 'partially paid';
                                distributable = 0;
                            } else {
                                paidNow = originalPaid;
                                statusSelect.value = originalPaid > 0 ? 'partially paid' : 'pending';
                            }

                            paidInput.value = paidNow.toFixed(2);
                        });

                        const advanceDisplay = document.getElementById('advance_display');
                        if (advanceDisplay) {
                            advanceDisplay.textContent = `Advance Amount Remaining: ${distributable.toFixed(2)}`;
                        }

                        const newAdvanceInput = document.getElementById('new_advance_amt');
                        if (newAdvanceInput) {
                            newAdvanceInput.value = distributable.toFixed(2);
                        }
                    });
                }

            });
        </script>
    @endpush
@endsection
