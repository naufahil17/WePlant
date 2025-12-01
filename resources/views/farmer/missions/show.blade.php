@extends('layouts.dashboard')

@section('title', 'Detail Mission | WePlan(t)')
@section('page-title', 'Detail Mission')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #missionMap { height: 400px; width: 100%; border-radius: 0.75rem; }
</style>
@endpush

@section('content')
    <div class="space-y-6">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-2xl p-6 text-white animate-fade-in">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold mb-2">{{ $mission->name }}</h2>
                    <p class="text-green-50">{{ $mission->description ?? 'Tidak ada deskripsi' }}</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('farmer.missions.edit', $mission->id) }}" class="px-4 py-2 bg-white text-green-600 rounded-lg font-semibold hover:bg-green-50 transition">
                        Edit
                    </a>
                    <a href="{{ route('farmer.missions.index') }}" class="px-4 py-2 bg-green-700 text-white rounded-lg font-semibold hover:bg-green-800 transition">
                        Kembali
                    </a>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-6">
            {{-- Mission Info --}}
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-lg font-bold text-green-900 mb-4">Informasi Mission</h3>
                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-green-600">Status</p>
                            <p class="font-semibold text-green-900">{{ ucfirst($mission->status) }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-green-600">Default Altitude</p>
                            <p class="font-semibold text-green-900">{{ $mission->default_altitude }} m</p>
                        </div>
                        <div>
                            <p class="text-sm text-green-600">Default Speed</p>
                            <p class="font-semibold text-green-900">{{ $mission->default_speed }} m/s</p>
                        </div>
                        <div>
                            <p class="text-sm text-green-600">Total Waypoint</p>
                            <p class="font-semibold text-green-900">{{ $mission->waypoints->count() }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-green-600">Dibuat</p>
                            <p class="font-semibold text-green-900">{{ $mission->created_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                </div>

                {{-- Waypoints List --}}
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-lg font-bold text-green-900 mb-4">Waypoints</h3>
                    <div class="space-y-2 max-h-96 overflow-y-auto">
                        @foreach($mission->waypoints as $wp)
                            <div class="p-3 bg-green-50 rounded-lg border border-green-200">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="font-bold text-green-900">WP{{ $wp->sequence + 1 }}</span>
                                    <span class="px-2 py-1 bg-green-200 text-green-700 rounded text-xs font-semibold">
                                        {{ ucfirst(str_replace('_', ' ', $wp->action)) }}
                                    </span>
                                </div>
                                <p class="text-xs text-green-600">Lat: {{ number_format($wp->latitude, 6) }}</p>
                                <p class="text-xs text-green-600">Lng: {{ number_format($wp->longitude, 6) }}</p>
                                <p class="text-xs text-green-600">Alt: {{ $wp->altitude }}m, Speed: {{ $wp->speed }} m/s</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Map --}}
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-lg font-bold text-green-900 mb-4">Peta Mission</h3>
                    <div id="missionMap"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    let map;
    const waypoints = @json($mission->waypoints);

    document.addEventListener('DOMContentLoaded', function() {
        const firstWp = waypoints[0];
        const centerLat = firstWp ? firstWp.latitude : -6.2088;
        const centerLng = firstWp ? firstWp.longitude : 106.8456;

        map = L.map('missionMap').setView([centerLat, centerLng], 15);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // Add waypoints
        const latlngs = [];
        waypoints.forEach((wp, index) => {
            const latlng = [wp.latitude, wp.longitude];
            latlngs.push(latlng);
            
            L.marker(latlng, {
                icon: L.divIcon({
                    className: 'waypoint-marker',
                    html: `<div class="bg-green-600 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold text-sm border-2 border-white shadow-lg">${index + 1}</div>`,
                    iconSize: [32, 32],
                    iconAnchor: [16, 16]
                })
            }).addTo(map).bindPopup(`WP${index + 1}: ${wp.action}`);
        });

        // Add polyline
        if (latlngs.length > 1) {
            L.polyline(latlngs, {color: '#10b981', weight: 3}).addTo(map);
        }

        // Fit bounds
        if (latlngs.length > 0) {
            map.fitBounds(latlngs);
        }
    });
</script>
@endpush


