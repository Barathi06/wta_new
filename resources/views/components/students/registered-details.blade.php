<!-- Offcanvas -->
<div class="offcanvas offcanvas-end w-50" tabindex="-1" id="viewOffcanvas">
    <div class="offcanvas-header bg-primary text-white">
        <h5 class="offcanvas-title">
            <i class="fas fa-file-alt me-2"></i> Registered Students Details
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body px-4">

        @php
            $fields = [
                ['label' => 'Student Name', 'icon' => 'fa-user', 'id' => 'student_name'],
                ['label' => 'Student Age', 'icon' => 'fa-user-clock', 'id' => 'student_age'],
                ['label' => 'Parent Name', 'icon' => 'fa-users', 'id' => 'parent_name'],
                ['label' => 'Email', 'icon' => 'fa-envelope', 'id' => 'email'],
                ['label' => 'MS Teams Email', 'icon' => 'fa-address-card', 'id' => 'ms_teams_email'],
                ['label' => 'WhatsApp Number', 'icon' => 'fa-mobile-alt', 'id' => 'whatsapp_number'],
                ['label' => 'Mobile Number', 'icon' => 'fa-phone', 'id' => 'mobile_number'],
                ['label' => 'Country', 'icon' => 'fa-globe', 'id' => 'country'],
                ['label' => 'Timezone', 'icon' => 'fa-clock', 'id' => 'time_zone'],
                ['label' => 'Class Day', 'icon' => 'fa-calendar', 'id' => 'class_day'],
                ['label' => 'Class Time', 'icon' => 'fa-stopwatch', 'id' => 'class_time'],
            ];
        @endphp

        <div class="row">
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
        </div>

    </div>
</div>

<!-- Style (same as Deactivated Students) -->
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

<!-- Script -->
<script>
    document.querySelectorAll('.view-btn').forEach(button => {
        button.addEventListener('click', function () {
            const url = this.getAttribute('data-url');

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    const keys = [
                        'student_name', 'student_age', 'parent_name', 'email',
                        'ms_teams_email', 'whatsapp_number', 'mobile_number',
                        'country', 'time_zone', 'class_day', 'class_time'
                    ];

                    keys.forEach(key => {
                        const el = document.getElementById(key);
                        if (el) el.textContent = safeText(data[key]);
                    });
                })
                .catch(error => console.error('Error loading data:', error));
        });
    });

    function safeText(val) {
        return val !== null && val !== undefined && val !== 'null' ? String(val).trim() : 'No data';
    }
</script>
