 <!-- Offcanvas -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="viewOffcanvas">
        <div class="offcanvas-header bg-primary text-white">
            <h5 class="offcanvas-title">
                <i class="fas fa-file-alt me-2"></i> Testimonial Details
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>
        <div class="offcanvas-body px-4">

            <!-- Profile Image -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase mb-1">
                        <i class="fas fa-user-circle me-2 text-primary"></i> Profile
                    </h6>
                    <img class="img-fluid rounded" id="profile" src="" width="50px" height="50px"
                        alt="Image">
                </div>
            </div>

            <!-- Date -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase mb-1">
                        <i class="fas fa-calendar me-2 text-primary"></i> Date
                    </h6>
                    <p class="fs-6 fw-semibold" id="testimonial-date">Loading...</p>
                </div>
            </div>

            <!-- Name -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase mb-1">
                        <i class="fas fa-id-badge me-2 text-primary"></i> Name
                    </h6>
                    <p class="fs-6 fw-semibold" id="testimonial-name">Loading...</p>
                </div>
            </div>

            <!-- Student Name -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase mb-1">
                        <i class="fas fa-user-graduate me-2 text-primary"></i> Student Name
                    </h6>
                    <p class="fs-6 fw-semibold" id="testimonial-student-name">Loading...</p>
                </div>
            </div>

            <!-- Country -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase mb-1">
                        <i class="fas fa-globe me-2 text-primary"></i> Country
                    </h6>
                    <p class="fs-6 fw-semibold" id="testimonial-country">Loading...</p>
                </div>
            </div>

            <!-- Content -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase mb-1">
                        <i class="fas fa-comment-dots me-2 text-primary"></i> Content
                    </h6>
                    <p class="fs-6 fw-semibold" id="testimonial-content">Loading...</p>
                </div>
            </div>

            <!-- Photos -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase mb-1">
                        <i class="fas fa-images me-2 text-primary"></i> Photos
                    </h6>
                    <img class="img-fluid rounded" id="view-image" src="" width="100px" height="100px"
                        alt="Image" data-bs-toggle="modal" data-bs-target="#fullImageModal">
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="fullImageModal" tabindex="-1" aria-labelledby="fullImageModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="fullImageModalLabel">Full Image View</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row justify-content-center">
                        <!-- Main Full Image -->
                        <div class="col-12 mb-4">
                            <img id="full-image" class="img-fluid w-100" src="" alt="Full Image">
                        </div>
                    </div>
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

                        // Update the images
                        document.getElementById('view-image').src = baseURL + '/' + data.image_content;
                        document.getElementById('full-image').src = baseURL + '/' + data.image_content;

                        // Add all other data fields to appropriate elements
                        document.getElementById('testimonial-name').textContent = data.name;
                        document.getElementById('testimonial-student-name').textContent = data
                            .student_name;
                        document.getElementById('testimonial-date').textContent = data.date;
                        document.getElementById('testimonial-country').textContent = data.country;
                        document.getElementById('testimonial-content').textContent = data
                            .contents;
                        document.getElementById('profile').src = baseURL + '/' + data.profile;

                        // Handle status
                        document.getElementById('testimonial-status').textContent = data.status;

                        // If you need to display the created_at and updated_at timestamps
                        document.getElementById('testimonial-created-at').textContent = new Date(data
                            .created_at).toLocaleString();
                        document.getElementById('testimonial-updated-at').textContent = new Date(data
                            .updated_at).toLocaleString();
                    })
                    .catch(error => console.error('Error loading data:', error));
            });
        });
    </script>