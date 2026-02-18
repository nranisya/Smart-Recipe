// js/profile.js

document.addEventListener('DOMContentLoaded', function () {
    const btnLocation = document.getElementById('btnLocation');
    const output = document.getElementById('locationResult');

    if (!btnLocation || !output) {
        // Elements not found; safely exit (e.g., if script loaded on another page)
        return;
    }

 // FIXED: Apply saved theme from localStorage
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.body.className = savedTheme === 'dark' ? 'dark' : '';
    
    // Theme toggle button 
    const themeBtn = document.createElement('button');
    themeBtn.innerHTML = '<i class="fa fa-moon"></i>';
    themeBtn.className = 'absolute top-4 right-4 text-white hover:text-gray-200';
    themeBtn.onclick = function() {
        const newTheme = savedTheme === 'light' ? 'dark' : 'light';
        RecipeStorage.setTheme(newTheme);
    };
    document.querySelector('.bg-orange-500').appendChild(themeBtn);



    btnLocation.addEventListener('click', function () {
        if (!navigator.geolocation) {
            output.textContent = 'Geolocation is not supported by this browser.';
            return;
        }

        output.textContent = 'Getting your location...';

        navigator.geolocation.getCurrentPosition(
            function (position) {
                const lat = position.coords.latitude.toFixed(5);
                const lon = position.coords.longitude.toFixed(5);
                output.textContent = 'Latitude: ' + lat + ', Longitude: ' + lon;
            },
            function (error) {
                switch (error.code) {
                    case error.PERMISSION_DENIED:
                        output.textContent = 'Permission denied. Please allow location access.';
                        break;
                    case error.POSITION_UNAVAILABLE:
                        output.textContent = 'Location information is unavailable.';
                        break;
                    case error.TIMEOUT:
                        output.textContent = 'The request to get user location timed out.';
                        break;
                    default:
                        output.textContent = 'An unknown error occurred while getting location.';
                }
            }
        );
    });
});
