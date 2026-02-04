<div class="table-responsive">
    <table id="stage-table-{{ $statusView }}" class="table table-hover align-middle">
        <thead>
            <tr>
                <th scope="col" style="width: 1%;"><input type="checkbox" class="form-check-input select-all-checkbox"></th>
                <th scope="col">#</th>
                <th scope="col">Thumbnail</th>
                <th scope="col">Heading</th>
                <th scope="col">Category</th>
                <th scope="col">Stage Name</th>
                <th scope="col">Syllabus</th>
                <th scope="col" class="text-center">Status</th>
                @if ($statusView == 'delete_requested')
                    <th scope="col">Delete Reason</th>
                @endif
                <th scope="col" class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($stages as $stage)
                <tr data-id="{{ $stage->id }}" class="{{ $stage->status == 'updated_pending' ? 'table-info' : '' }}">
                    <td><input type="checkbox" class="form-check-input record-checkbox" data-id="{{ $stage->id }}"></td>
                    <td>{{ ($stages->currentPage() - 1) * $stages->perPage() + $loop->iteration }}</td>
                    <td>
                        <img class="img-thumbnail" width="60" height="60" src="{{ asset($stage->thumb_image) }}"
                            alt="Thumbnail">
                    </td>
                    <td>{{ $stage->heading_ta ?: $stage->heading_en }}</td>
                    <td>{{ $stage->category }}</td>
                    <td>{{ $stage->stage_name }}</td>
                    <td>{{ $stage->syllabus_name }}</td>
                    <td class="text-center">
                        @if ($stage->status == 'disapproved' && !empty($stage->reason))
                            <x-status-badge :status="$stage->status" />
                            <i class="fas fa-info-circle text-primary ms-1" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Reason: {{ $stage->reason }}"></i>
                        @else
                            <x-status-badge :status="$stage->status" />
                        @endif
                    </td>
                    @if ($statusView == 'delete_requested')
                        <td>{{ $stage->delete_reason }}</td>
                    @endif
                    <td class="text-center">
                        <div class="btn-group" role="group" aria-label="Stage Actions">
                            <button type="button" class="btn btn-outline-primary btn-sm view-btn"
                                data-bs-toggle="offcanvas" data-bs-target="#viewOffcanvas"
                                data-url="{{ route('stage-contents.show', $stage->id) }}"
                                title="View Details">
                                <i class="fas fa-eye"></i>
                            </button>

                            @if ($statusView == 'pending')
                                <button type="button" class="btn btn-outline-success btn-sm status-btn"
                                    data-id="{{ $stage->id }}" data-status="approved" title="Approve"><i
                                        class="fas fa-check"></i></button>
                                <button type="button" class="btn btn-outline-warning btn-sm status-btn"
                                    data-id="{{ $stage->id }}" data-status="disapproved" title="Disapprove"><i
                                        class="fas fa-times"></i></button>
                            @elseif ($statusView == 'approved')
                                <button type="button" class="btn btn-outline-warning btn-sm status-btn"
                                    data-id="{{ $stage->id }}" data-status="disapproved" title="Disapprove"><i
                                        class="fas fa-times"></i></button>
                            @elseif ($statusView == 'disapproved')
                                <button type="button" class="btn btn-outline-success btn-sm status-btn"
                                    data-id="{{ $stage->id }}" data-status="approved" title="Approve"><i
                                        class="fas fa-check"></i></button>
                            @elseif ($statusView == 'delete_requested')
                                <button type="button" class="btn btn-outline-danger btn-sm delete-btn"
                                    data-id="{{ $stage->id }}" data-reason="{{ $stage->delete_reason }}"
                                    title="Confirm Deletion"><i class="fas fa-trash-alt"></i></button>
                                <button type="button" class="btn btn-outline-secondary btn-sm status-btn"
                                    data-id="{{ $stage->id }}" data-status="approved"
                                    title="Reject Deletion Request"><i class="fas fa-undo"></i></button>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $statusView == 'delete_requested' ? '10' : '9' }}" class="text-center text-muted">No
                        stage content found in this category.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-3">
        {{ $stages->links() }}
    </div>
</div>