<!-- Fee Details Offcanvas -->
<div class="offcanvas offcanvas-end w-50" tabindex="-1" id="viewOffcanvas">
    <div class="offcanvas-header bg-primary text-white">
        <h5 class="offcanvas-title">
            <i class="fas fa-receipt me-2"></i> Book Details
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body px-4">
        @php
            $bookFields = [
                'Basic Information' => [
                    ['label' => 'பகுதி', 'icon' => 'fa-layer-group', 'id' => 'type'],
                    ['label' => 'பிரிவு', 'icon' => 'fa-tags', 'id' => 'category'],
                    ['label' => 'புத்தகத்தின் பெயர் (in Tamil)', 'icon' => 'fa-book', 'id' => 'book_name'],
                    ['label' => 'புத்தகத்தின் பெயர் (in English)', 'icon' => 'fa-book', 'id' => 'eng_book_name'],
                    ['label' => 'பதிப்பகத்தின் பெயர்', 'icon' => 'fa-building', 'id' => 'publication_name'],
                    ['label' => 'நூலாசிரியர் பெயர்', 'icon' => 'fa-user-edit', 'id' => 'author_name'],
                    ['label' => 'புத்தகம் பற்றிய சிறுகுறிப்பு', 'icon' => 'fa-align-left', 'id' => 'short_desc'],
                    ['label' => 'பதிவேற்றம் செய்பவர்', 'icon' => 'fa-upload', 'id' => 'uploaded_by'],
                    ['label' => 'Created At', 'icon' => 'fa-calendar-plus', 'id' => 'created_at'],
                    ['label' => 'Updated At', 'icon' => 'fa-calendar-check', 'id' => 'updated_at'],
                ],
                'File Information' => [
                    ['label' => 'காட்சி படம்', 'icon' => 'fa-image', 'id' => 'thumb_image'],
                    ['label' => 'Sample PDF கோப்பு', 'icon' => 'fa-file-pdf', 'id' => 'sample_pdf'],
                    ['label' => 'PDF கோப்பு', 'icon' => 'fa-file-pdf', 'id' => 'pdf'],
                    ['label' => 'Audio PPT உள்ளதா? ', 'icon' => 'fa-volume-up', 'id' => 'audio_ppt_option'],
                    ['label' => 'Audio PPT கோப்பு', 'icon' => 'fa-file-powerpoint', 'id' => 'audio_ppt'],
                ],
                'Status' => [
                   
                    ['label' => 'Status', 'icon' => 'fa-info-circle', 'id' => 'status'],
                ],
            ];
        @endphp

        <div class="row">
            @foreach ($bookFields as $sectionTitle => $fields)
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
        button.addEventListener('click', function () {
            const url = this.getAttribute('data-url');

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    const keys = [
                        'type', 'category',
                        'book_name','eng_book_name', 'audio_ppt', 'audio_ppt_option', 'author_name', 'pdf',
                        'publication_name', 'sample_pdf', 'short_desc', 'status',
                        'thumb_image', 'uploaded_by', 'created_at', 'updated_at'
                    ];

                    keys.forEach(key => {
                        const el = document.getElementById(key);
                        if (!el) return;

                        // Format date fields
                        if (key === 'created_at' || key === 'updated_at') {
                            el.textContent = data[key] ? new Date(data[key]).toLocaleDateString() : 'No data';
                        }
                        // Handle file links
                        else if (['thumb_image', 'sample_pdf', 'pdf', 'audio_ppt'].includes(key)) {
                            if (data[key]) {
                                const fileUrl = `/${data[key]}`.replace(/^\/+/, '/'); // normalize path
                                el.innerHTML = `<a href="${fileUrl}" target="_blank" class="text-primary text-decoration-none">View File</a>`;
                            } else {
                                el.textContent = 'No data';
                            }
                        }
                        // Default text
                        else {
                            el.textContent = safeText(data[key]);
                        }
                    });

                    // Optional: status color
                    const statusEl = document.getElementById('status');
                    if (statusEl) {
                        statusEl.classList.remove('text-danger', 'text-warning', 'text-success', 'text-info');
                        const val = (data.status || '').toLowerCase();
                        if (val === 'approved') statusEl.classList.add('text-success');
                        else if (val === 'disapproved') statusEl.classList.add('text-info');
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

