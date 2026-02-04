 <!-- Offcanvas -->
<!-- Offcanvas -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="viewOffcanvas">
    <div class="offcanvas-header bg-primary text-white">
        <h5 class="offcanvas-title">
            <i class="fas fa-file-alt me-2"></i> User Details
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body px-4">

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <h6 class="text-muted text-uppercase mb-1"><i class="fas fa-user-circle me-2 text-primary"></i> Profile</h6>
                <img class="img-fluid rounded" id="view-image" src="" width="50px" height="50px" alt="Image">
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <h6 class="text-muted text-uppercase mb-1"><i class="fas fa-user me-2 text-primary"></i> User Name</h6>
                <p class="fs-6 fw-semibold" id="name">Loading...</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <h6 class="text-muted text-uppercase mb-1"><i class="fas fa-calendar-alt me-2 text-primary"></i> DOB</h6>
                <p class="fs-6 fw-semibold" id="dob">Loading...</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <h6 class="text-muted text-uppercase mb-1"><i class="fas fa-venus-mars me-2 text-primary"></i> Gender</h6>
                <p class="fs-6 fw-semibold" id="gender">Loading...</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <h6 class="text-muted text-uppercase mb-1"><i class="fas fa-envelope me-2 text-primary"></i> Email</h6>
                <p class="fs-6 fw-semibold" id="email">Loading...</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <h6 class="text-muted text-uppercase mb-1"><i class="fas fa-map-marker-alt me-2 text-primary"></i> Address</h6>
                <p class="fs-6 fw-semibold" id="address">Loading...</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <h6 class="text-muted text-uppercase mb-1"><i class="fas fa-graduation-cap me-2 text-primary"></i> Education</h6>
                <p class="fs-6 fw-semibold" id="education">Loading...</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <h6 class="text-muted text-uppercase mb-1"><i class="fas fa-certificate me-2 text-primary"></i> Degree</h6>
                <p class="fs-6 fw-semibold" id="degree">Loading...</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <h6 class="text-muted text-uppercase mb-1"><i class="fas fa-phone me-2 text-primary"></i> Phone Number</h6>
                <p class="fs-6 fw-semibold" id="phone_no">Loading...</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <h6 class="text-muted text-uppercase mb-1"><i class="fas fa-user me-2 text-primary"></i> Role</h6>
                <p class="fs-6 fw-semibold" id="role">Loading...</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <h6 class="text-muted text-uppercase mb-1"><i class="fas fa-id-card me-2 text-primary"></i> Personal ID</h6>
                <p class="fs-6 fw-semibold" id="personal_id">Loading...</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <h6 class="text-muted text-uppercase mb-1"><i class="fas fa-info-circle me-2 text-primary"></i> About</h6>
                <p class="fs-6 fw-semibold" id="about">Loading...</p>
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
                     document.getElementById('view-image').src = baseURL + '/' + data.profile;

                     // Add all other data fields to appropriate elements
                     document.getElementById('name').textContent = data.name;
                     document.getElementById('dob').textContent = data.dob;
                     document.getElementById('gender').textContent = data.gender;
                     document.getElementById('email').textContent = data.email;
                     document.getElementById('address').textContent = data.address;
                     document.getElementById('education').textContent = data.education;
                     document.getElementById('degree').textContent = data.degree;
                     document.getElementById('phone_no').textContent = data.phone_no;
                     document.getElementById('role').textContent = data.role;

                     document.getElementById('personal_id').textContent = data.personal_id;
                     document.getElementById('about').textContent = data.about;
                 })
                 .catch(error => console.error('Error loading data:', error));
         });
     });
 </script>
