<script>
document.addEventListener("DOMContentLoaded", function() {
    const toastEl = document.getElementById('liveToast');
    
    if (toastEl) {
        const toast = new bootstrap.Toast(toastEl, { delay: 850 });
        const title = document.getElementById('toastTitle');
        const body = document.getElementById('toastBody');
        const iconWrapper = document.getElementById('toastIconWrapper');

        const successMsg = toastEl.getAttribute('data-success');
        const errorMsg = toastEl.getAttribute('data-error');

        function triggerToast(type, message) {
            toastEl.classList.remove('toast-success', 'toast-danger');
            
            if (type === 'success') {
                toastEl.classList.add('toast-success');
                title.innerText = 'Success';
                body.innerText = message;
                iconWrapper.innerHTML = '<i class="fas fa-check-circle fa-lg icon-pulse"></i>';
            } else {
                toastEl.classList.add('toast-danger');
                title.innerText = 'Error';
                body.innerText = message;
                iconWrapper.innerHTML = '<i class="fas fa-exclamation-circle fa-lg icon-pulse"></i>';
            }
            
            toast.show();
        }

        if (successMsg && successMsg.trim() !== "") {
            triggerToast('success', successMsg);
        } else if (errorMsg && errorMsg.trim() !== "") {
            triggerToast('error', errorMsg);
        }

        window.showGlobalToast = triggerToast;
    }
});
</script>