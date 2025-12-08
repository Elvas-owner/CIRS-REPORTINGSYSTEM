@extends('layouts.guest')

@section('content')
<div class="content-panel p-4">
    <h3 class="mb-4">Submit New Report</h3>

    <form method="POST" action="{{ route('guest.report.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">REPORT TITLE</label>
            <input class="form-control" name="title" value="{{ old('title') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">CATEGORY</label>
            <select name="category" class="form-select">
                <option value="">Select category</option>
                <option value="street-lights">Street Lights</option>
                <option value="roads">Roads & Sidewalks</option>
                <option value="parks">Parks</option>
                <option value="traffic">Traffic Lights</option>
                <option value="drainage">Drainage</option>
                <option value="other">Other</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">PRIORITY</label>
            <select name="priority" class="form-select">
                <option value="">Select priority</option>
                <option value="low">Low</option>
                <option value="medium">Medium</option>
                <option value="high">High</option>
                <option value="emergency">Emergency</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">DESCRIPTION</label>
            <textarea name="description" class="form-control" rows="4" required>{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">LOCATION</label>
            <input class="form-control" id="location" name="location" value="{{ old('location') }}" required>
            <button type="button" id="getLocationBtn" class="btn btn-outline-secondary btn-sm mt-2">Use Current Location</button>
        </div>

        <div class="mb-4">
            <label class="form-label">UPLOAD PHOTO (OPTIONAL)</label>
            <input type="file" id="image-input" name="image" accept="image/*" class="form-control">
        </div>

        <button class="btn btn-primary w-100">Submit Report</button>
    </form>
</div>

<script>
document.getElementById("getLocationBtn").addEventListener("click", function () {
    if (!navigator.geolocation) {
        alert("Geolocation not supported by your browser.");
        return;
    }
    navigator.geolocation.getCurrentPosition(async function (pos) {
        const lat = pos.coords.latitude;
        const lon = pos.coords.longitude;
        // reverse geocode with nominatim
        try {
            const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}`);
            const data = await res.json();
            if (data && data.display_name) {
                document.getElementById("location").value = data.display_name;
            } else {
                document.getElementById("location").value = `${lat}, ${lon}`;
            }
        } catch (e) {
            document.getElementById("location").value = `${lat}, ${lon}`;
        }
    }, function (err) {
        alert("Could not get location: " + err.message);
    });
});
</script>
@endsection
