<!-- Offcanvas -->
<div class="offcanvas offcanvas-end w-50" tabindex="-1" id="viewOffcanvas">
    <div class="offcanvas-header bg-primary text-white">
        <h5 class="offcanvas-title">
            <i class="fas fa-file-alt me-2"></i> Activated Students Details
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body px-4">
        @php
            $fieldSections = [
                'Student Information' => [
                    ['label' => 'Student Id', 'icon' => 'fa-id-badge', 'id' => 'student_id'],
                    ['label' => 'Student Name', 'icon' => 'fa-user', 'id' => 'student_name'],
                    ['label' => 'Tamil Name', 'icon' => 'fa-language', 'id' => 'tamil_name'],
                    ['label' => 'Student Age', 'icon' => 'fa-birthday-cake', 'id' => 'student_age'],
                    ['label' => 'Date of Joining', 'icon' => 'fa-calendar-alt', 'id' => 'activated_at'],
                    ['label' => 'Gender', 'icon' => 'fa-venus-mars', 'id' => 'gender'],
                ],
                'Parent Information' => [
                    ['label' => 'Father Name', 'icon' => 'fa-male', 'id' => 'parent_name'],
                    ['label' => 'Mother Name', 'icon' => 'fa-female', 'id' => 'mother_name'],
                    ['label' => 'Parent Mobile Number', 'icon' => 'fa-phone', 'id' => 'mobile_number'],
                    ['label' => 'Alternate Mobile Number', 'icon' => 'fa-phone-square', 'id' => 'alter_mobile'],
                    ['label' => 'Mail ID', 'icon' => 'fa-envelope', 'id' => 'email'],
                    ['label' => 'Alternate Mail ID', 'icon' => 'fa-envelope-square', 'id' => 'alter_email'],
                    ['label' => 'Paypal (or) Bank Account Name', 'icon' => 'fa-university', 'id' => 'account_name'],
                ],
                'Class Details' => [
                    ['label' => 'MS Teams ID', 'icon' => 'fa-envelope-open', 'id' => 'ms_teams_email'],
                    ['label' => 'Class Day', 'icon' => 'fa-calendar', 'id' => 'class_day'],
                    ['label' => 'Class Time', 'icon' => 'fa-clock', 'id' => 'class_time'],
                ],
                'Address' => [
                    ['label' => 'Address 1', 'icon' => 'fa-map-marker-alt', 'id' => 'addr1'],
                    ['label' => 'Address 2', 'icon' => 'fa-map-pin', 'id' => 'addr2'],
                    ['label' => 'Address 3', 'icon' => 'fa-map-signs', 'id' => 'addr3'],
                    ['label' => 'City', 'icon' => 'fa-building', 'id' => 'city'],
                    ['label' => 'State', 'icon' => 'fa-flag', 'id' => 'state'],
                    ['label' => 'Zipcode', 'icon' => 'fa-barcode', 'id' => 'zipcode'],
                ],
                'Time Zone Details' => [
                    ['label' => 'Country', 'icon' => 'fa-globe', 'id' => 'country'],
                    ['label' => 'Time Zone', 'icon' => 'fa-clock', 'id' => 'time_zone'],
                    ['label' => 'Time Zone Abbreviation', 'icon' => 'fa-hourglass-half', 'id' => 'timezone_abbr'],
                    ['label' => 'Daylight Saving', 'icon' => 'fa-sun', 'id' => 'daylight'],
                ],
                'Course Preferences' => [
                    [
                        'label' => 'இருமொழிக் கல்வியில் இணைந்துள்ளாரா?',
                        'icon' => 'fa-question-circle',
                        'id' => 'is_sobl',
                    ],
                    ['label' => 'Other Tamil Course', 'icon' => 'fa-book', 'id' => 'other_course'],
                    ['label' => 'Special Request', 'icon' => 'fa-comment-alt', 'id' => 'special_request'],
                ],
                'Remarks & Homework' => [
                    ['label' => 'Teacher Remark', 'icon' => 'fa-chalkboard-teacher', 'id' => 't_remark'],
                    ['label' => 'Parent Remark', 'icon' => 'fa-comment-dots', 'id' => 'p_remark'],
                    ['label' => 'Homework Drive Link', 'icon' => 'fa-link', 'id' => 'hw_link'],
                ],
                'Fee Details' => [
                    ['label' => 'Class Type', 'icon' => 'fa-file-invoice-dollar', 'id' => 'class_type'],
                    ['label' => 'Student Type', 'icon' => 'fa-file-invoice-dollar', 'id' => 'stud_type'],
                    ['label' => 'Duration', 'icon' => 'fa-hourglass-start', 'id' => 'duration'],
                    ['label' => 'Currency Format', 'icon' => 'fa-money-bill-alt', 'id' => 'currency_format'],
                    ['label' => 'Actual Amount', 'icon' => 'fa-dollar-sign', 'id' => 'actual_amt'],
                    ['label' => 'Advance Amount', 'icon' => 'fa-coins', 'id' => 'advance_amt'],
                ],
            ];
        @endphp

        <div class="row">
            @foreach ($fieldSections as $sectionTitle => $fields)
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
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    const keys = [
                        'student_id', 'student_name', 'tamil_name', 'student_age',
                        'activated_at',
                        'gender', 'account_name', 'parent_name', 'mother_name', 'mobile_number',
                        'alter_mobile', 'ms_teams_email', 'email', 'alter_email', 'country',
                        'time_zone', 'timezone_abbr', 'is_sobl', 'other_course',
                        'special_request', 'addr1', 'addr2', 'addr3', 'city', 'state',
                        'zipcode',
                        't_remark', 'p_remark', 'hw_link', 'class_type', 'stud_type',
                        'duration', 'currency_format', 'actual_amt', 'class_day', 'class_time',
                        'advance_amt'
                    ];

                    const durationMapping = {
                        '30': '30 minutes',
                        '60': '1 hour',
                        '90': '1 hour 30 minutes',
                        '120': '2 hours',
                    };

                    keys.forEach(key => {
                        const el = document.getElementById(key);
                        if (el) {
                            if (key === 'class_day') {
                                const classDays = data[key];
                                if (Array.isArray(classDays) && classDays.length > 0) {
                                    el.textContent = classDays.join(', ');
                                } else {
                                    el.textContent = 'No data';
                                }
                            } else if (key === 'duration' && data[key] in durationMapping) {
                                el.textContent = durationMapping[data[key]];
                            } else {
                                el.textContent = safeText(data[key]);
                            }
                        }
                    });
                })
                .catch(error => console.error('Error loading data:', error));
        });
    });

    function safeText(val) {
        if (val === null || val === undefined || String(val).trim() === '') {
            return 'No data';
        }
        return String(val);
    }
</script>
