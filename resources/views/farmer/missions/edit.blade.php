@extends('layouts.dashboard')

@section('title', 'Edit Mission | WePlan(t)')
@section('page-title', 'Edit Mission')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #missionMap { height: 500px; width: 100%; border-radius: 0.75rem; }
    .waypoint-marker { cursor: pointer; }
    .waypoint-list-item { transition: all 0.2s; }
    .waypoint-list-item:hover { background-color: #f0fdf4; }
</style>
@endpush

@section('content')
    <div class="space-y-6">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-2xl p-6 text-white animate-fade-in">
            <h2 class="text-2xl font-bold mb-2">Edit Mission</h2>
            <p class="text-green-50">Ubah rute dan parameter mission</p>
        </div>

        <form id="missionForm" action="{{ route('farmer.missions.update', $mission->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid lg:grid-cols-3 gap-6">
                {{-- Mission Details --}}
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-white rounded-2xl shadow-lg p-6">
                        <h3 class="text-lg font-bold text-green-900 mb-4">Informasi Mission</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-green-700 font-medium mb-2">Nama Mission *</label>
                                <input type="text" name="name" id="missionName" value="{{ $mission->name }}" required
                                       class="w-full px-4 py-3 border border-green-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                            </div>

                            <div>
                                <label class="block text-green-700 font-medium mb-2">Deskripsi</label>
                                <textarea name="description" id="missionDescription" rows="3"
                                          class="w-full px-4 py-3 border border-green-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">{{ $mission->description }}</textarea>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-green-700 font-medium mb-2">Altitude Default (m)</label>
                                    <input type="number" name="default_altitude" id="defaultAltitude" value="{{ $mission->default_altitude }}" min="0" max="500" step="0.1"
                                           class="w-full px-4 py-3 border border-green-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                                </div>
                                <div>
                                    <label class="block text-green-700 font-medium mb-2">Speed Default (m/s)</label>
                                    <input type="number" name="default_speed" id="defaultSpeed" value="{{ $mission->default_speed }}" min="0" max="20" step="0.1"
                                           class="w-full px-4 py-3 border border-green-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Waypoints List --}}
                    <div class="bg-white rounded-2xl shadow-lg p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-green-900">Waypoints</h3>
                            <span id="waypointCount" class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-semibold">{{ $mission->waypoints->count() }}</span>
                        </div>
                        <div id="waypointList" class="space-y-2 max-h-96 overflow-y-auto">
                            @foreach($mission->waypoints as $wp)
                                <div class="waypoint-list-item p-3 bg-green-50 rounded-lg border border-green-200">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2 mb-1">
                                                <span class="font-bold text-green-900">WP{{ $wp->sequence + 1 }}</span>
                                                <select class="text-xs px-2 py-1 border border-green-300 rounded waypoint-action" data-index="{{ $wp->sequence }}">
                                                    <option value="waypoint" {{ $wp->action === 'waypoint' ? 'selected' : '' }}>Waypoint</option>
                                                    <option value="scan" {{ $wp->action === 'scan' ? 'selected' : '' }}>Scan</option>
                                                    <option value="spray" {{ $wp->action === 'spray' ? 'selected' : '' }}>Spray</option>
                                                </select>
                                            </div>
                                            <p class="text-xs text-green-600">Lat: {{ number_format($wp->latitude, 6) }}, Lng: {{ number_format($wp->longitude, 6) }}</p>
                                            <p class="text-xs text-green-600">Alt: {{ $wp->altitude }}m, Speed: {{ $wp->speed }} m/s</p>
                                        </div>
                                        <button type="button" class="text-red-500 hover:text-red-700 delete-waypoint" data-index="{{ $wp->sequence }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" id="clearWaypoints" class="mt-4 w-full px-4 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition font-semibold text-sm {{ $mission->waypoints->count() === 0 ? 'hidden' : '' }}">
                            Hapus Semua Waypoint
                        </button>
                    </div>
                </div>

                {{-- Map --}}
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl shadow-lg p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-green-900">Peta Mission</h3>
                            <div class="flex items-center gap-2 text-sm text-green-600">
                                <span>Klik peta untuk menambahkan waypoint</span>
                            </div>
                        </div>
                        <div id="missionMap"></div>
                        <div class="mt-4 flex items-center justify-between">
                            <div class="text-sm text-green-600">
                                <p><strong>Tip:</strong> Klik peta untuk menambahkan waypoint, klik waypoint untuk mengedit</p>
                            </div>
                            <div class="flex gap-2">
                                <a href="{{ route('farmer.missions.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition font-semibold">
                                    Batal
                                </a>
                                <button type="submit" id="saveMissionBtn"
                                        class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    let map;
    let waypoints = [];
    let markers = [];
    let polyline = null;
    const defaultLat = {{ $user->latitude ?? -6.2088 }};
    const defaultLng = {{ $user->longitude ?? 106.8456 }};

    // Initialize map
    document.addEventListener('DOMContentLoaded', function() {
        map = L.map('missionMap').setView([defaultLat, defaultLng], 15);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // Add click handler to map
        map.on('click', function(e) {
            addWaypoint(e.latlng.lat, e.latlng.lng);
        });

        // Load existing waypoints
        @foreach($mission->waypoints as $wp)
            addWaypoint({{ $wp->latitude }}, {{ $wp->longitude }}, {{ $wp->sequence }}, '{{ $wp->action }}', {{ $wp->altitude }}, {{ $wp->speed ?? 'null' }}, {{ $wp->delay_seconds }});
        @endforeach
    });

    function addWaypoint(lat, lng, sequence = null, action = 'waypoint', altitude = null, speed = null, delay = 0) {
        const seq = sequence !== null ? sequence : waypoints.length;
        const alt = altitude !== null ? altitude : parseFloat(document.getElementById('defaultAltitude').value);
        const spd = speed !== null ? speed : parseFloat(document.getElementById('defaultSpeed').value);

        const waypoint = {
            sequence: seq,
            latitude: lat,
            longitude: lng,
            altitude: alt,
            speed: spd,
            action: action,
            delay_seconds: delay,
            notes: ''
        };

        waypoints.push(waypoint);
        updateWaypointSequence();
        renderWaypoints();
        updateMap();
    }

    function updateWaypointSequence() {
        waypoints.forEach((wp, index) => {
            wp.sequence = index;
        });
    }

    function renderWaypoints() {
        const list = document.getElementById('waypointList');
        const count = document.getElementById('waypointCount');
        const clearBtn = document.getElementById('clearWaypoints');

        count.textContent = waypoints.length;
        
        if (waypoints.length === 0) {
            list.innerHTML = '<p class="text-sm text-green-600 text-center py-4">Klik di peta untuk menambahkan waypoint</p>';
            clearBtn.classList.add('hidden');
        } else {
            list.innerHTML = waypoints.map((wp, index) => `
                <div class="waypoint-list-item p-3 bg-green-50 rounded-lg border border-green-200">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="font-bold text-green-900">WP${index + 1}</span>
                                <select class="text-xs px-2 py-1 border border-green-300 rounded waypoint-action" data-index="${index}">
                                    <option value="waypoint" ${wp.action === 'waypoint' ? 'selected' : ''}>Waypoint</option>
                                    <option value="scan" ${wp.action === 'scan' ? 'selected' : ''}>Scan</option>
                                    <option value="spray" ${wp.action === 'spray' ? 'selected' : ''}>Spray</option>
                                </select>
                            </div>
                            <p class="text-xs text-green-600">Lat: ${wp.latitude.toFixed(6)}, Lng: ${wp.longitude.toFixed(6)}</p>
                            <p class="text-xs text-green-600">Alt: ${wp.altitude}m, Speed: ${wp.speed} m/s</p>
                        </div>
                        <button type="button" class="text-red-500 hover:text-red-700 delete-waypoint" data-index="${index}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>
            `).join('');

            clearBtn.classList.remove('hidden');

            // Add event listeners
            document.querySelectorAll('.delete-waypoint').forEach(btn => {
                btn.addEventListener('click', function() {
                    const index = parseInt(this.dataset.index);
                    deleteWaypoint(index);
                });
            });

            document.querySelectorAll('.waypoint-action').forEach(select => {
                select.addEventListener('change', function() {
                    const index = parseInt(this.dataset.index);
                    waypoints[index].action = this.value;
                });
            });
        }
    }

    function deleteWaypoint(index) {
        waypoints.splice(index, 1);
        updateWaypointSequence();
        renderWaypoints();
        updateMap();
    }

    function updateMap() {
        // Remove existing markers and polyline
        markers.forEach(marker => map.removeLayer(marker));
        markers = [];
        if (polyline) {
            map.removeLayer(polyline);
        }

        // Add new markers
        waypoints.forEach((wp, index) => {
            const marker = L.marker([wp.latitude, wp.longitude], {
                draggable: true,
                icon: L.divIcon({
                    className: 'waypoint-marker',
                    html: `<div class="bg-green-600 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold text-sm border-2 border-white shadow-lg">${index + 1}</div>`,
                    iconSize: [32, 32],
                    iconAnchor: [16, 16]
                })
            }).addTo(map);

            marker.on('dragend', function(e) {
                const latlng = e.target.getLatLng();
                wp.latitude = latlng.lat;
                wp.longitude = latlng.lng;
                renderWaypoints();
                updateMap();
            });

            markers.push(marker);
        });

        // Add polyline
        if (waypoints.length > 1) {
            const latlngs = waypoints.map(wp => [wp.latitude, wp.longitude]);
            polyline = L.polyline(latlngs, {color: '#10b981', weight: 3}).addTo(map);
        }
    }

    // Clear all waypoints
    document.getElementById('clearWaypoints').addEventListener('click', function() {
        if (confirm('Hapus semua waypoint?')) {
            waypoints = [];
            renderWaypoints();
            updateMap();
        }
    });

    // Form submission
    document.getElementById('missionForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (waypoints.length === 0) {
            alert('Tambahkan minimal 1 waypoint');
            return;
        }

        // Add waypoints to form
        waypoints.forEach((wp, index) => {
            const prefix = `waypoints[${index}]`;
            const form = this;
            
            ['latitude', 'longitude', 'altitude', 'speed', 'action', 'delay_seconds'].forEach(key => {
                let input = form.querySelector(`input[name="${prefix}[${key}]"]`);
                if (!input) {
                    input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = `${prefix}[${key}]`;
                    form.appendChild(input);
                }
                input.value = wp[key];
            });
        });

        this.submit();
    });
</script>
@endpush


