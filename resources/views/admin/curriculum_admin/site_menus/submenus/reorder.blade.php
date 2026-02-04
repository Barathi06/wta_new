@extends('layouts.admin')

@section('content')
<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">Reorder Sub Menus</h4>
        <ul class="breadcrumbs">
            <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('submenus.index') }}">Sub Menus</a></li>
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
                            <select id="filterMainMenu" class="form-control form-select-sm" style="width: 250px;">
                                <option value="">All Main Menus</option>
                                @foreach($mainMenuNames as $name)
                                    <option value="{{ $name }}">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mt-2 mt-md-0">
                            <a href="{{ route('submenus.index') }}" class="btn btn-secondary btn-round me-2">Cancel</a>
                            <button class="btn btn-success btn-round" id="saveOrderBtn">Save Order</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <ul id="sortable-list" class="list-group">
                        @foreach($submenus as $menu)
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3 mb-2 shadow-sm border rounded" data-id="{{ $menu->id }}">
                            <div class="d-flex align-items-center">
                                <img src="{{ asset($menu->image) }}" class="rounded me-3" width="50" height="50" style="object-fit: cover;">
                                <div>
                                    <h5 class="mb-0">{{ $menu->name }}</h5>
                                    <small class="text-muted">Main Menu: {{ $menu->mainmenu_name }}</small>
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

        $('#filterMainMenu').change(function() {
            let mainmenu_name = $(this).val();
            $.get("{{ route('submenus.reorder') }}", { mainmenu_name: mainmenu_name }, function(response) {
                $('#sortable-list').empty();

                if(response.length === 0) {
                    $('#sortable-list').html('<li class="list-group-item text-center">No submenus found.</li>');
                    return;
                }

                let html = '';
                $.each(response, function(index, menu) {
                    let imageUrl = assetBaseUrl + menu.image;
                    html += `
                    <li class="list-group-item d-flex justify-content-between align-items-center p-3 mb-2 shadow-sm border rounded" data-id="${menu.id}">
                        <div class="d-flex align-items-center">
                            <img src="${imageUrl}" class="rounded me-3" width="50" height="50" style="object-fit: cover;">
                            <div>
                                <h5 class="mb-0">${menu.name}</h5>
                                <small class="text-muted">Main Menu: ${menu.mainmenu_name}</small>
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
                if(id) {
                    order.push({ id: id, position: index + 1 });
                }
            });

            if(order.length === 0) return;

            $.post("{{ route('submenus.save-order') }}", { order: order, _token: "{{ csrf_token() }}" }, function(response) {
                if(response.success) {
                    swal("Success!", "Order updated!", "success").then(() => window.location.href = "{{ route('submenus.index') }}");
                }
            });
        });
    });
</script>
@endpush