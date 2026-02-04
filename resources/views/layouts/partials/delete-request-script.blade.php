<script>
$(document).ready(function() {
    // This script can be included on any teacher's index page
    const deleteReasonModal = new bootstrap.Modal(document.getElementById('deleteReasonModal'));
    
    $(document).on('click', '.delete-request-btn', function() {
        const url = $(this).data('url');
        $('#deleteRequestUrl').val(url);
        $('#deleteReasonText').val('').removeClass('is-invalid');
        deleteReasonModal.show();
    });

    $('#confirmDeleteRequestBtn').on('click', function() {
        const url = $('#deleteRequestUrl').val();
        const reason = $('#deleteReasonText').val().trim();

        if (!reason) {
            $('#deleteReasonText').addClass('is-invalid');
            return;
        }

        $.post(url, {
            _token: '{{ csrf_token() }}',
            reason: reason
        })
        .done(function(response) {
            // A simple alert is fine here, or you can implement a toast system
            alert(response.success);
            location.reload();
        })
        .fail(function(xhr) {
            alert('An error occurred. Please try again.');
            console.error(xhr.responseText);
        });
    });
});
</script>