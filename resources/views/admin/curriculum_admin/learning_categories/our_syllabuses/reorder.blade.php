@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Reorder Our Syllabuses</h4>
            <ul class="breadcrumbs">
                <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('our_syllabuses.index') }}">View Our Syllabuses</a></li>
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
                                <select id="reorderStageDropdown" class="form-select">
                                    <option value="">Select Stage Name</option>
                                    @foreach ($uniqueStages as $stage)
                                        <option value="{{ $stage }}">{{ $stage }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 d-flex justify-content-end">
                                <a href="{{ route('our_syllabuses.index') }}"
                                    class="btn btn-secondary btn-round me-2">Cancel</a>
                                <button class="btn btn-success btn-round" id="saveOrderBtn">Save Order</button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <ul id="sortable-list" class="list-group">
                            @foreach ($ourSyllabuses as $syllabus)
                                <li class="list-group-item d-flex justify-content-between align-items-center p-3 mb-2 shadow-sm border rounded"
                                    data-id="{{ $syllabus->id }}">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset($syllabus->thumb_image) }}" class="rounded me-3" width="50"
                                            height="50" style="object-fit: cover;">
                                        <div>
                                            <h5 class="mb-0">{{ $syllabus->syllabus_name }}</h5>
                                            <small class="text-muted">{{ $syllabus->stage_name }}</small>
                                        </div>
                                    </div>
                                    <div class="drag-handle" style="cursor: grab;"><i class="fas fa-grip-vertical"></i>
                                    </div>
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
                    
                    sortableInstance = Sortable.create(el, {
                        animation: 150,
                        handle: '.drag-handle',
                        ghostClass: 'bg-light'
                    });
                }
            }

            initSortable();

            $('#reorderStageDropdown').change(function() {
                let stage_name = $(this).val();

                $.ajax({
                    url: "{{ route('our_syllabuses.reorder') }}",
                    type: "GET",
                    data: { stage_name: stage_name },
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
                                        <small class="text-muted">${syllabus.stage_name}</small>
                                    </div>
                                </div>
                                <div class="drag-handle" style="cursor: grab;"><i class="fas fa-grip-vertical"></i></div>
                            </li>`;
                        });

                        $('#sortable-list').html(html);
                        initSortable();
                    },
                    error: function() {
                        swal("Error", "Could not fetch data", "error");
                    }
                });
            });

            $('#saveOrderBtn').click(function() {
                var order = [];
                $('#sortable-list li').each(function(index) {
                    let id = $(this).data('id');
                    if(id) {
                        order.push({
                            id: id,
                            position: index + 1
                        });
                    }
                });

                if (order.length === 0) {
                    swal("Warning", "No items to reorder", "warning");
                    return;
                }

                $.post("{{ route('our_syllabuses.save-order') }}", {
                    order: order,
                    _token: "{{ csrf_token() }}"
                }, function(response) {
                    if (response.success) {
                        swal("Success!", "Order updated!", "success").then(() => window.location
                            .href = "{{ route('our_syllabuses.index') }}");
                    }
                });
            });
        });
    </script>
@endpush