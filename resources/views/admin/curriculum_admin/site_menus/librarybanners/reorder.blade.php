@extends('layouts.admin')

@section('content')
<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">Reorder Library Banners</h4>
        <ul class="breadcrumbs">
            <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('librarybanners.index') }}">View Library Banners</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">Reorder</a></li>
        </ul>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <h4 class="card-title">Drag to reorder</h4>
                        <div>
                            <a href="{{ route('librarybanners.index') }}" class="btn btn-secondary btn-round me-2">Cancel</a>
                            <button class="btn btn-success btn-round" id="saveOrderBtn">Save Order</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <ul id="sortable-list" class="list-group">
                        @foreach($librarybanners as $banner)
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3 mb-2 shadow-sm border rounded" data-id="{{ $banner->id }}">
                            <div class="d-flex align-items-center">
                                <img src="{{ asset($banner->image) }}" class="rounded me-3" width="150" height="50" style="object-fit: cover;">
                                <h5 class="mb-0">Position: {{ $banner->position }}</h5>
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
        var el = document.getElementById('sortable-list');
        Sortable.create(el, { animation: 150, handle: '.drag-handle' });

        $('#saveOrderBtn').click(function() {
            var order = [];
            $('#sortable-list li').each(function(index) {
                order.push({ id: $(this).data('id'), position: index + 1 });
            });

            $.post("{{ route('librarybanners.save-order') }}", { order: order, _token: "{{ csrf_token() }}" }, function(response) {
                if(response.success) {
                    swal("Success!", "Order updated!", "success").then(() => window.location.href = "{{ route('librarybanners.index') }}");
                }
            });
        });
    });
</script>
@endpush