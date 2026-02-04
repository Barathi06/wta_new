 <!-- Offcanvas -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="viewOffcanvas">
        <div class="offcanvas-header bg-primary text-white">
            <h5 class="offcanvas-title">
                <i class="fas fa-file-alt me-2"></i> Event Details
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>
        <div class="offcanvas-body px-4">

            <!-- Event Date, Time, Place, and Status -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase mb-1"><i class="fas fa-calendar me-2 text-primary"></i> Event
                        Date</h6>
                    <p class="fs-6 fw-semibold" id="event-date">Loading...</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase mb-1"><i class="fas fa-clock me-2 text-primary"></i> Event Time
                    </h6>
                    <p class="fs-6 fw-semibold" id="event-time">Loading...</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase mb-1"><i class="fas fa-map-marker-alt me-2 text-primary"></i>
                        Event Place</h6>
                    <p class="fs-6 fw-semibold" id="event-place">Loading...</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase mb-1"><i class="fas fa-heading me-2 text-primary"></i>
                        Event Heading</h6>
                    <p class="fs-6 fw-semibold" id="event-heading">Loading...</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase mb-1"><i class="fas  fa-align-left me-2 text-primary"></i>
                        Event Description</h6>
                    <p class="fs-6 fw-semibold" id="event-description">Loading...</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase mb-1"><i class="fas fa-users me-2 text-primary"></i>
                        Event Participants</h6>
                    <p class="fs-6 fw-semibold" id="event-participants">Loading...</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase mb-1"><i class="fas fa-image me-2 text-primary"></i> Photos</h6>
                    <!-- Banner Image (Thumbnail) -->
                    <img class="img-fluid rounded" id="view-image" src="" width="100px" height="100px"
                        alt="Banner Image" data-bs-toggle="modal" data-bs-target="#fullImageModal">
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
                            <img id="full-image" class="img-fluid w-100" src="" alt="Full Banner Image">
                        </div>
                        <!-- Additional Photos in a Grid Layout -->
                        <div class="col-6 col-md-3 mb-3">
                            <img id="full-photo1" class="img-fluid w-100" src="" alt="Full Banner Image">
                        </div>
                        <div class="col-6 col-md-3 mb-3">
                            <img id="full-photo2" class="img-fluid w-100" src="" alt="Full Banner Image">
                        </div>
                        <div class="col-6 col-md-3 mb-3">
                            <img id="full-photo3" class="img-fluid w-100" src="" alt="Full Banner Image">
                        </div>
                        <div class="col-6 col-md-3 mb-3">
                            <img id="full-photo4" class="img-fluid w-100" src="" alt="Full Banner Image">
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
                        document.getElementById('view-image').src = baseURL + '/' + data.image;
                        document.getElementById('full-image').src = baseURL + '/' + data.image;

                        // Add all other data fields to appropriate elements
                        document.getElementById('event-date').textContent = data.date;
                        document.getElementById('event-time').textContent = data.time;
                        document.getElementById('event-place').textContent = data.place;
                        document.getElementById('event-heading').textContent = data.heading;
                        document.getElementById('event-description').textContent = data.description;
                        document.getElementById('event-participants').textContent = data.participants;

                        // You can also handle multiple photos if needed
                        // document.getElementById('photo1').src = baseURL + '/' + data.photo1;
                        document.getElementById('full-photo1').src = baseURL + '/' + data.photo1;
                        // document.getElementById('photo2').src = baseURL + '/' + data.photo2;
                        document.getElementById('full-photo2').src = baseURL + '/' + data.photo2;
                        // document.getElementById('photo3').src = baseURL + '/' + data.photo3;
                        document.getElementById('full-photo3').src = baseURL + '/' + data.photo3;
                        // document.getElementById('photo4').src = baseURL + '/' + data.photo4;
                        document.getElementById('full-photo4').src = baseURL + '/' + data.photo4;

                        // Handle status
                        document.getElementById('event-status').textContent = data.status;

                        // If you need to display the created_at and updated_at timestamps
                        document.getElementById('event-created-at').textContent = new Date(data
                            .created_at).toLocaleString();
                        document.getElementById('event-updated-at').textContent = new Date(data
                            .updated_at).toLocaleString();
                    })
                    .catch(error => console.error('Error loading data:', error));
            });
        });
    </script>