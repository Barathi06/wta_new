
<div class="table-responsive">
    <table id="quiz-table-{{ $statusView }}" class="table table-hover align-middle">
        <thead>
            <tr>
                <th scope="col" style="width: 1%;"><input type="checkbox" class="form-check-input select-all-checkbox"></th>
                <th scope="col">#</th>
                <th scope="col">Thumbnail</th>
                <th scope="col">Quiz Title</th>
                <th scope="col">Associated Material</th>
                <th scope="col" class="text-center">Status</th>
                @if ($statusView == 'delete_requested')
                    <th scope="col">Delete Reason</th>
                @endif
                <th scope="col" class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($quizzes as $quiz)
                <tr data-id="{{ $quiz->id }}" class="{{ $quiz->status == 'updated_pending' ? 'table-info' : '' }}">
                    <td><input type="checkbox" class="form-check-input record-checkbox" data-id="{{ $quiz->id }}"></td>
                    <td>{{ ($quizzes->currentPage() - 1) * $quizzes->perPage() + $loop->iteration }}</td>
                    <td><img class="img-thumbnail" width="60" height="60" src="{{ asset('storage/' . $quiz->thumb_image) }}" alt="Thumb"></td>
                    <td>{{ $quiz->quiz_title }}</td>
                    <td>{{ class_basename($quiz->quizzable_type) }}</td>
                    <td class="text-center">
                        @if ($quiz->status == 'disapproved' && !empty($quiz->reason))
                            <x-status-badge :status="$quiz->status" /><i class="fas fa-info-circle text-primary ms-1" data-bs-toggle="tooltip" title="Reason: {{ $quiz->reason }}"></i>
                        @else
                            <x-status-badge :status="$quiz->status" />
                        @endif
                    </td>
                    @if ($statusView == 'delete_requested')
                        <td>{{ $quiz->delete_reason }}</td>
                    @endif
                    <td class="text-center">
                        <div class="btn-group" role="group">
                            <button type="button" data-bs-toggle="offcanvas" data-bs-target="#viewOffcanvas" class="btn btn-outline-primary btn-sm view-quiz-btn" data-url="{{ route('quizzes.show', $quiz->id) }}" title="View Details"><i class="fas fa-eye"></i></button>
                            @if($statusView == 'pending')
                                <button type="button" class="btn btn-outline-success btn-sm status-btn" data-id="{{ $quiz->id }}" data-status="approved" title="Approve"><i class="fas fa-check"></i></button>
                                <button type="button" class="btn btn-outline-warning btn-sm status-btn" data-id="{{ $quiz->id }}" data-status="disapproved" title="Disapprove"><i class="fas fa-times"></i></button>
                            @elseif($statusView == 'approved' || $statusView == 'disapproved')
                                <button type="button" class="btn btn-outline-warning btn-sm status-btn" data-id="{{ $quiz->id }}" data-status="disapproved" title="Disapprove"><i class="fas fa-times"></i></button>
                            @elseif($statusView == 'delete_requested')
                                <button type="button" class="btn btn-outline-danger btn-sm delete-btn" data-id="{{ $quiz->id }}" data-reason="{{ $quiz->delete_reason }}" title="Confirm Deletion"><i class="fas fa-trash-alt"></i></button>
                                <button type="button" class="btn btn-outline-secondary btn-sm status-btn" data-id="{{ $quiz->id }}" data-status="approved" title="Reject Deletion"><i class="fas fa-undo"></i></button>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted">No quizzes found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-3">{{ $quizzes->links() }}</div>
</div>