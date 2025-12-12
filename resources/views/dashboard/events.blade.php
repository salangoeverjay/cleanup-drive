@extends('layouts.logged')

@section('title', 'Upcoming Events')
@section('events', 'active')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
body { background: #1a1a1a; scroll-behavior: smooth; }
.hero-section { padding: 60px 20px 40px; text-align:center; color: #fff; background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); }
.hero-content h1 { font-size: 2.8rem; font-weight: 800; color: #fff; margin-bottom: 15px; }
.hero-content p { font-size: 1.2rem; color: #e0e7ff; }
.event-map-preview { height: 200px; width: 100%; border-radius: 8px; margin-top: 12px; cursor: pointer; border: 2px solid #e2e8f0; }
.event-map-preview:hover { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
.map-modal-content { height: 500px; width: 100%; border-radius: 8px; }
.view-map-btn { background: #f1f5f9; color: #3b82f6; border: 1px solid #e2e8f0; padding: 6px 12px; border-radius: 6px; font-size: 0.85rem; font-weight: 600; transition: all 0.3s; cursor: pointer; }
.view-map-btn:hover { background: #3b82f6; color: #fff; border-color: #3b82f6; }
.container-events { max-width: 1400px; margin: 40px auto; padding: 0 20px; }
.event-card { 
    background: #ffffff; 
    color: #212529; 
    padding: 20px; 
    border-radius: 12px; 
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transition: transform 0.3s, box-shadow 0.3s;
    height: 100%;
    display: flex;
    flex-direction: column;
}
.event-card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(59,130,246,0.3); }
.event-title { font-size: 1.3rem; font-weight: 700; color: #1e293b; margin-bottom: 12px; }
.event-detail { font-size: 0.95rem; color: #64748b; margin-bottom: 8px; display: flex; align-items: start; }
.event-detail i { width: 24px; margin-right: 8px; color: #3b82f6; flex-shrink: 0; margin-top: 2px; }
.event-description { font-size: 0.9rem; color: #475569; margin-top: 12px; padding-top: 12px; border-top: 1px solid #e2e8f0; flex-grow: 1; }
.btn-join { 
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); 
    color: #fff; 
    border: none;
    border-radius: 8px; 
    font-weight: 600; 
    padding: 10px 20px; 
    font-size: 0.95rem;
    transition: all 0.3s;
    box-shadow: 0 2px 6px rgba(59,130,246,0.3);
    width: 100%;
    margin-top: 15px;
}
.btn-join:hover { 
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); 
    color: #fff; 
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(59,130,246,0.4);
}
.btn-join:disabled { opacity: 0.6; cursor: not-allowed; }
.badge { font-size: 0.85rem; font-weight: 600; padding: 6px 12px; }
.alert { border: none; border-radius: 10px; }
.alert-success { background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); color: #065f46; border-left: 5px solid #10b981; }
.alert-warning { background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); color: #92400e; border-left: 5px solid #f59e0b; }
.alert-danger { background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%); color: #991b1b; border-left: 5px solid #ef4444; }
.search-box { max-width: 350px; border-radius: 8px; border: 2px solid #e2e8f0; padding: 10px 15px; }
.search-box:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
.section-header { color: #fff; margin-bottom: 30px; }
.spinner-border-sm { width: 1rem; height: 1rem; border-width: 0.15em; }
</style>
@endpush

@section('content')

<!-- Hero -->
<section class="hero-section">
    <div class="hero-content">
        <h1><i class="bi bi-calendar-check"></i> Upcoming Cleanup Events</h1>
        <p>Join community-driven cleanup initiatives and make a positive environmental impact!</p>
    </div>
</section>

<!-- Alerts -->
<div class="container-events">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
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
        <div class="alert alert-warning alert-dismissible fade show shadow-sm mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-3" style="font-size: 1.5rem;"></i>
                <div>{{ session('warning') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-x-circle-fill me-3" style="font-size: 1.5rem;"></i>
                <div>{{ session('error') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
</div>

<!-- Events List -->
<div class="container-events">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <h2 class="section-header mb-0">
            <i class="bi bi-calendar-event"></i> Available Events 
            <span class="badge bg-primary">{{ $upcomingEvents->count() }}</span>
        </h2>
        <input type="text" id="searchInput" class="form-control search-box" placeholder="🔍 Search events..." onkeyup="filterEvents()">
    </div>

    <div class="row g-4" id="eventsContainer">
        @forelse($upcomingEvents as $event)
        <div class="col-lg-4 col-md-6 event-card-wrapper">
            <div class="event-card">
                <div class="event-title">{{ $event->evt_name }}</div>
                
                <div class="event-detail">
                    <i class="bi bi-calendar3"></i>
                    <div>
                        <strong>Date:</strong> {{ date('F d, Y', strtotime($event->evt_date)) }}
                        @if($event->end_date && $event->end_date != $event->evt_date)
                            - {{ date('F d, Y', strtotime($event->end_date)) }}
                        @endif
                    </div>
                </div>
                
                <div class="event-detail">
                    <i class="bi bi-person-badge"></i>
                    <div><strong>Organizer:</strong> {{ $event->organizer->org_name ?? 'N/A' }}</div>
                </div>
                
                @if($event->location)
                    <div class="event-detail">
                        <i class="bi bi-geo-alt"></i>
                        <div>
                            <strong>Location:</strong> {{ $event->location->evt_loctn_name }}
                            @if($event->location->map_details)
                                <button type="button" class="view-map-btn ms-2" 
                                        onclick="showEventMap({{ $event->evt_id }}, '{{ $event->location->map_details }}', '{{ addslashes($event->evt_name) }}', '{{ addslashes($event->location->evt_loctn_name) }}')"
                                        data-bs-toggle="modal" data-bs-target="#mapModal">
                                    <i class="bi bi-map"></i> View Map
                                </button>
                            @endif
                        </div>
                    </div>
                    
                    @if($event->location->map_details)
                        <div class="event-map-preview" id="map-preview-{{ $event->evt_id }}" 
                             onclick="showEventMap({{ $event->evt_id }}, '{{ $event->location->map_details }}', '{{ addslashes($event->evt_name) }}', '{{ addslashes($event->location->evt_loctn_name) }}')"
                             data-bs-toggle="modal" data-bs-target="#mapModal"
                             style="background: #f8f9fa; display: flex; align-items: center; justify-content: center;">
                            <div class="text-muted" style="font-size: 0.9rem;">
                                <i class="bi bi-hourglass-split"></i> Loading map...
                            </div>
                        </div>
                    @else
                        <div class="alert alert-info mt-2 mb-0" style="font-size: 0.85rem;">
                            <i class="bi bi-info-circle"></i> Map location not available for this event
                        </div>
                    @endif
                @endif
                
                <div class="event-detail">
                    <i class="bi bi-flag"></i>
                    <div>
                        <strong>Status:</strong> 
                        <span class="badge bg-primary">{{ ucfirst($event->status) }}</span>
                    </div>
                </div>
                
                @if($event->evt_details)
                    <div class="event-description">
                        <strong>About:</strong> {{ Str::limit($event->evt_details, 120) }}
                    </div>
                @endif
                
                @if($isVolunteer)
                    <form action="{{ route('volunteer.joinEvent', $event->evt_id) }}" method="POST" class="join-event-form" data-event-name="{{ $event->evt_name }}">
                        @csrf
                        <button type="submit" class="btn-join">
                            <i class="bi bi-person-plus"></i> Join This Event
                        </button>
                    </form>
                @else
                    <div class="mt-3 text-center text-muted">
                        <small><i class="bi bi-info-circle"></i> Login as volunteer to join events</small>
                    </div>
                @endif
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <i class="bi bi-calendar-x" style="font-size: 4rem; color:#64748b;"></i>
            <p class="mt-3 text-light fs-5">No upcoming events available at the moment.</p>
            <p class="text-muted">Check back later for new cleanup initiatives!</p>
        </div>
        @endforelse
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
<script>
// Store map instances
let previewMaps = {};
let modalMap = null;
let currentMarker = null;

// Initialize preview maps for each event
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, checking for Leaflet...');
    
    // Check if Leaflet is loaded
    if (typeof L === 'undefined') {
        console.error('Leaflet is not loaded!');
        return;
    }
    
    console.log('Leaflet is loaded, initializing event maps...');
    
    // Add a small delay to ensure everything is ready
    setTimeout(function() {
        @foreach($upcomingEvents as $event)
            @if($event->location && $event->location->map_details)
                console.log('Event {{ $event->evt_id }}: {{ $event->location->map_details }}');
                initPreviewMap({{ $event->evt_id }}, '{{ $event->location->map_details }}');
            @else
                console.log('Event {{ $event->evt_id }}: No location or map details');
            @endif
        @endforeach
    }, 500);
});

// Initialize small preview map
function initPreviewMap(eventId, coordinates) {
    console.log('InitPreviewMap called for event:', eventId, 'coords:', coordinates);
    const mapElement = document.getElementById('map-preview-' + eventId);
    if (!mapElement) {
        console.error('Map element not found for event:', eventId);
        return;
    }
    
    const coords = coordinates.split(',').map(c => parseFloat(c.trim()));
    if (coords.length !== 2 || isNaN(coords[0]) || isNaN(coords[1])) {
        console.error('Invalid coordinates:', coordinates);
        return;
    }
    
    console.log('Creating map for event:', eventId, 'at coords:', coords);
    
    try {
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
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        })
    }).addTo(map);
        
        previewMaps[eventId] = map;
        
        // Remove "Loading map..." text
        const loadingText = mapElement.querySelector('.text-muted');
        if (loadingText) {
            loadingText.remove();
        }
        
        console.log('Map created successfully for event:', eventId);
    } catch (error) {
        console.error('Error creating map for event:', eventId, error);
        mapElement.innerHTML = '<div class="text-danger" style="padding: 20px; text-align: center;"><i class="bi bi-exclamation-triangle"></i> Map failed to load</div>';
    }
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

// Filter events search
function filterEvents() {
    const input = document.getElementById('searchInput').value.toUpperCase();
    const cards = document.querySelectorAll('.event-card-wrapper');

    cards.forEach(card => {
        const title = card.querySelector('.event-title').textContent.toUpperCase();
        const text = card.textContent.toUpperCase();
        card.style.display = text.indexOf(input) > -1 ? '' : 'none';
    });
}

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

// Smooth scroll to alerts on success
@if(session('success') || session('error') || session('warning'))
    window.scrollTo({ top: 0, behavior: 'smooth' });
@endif
</script>
@endpush
