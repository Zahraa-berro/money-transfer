@extends('layouts.user')

@section('page-title', 'Apply for Agency')

@section('page-content')
<style>
  .apply-container {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    align-items: flex-start;
  }

  .apply-form {
    flex: 2;
    background: #fff;
    border-radius: 12px;
    padding: 32px 36px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
  }

  .apply-form h2 {
    font-size: 22px;
    font-weight: 700;
    color: #111827;
    margin-bottom: 28px;
    border-bottom: 1px solid #e5e7eb;
    padding-bottom: 10px;
  }

  .form-group {
    margin-bottom: 20px;
  }

  .apply-form label {
    display: block;
    font-weight: 600;
    color: #374151;
    margin-bottom: 6px;
    font-size: 14px;
  }

  .apply-form input {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 15px;
    color: #111827;
    background: #f9fafb;
    transition: all 0.2s ease;
  }

  .apply-form input:focus {
    outline: none;
    border-color: #2563eb;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
  }

  .apply-form button {
    background: #2563eb;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 14px;
    font-weight: 600;
    font-size: 15px;
    cursor: pointer;
    transition: background 0.2s;
    width: 100%;
    margin-top: 10px;
  }

  .apply-form button:hover {
    background: #1d4ed8;
  }

  .summary-box {
    flex: 1;
    background: #fff;
    border-radius: 12px;
    padding: 30px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
  }

  .summary-box h3 {
    font-size: 18px;
    font-weight: 700;
    color: #111827;
    margin-bottom: 15px;
  }

  .summary-box p {
    margin: 10px 0;
    font-size: 15px;
    color: #374151;
    line-height: 1.6;
  }

  .summary-note {
    font-size: 13px;
    color: #6b7280;
    margin-top: 18px;
    border-top: 1px solid #e5e7eb;
    padding-top: 12px;
  }

  .alert {
    padding: 12px 15px;
    border-radius: 8px;
    margin-bottom: 18px;
    font-size: 14px;
    font-weight: 500;
  }

  .alert-success {
    background: #d1fae5;
    color: #065f46;
    border-left: 4px solid #10b981;
  }

  .alert-error {
    background: #fee2e2;
    color: #991b1b;
    border-left: 4px solid #ef4444;
  }

  .toast {
    position: fixed;
    top: 20px;
    right: 20px;
    background: #dc2626;
    color: #fff;
    padding: 12px 16px;
    border-radius: 6px;
    font-size: 14px;
    opacity: 0;
    transform: translateY(-10px);
    transition: all 0.3s ease;
    z-index: 9999;
  }
  .toast.show {
    opacity: 1;
    transform: translateY(0);
  }
  .toast.success {
    background: #16a34a;
  }
  .time-row {
    display: flex;
    gap: 100px;
  }
</style>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<div class="apply-container">

  <div class="apply-form">
    <h2>Apply to Become an Agent</h2>

    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
      <div class="alert alert-error">{{ session('error') }}</div>
    @endif

<form method="POST" action="{{ route('agent.store') }}" id="agentForm" novalidate>
  @csrf

  <div class="form-group">
    <label for="store_name">Store Name</label>
    <input
      type="text"
      name="store_name"
      id="store_name"
      value="{{ old('store_name', $existingRequest->store_name ?? '') }}"
      required>
  </div>

  <div class="time-row">
    <div class="form-group" style="flex:1;">
        <label for="opening_time">Opening Time</label>
        <input
            type="time"
            name="opening_time"
            id="opening_time"
            value="{{ old('opening_time', $existingRequest->opening_time ?? '') }}"
            required>
    </div>

    <div class="form-group" style="flex:1;">
        <label for="closing_time">Closing Time</label>
        <input
            type="time"
            name="closing_time"
            id="closing_time"
            value="{{ old('closing_time', $existingRequest->closing_time ?? '') }}"
            required>
    </div>
  </div>

  <div class="form-group">
    <label for="commission_rate">Commission Rate (%)</label>
    <input
      type="number"
      step="0.01"
      name="commission_rate"
      id="commission_rate"
      value="{{ old('commission_rate', $existingRequest->commission_rate ?? '') }}">
  </div>

  <div class="form-group">
    <label>Store Location</label>
    <div id="applyMap"
         style="height: 320px; border-radius: 10px; border: 2px solid #2563eb; margin-bottom: 10px;"></div>
  </div>

  <input type="hidden" name="location_lat" id="location_lat"
       value="{{ old('location_lat', $existingRequest->location->location_lat ?? '') }}">

  <input type="hidden" name="location_lng" id="location_lng"
       value="{{ old('location_lng', $existingRequest->location->location_lng ?? '') }}">

  <button type="submit">Submit Application</button>
