<div class="modal fade" id="reasonModal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="reasonModalTitle">Reason for Disapproval</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="reasonForm">
                        <input type="hidden" id="reasonItemId">
                        <input type="hidden" id="reasonAction">
                        <div class="mb-3">
                            <label for="reasonText" class="form-label">Please provide a reason:</label>
                            <textarea class="form-control" id="reasonText" rows="4" required></textarea>
                            <div class="invalid-feedback">A reason is required.</div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirmReasonBtn">Confirm</button>
                </div>
            </div>
        </div>
    </div>