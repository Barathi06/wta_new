 <!-- Offcanvas -->
 <div class="offcanvas offcanvas-end" tabindex="-1" id="viewOffcanvas">
     <div class="offcanvas-header bg-primary text-white">
         <h5 class="offcanvas-title">
             <i class="fas fa-file-alt me-2"></i> Submenu Details
         </h5>
         <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
     </div>
     <div class="offcanvas-body px-4">

         <div class="card border-0 shadow-sm mb-3">
             <div class="card-body">
                 <h6 class="text-muted text-uppercase mb-1">
                     <i class="fas fa-list-ul me-2 text-primary"></i> Submenu Name
                 </h6>
                 <p class="fs-6 fw-semibold" id="submenu-name">Loading...</p>
             </div>
         </div>

         <div class="card border-0 shadow-sm mb-3">
             <div class="card-body">
                 <h6 class="text-muted text-uppercase mb-1">
                     <i class="fas fa-layer-group me-2 text-primary"></i> Mainmenu Name
                 </h6>
                 <p class="fs-6 fw-semibold" id="submenu-mainmenu-name">Loading...</p>
             </div>
         </div>

         <div class="card border-0 shadow-sm mb-3">
             <div class="card-body">
                 <h6 class="text-muted text-uppercase mb-1">
                     <i class="fas fa-image me-2 text-primary"></i> Image
                 </h6>
                 <img class="img-fluid rounded" id="view-image" src="" width="50px" height="50px"
                     alt="Banner Image" data-bs-toggle="modal" data-bs-target="#fullImageModal">
             </div>
         </div>



     </div>
 </div>

 <div class="modal fade" id="fullImageModal" tabindex="-1" aria-labelledby="fullImageModalLabel" aria-hidden="true">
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
                         <img id="full-image" class="img-fluid w-25" src="" alt="Full Menu Image">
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
                     document.getElementById('submenu-name').textContent = data.name;
                     document.getElementById('submenu-mainmenu-name').textContent = data
                         .mainmenu_name;
                     // Handle status
                     document.getElementById('submenu-status').textContent = data.status;

                     // If you need to display the created_at and updated_at timestamps
                     document.getElementById('submenu-created-at').textContent = new Date(data
                         .created_at).toLocaleString();
                     document.getElementById('submenu-updated-at').textContent = new Date(data
                         .updated_at).toLocaleString();
                 })
                 .catch(error => console.error('Error loading data:', error));
         });
     });
 </script>
