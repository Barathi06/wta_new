<!-- Fee Details Offcanvas -->
<div class="offcanvas offcanvas-end w-50" tabindex="-1" id="viewOffcanvas">
    <div class="offcanvas-header bg-primary text-white">
        <h5 class="offcanvas-title">
            <i class="fas fa-receipt me-2"></i> Fee Payment Details
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body px-4">
        @php
            $feeFieldSections = [
                'Student Information' => [
                    ['label' => 'Student ID', 'icon' => 'fa-id-badge', 'id' => 'student_id'],
                    ['label' => 'Student Name', 'icon' => 'fa-user', 'id' => 'student_name'],
                    ['label' => 'Parent Name', 'icon' => 'fa-male', 'id' => 'parent_name'],
                    ['label' => 'Class Type', 'icon' => 'fa-chalkboard', 'id' => 'class_type'],
                    ['label' => 'Student Type', 'icon' => 'fa-user-graduate', 'id' => 'stud_type'],
                    ['label' => 'Duration', 'icon' => 'fa-hourglass-half', 'id' => 'duration'],
                    ['label' => 'Currency Format', 'icon' => 'fa-money-bill', 'id' => 'currency_format'],
                    ['label' => 'Actual Amount', 'icon' => 'fa-rupee-sign', 'id' => 'actual_amt'],
                ],
                'Fee Information' => [
                    ['label' => 'Fee For Month', 'icon' => 'fa-calendar-alt', 'id' => 'fee_for_month'],
                    ['label' => 'Notify Date', 'icon' => 'fa-bell', 'id' => 'notification_dt'],
                    ['label' => 'Remarks', 'icon' => 'fa-sticky-note', 'id' => 'remarks'],
                    ['label' => 'Extra Fee Type', 'icon' => 'fa-plus-circle', 'id' => 'extra_fee_type'],
                    ['label' => 'Extra Fee Amount', 'icon' => 'fa-plus-circle', 'id' => 'extra_fee_amt'],
                    ['label' => 'Extra Fee Reason', 'icon' => 'fa-comment', 'id' => 'extra_fee_reason'],
                    ['label' => 'Discount Type', 'icon' => 'fa-minus-circle', 'id' => 'discount_type'],
                    ['label' => 'Discount Amount', 'icon' => 'fa-minus-circle', 'id' => 'discount_amt'],
                    ['label' => 'Discount Reason', 'icon' => 'fa-comment-slash', 'id' => 'discount_reason'],
                    ['label' => 'Total for Month', 'icon' => 'fa-calculator', 'id' => 'this_month'],
                ],
                'Payment Information' => [
                    ['label' => 'Paid Amount', 'icon' => 'fa-money-bill-alt', 'id' => 'paid_amt'],
                    ['label' => 'Paid Date', 'icon' => 'fa-calendar-check', 'id' => 'paid_dt'],
                    ['label' => 'Payment Mode', 'icon' => 'fa-credit-card', 'id' => 'paid_mode'],
                    ['label' => 'Paid Account', 'icon' => 'fa-university', 'id' => 'paid_account'],
                    ['label' => 'Notify Email', 'icon' => 'fa-envelope', 'id' => 'paid_notify'],
                ],
                'Status' => [['label' => 'Status', 'icon' => 'fa-info-circle', 'id' => 'status']],
            ];
        @endphp

        <div class="row">
            @foreach ($feeFieldSections as $sectionTitle => $fields)
                <div class="col-12">
                    <h5 class="mt-4 mb-3 text-primary border-bottom pb-1">{{ $sectionTitle }}</h5>
                </div>
                @foreach ($fields as $field)
                    <div class="col-md-6 mb-3">
                        <div class="border p-3 rounded shadow-sm h-100 bg-light">
                            <h6 class="mb-1 text-muted">
                                <i class="fas {{ $field['icon'] }} me-2 text-primary"></i> {{ $field['label'] }}
                            </h6>
                            <p class="mb-0 fw-semibold small text-dark" id="{{ $field['id'] }}">No data</p>
                        </div>
                    </div>
                @endforeach
            @endforeach
        </div>
    </div>
</div>

<style>
    .offcanvas .border {
        background-color: #f9f9f9;
    }

    .offcanvas .text-muted {
        font-size: 0.85rem;
        font-weight: 600;
    }

    .offcanvas .text-dark {
        font-size: 0.9rem;
    }
</style>

<script>
    document.querySelectorAll('.view-btn').forEach(button => {
        button.addEventListener('click', function() {
            const url = this.getAttribute('data-url');

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    const keys = [
                        'student_id', 'student_name', 'parent_name', 'fee_for_month',
                        'class_type', 'stud_type', 'duration', 'currency_format',
                        'actual_amt', 'extra_fee_type', 'extra_fee_amt', 'extra_fee_reason',
                        'discount_type', 'discount_amt', 'discount_reason',
                        'this_month', 'paid_amt', 'paid_dt', 'paid_mode', 'paid_account',
                        'paid_notify', 'notification_dt', 'status', 'remarks'
                    ];

                    keys.forEach(key => {
                        const el = document.getElementById(key);
                        if (el) el.textContent = safeText(data[key]);
                    });

                    if (data.student) {
                        document.getElementById('student_id').textContent = safeText(data.student
                            .student_id);
                        document.getElementById('student_name').textContent = safeText(data.student
                            .student_name);
                    } else {
                        document.getElementById('student_id').textContent = 'No data';
                        document.getElementById('student_name').textContent = 'No data';
                    }

                    // Optional: status color
                    const statusEl = document.getElementById('status');
                    if (statusEl) {
                        statusEl.classList.remove('text-danger', 'text-warning', 'text-success');
                        const val = (data.status || '').toLowerCase();
                        if (val === 'paid') statusEl.classList.add('text-success');
                        else if (val === 'partially paid') statusEl.classList.add('text-info');
                        else statusEl.classList.add('text-warning');
                    }
                })
                .catch(error => console.error('Error loading data:', error));
        });
    });

    function safeText(val) {
        return val !== null && val !== undefined && val !== '' ? String(val).trim() : 'No data';
    }
</script>
