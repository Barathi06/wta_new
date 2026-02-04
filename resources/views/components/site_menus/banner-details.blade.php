 <!-- Offcanvas -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="viewOffcanvas">
        <div class="offcanvas-header bg-primary text-white">
            <h5 class="offcanvas-title">
                <i class="fas fa-file-alt me-2"></i> Banner Details
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>
        <div class="offcanvas-body px-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase mb-1"><i class="fas fa-image me-2 text-primary"></i> Banner</h6>
                    <!-- Banner Image (Thumbnail) -->
                    <img class="img-fluid rounded" id="view-image" src="" width="100px" height="100px"
                        alt="Banner Image" data-bs-toggle="modal" data-bs-target="#fullImageModal">
                </div>
            </div>
        </div>
    </div>
    <!-- Modal for Full Image View -->
    <div class="modal fade" id="fullImageModal" tabindex="-1" aria-labelledby="fullImageModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="fullImageModalLabel">Full Image View</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="full-image" class="img-fluid" src="" alt="Full Banner Image">
                </div>
            </div>
        </div>
    </div>



     <script>
        document.querySelectorAll('.view-btn').forEach(button => {
            button.addEventListener('click', function() {
                const url = this.getAttribute('data-url');

                fetch(url)
                    .then(response => response.json())
                    .then(data => {
                        const baseURL = window.location.origin;
                        document.getElementById('view-image').src = baseURL + '/' + data.image;
                        document.getElementById('full-image').src = baseURL + '/' + data
                            .image;
                    })
                    .catch(error => console.error('Error loading data:', error));
            });
        });
    </script>