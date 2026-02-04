@extends('layouts.admin')

@section('content')
<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">Reorder Sobl Materials</h4>
        <ul class="breadcrumbs">
            <li class="nav-home">
                <a href="#"><i class="icon-home"></i></a>
            </li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('sobl-materials.index') }}">View Uploaded Sobl Materials</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">Reorder Sobl Materials</a></li>
        </ul>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-6">
                            <h4 class="card-title">Drag items to reorder</h4>
                        </div>
                        <div class="col-md-6 d-flex justify-content-end align-items-center gap-2">
                            <a href="{{ route('sobl-materials.index') }}" class="btn btn-secondary btn-round">
                                <i class="fas fa-times me-1"></i> Cancel
                            </a>
                            <button class="btn btn-success btn-round" id="saveOrderBtn">
                                <i class="fas fa-save me-1"></i> Save Order
                            </button>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-3 col-sm-6 mb-2">
                            <select id="filterType" class="form-select">
                                <option value="">Select Type</option>
                                <option value="பாடங்கள்">பாடங்கள்</option>
                                <option value="பயிற்சி">பயிற்சி</option>
                                <option value="புத்தகங்கள்">புத்தகங்கள்</option>
                            </select>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-2">
                            <select id="filterCategory" class="form-select">
                                <option value="">Select Category</option>
                                {{-- பாடங்கள் --}}
                                <option value="பாடங்கள்" data-type="பாடங்கள்">பாடங்கள்</option>
                                <option value="கேட்டல்" data-type="பாடங்கள்">கேட்டல்</option>
                                <option value="வாசித்தல்" data-type="பாடங்கள்">வாசித்தல்</option>
                                <option value="எழுதுதல்" data-type="பாடங்கள்">எழுதுதல்</option>
                                <option value="பேசுதல்" data-type="பாடங்கள்">பேசுதல்</option>

                                {{-- பயிற்சி --}}
                                <option value="பயிற்சி" data-type="பயிற்சி">பயிற்சி</option>
                                <option value="கேட்டல்" data-type="பயிற்சி">கேட்டல்</option>
                                <option value="வாசித்தல்" data-type="பயிற்சி">வாசித்தல்</option>
                                <option value="எழுதுதல்" data-type="பயிற்சி">எழுதுதல்</option>
                                <option value="பேசுதல்" data-type="பயிற்சி">பேசுதல்</option>

                                {{-- புத்தகங்கள் --}}
                                <option value="புத்தகங்கள்" data-type="புத்தகங்கள்">புத்தகங்கள்</option>
                                <option value="கேட்டல்" data-type="புத்தகங்கள்">கேட்டல்</option>
                                <option value="வாசித்தல்" data-type="புத்தகங்கள்">வாசித்தல்</option>
                                <option value="எழுதுதல்" data-type="புத்தகங்கள்">எழுதுதல்</option>
                                <option value="பேசுதல்" data-type="புத்தகங்கள்">பேசுதல்</option>
                            </select>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-2">
                            <select id="filterStageName" class="form-select">
                                <option value="">Select Stage Name</option>
                                @foreach($uniqueStageNames as $stage)
                                    <option value="{{ $stage }}">{{ $stage }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-2">
                            <select id="filterSyllabus" class="form-select">
                                <option value="">Select Syllabus</option>
                            </select>
                        </div>
                        <div class="col-md-12 text-end">
                            <small class="text-muted" id="itemCount">Showing {{ count($soblMaterials) }} items.</small>
                        </div>
                    </div>
                </div>

                <div class="card-body bg-light" id="listContainer">
                    @if($soblMaterials->isEmpty())
                        <div class="text-center p-4">
                            <h5 class="text-muted">No materials found for the selected filters.</h5>
                        </div>
                    @else
                        <ul id="sortable-list" class="list-group">
                            @foreach($soblMaterials as $material)
                            <li class="list-group-item d-flex justify-content-between align-items-center p-3 mb-2 shadow-sm border rounded bg-white" 
                                data-id="{{ $material->id }}">
                                
                                <div class="d-flex align-items-center">
                                    <div class="me-3" style="width: 80px; height: 60px;">
                                        <img src="{{ asset($material->thumb_image) }}" alt="cover" 
                                             class="rounded" 
                                             style="width: 100%; height: 100%; object-fit: cover; border: 1px solid #eee;">
                                    </div>
                                    <div>
                                        <h5 class="mb-0 fw-bold text-dark">{{ $material->heading_ta }}</h5>
                                        <small class="text-muted">
                                            <i class="fas fa-layer-group me-1"></i> {{ $material->category }} 
                                            <span class="mx-1">|</span> 
                                            <i class="fas fa-cubes me-1"></i> {{ $material->stage_name }}
                                            <span class="mx-1">|</span> 
                                            <i class="fas fa-book me-1"></i> {{ $material->syllabus_name }}
                                        </small>
                                    </div>
                                </div>

                                <div class="text-muted px-2 drag-handle" style="cursor: grab;">
                                    <i class="fas fa-grip-vertical fa-lg"></i>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.14.0/Sortable.min.js"></script>

<script>
    $(document).ready(function() {
        var sortableInstance;

        function initSortable() {
            var el = document.getElementById('sortable-list');
            if(el){
                if(sortableInstance) sortableInstance.destroy();
                
                sortableInstance = Sortable.create(el, {
                    animation: 150,
                    ghostClass: 'bg-light',
                    handle: '.drag-handle', 
                    onStart: function (evt) {
                        var itemEl = evt.item;
                        var handleEl = itemEl.querySelector('.drag-handle');
                        if(handleEl) handleEl.style.cursor = "grabbing";
                    },
                    onEnd: function (evt) {
                        var itemEl = evt.item;
                        var handleEl = itemEl.querySelector('.drag-handle');
                        if(handleEl) handleEl.style.cursor = "grab";
                    }
                });
            }
        }

        initSortable();
        filterCategories(); 

        function loadList() {
            let type = $('#filterType').val();
            let category = $('#filterCategory').val();
            let stageName = $('#filterStageName').val();
            let syllabusName = $('#filterSyllabus').val();

            $.ajax({
                url: "{{ route('sobl-materials.reorder') }}",
                type: "GET",
                data: {
                    type: type,
                    category: category,
                    stage_name: stageName,
                    syllabus_name: syllabusName
                },
                beforeSend: function() {
                    $('#listContainer').css('opacity', '0.5');
                },
                success: function(response) {
                    var newHtml = $(response).find('#listContainer').html();
                    var newCount = $(response).find('#itemCount').html();
                    
                    $('#listContainer').html(newHtml).css('opacity', '1');
                    $('#itemCount').html(newCount);
                    
                    initSortable();
                },
                error: function() {
                    $('#listContainer').css('opacity', '1');
                }
            });
        }

        $('#filterStageName').on('change', function() {
            let stageName = $(this).val();
            let syllabusSelect = $('#filterSyllabus');

            syllabusSelect.empty().append('<option value="">Select Syllabus Name</option>');

            if (stageName) {
                $.ajax({
                    url: "{{ route('sobl-materials.reorder') }}",
                    type: "GET",
                    data: {
                        fetch_syllabuses: true,
                        stage_name: stageName
                    },
                    success: function(data) {
                        $.each(data, function(key, value) {
                            syllabusSelect.append('<option value="'+ value +'">'+ value +'</option>');
                        });
                        loadList(); 
                    }
                });
            } else {
                loadList();
            }
        });

        function filterCategories() {
            var selectedType = $('#filterType').val();

            $('#filterCategory option').each(function() {
                var optionType = $(this).data('type');

                if (!optionType) {
                    $(this).show(); 
                } else if (optionType === selectedType) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });

            if ($('#filterCategory option:selected').data('type') && $('#filterCategory option:selected').data('type') !== selectedType) {
                $('#filterCategory').val('');
            }
        }

        $('#filterType').on('change', function() {
            filterCategories();
            loadList();
        });

        $('#filterCategory, #filterSyllabus').on('change', function() {
            loadList();
        });

        $('#saveOrderBtn').on('click', function() {
            var order = [];
            
            $('#sortable-list li').each(function(index) {
                order.push({
                    id: $(this).data('id'),
                    position: index + 1
                });
            });

            if(order.length === 0) {
                swal("Warning", "No items to reorder.", "warning");
                return;
            }

            $.ajax({
                url: "{{ route('sobl-materials.save-order') }}",
                type: "POST",
                data: {
                    order: order,
                    _token: "{{ csrf_token() }}"
                },
                beforeSend: function() {
                    $('#saveOrderBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');
                },
                success: function(response) {
                    $('#saveOrderBtn').prop('disabled', false).html('<i class="fas fa-save"></i> Save Order');
                    
                    if(response.success) {
                        swal({
                            title: "Success!",
                            text: "Order updated successfully!",
                            icon: "success",
                            buttons: {
                                confirm: {
                                    text: "OK",
                                    value: true,
                                    visible: true,
                                    className: "btn btn-success",
                                    closeModal: true
                                }
                            }
                        }).then(() => {
                            window.location.href = "{{ route('sobl-materials.index') }}";
                        });
                    }
                },
                error: function(xhr) {
                    $('#saveOrderBtn').prop('disabled', false).html('<i class="fas fa-save"></i> Save Order');
                    swal("Error!", "Something went wrong.", "error");
                }
            });
        });
    });
</script>
@endpush