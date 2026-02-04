@extends('layouts.admin')

@section('content')
<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">Reorder Quizzes</h4>
        <ul class="breadcrumbs">
            <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('quizzes.index') }}">View Quizzes</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">Reorder Quizzes</a></li>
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
                            <a href="{{ route('quizzes.index') }}" class="btn btn-secondary btn-round">
                                <i class="fas fa-times me-1"></i> Cancel
                            </a>
                            <button class="btn btn-success btn-round" id="saveOrderBtn">
                                <i class="fas fa-save me-1"></i> Save Order
                            </button>
                        </div>
                    </div>

                    {{-- Filters --}}
                    <div class="row mt-3">
                        {{-- 1. Main Category Filter --}}
                        <div class="col-md-3 mb-2">
                            <select id="filterCategory" class="form-select">
                                <option value="">Select Quiz Category</option>
                                <option value="OurSyllabus">Our Stages</option>
                                <option value="SamacheerSyllabus">Samacheer</option>
                                <option value="SoblSyllabus">SOBL</option>
                            </select>
                        </div>

                        {{-- 2. Dynamic Dropdowns based on Category --}}
                        
                        {{-- A. For Our Stages --}}
                        <div class="col-md-3 mb-2 filter-group d-none" id="group-OurSyllabus">
                            <select id="filterOurStage" class="form-select">
                                <option value="">Select Stage</option>
                                @foreach($ourStages as $stage)
                                    <option value="{{ $stage }}">{{ $stage }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-2 filter-group d-none" id="group-OurSyllabus-Sub">
                            <select id="filterOurSyllabus" class="form-select">
                                <option value="">Select Syllabus</option>
                            </select>
                        </div>

                        {{-- B. For SOBL --}}
                        <div class="col-md-3 mb-2 filter-group d-none" id="group-SoblSyllabus">
                            <select id="filterSoblStage" class="form-select">
                                <option value="">Select Stage</option>
                                @foreach($soblStages as $stage)
                                    <option value="{{ $stage }}">{{ $stage }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-2 filter-group d-none" id="group-SoblSyllabus-Sub">
                            <select id="filterSoblSyllabus" class="form-select">
                                <option value="">Select Syllabus</option>
                            </select>
                        </div>

                        {{-- C. For Samacheer --}}
                        <div class="col-md-3 mb-2 filter-group d-none" id="group-SamacheerSyllabus">
                            <select id="filterSamacheerClass" class="form-select">
                                <option value="">Select Class</option>
                                @foreach($samacheerClasses as $class)
                                    <option value="{{ $class }}">{{ $class }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-2 filter-group d-none" id="group-SamacheerSyllabus-Sub1">
                            <select id="filterSamacheerSubject" class="form-select">
                                <option value="">Select Subject</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-2 filter-group d-none" id="group-SamacheerSyllabus-Sub2">
                            <select id="filterSamacheerSyllabus" class="form-select">
                                <option value="">Select Syllabus</option>
                            </select>
                        </div>

                        <div class="col-md-12 text-end">
                            <small class="text-muted" id="itemCount">Showing {{ count($quizzes) }} items.</small>
                        </div>
                    </div>
                </div>

                <div class="card-body bg-light" id="listContainer">
                    @if($quizzes->isEmpty())
                        <div class="text-center p-4">
                            <h5 class="text-muted">No quizzes found for the selected filters.</h5>
                        </div>
                    @else
                        <ul id="sortable-list" class="list-group">
                            @foreach($quizzes as $quiz)
                            <li class="list-group-item d-flex justify-content-between align-items-center p-3 mb-2 shadow-sm border rounded bg-white" 
                                data-id="{{ $quiz->id }}">
                                
                                <div class="d-flex align-items-center">
                                    <div class="me-3" style="width: 80px; height: 60px;">
                                        <img src="{{ asset('storage/' . $quiz->thumb_image) }}" alt="cover" 
                                             class="rounded" 
                                             style="width: 100%; height: 100%; object-fit: cover; border: 1px solid #eee;">
                                    </div>
                                    <div>
                                        <h5 class="mb-0 fw-bold text-dark">{{ $quiz->quiz_title }}</h5>
                                        <small class="text-muted">
                                            @if (str_contains($quiz->quizzable_type, 'OurSyllabus'))
                                                <i class="fas fa-layer-group me-1"></i> Our Stages
                                            @elseif(str_contains($quiz->quizzable_type, 'SamacheerSyllabus'))
                                                <i class="fas fa-book me-1"></i> Samacheer
                                            @else
                                                <i class="fas fa-globe me-1"></i> SOBL
                                            @endif
                                            <span class="mx-1">|</span>
                                            <span class="badge bg-secondary">{{ $quiz->questions->count() }} Questions</span>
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
                        evt.item.querySelector('.drag-handle').style.cursor = "grabbing";
                    },
                    onEnd: function (evt) {
                        evt.item.querySelector('.drag-handle').style.cursor = "grab";
                    }
                });
            }
        }

        initSortable();

        // 1. Show/Hide Dropdowns based on Main Category
        $('#filterCategory').on('change', function() {
            let cat = $(this).val();
            $('.filter-group').addClass('d-none'); // Hide all
            // Reset all sub-dropdowns
            $('.filter-group select').not(this).val(''); 
            
            if(cat === 'OurSyllabus') {
                $('#group-OurSyllabus, #group-OurSyllabus-Sub').removeClass('d-none');
            } else if(cat === 'SoblSyllabus') {
                $('#group-SoblSyllabus, #group-SoblSyllabus-Sub').removeClass('d-none');
            } else if(cat === 'SamacheerSyllabus') {
                $('#group-SamacheerSyllabus, #group-SamacheerSyllabus-Sub1, #group-SamacheerSyllabus-Sub2').removeClass('d-none');
            }
            loadList();
        });

        // 2. Load List AJAX
        function loadList() {
            let data = {
                category: $('#filterCategory').val(),
                // Collect values based on visible inputs (simple approach: send all, controller filters empty ones)
                stage_name: $('#filterCategory').val() === 'OurSyllabus' ? $('#filterOurStage').val() : $('#filterSoblStage').val(),
                syllabus_name: '', // Determine below
                class_name: $('#filterSamacheerClass').val(),
                subject_name: $('#filterSamacheerSubject').val(),
            };

            // Set syllabus name based on category
            if ($('#filterCategory').val() === 'OurSyllabus') data.syllabus_name = $('#filterOurSyllabus').val();
            else if ($('#filterCategory').val() === 'SoblSyllabus') data.syllabus_name = $('#filterSoblSyllabus').val();
            else if ($('#filterCategory').val() === 'SamacheerSyllabus') data.syllabus_name = $('#filterSamacheerSyllabus').val();

            $.ajax({
                url: "{{ route('quizzes.reorder') }}",
                type: "GET",
                data: data,
                beforeSend: function() { $('#listContainer').css('opacity', '0.5'); },
                success: function(response) {
                    var newHtml = $(response).find('#listContainer').html();
                    var newCount = $(response).find('#itemCount').html();
                    $('#listContainer').html(newHtml).css('opacity', '1');
                    $('#itemCount').html(newCount);
                    initSortable();
                },
                error: function() { $('#listContainer').css('opacity', '1'); }
            });
        }

        // 3. Dependent Dropdowns (Our Stages)
        $('#filterOurStage').on('change', function() {
            let stage = $(this).val();
            let syllabus = $('#filterOurSyllabus').empty().append('<option value="">Select Syllabus</option>');
            if(stage) {
                $.get("{{ route('quizzes.reorder') }}", { fetch_syllabuses_our: true, stage_name: stage }, function(res){
                    $.each(res, function(k, v){ syllabus.append(`<option value="${v}">${v}</option>`); });
                    loadList();
                });
            } else loadList();
        });

        // 4. Dependent Dropdowns (SOBL)
        $('#filterSoblStage').on('change', function() {
            let stage = $(this).val();
            let syllabus = $('#filterSoblSyllabus').empty().append('<option value="">Select Syllabus</option>');
            if(stage) {
                $.get("{{ route('quizzes.reorder') }}", { fetch_syllabuses_sobl: true, stage_name: stage }, function(res){
                    $.each(res, function(k, v){ syllabus.append(`<option value="${v}">${v}</option>`); });
                    loadList();
                });
            } else loadList();
        });

        // 5. Dependent Dropdowns (Samacheer)
        $('#filterSamacheerClass').on('change', function() {
            let cls = $(this).val();
            let subj = $('#filterSamacheerSubject').empty().append('<option value="">Select Subject</option>');
            $('#filterSamacheerSyllabus').empty().append('<option value="">Select Syllabus</option>');
            if(cls) {
                $.get("{{ route('quizzes.reorder') }}", { fetch_subjects: true, class_name: cls }, function(res){
                    $.each(res, function(k, v){ subj.append(`<option value="${v}">${v}</option>`); });
                    loadList();
                });
            } else loadList();
        });

        $('#filterSamacheerSubject').on('change', function() {
            let cls = $('#filterSamacheerClass').val();
            let subj = $(this).val();
            let syl = $('#filterSamacheerSyllabus').empty().append('<option value="">Select Syllabus</option>');
            if(cls && subj) {
                $.get("{{ route('quizzes.reorder') }}", { fetch_syllabuses_samacheer: true, class_name: cls, subject_name: subj }, function(res){
                    $.each(res, function(k, v){ syl.append(`<option value="${v}">${v}</option>`); });
                    loadList();
                });
            } else loadList();
        });

        // Trigger load on final dropdown changes
        $('#filterOurSyllabus, #filterSoblSyllabus, #filterSamacheerSyllabus').on('change', loadList);

        // 6. Save Order
        $('#saveOrderBtn').on('click', function() {
            var order = [];
            $('#sortable-list li').each(function(index) {
                order.push({ id: $(this).data('id'), position: index + 1 });
            });

            if(order.length === 0) { swal("Warning", "No items to reorder.", "warning"); return; }

            $.ajax({
                url: "{{ route('quizzes.save-order') }}",
                type: "POST",
                data: { order: order, _token: "{{ csrf_token() }}" },
                beforeSend: function() { $('#saveOrderBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...'); },
                success: function(response) {
                    $('#saveOrderBtn').prop('disabled', false).html('<i class="fas fa-save"></i> Save Order');
                    if(response.success) {
                        swal({ title: "Success!", text: "Order updated successfully!", icon: "success", buttons: { confirm: { text: "OK", className: "btn btn-success" } } })
                        .then(() => { window.location.href = "{{ route('quizzes.index') }}"; });
                    }
                },
                error: function() {
                    $('#saveOrderBtn').prop('disabled', false).html('<i class="fas fa-save"></i> Save Order');
                    swal("Error!", "Something went wrong.", "error");
                }
            });
        });
    });
</script>
@endpush