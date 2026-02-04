@extends('layouts.admin')

@section('content')
<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">Reorder Samacheer Subjects</h4>
        <ul class="breadcrumbs">
            <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('samacheer_subjects.index') }}">View Samacheer Subjects</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">Reorder</a></li>
        </ul>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <h4 class="card-title">Drag to reorder</h4>
                        </div>
                        <div class="col-md-4">
                             <select id="reorderClassDropdown" class="form-select">
                                <option value="">All Classes</option>
                                @foreach ($uniqueClasses as $class)
                                    <option value="{{ $class }}">{{ $class }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 d-flex justify-content-end">
                            <a href="{{ route('samacheer_subjects.index') }}" class="btn btn-secondary btn-round me-2">Cancel</a>
                            <button class="btn btn-success btn-round" id="saveOrderBtn">Save Order</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    {{-- இங்கு ID முக்கியம் --}}
                    <ul id="sortable-list" class="list-group">
                        @foreach($samacheerSubjects as $subject)
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3 mb-2 shadow-sm border rounded" data-id="{{ $subject->id }}">
                            <div class="d-flex align-items-center">
                                <img src="{{ asset($subject->thumb_image) }}" class="rounded me-3" width="50" height="50" style="object-fit: cover;">
                                <div>
                                    <h5 class="mb-0">{{ $subject->subject_name }}</h5>
                                    <small class="text-muted">{{ $subject->class_name }}</small>
                                </div>
                            </div>
                            <div class="drag-handle" style="cursor: grab;"><i class="fas fa-grip-vertical"></i></div>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // படங்களுக்கான அடிப்படை URL (Base URL for images)
        var assetBaseUrl = "{{ asset('') }}"; 
        var sortableInstance;

        // Sortable துவக்கும் செயல்பாடு
        function initSortable() {
            var el = document.getElementById('sortable-list');
            if (el) {
                // பழைய instance இருந்தால் அழித்துவிடு
                if(sortableInstance) sortableInstance.destroy();
                
                sortableInstance = Sortable.create(el, { 
                    animation: 150, 
                    handle: '.drag-handle',
                    ghostClass: 'bg-light'
                });
            }
        }

        // பக்கத்தை முதலில் ஏற்றும் போது Sortable-ஐ இயக்கு
        initSortable();

        // Dropdown மாற்றும் போது இயங்கும் Script
        $('#reorderClassDropdown').change(function() {
            let class_name = $(this).val();

            $.ajax({
                url: "{{ route('samacheer_subjects.reorder') }}",
                type: "GET",
                data: { class_name: class_name },
                success: function(response) {
                    // 1. உள்ளே இருக்கும் பழைய லிஸ்டை காலி செய்யவும்
                    $('#sortable-list').empty();

                    if(response.length === 0) {
                        $('#sortable-list').html('<div class="text-center p-3 text-muted">No subjects found.</div>');
                        return;
                    }

                    // 2. JSON தரவை வைத்து HTML உருவாக்கவும் (Loop through JSON)
                    let html = '';
                    $.each(response, function(index, subject) {
                        // Image path சரி செய்தல்
                        let imageUrl = assetBaseUrl + subject.thumb_image;
                        
                        html += `
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3 mb-2 shadow-sm border rounded" data-id="${subject.id}">
                            <div class="d-flex align-items-center">
                                <img src="${imageUrl}" class="rounded me-3" width="50" height="50" style="object-fit: cover;">
                                <div>
                                    <h5 class="mb-0">${subject.subject_name}</h5>
                                    <small class="text-muted">${subject.class_name}</small>
                                </div>
                            </div>
                            <div class="drag-handle" style="cursor: grab;"><i class="fas fa-grip-vertical"></i></div>
                        </li>`;
                    });

                    // 3. புதிய HTML-ஐ உள்ளே வைக்கவும்
                    $('#sortable-list').html(html);

                    // 4. Sortable-ஐ மீண்டும் துவக்கவும் (Re-init)
                    initSortable();
                },
                error: function() {
                    swal("Error", "Could not fetch data", "error");
                }
            });
        });

        // Save Button Logic (எந்த மாற்றமும் இல்லை)
        $('#saveOrderBtn').click(function() {
            var order = [];
            $('#sortable-list li').each(function(index) {
                // data-id இருந்தால் மட்டுமே எடுக்கும் (No subjects found மெசேஜை தவிர்க்க)
                let id = $(this).data('id');
                if(id) {
                    order.push({ id: id, position: index + 1 });
                }
            });

            if (order.length === 0) {
                swal("Warning", "No items to reorder", "warning");
                return;
            }

            $.post("{{ route('samacheer_subjects.save-order') }}", { 
                order: order, 
                _token: "{{ csrf_token() }}" 
            }, function(response) {
                if(response.success) {
                    swal("Success!", "Order updated!", "success").then(() => window.location.href = "{{ route('samacheer_subjects.index') }}");
                }
            });
        });
    });
</script>
@endpush