<!-- Offcanvas HTML -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="viewOffcanvas">
    <div class="offcanvas-header bg-primary text-white">
        <h5 class="offcanvas-title">
            <i class="fas fa-file-alt me-2"></i> PageTitles Details
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
            aria-label="Close"></button>
    </div>
    <div class="offcanvas-body px-4">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <h6 class="text-muted text-uppercase mb-1">
                    <i class="fas fa-link me-2 text-primary"></i> Page Name
                </h6>
                <p class="fs-6 fw-semibold" id="view-page-name">Loading...</p>
            </div>
        </div>
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <h6 class="text-muted text-uppercase mb-1">
                    <i class="fas fa-heading me-2 text-primary"></i> Page Title
                </h6>
                <p class="fs-6 fw-semibold" id="view-page-title">Loading...</p>
            </div>
        </div>
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <h6 class="text-muted text-uppercase mb-1">
                    <i class="fas fa-align-left me-2 text-primary"></i> Description
                </h6>
                <p class="fs-6" id="view-page-description">Loading...</p>
            </div>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted text-uppercase mb-1">
                    <i class="fas fa-key me-2 text-primary"></i> Keywords
                </h6>
                <p class="fs-6" id="view-page-keywords">Loading...</p>
            </div>
        </div>
    </div>
</div>

<!-- Offcanvas Script -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.view-btn').forEach(button => {
            button.addEventListener('click', function () {
                const url = this.getAttribute('data-url');
                fetch(url)
                    .then(response => response.json())
                    .then(data => {
                        document.getElementById('view-page-name').textContent = data.name;
                        document.getElementById('view-page-title').textContent = data.title;
                        document.getElementById('view-page-description').textContent = data.description;
                        document.getElementById('view-page-keywords').textContent = data.keywords;
                    })
                    .catch(error => console.error('Error loading data:', error));
            });
        });
    });
</script>
