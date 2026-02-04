@extends('layouts.admin')

@section('content')
<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">Reorder Sobl Stages</h4>
        <ul class="breadcrumbs">
            <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('sobl_stages.index') }}">View Sobl Stages</a></li>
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
                            <a href="{{ route('sobl_stages.index') }}" class="btn btn-secondary btn-round me-2">Cancel</a>
                            <button class="btn btn-success btn-round" id="saveOrderBtn">Save Order</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <ul id="sortable-list" class="list-group">
                        @foreach($soblStages as $stage)
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3 mb-2 shadow-sm border rounded" data-id="{{ $stage->id }}">
                            <div class="d-flex align-items-center">
                                <img src="{{ asset($stage->thumb_image) }}" class="rounded me-3" width="50" height="50" style="object-fit: cover;">
                                <div>
                                    <h5 class="mb-0">{{ $stage->stage_name }}</h5>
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
        var el = document.getElementById('sortable-list');
        Sortable.create(el, { animation: 150, handle: '.drag-handle' });

        $('#saveOrderBtn').click(function() {
            var order = [];
            $('#sortable-list li').each(function(index) {
                order.push({ id: $(this).data('id'), position: index + 1 });
            });

            $.post("{{ route('sobl_stages.save-order') }}", { order: order, _token: "{{ csrf_token() }}" }, function(response) {
                if(response.success) {
                    swal("Success!", "Order updated!", "success").then(() => window.location.href = "{{ route('sobl_stages.index') }}");
                }
            });
        });
    });
</script>
@endpush