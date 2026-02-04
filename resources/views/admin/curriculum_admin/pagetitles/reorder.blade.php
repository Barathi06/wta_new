@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Reorder Page Titles</h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="#"><i class="icon-home"></i></a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('pagetitles.index') }}">View Page Titles</a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="#">Reorder</a></li>
            </ul>
        </div>

        <div class="page-category">
            <div class="container-fluid">
                <div class="row">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <h4 class="card-title">Reorder Page Titles</h4>
                                <a href="{{ route('pagetitles.index') }}" class="btn btn-secondary btn-round">
                                    <i class="fas fa-arrow-left"></i> Back
                                </a>
                            </div>
                            <div class="row mt-3 justify-content-end">
                                <div class="col-md-4">
                                    <select id="filterNameDropdown" class="form-select">
                                        <option value="">Select Page Name to Filter</option>
                                        @foreach ($uniquePageNames as $name)
                                            <option value="{{ $name }}">{{ $name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> Drag and drop items to reorder, then click "Save Order".
                            </div>

                            <ul id="sortable-list" class="list-group">
                                @foreach ($pagetitles as $pagetitle)
                                    <li class="list-group-item d-flex justify-content-between align-items-center"
                                        data-id="{{ $pagetitle->id }}">
                                        <span>
                                            <i class="fas fa-grip-vertical text-muted me-3" style="cursor: move;"></i>
                                            <strong>{{ $pagetitle->name }}</strong> - {{ $pagetitle->title }}
                                        </span>
                                        <span class="badge bg-secondary">{{ $loop->iteration }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            <button id="save-order" class="btn btn-primary mt-3 w-100">
                                <i class="fas fa-save"></i> Save Order
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
        <script>
            $(document).ready(function() {
                $("#sortable-list").sortable({
                    placeholder: "ui-state-highlight",
                    update: function(event, ui) {
                        $("#sortable-list li").each(function(index) {
                            $(this).find(".badge").text(index + 1);
                        });
                    }
                });

                $("#filterNameDropdown").change(function() {
                    let selectedName = $(this).val();
                    $.get("{{ route('pagetitles.reorder') }}", {
                        name: selectedName
                    }, function(data) {
                        let list = "";
                        data.forEach((item, index) => {
                            list += `
                            <li class="list-group-item d-flex justify-content-between align-items-center" data-id="${item.id}">
                                <span>
                                    <i class="fas fa-grip-vertical text-muted me-3" style="cursor: move;"></i>
                                    <strong>${item.name}</strong> - ${item.title}
                                </span>
                                <span class="badge bg-secondary">${index + 1}</span>
                            </li>`;
                        });
                        $("#sortable-list").html(list);
                    });
                });

                $("#save-order").click(function() {
                    let order = [];
                    $("#sortable-list li").each(function(index) {
                        order.push({
                            id: $(this).data("id"),
                            position: index + 1
                        });
                    });

                    $.post("{{ route('pagetitles.save-order') }}", {
                        _token: "{{ csrf_token() }}",
                        order: order
                    }, function(response) {
                        if (response.success) {
                            swal("Success!", "Order updated successfully!", "success")
                                .then(() => location.reload());
                        }
                    });
                });
            });
        </script>
        <style>
            .ui-state-highlight {
                height: 50px;
                background: #f0f0f0;
                border: 1px dashed #ccc;
            }
        </style>
    @endpush
@endsection