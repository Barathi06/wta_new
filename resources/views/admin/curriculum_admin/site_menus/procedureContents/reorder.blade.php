@extends('layouts.admin')

@section('content')
<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">Reorder Procedure Contents</h4>
        <ul class="breadcrumbs">
            <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('procedureContents.index') }}">View Procedure Contents</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">Reorder</a></li>
        </ul>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between flex-wrap">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title me-3">Drag to reorder</h4>
                            <select id="filterProcedure" class="form-control form-select-sm" style="width: 250px;">
                                <option value="">All Procedures</option>
                                @foreach($uniqueProcedures as $proc)
                                    <option value="{{ $proc }}">{{ $proc }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mt-2 mt-md-0">
                            <a href="{{ route('procedureContents.index') }}" class="btn btn-secondary btn-round me-2">Cancel</a>
                            <button class="btn btn-success btn-round" id="saveOrderBtn">Save Order</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <ul id="sortable-list" class="list-group">
                        @forelse($procedureContents as $content)
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3 mb-2 shadow-sm border rounded" data-id="{{ $content->id }}">
                            <div class="d-flex align-items-center">
                                <img src="{{ asset($content->image) }}" class="rounded me-3" width="60" height="60" style="object-fit: cover;">
                                <div>
                                    <h5 class="mb-0">{{ $content->procedure_for }}</h5>
                                </div>
                            </div>
                            <div class="drag-handle" style="cursor: grab;"><i class="fas fa-grip-vertical"></i></div>
                        </li>
                        @empty
                        <li class="list-group-item text-center">No procedure contents found.</li>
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

        $('#filterProcedure').change(function() {
            let proc = $(this).val();
            $.get("{{ route('procedureContents.reorder') }}", { procedure_for: proc }, function(response) {
                $('#sortable-list').empty();

                if (response.length === 0) {
                    $('#sortable-list').html('<li class="list-group-item text-center">No results found.</li>');
                    return;
                }

                let html = '';
                $.each(response, function(index, item) {
                    let imageUrl = assetBaseUrl + item.image;
                    html += `
                    <li class="list-group-item d-flex justify-content-between align-items-center p-3 mb-2 shadow-sm border rounded" data-id="${item.id}">
                        <div class="d-flex align-items-center">
                            <img src="${imageUrl}" class="rounded me-3" width="60" height="60" style="object-fit: cover;">
                            <div>
                                <h5 class="mb-0">${item.procedure_for}</h5>
                            </div>
                        </div>
                        <div class="drag-handle" style="cursor: grab;"><i class="fas fa-grip-vertical"></i></div>
                    </li>`;
                });

                $('#sortable-list').html(html);
                initSortable();
            });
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

            $.post("{{ route('procedureContents.save-order') }}", { order: order, _token: "{{ csrf_token() }}" }, function(response) {
                if (response.success) {
                    swal("Success!", "Order updated!", "success").then(() => window.location.href = "{{ route('procedureContents.index') }}");
                }
            });
        });
    });
</script>
@endpush