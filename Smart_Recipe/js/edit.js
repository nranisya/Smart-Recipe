$(document).ready(function () {
    console.log('EDIT JS ACTIVE');

    // Live preview when user selects a new image
    $('#photoInput').on('change', function (e) {
        console.log('photoInput changed');
        const file = e.target.files[0];
        const img  = document.getElementById('currentImage');

        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (ev) {
            img.src = ev.target.result;
            img.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    });

    // Submit form + file to PHP using FormData
    $('#editForm').on('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this); // includes file

        $.ajax({
            type: 'POST',
            url: 'update_logic.php',
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                alert(res || 'Update Successful!');
                window.location.href = 'list.php';
            },
            error: function () {
                alert('Error updating recipe.');
            }
        });
    });

     // FIXED: Log recent tracking (already called from PHP inline script)
    console.log('Recent tracking initialized via localStorage');
    
});
