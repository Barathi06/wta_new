<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th style="width: 1%;"><input type="checkbox" class="form-check-input select-all-checkbox"></th>
                <th>#</th>
                <th>Image</th>
                <th>Name</th>
                <th class="text-center">Status</th>
                @if ($statusView == 'delete_requested')
                    <th>Delete Reason</th>
                @endif
                <th class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($items as $item)
                <tr data-id="{{ $item->id }}" class="{{ $item->status == 'updated_pending' ? 'table-info' : '' }}">
                    <td><input type="checkbox" class="form-check-input record-checkbox" data-id="{{ $item->id }}">
                    </td>
                    <td>{{ ($items->currentPage() - 1) * $items->perPage() + $loop->iteration }}</td>
                    <td><img src="{{ asset($item->image) }}" width="50" class="img-thumbnail"></td>
                    <td>{{ $item->name }}</td>
                    <td class="text-center">
                        <x-status-badge :status="$item->status" />
                        @if ($item->status == 'disapproved' && !empty($item->reason))
                            <i class="fas fa-info-circle text-primary ms-1" data-bs-toggle="tooltip"
                                title="Reason: {{ $item->reason }}"></i>
                        @endif
                    </td>
                    @if ($statusView == 'delete_requested')
                        <td>{{ $item->delete_reason }}</td>
                    @endif
                    <td class="text-center">
                        <div class="btn-group">
                            <button type="button" class="btn btn-outline-primary btn-sm view-btn"
                                data-bs-toggle="offcanvas" data-bs-target="#viewOffcanvas"
                                data-url="{{ route('mainmenus.show', $item->id) }}">
                                <i class="fas fa-eye"></i>
                            </button>
                            @if ($statusView == 'pending' || $statusView == 'disapproved')
                                <button type="button" class="btn btn-outline-success btn-sm status-btn"
                                    data-id="{{ $item->id }}" data-status="approved"><i
                                        class="fas fa-check"></i></button>
                            @endif
                            @if ($statusView == 'pending' || $statusView == 'approved')
                                <button type="button" class="btn btn-outline-warning btn-sm status-btn"
                                    data-id="{{ $item->id }}" data-status="disapproved"><i
                                        class="fas fa-times"></i></button>
                            @endif
                            @if ($statusView == 'delete_requested')
                                <button type="button" class="btn btn-outline-danger btn-sm delete-btn"
                                    data-id="{{ $item->id }}" data-reason="{{ $item->delete_reason }}"><i
                                        class="fas fa-trash-alt"></i></button>
                                <button type="button" class="btn btn-outline-secondary btn-sm status-btn"
                                    data-id="{{ $item->id }}" data-status="approved"><i
                                        class="fas fa-undo"></i></button>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">No records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-3">{{ $items->links() }}</div>
</div>
