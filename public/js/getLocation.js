document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('getLocationBtn');
    const locationInput = document.getElementById('location');

    if (!btn || !locationInput) return;

    btn.addEventListener('click', () => {

        if (!navigator.geolocation) {
            alert("Geolocation is not supported by your browser.");
            return;
        }

        navigator.geolocation.getCurrentPosition(success, error);

        function success(position) {
            let lat = position.coords.latitude;
            let lng = position.coords.longitude;

            // Fill lat,lng first
            locationInput.value = `${lat}, ${lng}`;

            // Optional: Convert to address
            fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json`)
                .then(res => res.json())
                .then(data => {
                    if (data.display_name) {
                        locationInput.value = data.display_name;
                    }
                });
        }

        function error() {
            alert("Unable to retrieve your location.");
        }
    });
});
