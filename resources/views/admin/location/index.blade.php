@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Driver Location Map</h5>
        </div>
        <div class="card-body p-0">
            <div id="map" class="map-container"></div>
        </div>
    </div>
</div>

<!-- Leaflet CSS & JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<style>
    .map-container {
        height: 500px;
        width: 100%;
        border-radius: 8px;
    }
</style>

<script>
    var map = L.map('map').setView([20.5937, 78.9629], 5); // Center India

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    var motorcycleIcon = L.icon({
        iconUrl: '{{ asset('images/bike.png') }}',
        iconSize: [30, 30],
        iconAnchor: [20, 40],
        popupAnchor: [0, -35]
    });

    var markers = {}; // Store markers by driver ID

    // Initial load
    var driverLocations = @json($driverLocations);
    driverLocations.forEach(driver => {
        var marker = L.marker([driver.latitude, driver.longitude], { icon: motorcycleIcon })
            .addTo(map)
            .bindPopup(`<b>${driver.name}</b><br>ID: ${driver.id}`);
        markers[driver.id] = marker;
    });

    if (Object.keys(markers).length > 0) {
        var group = new L.featureGroup(Object.values(markers));
        map.fitBounds(group.getBounds());
    }

    // Fetch latest driver locations every 5 seconds
    setInterval(function () {
        fetch('{{ route("admin.driver.locations.data") }}') // AJAX route
            .then(response => response.json())
            .then(data => {
                data.forEach(driver => {
                    if (markers[driver.id]) {
                        // Move existing marker
                        markers[driver.id].setLatLng([driver.latitude, driver.longitude]);
                    } else {
                        // Add new driver
                        var marker = L.marker([driver.latitude, driver.longitude], { icon: motorcycleIcon })
                            .addTo(map)
                            .bindPopup(`<b>${driver.name}</b><br>ID: ${driver.id}`);
                        markers[driver.id] = marker;
                    }
                });
            })
            .catch(err => console.error('Error fetching driver locations:', err));
    }, 5000);
</script>
@endsection
