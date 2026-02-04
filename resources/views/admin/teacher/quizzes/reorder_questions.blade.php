@extends('layouts.admin')

@section('content')
<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">Reorder Questions</h4>
        <ul class="breadcrumbs">
            <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('quizzes.index') }}">View Quizzes</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">{{ $quiz->quiz_title }}</a></li>
        </ul>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="card-title">Reorder Questions for: <span class="text-primary">{{ $quiz->quiz_title }}</span></h4>
                            <small class="text-muted">Drag items to reorder questions inside this quiz.</small>
                        </div>
                        <div>
                            <a href="{{ route('quizzes.index') }}" class="btn btn-secondary btn-round me-2">
                                <i class="fas fa-arrow-left me-1"></i> Back
                            </a>
                            <button class="btn btn-success btn-round" id="saveOrderBtn">
                                <i class="fas fa-save me-1"></i> Save Order
                            </button>
                        </div>
                    </div>
                </div>

                <div class="card-body bg-light">
                    @if($questions->isEmpty())
                        <div class="text-center p-5">
                            <h5 class="text-muted">No questions found in this quiz.</h5>
                        </div>
                    @else
                        <ul id="sortable-list" class="list-group">
                            @foreach($questions as $question)
                            <li class="list-group-item d-flex justify-content-between align-items-center p-3 mb-2 shadow-sm border rounded bg-white" 
                                data-id="{{ $question->id }}">
                                
                                <div class="d-flex align-items-center flex-grow-1">
                                    <div class="me-3 bg-light rounded d-flex align-items-center justify-content-center overflow-hidden border" style="width: 80px; height: 60px;">
                                        @if(str_contains($question->q_type, 'img') && $question->question_media_path)
                                            <img src="{{ asset('storage/' . $question->question_media_path) }}" alt="Question Image" style="width: 100%; height: 100%; object-fit: cover;">
                                        @elseif(str_contains($question->q_type, 'aud'))
                                            <i class="fas fa-volume-up fa-2x text-secondary"></i>
                                        @else
                                            <i class="fas fa-font fa-2x text-secondary"></i>
                                        @endif
                                    </div>
                                    
                                    <div class="flex-grow-1">
                                        @if(str_contains($question->q_type, 'aud') && $question->question_media_path)
                                            <div class="mb-1">
                                                <audio controls class="w-100" style="height: 30px;">
                                                    <source src="{{ asset('storage/' . $question->question_media_path) }}">
                                                    Your browser does not support the audio element.
                                                </audio>
                                            </div>
                                        @endif

                                        <h6 class="mb-1 fw-bold text-dark">
                                            @if($question->question_text)
                                                {{ Str::limit(strip_tags($question->question_text), 100) }}
                                            @elseif(str_contains($question->q_type, 'img'))
                                                <span class="text-primary fst-italic">Image Question</span>
                                            @elseif(str_contains($question->q_type, 'aud'))
                                                <span class="text-primary fst-italic">Audio Question</span>
                                            @else
                                                <span class="text-muted">No Text Content</span>
                                            @endif
                                        </h6>
                                        
                                        <small class="text-muted">
                                            <span class="badge bg-secondary badge-sm">{{ ucfirst($question->level) }}</span>
                                            <span class="mx-1">|</span>
                                            Type: <span class="fw-bold text-uppercase">{{ $question->q_type }}</span>
                                        </small>
                                    </div>
                                </div>

                                <div class="text-muted px-3 drag-handle" style="cursor: grab;">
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
        var el = document.getElementById('sortable-list');
        if(el){
            var sortable = Sortable.create(el, {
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

        $('#saveOrderBtn').on('click', function() {
            var order = [];
            
            $('#sortable-list li').each(function(index) {
                order.push({
                    id: $(this).data('id'),
                    position: index + 1
                });
            });

            if(order.length === 0) {
                swal("Warning", "No questions to reorder.", "warning");
                return;
            }

            $.ajax({
                url: "{{ route('quizzes.save-question-order') }}",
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
                            text: "Questions reordered successfully!",
                            icon: "success",
                            buttons: {
                                confirm: {
                                    text: "OK",
                                    className: "btn btn-success",
                                    closeModal: true
                                }
                            }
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