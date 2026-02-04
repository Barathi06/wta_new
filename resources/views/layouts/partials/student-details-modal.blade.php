<!-- Student Details Modal -->
            <div class="modal fade" id="studentDetailsModal" tabindex="-1" aria-labelledby="studentDetailsModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable modal-xl">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="studentDetailsModalLabel">
                                <i class="fas fa-user-graduate me-2"></i> Activated Student Details
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            @php
                                function safe_text($value, $default = 'No data')
                                {
                                    return !empty($value) ? htmlspecialchars($value) : $default;
                                }

                                $fieldSections = [
                                    'Student Information' => [
                                        [
                                            'label' => 'Student Id',
                                            'icon' => 'fa-id-badge',
                                            'value' => $student->student_id,
                                        ],
                                        [
                                            'label' => 'Student Name',
                                            'icon' => 'fa-user',
                                            'value' => $student->student_name,
                                        ],
                                        [
                                            'label' => 'Tamil Name',
                                            'icon' => 'fa-language',
                                            'value' => $student->tamil_name,
                                        ],
                                        [
                                            'label' => 'Student Age',
                                            'icon' => 'fa-birthday-cake',
                                            'value' => $student->student_age,
                                        ],
                                        [
                                            'label' => 'Date of Joining',
                                            'icon' => 'fa-calendar-alt',
                                            'value' => $student->activated_at
                                                ? $student->activated_at->format('d-m-Y')
                                                : '',
                                        ],
                                        ['label' => 'Gender', 'icon' => 'fa-venus-mars', 'value' => $student->gender],
                                    ],
                                    'Parent Information' => [
                                        [
                                            'label' => 'Father Name',
                                            'icon' => 'fa-male',
                                            'value' => $student->parent_name,
                                        ],
                                        [
                                            'label' => 'Mother Name',
                                            'icon' => 'fa-female',
                                            'value' => $student->mother_name,
                                        ],
                                        [
                                            'label' => 'Parent Mobile Number',
                                            'icon' => 'fa-phone',
                                            'value' => $student->mobile_number,
                                        ],
                                        [
                                            'label' => 'Alternate Mobile Number',
                                            'icon' => 'fa-phone-square',
                                            'value' => $student->alter_mobile,
                                        ],
                                        ['label' => 'Mail ID', 'icon' => 'fa-envelope', 'value' => $student->email],
                                        [
                                            'label' => 'Alternate Mail ID',
                                            'icon' => 'fa-envelope-square',
                                            'value' => $student->alter_email,
                                        ],
                                        [
                                            'label' => 'Paypal (or) Bank Account Name',
                                            'icon' => 'fa-university',
                                            'value' => $student->account_name,
                                        ],
                                    ],
                                    'Class Details' => [
                                        [
                                            'label' => 'MS Teams ID',
                                            'icon' => 'fa-envelope-open',
                                            'value' => $student->ms_teams_email,
                                        ],
                                        [
                                            'label' => 'Class Day',
                                            'icon' => 'fa-calendar',
                                            'value' => is_array($student->class_day)
                                                ? implode(', ', $student->class_day)
                                                : $student->class_day,
                                        ],
                                        [
                                            'label' => 'Class Time',
                                            'icon' => 'fa-clock',
                                            'value' => $student->class_time,
                                        ],
                                    ],
                                    'Address' => [
                                        [
                                            'label' => 'Address 1',
                                            'icon' => 'fa-map-marker-alt',
                                            'value' => $student->addr1,
                                        ],
                                        ['label' => 'Address 2', 'icon' => 'fa-map-pin', 'value' => $student->addr2],
                                        ['label' => 'City', 'icon' => 'fa-building', 'value' => $student->city],
                                        ['label' => 'State', 'icon' => 'fa-flag', 'value' => $student->state],
                                        ['label' => 'Zipcode', 'icon' => 'fa-barcode', 'value' => $student->zipcode],
                                    ],
                                    'Time Zone Details' => [
                                        ['label' => 'Country', 'icon' => 'fa-globe', 'value' => $student->country],
                                        ['label' => 'Time Zone', 'icon' => 'fa-clock', 'value' => $student->time_zone],
                                        [
                                            'label' => 'Time Zone Abbreviation',
                                            'icon' => 'fa-hourglass-half',
                                            'value' => $student->timezone_abbr,
                                        ],
                                        [
                                            'label' => 'Daylight Saving',
                                            'icon' => 'fa-sun',
                                            'value' => $student->daylight,
                                        ],
                                    ],
                                ];
                            @endphp

                            <div class="card">
                                <div class="card-header">
                                    <ul class="nav nav-tabs card-header-tabs" id="studentDetailsTab" role="tablist">
                                        @foreach ($fieldSections as $sectionTitle => $fields)
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link @if ($loop->first) active @endif"
                                                    id="{{ Str::slug($sectionTitle) }}-tab" data-bs-toggle="tab"
                                                    data-bs-target="#{{ Str::slug($sectionTitle) }}" type="button"
                                                    role="tab" aria-controls="{{ Str::slug($sectionTitle) }}"
                                                    aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                                    style="color: var(--primary-color);">{{ $sectionTitle }}</button>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="card-body">
                                    <div class="tab-content" id="studentDetailsTabContent">
                                        @foreach ($fieldSections as $sectionTitle => $fields)
                                            <div class="tab-pane fade @if ($loop->first) show active @endif"
                                                id="{{ Str::slug($sectionTitle) }}" role="tabpanel"
                                                aria-labelledby="{{ Str::slug($sectionTitle) }}-tab">
                                                <div class="row">
                                                    @foreach ($fields as $field)
                                                        <div class="col-md-6 col-lg-4 mb-4">
                                                            <div class="d-flex align-items-center">
                                                                <i
                                                                    class="fas {{ $field['icon'] }} fa-2x me-3 text-info fs-4"></i>
                                                                <div>
                                                                    <h6 class="mb-1 text-dark">{{ $field['label'] }}</h6>
                                                                    <p class="mb-0 text-muted">
                                                                        {{ safe_text($field['value']) }}</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
            