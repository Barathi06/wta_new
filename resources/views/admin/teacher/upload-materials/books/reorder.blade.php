@extends('layouts.admin')

@section('content')
<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">Reorder Books</h4>
        <ul class="breadcrumbs">
            <li class="nav-home">
                <a href="#"><i class="icon-home"></i></a>
            </li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('books.index') }}">View Uploaded Books</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">Reorder Books</a></li>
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
                            <a href="{{ route('books.index') }}" class="btn btn-secondary btn-round">
                                <i class="fas fa-times me-1"></i> Cancel
                            </a>
                            <button class="btn btn-success btn-round" id="saveOrderBtn">
                                <i class="fas fa-save me-1"></i> Save Order
                            </button>
                        </div>
                    </div>

                    <div class="row mt-3 align-items-center">
                        <div class="col-md-3 col-sm-6">
                            <select id="filterType" class="form-select filter-input">
                                <option value="">All Types</option>
                                @foreach($uniqueType as $type)
                                    <option value="{{ $type }}">{{ $type }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <select id="filterCategory" class="form-select filter-input">
                                <option value="">All Categories</option>
                                @foreach($uniqueCategory as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 text-end">
                            <small class="text-muted" id="itemCount">Showing {{ count($books) }} items.</small>
                        </div>
                    </div>
                </div>

                <div class="card-body bg-light" id="listContainer">
                    @if($books->isEmpty())
                        <div class="text-center p-4">
                            <h5 class="text-muted">No books found for the selected filters.</h5>
                        </div>
                    @else
                        <ul id="sortable-list" class="list-group">
                            @foreach($books as $book)
                            <li class="list-group-item d-flex justify-content-between align-items-center p-3 mb-2 shadow-sm border rounded bg-white" 
                                data-id="{{ $book->id }}">
                                
                                <div class="d-flex align-items-center">
                                    <div class="me-3" style="width: 80px; height: 60px;">
                                        <img src="{{ asset($book->thumb_image) }}" alt="book cover" 
                                             class="rounded" 
                                             style="width: 100%; height: 100%; object-fit: cover; border: 1px solid #eee;">
                                    </div>
                                    <div>
                                        <h5 class="mb-0 fw-bold text-dark">{{ $book->book_name }}</h5>
                                        <small class="text-muted">
                                            <i class="fas fa-layer-group me-1"></i> {{ $book->category }} 
                                            <span class="mx-1">|</span> 
                                            <i class="fas fa-book me-1"></i> {{ $book->type }}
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

        $('.filter-input').on('change', function() {
            let type = $('#filterType').val();
            let category = $('#filterCategory').val();

            $.ajax({
                url: "{{ route('books.reorder') }}",
                type: "GET",
                data: {
                    type: type,
                    category: category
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
                    swal("Error", "Could not filter data.", "error");
                }
            });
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
                url: "{{ route('books.save-order') }}",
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
                            window.location.href = "{{ route('books.index') }}";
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