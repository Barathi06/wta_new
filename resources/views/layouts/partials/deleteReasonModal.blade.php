<div class="modal fade" id="deleteReasonModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reason for Deletion Request</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="deleteReasonForm">
                    <input type="hidden" id="deleteRequestUrl">
                    <div class="mb-3">
                        <label for="deleteReasonText" class="form-label">Please provide a reason to request deletion:</label>
                        <textarea class="form-control" id="deleteReasonText" rows="4" required></textarea>
                        <div class="invalid-feedback">A reason is required.</div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteRequestBtn">Submit Request</button>
            </div>
        </div>
    </div>
</div>