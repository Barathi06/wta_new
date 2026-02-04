@extends('layouts.admin')

@section('content')
<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">Reorder Testimonials</h4>
        <ul class="breadcrumbs">
            <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('testimonials.index') }}">View Testimonials</a></li>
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
                            <select id="filterStudentName" class="form-select">
                                <option value="">Select Student Name</option>
                                @foreach($uniqueNames as $name)
                                    <option value="{{ $name }}">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select id="filterCountry" class="form-select">
                                <option value="">Select Country</option>
                                @foreach($uniqueCountries as $country)
                                    <option value="{{ $country }}">{{ $country }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 d-flex justify-content-end">
                            <a href="{{ route('testimonials.index') }}" class="btn btn-secondary btn-round me-2">Cancel</a>
                            <button class="btn btn-success btn-round" id="saveOrderBtn">Save Order</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <ul id="sortable-list" class="list-group">
                        @forelse($testimonials as $testimonial)
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3 mb-2 shadow-sm border rounded" data-id="{{ $testimonial->id }}">
                            <div class="d-flex align-items-center">
                                <img src="{{ asset($testimonial->profile) }}" class="rounded me-3" width="50" height="50" style="object-fit: cover;">
                                <div>
                                    <h5 class="mb-0">{{ $testimonial->student_name }}</h5>
                                    <small class="text-muted">{{ $testimonial->country }}</small>
                                </div>
                            </div>
                            <div class="drag-handle" style="cursor: grab;"><i class="fas fa-grip-vertical"></i></div>
                        </li>
                        @empty
                        <li class="list-group-item text-center">No testimonials found.</li>
                        @endforelse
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
        var assetBaseUrl = "{{ asset('') }}";
        var sortableInstance;

        function initSortable() {
            var el = document.getElementById('sortable-list');
            if (el) {
                if (sortableInstance) sortableInstance.destroy();
                sortableInstance = Sortable.create(el, {
                    animation: 150,
                    handle: '.drag-handle',
                    ghostClass: 'bg-light'
                });
            }
        }

        initSortable();

        function applyAjaxFilter() {
            let student_name = $('#filterStudentName').val();
            let country = $('#filterCountry').val();

            $.get("{{ route('testimonials.reorder') }}", { 
                student_name: student_name, 
                country: country 
            }, function(response) {
                $('#sortable-list').empty();

                if (response.length === 0) {
                    $('#sortable-list').html('<li class="list-group-item text-center">No results found.</li>');
                    return;
                }

                let html = '';
                $.each(response, function(index, item) {
                    let profileUrl = assetBaseUrl + item.profile;
                    html += `
                    <li class="list-group-item d-flex justify-content-between align-items-center p-3 mb-2 shadow-sm border rounded" data-id="${item.id}">
                        <div class="d-flex align-items-center">
                            <img src="${profileUrl}" class="rounded me-3" width="50" height="50" style="object-fit: cover;">
                            <div>
                                <h5 class="mb-0">${item.student_name}</h5>
                                <small class="text-muted">${item.country}</small>
                            </div>
                        </div>
                        <div class="drag-handle" style="cursor: grab;"><i class="fas fa-grip-vertical"></i></div>
                    </li>`;
                });

                $('#sortable-list').html(html);
                initSortable();
            });
        }

        $('#filterStudentName, #filterCountry').change(function() {
            applyAjaxFilter();
        });

        $('#saveOrderBtn').click(function() {
            var order = [];
            $('#sortable-list li').each(function(index) {
                var id = $(this).data('id');
                if (id) {
                    order.push({ id: id, position: index + 1 });
                }
            });

            if (order.length === 0) return;

            $.post("{{ route('testimonials.save-order') }}", { order: order, _token: "{{ csrf_token() }}" }, function(response) {
                if (response.success) {
                    swal("Success!", "Order updated!", "success").then(() => window.location.href = "{{ route('testimonials.index') }}");
                }
            });
        });
    });
</script>
@endpush