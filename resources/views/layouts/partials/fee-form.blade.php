<form action="{{ route('fees-entry.payment-save', $fees_entry->id) }}" method="POST">
    @csrf
    @method('PUT')
    <input type="hidden" name="student" value="{{ $student->student_name }}">

    @php
        $currencyParts = explode('-', $student->currency_format);
        $currencySign = $currencyParts[0] ?? '$';
    @endphp

    @if ($showAdvance && !empty($sharedAdvanceAmt) && $sharedAdvanceAmt > 0)
        <div class="alert alert-info d-flex align-items-center" role="alert">
            <i class="fas fa-info-circle me-2" style="font-size: 24px;"></i>
            <div>
                <strong>Advance Amount Available:</strong>
                {{ $currencySign }}{{ number_format($sharedAdvanceAmt, 2) }}<br>
                This amount will be automatically used toward your pending fees.
            </div>
        </div>
    @endif

    <h6 class="mb-3">Students: <strong>{{ $studentList }}</strong></h6>

    <div class="mb-3">
        <label for="overall_paid" class="form-label">Total Paid Amount</label>
        <input type="number" class="form-control @error('overall_paid') is-invalid @enderror" id="overall_paid"
            name="overall_paid" min="0">
        @error('overall_paid')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Month</th>
                <th>Pending Amount</th>
                <th>Paid Now</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pendingRecords as $index => $record)
                <tr>
                    <input type="hidden" name="pending[{{ $index }}][id]" value="{{ $record->id }}">
                    <td>{{ $record->fee_for_month }}</td>
                    <td>
                        <input type="number" class="form-control" name="pending[{{ $index }}][amount]"
                            value="{{ $record->this_month }}" readonly>
                    </td>
                    <td>
                        <input type="number" class="form-control paid-amount"
                            name="pending[{{ $index }}][paid]" value="{{ $record->paid_amt }}"
                            data-original="{{ $record->paid_amt }}" readonly>

                    </td>
                    <td>
                        <select class="form-control" disabled>
                            <option value="pending" {{ $record->status == 'pending' ? 'selected' : '' }}>Pending
                            </option>
                            <option value="partially paid" {{ $record->status == 'partially paid' ? 'selected' : '' }}>
                                Partial</option>
                            <option value="paid" {{ $record->status == 'paid' ? 'selected' : '' }}>Paid</option>
                        </select>
                        <input type="hidden" name="pending[{{ $index }}][status]"
                            value="{{ $record->status }}">
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">No pending fees for this student.</td>
                </tr>
            @endforelse
        </tbody>

    </table>

    <input type="hidden" id="student_advance_amt" value="{{ $sharedAdvanceAmt ?? 0 }}">
    <input type="hidden" id="new_advance_amt" name="new_advance_amt" value="0">

    <div id="advance_display" class="mt-2 text-primary fw-bold"></div>

    <div class="card mt-4">
        <div class="card-header bg-success text-white">Payment Details</div>
        <div class="card-body">
            <div class="mb-3">
                <label>Payment Date</label>
                <input type="date" name="payment_date"
                    class="form-control @error('payment_date') is-invalid @enderror">
                @error('payment_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label>Mode</label>
                <select name="payment_mode" class="form-control">
                    <option value="cash">Cash</option>
                    <option value="paypal">Paypal</option>
                    <option value="bank">Bank Transfer</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Student Account Name</label>
                <input type="text" name="account_name" class="form-control" value="{{ $student->account_name }}"
                    readonly>
            </div>
            <div class="mb-3">
                <label>Select Email for Notification</label>
                <select name="email" class="form-control">
                    <option value="{{ $student->email }}" {{ empty($student->email) ? 'disabled' : '' }}>
                        {{ $student->email ?: 'Primary Email (Not Provided)' }}
                    </option>
                    <option value="{{ $student->alter_email }}" {{ empty($student->alter_email) ? 'disabled' : '' }}>
                        {{ $student->alter_email ?: 'Alternate Email (Not Provided)' }}
                    </option>
                </select>
            </div>
        </div>
    </div>

    <button class="btn btn-primary mt-3" type="submit">Update</button>
</form>
