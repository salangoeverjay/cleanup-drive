@extends('layouts.logged')

@section('title', 'Volunteer Dashboard')
@section('dashboard', 'active')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
/* Card general styling */
.card { border-radius: 12px; box-shadow: 0 6px 18px rgba(0,0,0,0.25); }
.event-map-preview { height: 180px; width: 100%; border-radius: 8px; margin-top: 10px; cursor: pointer; border: 2px solid #e2e8f0; }
.event-map-preview:hover { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
.map-modal-content { height: 500px; width: 100%; border-radius: 8px; }
.view-map-btn { background: #f1f5f9; color: #3b82f6; border: 1px solid #e2e8f0; padding: 4px 10px; border-radius: 6px; font-size: 0.8rem; font-weight: 600; transition: all 0.3s; cursor: pointer; display: inline-block; margin-left: 8px; }
.view-map-btn:hover { background: #3b82f6; color: #fff; border-color: #3b82f6; }
.bi { font-size: 1rem; }
.stat-card h5 { font-weight: 600; font-size: 1.1rem; color: #fff; }
.stat-card h3 { font-weight: 700; font-size: 2rem; color: #fff; }
.chart-container { padding: 20px; }
.dashboard-header { padding: 20px 15px; background: linear-gradient(135deg,#2c2c2c 0%,#1e1e1e 100%); color: #3b82f6; border-radius: 12px; }
.dashboard-greeting { font-weight: 700; font-size: 2rem; }
.text-white-card { color: white !important; }
.container-dashboard { max-width: 1200px; margin: auto; }
.event-list .card { background: linear-gradient(135deg,#2c2c2c 0%,#1e1e1e 100%); box-shadow: 0 6px 18px rgba(0,0,0,0.25); padding: 20px; }
.event-card { 
    background: #ffffff; 
    color: #212529; 
    padding: 16px 20px; 
    border-radius: 10px; 
    margin-bottom: 15px; 
    border-left: 5px solid #3b82f6; 
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    transition: transform 0.2s, box-shadow 0.2s;
}
.event-card:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
.event-card .event-title { font-size: 1.15rem; font-weight: 700; color: #1e293b; margin-bottom: 8px; }
.event-card .event-detail { font-size: 0.9rem; color: #64748b; margin-bottom: 4px; }
.event-card .event-detail i { width: 18px; margin-right: 6px; color: #3b82f6; }
.event-card .event-description { font-size: 0.85rem; color: #475569; margin-top: 8px; padding-top: 8px; border-top: 1px solid #e2e8f0; }
.event-list h5 { color: #3b82f6; font-weight: 700; font-size: 1.25rem; margin-bottom: 15px; }
.event-card .badge { font-size: 0.8rem; font-weight: 500; }
.stat-card a, .stat-card a:hover { text-decoration: none; color: inherit; }
.stat-card-gradient-1 { background: linear-gradient(135deg,#3b82f6 0%,#6c757d 100%); }
.stat-card-gradient-2 { background: linear-gradient(135deg,#3c68b1 0%,#6c757d 100%); }
.stat-card-gradient-3 { background: linear-gradient(135deg,#375a7f 0%,#6c757d 100%); }
.btn-join { 
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); 
    color: #fff; 
    border: none;
    border-radius: 8px; 
    font-weight: 600; 
    padding: 8px 20px; 
    font-size: 0.9rem;
    transition: all 0.3s;
    box-shadow: 0 2px 6px rgba(59,130,246,0.3);
}
.btn-join:hover { 
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); 
    color: #fff; 
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(59,130,246,0.4);
}
/* Enhanced alerts */
.alert { border: none; border-radius: 10px; }
.alert-success { background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); color: #065f46; border-left: 5px solid #10b981; }
.alert-warning { background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); color: #92400e; border-left: 5px solid #f59e0b; }
.alert-danger { background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%); color: #991b1b; border-left: 5px solid #ef4444; }
.alert .alert-heading { font-weight: 700; margin-bottom: 0.5rem; }
.alert hr { opacity: 0.3; }
/* Loading state for join button */
.btn-join:disabled { opacity: 0.6; cursor: not-allowed; }
.spinner-border-sm { width: 1rem; height: 1rem; border-width: 0.15em; }
</style>
@endpush

@section('content')
<div class="container-dashboard p-4">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <div class="d-flex align-items-start">
                <i class="bi bi-check-circle-fill me-3" style="font-size: 1.5rem;"></i>
                <div>
                    <h5 class="alert-heading mb-2">
                        <i class="bi bi-party-popper"></i> Event Joined Successfully!
                    </h5>
                    <p class="mb-1"><strong>{{ session('success') }}</strong></p>
                    @if(session('event_name'))
                        <hr class="my-2">
                        <p class="mb-1"><strong>Event:</strong> {{ session('event_name') }}</p>
                        <p class="mb-1"><strong>Date:</strong> {{ date('F d, Y', strtotime(session('event_date'))) }}</p>
                        <p class="mb-0"><strong>Organized by:</strong> {{ session('organizer_name') }}</p>
                    @endif
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show shadow-sm" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-3" style="font-size: 1.5rem;"></i>
                <div>{{ session('warning') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-x-circle-fill me-3" style="font-size: 1.5rem;"></i>
                <div>{{ session('error') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="dashboard-header mb-4">
        <h1 class="dashboard-greeting">Welcome, {{ $volunteer->usr_name }}!</h1>
    </div>

    <!-- Top Stats -->
    <div class="row g-4 mb-4 text-center">
        <div class="col-md-3">
            <div class="card p-3 stat-card stat-card-gradient-1">
                <h5 class="text-white-card">Total Events Participated</h5>
                <h3 class="text-white-card">{{ $volunteer->totl_evts_partd }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 stat-card stat-card-gradient-2">
                <h5 class="text-white-card">Currently Joined Events</h5>
                <h3 class="text-white-card">{{ $volunteer->evt_curr_joined }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 stat-card stat-card-gradient-3">
                <h5 class="text-white-card">Total Trash Collected (kg)</h5>
                <h3 class="text-white-card">{{ $volunteer->totl_trash_collected_kg }}</h3>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card chart-container">
                <h5 class="text-center mb-3">Monthly Events Participated</h5>
                <canvas id="eventsParticipatedChart"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card chart-container">
                <h5 class="text-center mb-3">Monthly Trash Collected (kg)</h5>
                <canvas id="trashCollectedChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Events Section -->
    <div class="row g-4 event-list">
        <!-- Browse Events -->
        <div class="col-md-6">
            <div class="card mb-3 p-3">
                <h5><i class="bi bi-calendar-event"></i> Browse & Join Events</h5>
                <p class="text-light mb-3">Discover upcoming cleanup events organized by our community partners.</p>
                <a href="{{ route('events.index') }}" class="btn btn-primary btn-lg w-100">
                    <i class="bi bi-search"></i> View All Available Events
                </a>
            </div>
        </div>

        <!-- Joined Events -->
        <div class="col-md-6">
            <div class="card mb-3 p-3">
                <h5><i class="bi bi-check-circle"></i> Your Joined Events</h5>
                @forelse($joinedEvents as $event)
                    <div class="event-card">
                        <div class="event-title">{{ $event->evt_name }}</div>
                        
                        <div class="event-detail">
                            <i class="bi bi-calendar3"></i>
                            <strong>Date:</strong> {{ date('F d, Y', strtotime($event->evt_date)) }}
                            @if($event->end_date)
                                - {{ date('F d, Y', strtotime($event->end_date)) }}
                            @endif
                        </div>
                        
                        <div class="event-detail">
                            <i class="bi bi-person-badge"></i>
                            <strong>Organizer:</strong> {{ $event->organizer->org_name ?? 'N/A' }}
                        </div>
                        
                        @if($event->location)
                            <div class="event-detail">
                                <i class="bi bi-geo-alt"></i>
                                <strong>Location:</strong> {{ $event->location->evt_loctn_name }}
                                @if($event->location->map_details)
                                    <button type="button" class="view-map-btn" 
                                            onclick="showEventMap({{ $event->evt_id }}, '{{ $event->location->map_details }}', '{{ addslashes($event->evt_name) }}', '{{ addslashes($event->location->evt_loctn_name) }}')"
                                            data-bs-toggle="modal" data-bs-target="#mapModal">
                                        <i class="bi bi-map"></i> Map
                                    </button>
                                @endif
                            </div>
                            
                            @if($event->location->map_details)
                                <div class="event-map-preview" id="map-preview-{{ $event->evt_id }}" 
                                     onclick="showEventMap({{ $event->evt_id }}, '{{ $event->location->map_details }}', '{{ addslashes($event->evt_name) }}', '{{ addslashes($event->location->evt_loctn_name) }}')"
                                     data-bs-toggle="modal" data-bs-target="#mapModal">
                                </div>
                            @endif
                        @endif
                        
                        <div class="event-detail">
                            <i class="bi bi-flag"></i>
                            <strong>Status:</strong> 
                            <span class="badge bg-success">
                                <i class="bi bi-check2"></i> Joined
                            </span>
                        </div>
                        
                        @if($event->evt_details)
                            <div class="event-description">
                                <strong>About:</strong> {{ Str::limit($event->evt_details, 150) }}
                            </div>
                        @endif
                        
                        <!-- Report Trash Button -->
                        <div class="mt-3">
                            <a href="{{ route('volunteer.reportTrash', $event->evt_id) }}" class="btn btn-join w-100">
                                <i class="bi bi-trash3"></i> Report Trash Collected
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-light">You haven't joined any events yet. Check out upcoming events!</p>
                @endforelse
            </div>
        </div>
    </div>

</div>

<!-- Map Modal -->
<div class="modal fade" id="mapModal" tabindex="-1" aria-labelledby="mapModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); color: #fff;">
                <h5 class="modal-title" id="mapModalLabel">
                    <i class="bi bi-map-fill"></i> <span id="modalEventName">Event Location</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <strong><i class="bi bi-geo-alt-fill text-primary"></i> <span id="modalLocationName"></span></strong>
                </div>
                <div id="modalMap" class="map-modal-content"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i> Close
                </button>
                <a id="openInGoogleMaps" href="#" target="_blank" class="btn btn-primary">
                    <i class="bi bi-box-arrow-up-right"></i> Open in Google Maps
                </a>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Store map instances
let previewMaps = {};
let modalMap = null;
let currentMarker = null;

// Initialize preview maps for each event
document.addEventListener('DOMContentLoaded', function() {
    @foreach($joinedEvents as $event)
        @if($event->location && $event->location->map_details)
            initPreviewMap({{ $event->evt_id }}, '{{ $event->location->map_details }}');
        @endif
    @endforeach
});

// Initialize small preview map
function initPreviewMap(eventId, coordinates) {
    const mapElement = document.getElementById('map-preview-' + eventId);
    if (!mapElement) return;
    
    const coords = coordinates.split(',').map(c => parseFloat(c.trim()));
    if (coords.length !== 2 || isNaN(coords[0]) || isNaN(coords[1])) return;
    
    const map = L.map(mapElement, {
        center: [coords[0], coords[1]],
        zoom: 13,
        dragging: false,
        touchZoom: false,
        scrollWheelZoom: false,
        doubleClickZoom: false,
        boxZoom: false,
        keyboard: false,
        zoomControl: false
    });
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);
    
    L.marker([coords[0], coords[1]], {
        icon: L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        })
    }).addTo(map);
    
    previewMaps[eventId] = map;
}

// Show full map in modal
function showEventMap(eventId, coordinates, eventName, locationName) {
    const coords = coordinates.split(',').map(c => parseFloat(c.trim()));
    if (coords.length !== 2 || isNaN(coords[0]) || isNaN(coords[1])) {
        alert('Invalid map coordinates');
        return;
    }
    
    // Update modal content
    document.getElementById('modalEventName').textContent = eventName;
    document.getElementById('modalLocationName').textContent = locationName;
    
    // Update Google Maps link
    const googleMapsUrl = `https://www.google.com/maps?q=${coords[0]},${coords[1]}`;
    document.getElementById('openInGoogleMaps').href = googleMapsUrl;
    
    // Wait for modal to be shown before initializing map
    const mapModal = document.getElementById('mapModal');
    mapModal.addEventListener('shown.bs.modal', function initMap() {
        // Remove existing map if any
        if (modalMap) {
            modalMap.remove();
        }
        
        // Create new map
        modalMap = L.map('modalMap').setView([coords[0], coords[1]], 15);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 19
        }).addTo(modalMap);
        
        // Add marker
        currentMarker = L.marker([coords[0], coords[1]], {
            icon: L.icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-blue.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowSize: [41, 41]
            })
        }).addTo(modalMap)
        .bindPopup(`<strong>${eventName}</strong><br>${locationName}`)
        .openPopup();
        
        // Fix map display issue
        setTimeout(() => {
            modalMap.invalidateSize();
        }, 100);
        
        // Remove this listener after first execution
        mapModal.removeEventListener('shown.bs.modal', initMap);
    });
}

// Clean up modal map when closed
document.getElementById('mapModal').addEventListener('hidden.bs.modal', function() {
    if (modalMap) {
        modalMap.remove();
        modalMap = null;
    }
});
</script>
<script>
const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

// Events Participated Chart
new Chart(document.getElementById('eventsParticipatedChart').getContext('2d'), {
    type: 'bar',
    data: {
        labels: months,
        datasets: [{
            label: 'Events Participated',
            data: @json($eventsParticipatedPerMonth),
            backgroundColor: 'rgba(59,130,246,0.7)',
            borderColor: 'rgba(59,130,246,1)',
            borderWidth: 1
        }]
    }
});

// Trash Collected Chart
new Chart(document.getElementById('trashCollectedChart').getContext('2d'), {
    type: 'line',
    data: {
        labels: months,
        datasets: [{
            label: 'Trash Collected (kg)',
            data: @json($trashCollectedPerMonth),
            borderColor: 'rgba(0,123,255,1)',
            backgroundColor: 'rgba(0,123,255,0.25)',
            borderWidth: 2,
            tension: 0.3,
            fill: true
        }]
    }
});

// Join Event Confirmation
document.querySelectorAll('.join-event-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const eventName = this.dataset.eventName;
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalContent = submitBtn.innerHTML;
        
        // Show confirmation dialog
        if (confirm(`Are you sure you want to join "${eventName}"?\n\nYou will be registered as a participant for this cleanup event.`)) {
            // Disable button and show loading
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Joining...';
            
            // Submit form
            this.submit();
        }
    });
});

// Auto-dismiss alerts after 8 seconds
setTimeout(() => {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        const bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
    });
}, 8000);

// Smooth scroll to alerts
@if(session('success') || session('error') || session('warning'))
    window.scrollTo({ top: 0, behavior: 'smooth' });
@endif
</script>
@endpush
