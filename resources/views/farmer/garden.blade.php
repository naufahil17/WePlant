@extends('layouts.dashboard')

@section('title', 'Edit Kebun | WePlan(t)')
@section('page-title', 'Edit Kebun')

@section('content')
    <div class="space-y-6">
        {{-- Success/Error Messages --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg animate-fade-in">
                <p class="font-semibold">{{ session('success') }}</p>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg animate-fade-in">
                <p class="font-semibold mb-2">Terjadi kesalahan:</p>
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Header --}}
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-2xl p-6 text-white animate-fade-in">
            <h2 class="text-2xl font-bold mb-2">Kelola Data Kebun</h2>
            <p class="text-green-50">Perbarui informasi kebun kelapa sawit Anda</p>
        </div>

        <div class="grid lg:grid-cols-1 gap-6">
            {{-- Form --}}
            <div>
                <div class="bg-white rounded-2xl shadow-lg p-6 animate-fade-in">
                    <form action="{{ route('farmer.garden.update') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <div>
                            <label class="block text-green-700 font-medium mb-2">Luas Lahan (ha)</label>
                            <input type="number" name="land_area" value="{{ old('land_area', auth()->user()->land_area ?? '') }}" 
                                   step="0.01" min="0"
                                   placeholder="Contoh: 2.5"
                                   class="w-full px-4 py-3 border border-green-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                            @error('land_area')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-green-700 font-medium mb-2">Lokasi Kebun</label>
                            <input type="text" name="garden_location" value="{{ old('garden_location', auth()->user()->garden_location ?? '') }}" 
                                   placeholder="Contoh: Jl. Sawit No. 123, Jakarta"
                                   class="w-full px-4 py-3 border border-green-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                            @error('garden_location')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-green-700 font-medium mb-2">Koordinat GPS (Klik di peta untuk memilih lokasi)</label>
                            <div class="mb-3">
                                <div id="gardenMap" style="height: 400px; width: 100%; border-radius: 0.75rem; border: 2px solid #10b981;"></div>
                                <p class="mt-2 text-sm text-green-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Klik di peta untuk memilih lokasi kebun dengan presisi tinggi
                                </p>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm text-green-600 mb-1">Latitude</label>
                                    <input type="text" id="latitude" name="latitude" value="{{ old('latitude', $user->latitude ?? '') }}" 
                                           step="0.00000001"
                                           placeholder="Latitude"
                                           readonly
                                           class="w-full px-4 py-3 border border-green-300 rounded-lg bg-green-50 focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                                </div>
                                <div>
                                    <label class="block text-sm text-green-600 mb-1">Longitude</label>
                                    <input type="text" id="longitude" name="longitude" value="{{ old('longitude', $user->longitude ?? '') }}" 
                                           step="0.00000001"
                                           placeholder="Longitude"
                                           readonly
                                           class="w-full px-4 py-3 border border-green-300 rounded-lg bg-green-50 focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                                </div>
                            </div>
                            <div class="mt-2 flex gap-2">
                                <button type="button" id="useCurrentLocation" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm font-semibold">
                                    📍 Gunakan Lokasi Saat Ini
                                </button>
                                <button type="button" id="clearLocation" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition text-sm font-semibold">
                                    🗑️ Hapus Koordinat
                                </button>
                            </div>
                            @error('latitude')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            @error('longitude')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-green-700 font-medium mb-2">Jenis Tanah</label>
                            <select name="soil_type" class="w-full px-4 py-3 border border-green-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                                <option value="">Pilih Jenis Tanah</option>
                                <option value="tanah_latosol" {{ old('soil_type', $user->soil_type ?? '') === 'tanah_latosol' ? 'selected' : '' }}>Tanah Latosol</option>
                                <option value="tanah_podzolik" {{ old('soil_type', $user->soil_type ?? '') === 'tanah_podzolik' ? 'selected' : '' }}>Tanah Podzolik</option>
                                <option value="tanah_alluvial" {{ old('soil_type', $user->soil_type ?? '') === 'tanah_alluvial' ? 'selected' : '' }}>Tanah Alluvial</option>
                                <option value="tanah_lainnya" {{ old('soil_type', $user->soil_type ?? '') === 'tanah_lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('soil_type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-green-700 font-medium mb-2">Tahun Tanam</label>
                            <input type="number" name="planting_year" value="{{ old('planting_year', $user->planting_year ?? '') }}" 
                                   min="1900" max="{{ date('Y') }}"
                                   placeholder="Contoh: 2020"
                                   class="w-full px-4 py-3 border border-green-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                            @error('planting_year')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition transform hover:scale-105">
                            Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #gardenMap { z-index: 1; }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    let map;
    let marker = null;
    const defaultLat = {{ $user->latitude ?? -6.2088 }};
    const defaultLng = {{ $user->longitude ?? 106.8456 }};

    document.addEventListener('DOMContentLoaded', function() {
        // Initialize map
        map = L.map('gardenMap').setView([defaultLat, defaultLng], 16);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(map);

        // Add existing marker if coordinates exist
        if ({{ $user->latitude ? 'true' : 'false' }} && {{ $user->longitude ? 'true' : 'false' }}) {
            marker = L.marker([defaultLat, defaultLng], {
                draggable: true,
                icon: L.icon({
                    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
                    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                    iconSize: [25, 41],
                    iconAnchor: [12, 41],
                    popupAnchor: [1, -34],
                    shadowSize: [41, 41]
                })
            }).addTo(map);
            
            marker.bindPopup('Lokasi Kebun Anda').openPopup();
            
            // Update coordinates when marker is dragged
            marker.on('dragend', function(e) {
                const position = marker.getLatLng();
                updateCoordinates(position.lat, position.lng);
            });
        }

        // Add click handler to map
        map.on('click', function(e) {
            const lat = e.latlng.lat;
            const lng = e.latlng.lng;
            
            // Remove existing marker
            if (marker) {
                map.removeLayer(marker);
            }
            
            // Add new marker
            marker = L.marker([lat, lng], {
                draggable: true,
                icon: L.icon({
                    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
                    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                    iconSize: [25, 41],
                    iconAnchor: [12, 41],
                    popupAnchor: [1, -34],
                    shadowSize: [41, 41]
                })
            }).addTo(map);
            
            marker.bindPopup('Lokasi Kebun Anda').openPopup();
            
            // Update coordinates
            updateCoordinates(lat, lng);
            
            // Update coordinates when marker is dragged
            marker.on('dragend', function(e) {
                const position = marker.getLatLng();
                updateCoordinates(position.lat, position.lng);
            });
        });

        // Use current location button
        const useCurrentLocationBtn = document.getElementById('useCurrentLocation');
        if (useCurrentLocationBtn) {
            useCurrentLocationBtn.addEventListener('click', function() {
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(function(position) {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        
                        // Remove existing marker
                        if (marker) {
                            map.removeLayer(marker);
                        }
                        
                        // Add new marker
                        marker = L.marker([lat, lng], {
                            draggable: true,
                            icon: L.icon({
                                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
                                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                                iconSize: [25, 41],
                                iconAnchor: [12, 41],
                                popupAnchor: [1, -34],
                                shadowSize: [41, 41]
                            })
                        }).addTo(map);
                        
                        map.setView([lat, lng], 16);
                        marker.bindPopup('Lokasi Kebun Anda').openPopup();
                        updateCoordinates(lat, lng);
                        
                        // Update coordinates when marker is dragged
                        marker.on('dragend', function(e) {
                            const position = marker.getLatLng();
                            updateCoordinates(position.lat, position.lng);
                        });
                    }, function(error) {
                        alert('Tidak dapat mengambil lokasi saat ini. Pastikan GPS aktif dan izinkan akses lokasi.');
                    });
                } else {
                    alert('Browser Anda tidak mendukung geolocation.');
                }
            });
        }

        // Clear location button
        const clearLocationBtn = document.getElementById('clearLocation');
        if (clearLocationBtn) {
            clearLocationBtn.addEventListener('click', function() {
                if (marker) {
                    map.removeLayer(marker);
                    marker = null;
                }
                document.getElementById('latitude').value = '';
                document.getElementById('longitude').value = '';
            });
        }
    });

    function updateCoordinates(lat, lng) {
        // Update input fields with high precision (8 decimal places)
        document.getElementById('latitude').value = lat.toFixed(8);
        document.getElementById('longitude').value = lng.toFixed(8);
    }
</script>
@endpush



