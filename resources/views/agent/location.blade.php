@extends('layouts.agent')

@section('title', 'My Location')
@section('header', 'My Location')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Map Section -->
    <div class="stat-card p-6 rounded-2xl">
        <h2 class="text-xl font-semibold mb-4">Store Location</h2>
        <div id="map" class="w-full h-96 rounded-xl bg-gray-800 border-2 border-purple-700"></div>
        <p class="text-gray-400 text-sm mt-3">Click on the map to set your store location</p>
    </div>

    <!-- Location Details Form -->
    <div class="stat-card p-6 rounded-2xl">
        <h2 class="text-xl font-semibold mb-4">Location Details</h2>
        
        @if(session('success'))
            <div class="bg-green-600 text-white p-3 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-600 text-white p-3 rounded-lg mb-4">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('agent.location.update') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label class="block text-gray-300 text-sm font-medium mb-2">Store Name</label>
                <input type="text" 
                       name="store_name" 
                       id="storeName"
                       value="{{ old('store_name', $agent->store_name ?? '') }}"
                       class="w-full bg-gray-800 border border-purple-700 rounded-xl py-3 px-4 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500"
                       placeholder="Enter your store name"
                       required>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">Latitude</label>
                    <input type="text" 
                           name="latitude" 
                           id="latitude"
                           value="{{ old('latitude', $location->location_lat ?? '') }}"
                           readonly
                           class="w-full bg-gray-800 border border-purple-700 rounded-xl py-3 px-4 text-gray-300 cursor-not-allowed"
                           placeholder="Click on map"
                           required>
                </div>
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">Longitude</label>
                    <input type="text" 
                           name="longitude" 
                           id="longitude"
                           value="{{ old('longitude', $location->location_lng ?? '') }}"
                           readonly
                           class="w-full bg-gray-800 border border-purple-700 rounded-xl py-3 px-4 text-gray-300 cursor-not-allowed"
                           placeholder="Click on map"
                           required>
                </div>
            </div>

            <div class="mb-4 p-3 bg-purple-900/30 rounded-lg">
                <p class="text-sm text-gray-300">
                    <span class="font-semibold">Current Location:</span>
                    <span id="locationDisplay" class="text-purple-300">
                        @if($location)
                            Lat: {{ number_format($location->location_lat, 6) }}, Lng: {{ number_format($location->location_lng, 6) }}
                        @else
                            Not set
                        @endif
                    </span>
                </p>
            </div>

            <button type="submit" 
                    id="saveButton"
                    class="w-full bg-purple-600 hover:bg-purple-700 text-white py-3 px-4 rounded-xl font-semibold transition duration-200">
                Save Location
            </button>
        </form>
    </div>
</div>

<!-- Include Leaflet CSS and JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
    #map { 
        height: 384px; 
    }
    .leaflet-container {
        background: #1a0933;
    }
    .leaflet-popup-content {
        color: #000;
    }
</style>

<script>
    // Initialize map when the page loads
    document.addEventListener('DOMContentLoaded', function() {
        // Default coordinates (New York)
        let defaultLat = {{ $location->location_lat ?? '40.7128' }};
        let defaultLng = {{ $location->location_lng ?? '-74.0060' }};
        
        // Initialize the map
        const map = L.map('map').setView([defaultLat, defaultLng], 13);
        
        // Add tile layer (the actual map)
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);
        
        let marker = null;
        
        // If location exists, add marker
        @if($location)
            marker = L.marker([defaultLat, defaultLng])
                .addTo(map)
                .bindPopup('Your Store: {{ $agent->store_name }}')
                .openPopup();
        @endif
        
        // Handle map clicks
        map.on('click', function(e) {
            const lat = e.latlng.lat;
            const lng = e.latlng.lng;
            
            // Remove existing marker
            if (marker) {
                map.removeLayer(marker);
            }
            
            // Add new marker
            marker = L.marker([lat, lng])
                .addTo(map)
                .bindPopup('Your Store Location')
                .openPopup();
            
            // Update form fields
            document.getElementById('latitude').value = lat.toFixed(6);
            document.getElementById('longitude').value = lng.toFixed(6);
            // document.getElementById('locationDisplay').textContent = 
            //     `Lat: ${lat.toFixed(6)}, Lng: ${lng.toFixed(6)}`;
                
            // Enable save button
            document.getElementById('saveButton').disabled = false;
        });
        
        // Set initial button state
        document.getElementById('saveButton').disabled = {{ $location ? 'false' : 'true' }};
    });
</script>
@endsection