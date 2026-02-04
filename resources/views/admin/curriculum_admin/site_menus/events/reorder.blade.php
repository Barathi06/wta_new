@extends('layouts.admin')

@section('content')
<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">Reorder Events</h4>
        <ul class="breadcrumbs">
            <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('events.index') }}">View Events</a></li>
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
                            <select id="filterHeading" class="form-control form-select-sm" style="width: 250px;">
                                <option value="">All Event Headings</option>
                                @foreach($uniqueHeadings as $heading)
                                    <option value="{{ $heading }}">{{ $heading }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mt-2 mt-md-0">
                            <a href="{{ route('events.index') }}" class="btn btn-secondary btn-round me-2">Cancel</a>
                            <button class="btn btn-success btn-round" id="saveOrderBtn">Save Order</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <ul id="sortable-list" class="list-group">
                        @forelse($events as $event)
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3 mb-2 shadow-sm border rounded" data-id="{{ $event->id }}">
                            <div class="d-flex align-items-center">
                                <img src="{{ asset($event->image) }}" class="rounded me-3" width="60" height="50" style="object-fit: cover;">
                                <div>
                                    <h5 class="mb-0">{{ $event->heading }}</h5>
                                    <small class="text-muted">{{ $event->date }}</small>
                                </div>
                            </div>
                            <div class="drag-handle" style="cursor: grab;"><i class="fas fa-grip-vertical"></i></div>
                        </li>
                        @empty
                        <li class="list-group-item text-center">No events found for the selected heading.</li>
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

        $('#filterHeading').change(function() {
            let heading = $(this).val();
            $.get("{{ route('events.reorder') }}", { heading: heading }, function(response) {
                $('#sortable-list').empty();

                if (response.length === 0) {
                    $('#sortable-list').html('<li class="list-group-item text-center">No events found.</li>');
                    return;
                }

                let html = '';
                $.each(response, function(index, event) {
                    let imageUrl = assetBaseUrl + event.image;
                    html += `
                    <li class="list-group-item d-flex justify-content-between align-items-center p-3 mb-2 shadow-sm border rounded" data-id="${event.id}">
                        <div class="d-flex align-items-center">
                            <img src="${imageUrl}" class="rounded me-3" width="60" height="50" style="object-fit: cover;">
                            <div>
                                <h5 class="mb-0">${event.heading}</h5>
                                <small class="text-muted">${event.date}</small>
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

            $.post("{{ route('events.save-order') }}", { order: order, _token: "{{ csrf_token() }}" }, function(response) {
                if (response.success) {
                    swal("Success!", "Order updated!", "success").then(() => window.location.href = "{{ route('events.index') }}");
                }
            });
        });
    });
</script>
@endpush