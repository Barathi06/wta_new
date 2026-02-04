@extends('layouts.admin')

@section('content')
<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">Reorder Samacheer Syllabuses</h4>
        <ul class="breadcrumbs">
            <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('samacheer_syllabuses.index') }}">View Samacheer Syllabuses</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">Reorder</a></li>
        </ul>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col-md-3">
                            <h4 class="card-title">Drag to reorder</h4>
                        </div>
                        <div class="col-md-3">
                             <select id="reorderClassDropdown" class="form-select">
                                <option value="">Select Class Name</option>
                                @foreach ($uniqueClassNames as $class)
                                    <option value="{{ $class }}">{{ $class }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                             <select id="reorderSubjectDropdown" class="form-select">
                                <option value="">Select Subject Name</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex justify-content-end">
                            <a href="{{ route('samacheer_syllabuses.index') }}" class="btn btn-secondary btn-round me-2">Cancel</a>
                            <button class="btn btn-success btn-round" id="saveOrderBtn">Save Order</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <ul id="sortable-list" class="list-group">
                        @foreach($samacheerSyllabuses as $syllabus)
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3 mb-2 shadow-sm border rounded" data-id="{{ $syllabus->id }}">
                            <div class="d-flex align-items-center">
                                <img src="{{ asset($syllabus->thumb_image) }}" class="rounded me-3" width="50" height="50" style="object-fit: cover;">
                                <div>
                                    <h5 class="mb-0">{{ $syllabus->syllabus_name }}</h5>
                                    <small class="text-muted">{{ $syllabus->class_name }} - {{ $syllabus->subject_name }}</small>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.14.0/Sortable.min.js"></script>
<script>
    $(document).ready(function() {
        var assetBaseUrl = "{{ asset('') }}"; 
        var sortableInstance;
        
        function initSortable() {
            var el = document.getElementById('sortable-list');
            if (el) {
                if(sortableInstance) sortableInstance.destroy();
                sortableInstance = Sortable.create(el, { animation: 150, handle: '.drag-handle', ghostClass: 'bg-light' });
            }
        }

        initSortable();

        function fetchSyllabusList() {
            let class_name = $('#reorderClassDropdown').val();
            let subject_name = $('#reorderSubjectDropdown').val();

            $.ajax({
                url: "{{ route('samacheer_syllabuses.reorder') }}",
                type: "GET",
                data: { 
                    class_name: class_name,
                    subject_name: subject_name
                },
                success: function(response) {
                    $('#sortable-list').empty();

                    if(response.length === 0) {
                        $('#sortable-list').html('<div class="text-center p-3 text-muted">No syllabuses found.</div>');
                        return;
                    }

                    let html = '';
                    $.each(response, function(index, syllabus) {
                        let imageUrl = assetBaseUrl + syllabus.thumb_image;
                        html += `
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3 mb-2 shadow-sm border rounded" data-id="${syllabus.id}">
                            <div class="d-flex align-items-center">
                                <img src="${imageUrl}" class="rounded me-3" width="50" height="50" style="object-fit: cover;">
                                <div>
                                    <h5 class="mb-0">${syllabus.syllabus_name}</h5>
                                    <small class="text-muted">${syllabus.class_name} - ${syllabus.subject_name}</small>
                                </div>
                            </div>
                            <div class="drag-handle" style="cursor: grab;"><i class="fas fa-grip-vertical"></i></div>
                        </li>`;
                    });

                    $('#sortable-list').html(html);
                    initSortable();
                }
            });
        }

        $('#reorderClassDropdown').change(function() {
            let class_name = $(this).val();
            
            $('#reorderSubjectDropdown').html('<option value="">Select Subject Name</option>');

            if(class_name) {
                $.ajax({
                    url: "{{ route('samacheer_syllabuses.reorder') }}",
                    type: "GET",
                    data: { 
                        get_subjects: true,
                        class_name: class_name 
                    },
                    success: function(response) {
                        let options = '<option value="">Select Subject Name</option>';
                        $.each(response, function(index, subject) {
                            options += `<option value="${subject}">${subject}</option>`;
                        });
                        $('#reorderSubjectDropdown').html(options);
                    }
                });
            }
            
            fetchSyllabusList();
        });

        $('#reorderSubjectDropdown').change(function() {
            fetchSyllabusList();
        });

        $('#saveOrderBtn').click(function() {
            var order = [];
            $('#sortable-list li').each(function(index) {
                let id = $(this).data('id');
                if(id) {
                    order.push({ id: id, position: index + 1 });
                }
            });

            if (order.length === 0) {
                swal("Warning", "No items to reorder", "warning");
                return;
            }

            $.post("{{ route('samacheer_syllabuses.save-order') }}", { order: order, _token: "{{ csrf_token() }}" }, function(response) {
                if(response.success) {
                    swal("Success!", "Order updated!", "success").then(() => window.location.href = "{{ route('samacheer_syllabuses.index') }}");
                }
            });
        });
    });
</script>
@endpush