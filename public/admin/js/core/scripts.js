   document.addEventListener('DOMContentLoaded', () => { alert(1);
    document.getElementById('changeImageBtn').addEventListener('click', () => {
        const fileInput = document.createElement('input');
        fileInput.type = 'file';
        fileInput.name = 'profileImage';
        fileInput.accept = 'image/*';
        fileInput.onchange = () => {
            const formData = new FormData();
            formData.append('profileImage', fileInput.files[0]);

            fetch('profile-save.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(result => {
                if (result.status === 'success') {
                    document.getElementById('profileImage').src = result.imagePath;
                } else {
                    alert(result.message);
                }
            })
            .catch(error => console.error('Error:', error));
        };
        fileInput.click();
    });
});



        document.getElementById('changePasswordForm').addEventListener('submit', (e) => {
        e.preventDefault();
        const currentPassword = document.getElementById('currentPassword').value;
        const newPassword = document.getElementById('newPassword').value;
        const confirmPassword = document.getElementById('confirmPassword').value;

        const formData = new FormData();
        formData.append('currentPassword', currentPassword);
        formData.append('newPassword', newPassword);
        formData.append('confirmPassword', confirmPassword);

        fetch('profile-save.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json()) // Expecting JSON response
        .then(result => {
            alert(result.message); // Show only the message
        })
        .catch(error => console.error('Error:', error));
       });

       $(document).ready(function () {
         const currentPath = window.location.pathname.split("/").pop(); // Get the current page name
     
         // Iterate through all navigation links
         $(".nav-item a").each(function () {
           const hrefPath = $(this).attr("href").split("/").pop(); // Get the href path
     
           if (hrefPath === currentPath) {
             // Add 'active' class to the parent .nav-item of the matched link
             $(this).closest(".sub-nav").addClass("active");
     
             // Expand all parent dropdowns for the active link
             $(this).closest(".collapse").addClass("show");
             $(this).parents(".collapse").addClass("show");
     
             // Ensure parent .nav-item is also marked active for the dropdown hierarchy
             $(this).parents(".nav-item").addClass("active");
     
             // Handle caret (dropdown arrow) visual state
             // $(this).closest(".sub-nav").find(".caret").addClass("active");
           }
         });
     
         // Prevent dropdown links from conflicting with actual navigation
         $(".nav-item > a[data-bs-toggle='collapse']").on("click", function (e) {
           e.preventDefault(); // Prevent default behavior of dropdown toggler links
         });
       });