</form>

  </div>

  <div class="summary-box">
    <h3>Application Summary</h3>

    @php
      $summary = session('summary') ?? (
          isset($existingRequest) ? [
              'store_name'      => $existingRequest->store_name,
              'opening_time'    => $existingRequest->opening_time,
              'closing_time'    => $existingRequest->closing_time,
              'commission_rate' => $existingRequest->commission_rate,
              'location_lat'    => $existingRequest->location?->location_lat,
              'location_lng'    => $existingRequest->location?->location_lng,
          ] : []
      );
    @endphp

    <p><strong>Store Name:</strong><br> {{ $summary['store_name'] ?? '—' }}</p>
    <p><strong>Working Hours:</strong><br>
      {{ isset($summary['opening_time']) && isset($summary['closing_time'])
          ? date('h:i A', strtotime($summary['opening_time'])) . ' - ' . date('h:i A', strtotime($summary['closing_time']))
          : '—' }}
    </p>
    <p><strong>Commission Rate:</strong><br> {{ $summary['commission_rate'] ?? '—' }}</p>
    <p><strong>Latitude:</strong><br> 
      <span id="summary_lat">{{ old('location_lat', $existingRequest->location->location_lat ?? '—') }}</span>
    </p>
    <p><strong>Longitude:</strong><br> 
      <span id="summary_lng">{{ old('location_lng', $existingRequest->location->location_lng ?? '—') }}</span>
    </p>

    <p class="summary-note">
      After submission, your application will be reviewed by the admin team.
    </p>
  </div>
</div>

<script>
  function showToast(message, type = "error") {
    const toast = document.createElement("div");
    toast.className = `toast ${type}`;
    toast.textContent = message;
    document.body.appendChild(toast);

    setTimeout(() => toast.classList.add("show"), 100);
    setTimeout(() => {
      toast.classList.remove("show");
      setTimeout(() => toast.remove(), 400);
    }, 3000);
  }

  document.getElementById('agentForm').addEventListener('submit', function(e) {
    const start = document.getElementById('opening_time').value;
    const end = document.getElementById('closing_time').value;

    if (start && end && start >= end) {
      e.preventDefault();
      showToast("Closing time must be after opening time.");
      return false;
    }
  });

  document.addEventListener('DOMContentLoaded', function () {

      let defaultLat = {{ $existingRequest->location->location_lat ?? 33.8938 }};
      let defaultLng = {{ $existingRequest->location->location_lng ?? 35.5018 }};

      const map = L.map('applyMap').setView([defaultLat, defaultLng], 13);

      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          attribution: '&copy; OpenStreetMap contributors'
      }).addTo(map);

      let marker = null;

      @if(isset($existingRequest) && $existingRequest->location)
          marker = L.marker([defaultLat, defaultLng]).addTo(map);
      @endif

      map.on('click', function (e) {
          const lat = e.latlng.lat.toFixed(6);
          const lng = e.latlng.lng.toFixed(6);

          if (marker) map.removeLayer(marker);

          marker = L.marker([lat, lng]).addTo(map);

          document.getElementById('location_lat').value = lat;
          document.getElementById('location_lng').value = lng;

          document.getElementById('summary_lat').textContent = lat;
          document.getElementById('summary_lng').textContent = lng;
      });
  });

</script>
@endsection
