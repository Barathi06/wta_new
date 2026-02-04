<script>
    const updateStatusRoute = @json($updateRoute);
    const destroyRoute = @json($destroyRoute);
    const bulkUpdateRoute = @json($bulkUpdateRoute);
    const applyFiltersRoute = @json($applyFiltersRoute ?? null);
    const filterDropdowns = "{{ $filterDropdowns ?? '#entriesDropdown, #categoryDropdown' }}";

    $(document).ready(function() {
        const filterForm = $('#filterForm');
        const activeTabInput = $('#activeTabInput');
        const reasonModalEl = document.getElementById('reasonModal');
        const deleteConfirmModalEl = document.getElementById('deleteConfirmModal');
        
        const reasonModal = reasonModalEl ? new bootstrap.Modal(reasonModalEl) : null;
        const deleteConfirmModal = deleteConfirmModalEl ? new bootstrap.Modal(deleteConfirmModalEl) : null;

        const toastElement = document.getElementById('liveToast');
        const toastIconWrapper = document.getElementById('toastIconWrapper');
        const toastTitle = document.getElementById('toastTitle');
        const toastBody = document.getElementById('toastBody');
        const bsToast = toastElement ? new bootstrap.Toast(toastElement, { delay: 850 }) : null;

        const icons = {
            success: `
                <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 52 52">
                    <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none"/>
                    <path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
                </svg>
            `,
            error: `
                <svg class="icon-pulse" xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="15" y1="9" x2="9" y2="15"></line>
                    <line x1="9" y1="9" x2="15" y2="15"></line>
                </svg>
            `,
            warning: `
                <svg class="icon-pulse" xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                    <line x1="12" y1="9" x2="12" y2="13"></line>
                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                </svg>
            `
        };

        function showToast(message, type = 'success') {
            if (!bsToast) return;

            toastElement.classList.remove('toast-success', 'toast-danger', 'toast-warning');
            
            let iconHtml = '';
            let titleText = '';

            if (type === 'error' || type === 'disapproved') {
                toastElement.classList.add('toast-danger');
                titleText = 'Error';
                iconHtml = icons.error;
            } else if (type === 'warning' || type === 'pending') {
                toastElement.classList.add('toast-warning');
                titleText = 'Warning';
                iconHtml = icons.warning;
            } else {
                toastElement.classList.add('toast-success');
                titleText = 'Success';
                iconHtml = icons.success;
            }

            toastIconWrapper.innerHTML = iconHtml;
            toastTitle.innerText = titleText;
            toastBody.innerText = message;
            
            bsToast.show();
        }

        $('a[data-bs-toggle="pill"]').on('click', function(e) {
            e.preventDefault();
            const newTab = $(this).attr('id').replace('_tab', '');
            const currentUrl = new URL(window.location.href);
            currentUrl.searchParams.delete('pending_page');
            currentUrl.searchParams.delete('approved_page');
            currentUrl.searchParams.delete('disapproved_page');
            currentUrl.searchParams.delete('delete_requested_page');
            currentUrl.searchParams.set('tab', newTab);
            window.location.href = currentUrl.toString();
        });

        $(filterDropdowns).on('change', function() {
            if(applyFiltersRoute) {
                applyFiltersViaAjax();
            } else {
                filterForm.submit();
            }
        });

        function applyFiltersViaAjax() {
            const filterData = {
                _token: '{{ csrf_token() }}'
            };

            $('#filterForm').find('select, input[type="text"], input[type="hidden"]').each(function() {
                const name = $(this).attr('name');
                if (name) {
                    filterData[name] = $(this).val();
                }
            });
            
            $.ajax({
                url: applyFiltersRoute,
                type: 'POST',
                data: filterData,
                success: function(response) {
                    const cleanUrl = window.location.href.split('?')[0];
                    window.location.href = cleanUrl;
                },
                error: function(xhr) {
                    console.error("Error applying filters:", xhr.responseText);
                    showToast('Failed to apply filters.', 'error');
                }
            });
        }
        
        function toggleBulkActionContainer() {
            const anyChecked = $('.record-checkbox:checked').length > 0;
            if (anyChecked) {
                $('.bulk-actions-container').slideDown('fast');
            } else {
                $('.bulk-actions-container').slideUp('fast');
            }
        }

        $(document).on('click', '.select-all-checkbox', function() {
            const table = $(this).closest('table');
            table.find('.record-checkbox').prop('checked', this.checked);
            toggleBulkActionContainer();
        });

        $(document).on('click', '.record-checkbox', function() {
            toggleBulkActionContainer();
            const table = $(this).closest('table');
            const total = table.find('.record-checkbox').length;
            const checked = table.find('.record-checkbox:checked').length;
            table.find('.select-all-checkbox').prop('checked', total > 0 && total === checked);
        });
        
        $('#bulk-apply-btn').on('click', function() {
            const action = $('#bulk-action-dropdown').val();
            const selectedIds = $('.record-checkbox:checked').map((_, el) => $(el).data('id')).get();

            if (!action) {
                showToast('Please select an action.', 'warning'); return;
            }
            if (selectedIds.length === 0) {
                showToast('Please select at least one record.', 'warning'); return;
            }
            bulkUpdateStatus(selectedIds, action);
        });

        $(document).on('click', '.status-btn', function() {
            const id = $(this).data('id');
            const action = $(this).data('status');
            if (action === 'approved' || action === 'pending') {
                updateStatus(id, action);
            } else if (action === 'disapproved') {
                $('#reasonItemId').val(id);
                $('#reasonAction').val(action);
                $('#reasonText').val('').removeClass('is-invalid');
                $('#reasonModalTitle').text('Reason for Disapproval');
                if (reasonModal) reasonModal.show();
            }
        });

        $(document).on('click', '.delete-btn', function() {
            const id = $(this).data('id');
            const reason = $(this).data('reason');
            $('#deleteItemId').val(id);
            const teacherDeleteReasonEl = document.getElementById('teacherDeleteReason');
            if(teacherDeleteReasonEl) {
                teacherDeleteReasonEl.innerText = reason || 'No reason provided.';
            }
            if (deleteConfirmModal) deleteConfirmModal.show();
        });

        $('#confirmReasonBtn').on('click', function() {
            const id = $('#reasonItemId').val();
            const action = $('#reasonAction').val();
            const reason = $('#reasonText').val().trim();
            if (!reason) {
                $('#reasonText').addClass('is-invalid'); return;
            }
            updateStatus(id, action, reason);
        });

        $('#confirmDeleteBtn').on('click', function() {
            deleteItem($('#deleteItemId').val());
        });

        function bulkUpdateStatus(ids, status) {
            $.ajax({
                url: bulkUpdateRoute,
                type: 'POST',
                data: { _token: '{{ csrf_token() }}', ids: ids, status: status },
                success: (res) => {
                    showToast(res.success, 'success');
                    setTimeout(() => location.reload(), 1500);
                },
                error: (xhr) => {
                    showToast(xhr.responseJSON?.error || 'An error occurred.', 'error');
                }
            });
        }

        function updateStatus(id, status, reason = null) {
            $.ajax({
                url: updateStatusRoute.replace('__ID__', id),
                type: 'POST',
                data: { _token: '{{ csrf_token() }}', status: status, reason: reason },
                success: (res) => {
                    showToast(res.success, 'success');
                    if (reasonModal) reasonModal.hide();
                    setTimeout(() => location.reload(), 1500);
                },
                error: (xhr) => {
                    showToast(xhr.responseJSON?.error || 'An error occurred.', 'error');
                }
            });
        }

        function deleteItem(id) {
            $.ajax({
                url: destroyRoute.replace('__ID__', id),
                type: 'POST',
                data: { _token: '{{ csrf_token() }}', _method: 'DELETE' },
                success: (res) => {
                    showToast(res.success, 'success');
                    if (deleteConfirmModal) deleteConfirmModal.hide();
                    setTimeout(() => location.reload(), 1500);
                },
                error: (xhr) => {
                    showToast(xhr.responseJSON?.error || 'An error occurred.', 'error');
                }
            });
        }
    });
</script>