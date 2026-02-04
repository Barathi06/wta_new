 <!-- Offcanvas -->
 <!-- Offcanvas -->
 <div class="offcanvas offcanvas-end" tabindex="-1" id="viewOffcanvas">
     <div class="offcanvas-header bg-primary text-white">
         <h5 class="offcanvas-title">
             <i class="fas fa-file-alt me-2"></i> School Details
         </h5>
         <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
     </div>
     <div class="offcanvas-body px-4">

         <!-- Logo -->
         <div class="card border-0 shadow-sm mb-3">
             <div class="card-body">
                 <h6 class="text-muted text-uppercase mb-1">
                     <i class="fas fa-image me-2 text-primary"></i> Logo
                 </h6>
                 <img class="img-fluid rounded" id="view-image" src="" width="50px" height="50px"
                     alt="Image">
             </div>
         </div>

         <!-- Short Name -->
         <div class="card border-0 shadow-sm mb-3">
             <div class="card-body">
                 <h6 class="text-muted text-uppercase mb-1">
                     <i class="fas fa-font me-2 text-primary"></i> Short Name
                 </h6>
                 <p class="fs-6 fw-semibold" id="short-name">Loading...</p>
             </div>
         </div>

         <!-- School Name -->
         <div class="card border-0 shadow-sm mb-3">
             <div class="card-body">
                 <h6 class="text-muted text-uppercase mb-1">
                     <i class="fas fa-school me-2 text-primary"></i> School Name
                 </h6>
                 <p class="fs-6 fw-semibold" id="school-name">Loading...</p>
             </div>
         </div>

         <!-- Address -->
         <div class="card border-0 shadow-sm mb-3">
             <div class="card-body">
                 <h6 class="text-muted text-uppercase mb-1">
                     <i class="fas fa-map-marked-alt me-2 text-primary"></i> Address
                 </h6>
                 <p class="fs-6 fw-semibold" id="address">Loading...</p>
             </div>
         </div>

         <!-- Phone Number -->
         <div class="card border-0 shadow-sm mb-3">
             <div class="card-body">
                 <h6 class="text-muted text-uppercase mb-1">
                     <i class="fas fa-phone me-2 text-primary"></i> Phone Number
                 </h6>
                 <p class="fs-6 fw-semibold" id="phone-no">Loading...</p>
             </div>
         </div>

         <!-- Email ID -->
         <div class="card border-0 shadow-sm mb-3">
             <div class="card-body">
                 <h6 class="text-muted text-uppercase mb-1">
                     <i class="fas fa-envelope-open me-2 text-primary"></i> Email ID
                 </h6>
                 <p class="fs-6 fw-semibold" id="email">Loading...</p>
             </div>
         </div>

         <!-- Alternative Email ID -->
         <div class="card border-0 shadow-sm mb-3">
             <div class="card-body">
                 <h6 class="text-muted text-uppercase mb-1">
                     <i class="fas fa-at me-2 text-primary"></i> Alternative Email ID
                 </h6>
                 <p class="fs-6 fw-semibold" id="alter-email">Loading...</p>
             </div>
         </div>

         <!-- About -->
         <div class="card border-0 shadow-sm mb-3">
             <div class="card-body">
                 <h6 class="text-muted text-uppercase mb-1">
                     <i class="fas fa-align-left me-2 text-primary"></i> About
                 </h6>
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
                     document.getElementById('view-image').src = baseURL + '/' + data.logo;

                     // Add all other data fields to appropriate elements
                     document.getElementById('short-name').textContent = data.short_name;
                     document.getElementById('school-name').textContent = data.school_name;
                     document.getElementById('address').textContent = data.address;
                     document.getElementById('phone-no').textContent = data.phone_no;
                     document.getElementById('email').textContent = data.email;
                     document.getElementById('alter-email').textContent = data.alter_email;
                     document.getElementById('about').textContent = data.about;
                 })
                 .catch(error => console.error('Error loading data:', error));
         });
     });
 </script>
