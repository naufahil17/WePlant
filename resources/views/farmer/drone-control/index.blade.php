@extends('layouts.dashboard')

@section('title', 'Kontrol Drone | WePlan(t)')
@section('page-title', 'Kontrol Drone')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #controlMap { height: 400px; width: 100%; border-radius: 0.75rem; }
    .status-indicator { width: 12px; height: 12px; border-radius: 50%; display: inline-block; }
    .status-idle { background-color: #9ca3af; }
    .status-arming { background-color: #fbbf24; animation: pulse 1s infinite; }
    .status-armed { background-color: #3b82f6; }
    .status-flying { background-color: #10b981; animation: pulse 1s infinite; }
    .status-landing { background-color: #f59e0b; animation: pulse 1s infinite; }
    .status-emergency { background-color: #ef4444; animation: pulse 0.5s infinite; }
    .drone-marker-icon {
        background: transparent;
        border: none;
    }
    .drone-marker-icon svg {
        filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));
    }
</style>
@endpush

@section('content')
    <div class="space-y-6">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-2xl p-6 text-white animate-fade-in">
            <h2 class="text-2xl font-bold mb-2">Kontrol Drone</h2>
            <p class="text-green-50">Kontrol penuh atas drone Anda - Arm, Start Mission, Auto Scan</p>
        </div>

        <div class="grid lg:grid-cols-3 gap-6">
            {{-- Control Panel --}}
            <div class="lg:col-span-1 space-y-6">
                {{-- Status Card --}}
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-lg font-bold text-green-900 mb-4">Status Drone</h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-green-700">Status:</span>
                            <span id="droneStatus" class="px-3 py-1 rounded-full text-sm font-semibold bg-gray-100 text-gray-700">
                                Idle
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-green-700">Battery:</span>
                            <div class="flex items-center gap-2">
                                <div class="w-24 h-2 bg-gray-200 rounded-full overflow-hidden">
                                    <div id="batteryBar" class="h-full bg-green-600 transition-all" style="width: 100%"></div>
                                </div>
                                <span id="batteryText" class="text-sm font-semibold text-green-700">100.0%</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-green-700">Signal:</span>
                            <div class="flex items-center gap-2">
                                <div class="w-24 h-2 bg-gray-200 rounded-full overflow-hidden">
                                    <div id="signalBar" class="h-full bg-blue-600 transition-all" style="width: 100%"></div>
                                </div>
                                <span id="signalText" class="text-sm font-semibold text-green-700">100%</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-green-700">Altitude:</span>
                            <span id="altitudeText" class="text-sm font-semibold text-green-700">0 m</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-green-700">Speed:</span>
                            <span id="speedText" class="text-sm font-semibold text-green-700">0 m/s</span>
                        </div>
                    </div>
                </div>

                {{-- Control Buttons --}}
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-lg font-bold text-green-900 mb-4">Kontrol Drone</h3>
                    <div class="space-y-3">
                        <button id="armBtn" class="w-full px-4 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
                            🔧 Arm Drone
                        </button>
                        <button id="disarmBtn" class="w-full px-4 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition font-semibold hidden">
                            🔓 Disarm Drone
                        </button>
                        <button id="startMissionBtn" class="w-full px-4 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                            🚀 Start Mission
                        </button>
                        <button id="autoScanBtn" class="w-full px-4 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-semibold disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                            🔍 Auto Scan
                        </button>
                        <button id="emergencyBtn" class="w-full px-4 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-semibold disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                            🚨 Emergency Stop
                        </button>
                        <button id="stopAutoScanBtn" class="w-full px-4 py-3 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-semibold disabled:opacity-50 disabled:cursor-not-allowed hidden">
                            ⏹️ Stop Auto Scan
                        </button>
                    </div>
                </div>

                {{-- Mission Selection (Hidden, only for Start Mission button) --}}
                <div class="hidden">
                    <select id="missionSelect" class="w-full px-4 py-2 border border-green-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 text-green-900">
                        <option value="">-- Pilih Mission --</option>
                        @foreach($missions as $mission)
                            <option value="{{ $mission->id }}">
                                {{ $mission->name }} ({{ $mission->waypoints->count() }} WP)
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Map & Monitoring --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Map --}}
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-lg font-bold text-green-900 mb-4">Posisi Drone</h3>
                    <div id="controlMap"></div>
                </div>

                {{-- Telemetry --}}
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-lg font-bold text-green-900 mb-4">Telemetry Real-time</h3>
                    <div class="grid grid-cols-3 gap-4">
                        <div class="text-center p-4 bg-green-50 rounded-lg">
                            <p class="text-sm text-green-600 mb-1">Latitude</p>
                            <p id="telemetryLat" class="text-lg font-bold text-green-900">-</p>
                        </div>
                        <div class="text-center p-4 bg-green-50 rounded-lg">
                            <p class="text-sm text-green-600 mb-1">Longitude</p>
                            <p id="telemetryLng" class="text-lg font-bold text-green-900">-</p>
                        </div>
                        <div class="text-center p-4 bg-green-50 rounded-lg">
                            <p class="text-sm text-green-600 mb-1">Heading</p>
                            <p id="telemetryHeading" class="text-lg font-bold text-green-900">-</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    let map;
    let droneMarker = null;
    let telemetryInterval = null;
    let currentSession = null;
    const defaultLat = {{ $user->latitude ?? -6.2088 }};
    const defaultLng = {{ $user->longitude ?? 106.8456 }};
    
    // Function to load missions for missionSelect
    async function loadMissions() {
        const missionSelect = document.getElementById('missionSelect');
        if (!missionSelect) return;
        
        try {
            const response = await fetch('{{ route("farmer.drone-control.missions") }}');
            const data = await response.json();
            
            // Clear existing options except the first one
            while (missionSelect.options.length > 1) {
                missionSelect.remove(1);
            }
            
            if (data && Array.isArray(data) && data.length > 0) {
                // Add missions
                data.forEach(mission => {
                    const option = document.createElement('option');
                    option.value = mission.id;
                    option.textContent = `${mission.name} (${mission.waypoint_count} WP)`;
                    missionSelect.appendChild(option);
                });
                
                // Auto-select first mission if no mission is currently selected
                if (!missionSelect.value && data.length > 0) {
                    missionSelect.value = data[0].id;
                }
            }
            
            // Update Start Mission button state after loading missions
            const currentStatus = currentSession?.status || 'idle';
            updateButtons(currentStatus);
        } catch (error) {
            console.error('Error loading missions:', error);
        }
    }

    // Initialize map
    document.addEventListener('DOMContentLoaded', function() {
        // Wait a bit to ensure map container is rendered
        setTimeout(function() {
            const mapElement = document.getElementById('controlMap');
            if (!mapElement) {
                console.error('Map container not found!');
                return;
            }
            
            // Initialize map
            map = L.map('controlMap').setView([defaultLat, defaultLng], 16);
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(map);

            // Add drone marker with airplane/drone icon
            droneMarker = L.marker([defaultLat, defaultLng], {
                icon: L.divIcon({
                    className: 'drone-marker-icon',
                    html: '<div style="transform: rotate(0deg); transition: transform 0.3s;"><svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="#ef4444" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"></path></svg></div>',
                    iconSize: [40, 40],
                    iconAnchor: [20, 20],
                    popupAnchor: [0, -20]
                })
            }).addTo(map);
            
            // Add popup to marker
            droneMarker.bindPopup('Posisi Drone').openPopup();
            
            // Force map to invalidate size (fix for hidden containers)
            map.invalidateSize();

            // Check for active session
            checkStatus();
            
            // Start telemetry polling
            telemetryInterval = setInterval(checkStatus, 2000);
            
            // Load missions
            loadMissions();
        }, 100);
    });

    let previousStatus = null;
    
    async function checkStatus() {
        try {
            const response = await fetch('{{ route("farmer.drone-control.status") }}');
            const data = await response.json();
            
            // Show message if status changed from armed to idle (timeout auto-disarm)
            if (data.message && data.status === 'idle' && previousStatus === 'armed') {
                Swal.fire({
                    icon: 'info',
                    title: 'Drone Di-disarm',
                    text: data.message,
                    timer: 4000,
                    showConfirmButton: false
                });
            }
            
            // Update previous status
            previousStatus = data.status;
            
            if (data.status && data.status !== 'idle') {
                currentSession = data;
                updateUI(data);
                updateMap(data);
            } else {
                // Even when idle, update map with user's garden location (same as edit kebun)
                currentSession = data;
                updateUI(data);
                // Always update map, even when idle (will use garden location)
                updateMap(data);
                currentSession = null;
            }
        } catch (error) {
            console.error('Error checking status:', error);
        }
    }

    function updateUI(data) {
        // Update status
        const statusEl = document.getElementById('droneStatus');
        if (statusEl) {
            statusEl.textContent = getStatusText(data.status);
            statusEl.className = `px-3 py-1 rounded-full text-sm font-semibold ${getStatusColor(data.status)}`;
        }
        
        // Refresh missions when status is idle or armed to check for new missions
        if (data.status === 'idle' || data.status === 'armed') {
            loadMissions();
        }

        // Update battery (display with 1 decimal)
        const battery = parseFloat(data.battery_percentage) || 100.0;
        const batteryBar = document.getElementById('batteryBar');
        const batteryText = document.getElementById('batteryText');
        if (batteryBar) batteryBar.style.width = battery + '%';
        if (batteryText) batteryText.textContent = battery.toFixed(1) + '%';
        if (batteryBar) {
            batteryBar.className = `h-full transition-all ${battery > 50 ? 'bg-green-600' : battery > 20 ? 'bg-yellow-600' : 'bg-red-600'}`;
        }

        // Update signal
        const signal = parseFloat(data.signal_strength) || 100;
        const signalBar = document.getElementById('signalBar');
        const signalText = document.getElementById('signalText');
        if (signalBar) signalBar.style.width = signal + '%';
        if (signalText) signalText.textContent = signal + '%';

        // Update telemetry - ensure all values are numbers
        const altitude = parseFloat(data.altitude) || 0;
        const speed = parseFloat(data.speed) || 0;
        const latitude = parseFloat(data.latitude);
        const longitude = parseFloat(data.longitude);
        const heading = parseFloat(data.heading);
        
        const altitudeText = document.getElementById('altitudeText');
        const speedText = document.getElementById('speedText');
        const telemetryLat = document.getElementById('telemetryLat');
        const telemetryLng = document.getElementById('telemetryLng');
        const telemetryHeading = document.getElementById('telemetryHeading');
        
        if (altitudeText) altitudeText.textContent = altitude.toFixed(1) + ' m';
        if (speedText) speedText.textContent = speed.toFixed(1) + ' m/s';
        if (telemetryLat) telemetryLat.textContent = !isNaN(latitude) ? latitude.toFixed(6) : '-';
        if (telemetryLng) telemetryLng.textContent = !isNaN(longitude) ? longitude.toFixed(6) : '-';
        if (telemetryHeading) telemetryHeading.textContent = !isNaN(heading) ? heading.toFixed(0) + '°' : '-';

        // Store scan_mode in currentSession for button logic
        if (data.scan_mode) {
            if (!currentSession) currentSession = {};
            currentSession.scan_mode = data.scan_mode;
        }

        // Update buttons with battery info for Continue button
        updateButtons(data.status, battery);
    }

    function updateMap(data) {
        if (!map || !droneMarker) {
            console.error('Map or droneMarker not initialized!');
            return;
        }
        
        // Always use coordinates from data, or fallback to user's garden location
        let latlng;
        if (data.latitude && data.longitude) {
            latlng = [parseFloat(data.latitude), parseFloat(data.longitude)];
        } else {
            // Fallback to user's garden location (same as edit kebun)
            latlng = [defaultLat, defaultLng];
        }
        
        // Validate coordinates
        if (isNaN(latlng[0]) || isNaN(latlng[1])) {
            console.error('Invalid coordinates:', latlng);
            return;
        }
        
        // Update marker position
        if (droneMarker) {
            droneMarker.setLatLng(latlng);
            
            // Update icon rotation based on heading (if available)
            const heading = parseFloat(data.heading) || 0;
            const iconElement = droneMarker._icon;
            if (iconElement) {
                const svgElement = iconElement.querySelector('div');
                if (svgElement) {
                    svgElement.style.transform = `rotate(${heading}deg)`;
                    svgElement.style.transition = 'transform 0.3s';
                }
            }
            
            // Update popup content with current position
            const statusText = getStatusText(data.status || 'idle');
            const battery = parseFloat(data.battery_percentage) || 100.0;
            droneMarker.setPopupContent(`
                <div class="text-center">
                    <strong>Posisi Drone</strong><br>
                    Status: ${statusText}<br>
                    Battery: ${battery.toFixed(1)}%<br>
                    <small>Lat: ${latlng[0].toFixed(6)}<br>Lng: ${latlng[1].toFixed(6)}</small>
                </div>
            `);
        }
        
        // Update map view (smooth pan only if not idle)
        if (map) {
            if (data.status && data.status !== 'idle') {
                map.setView(latlng, map.getZoom(), {animate: true, duration: 0.5});
            } else {
                // For idle, just center on garden location without animation
                map.setView(latlng, 16);
            }
            // Force invalidate size in case map was hidden
            map.invalidateSize();
        }
    }

    function resetUI() {
        const droneStatus = document.getElementById('droneStatus');
        if (droneStatus) {
            droneStatus.textContent = 'Idle';
            droneStatus.className = 'px-3 py-1 rounded-full text-sm font-semibold bg-gray-100 text-gray-700';
        }
        
        // Reset battery to 100.0% when idle
        const batteryBar = document.getElementById('batteryBar');
        const batteryText = document.getElementById('batteryText');
        if (batteryBar) {
            batteryBar.style.width = '100%';
            batteryBar.className = 'h-full transition-all bg-green-600';
        }
        if (batteryText) batteryText.textContent = '100.0%';
        
        // Reset other values
        const altitudeText = document.getElementById('altitudeText');
        const speedText = document.getElementById('speedText');
        const telemetryLat = document.getElementById('telemetryLat');
        const telemetryLng = document.getElementById('telemetryLng');
        const telemetryHeading = document.getElementById('telemetryHeading');
        
        if (altitudeText) altitudeText.textContent = '0 m';
        if (speedText) speedText.textContent = '0 m/s';
        // Show garden location coordinates when idle (same as edit kebun)
        if (telemetryLat) telemetryLat.textContent = defaultLat.toFixed(6);
        if (telemetryLng) telemetryLng.textContent = defaultLng.toFixed(6);
        if (telemetryHeading) telemetryHeading.textContent = '-';
        
        // Reset map to home position (user's garden location - same as edit kebun)
        if (map && droneMarker) {
            const homeLatLng = [defaultLat, defaultLng];
            droneMarker.setLatLng(homeLatLng);
            
            // Reset icon rotation to 0 when idle
            const iconElement = droneMarker._icon;
            if (iconElement) {
                const svgElement = iconElement.querySelector('div');
                if (svgElement) {
                    svgElement.style.transform = 'rotate(0deg)';
                }
            }
            
            // Update popup when resetting to home (garden location)
            droneMarker.setPopupContent(`
                <div class="text-center">
                    <strong>Posisi Drone (Lokasi Kebun)</strong><br>
                    Status: Idle<br>
                    Battery: 100.0%<br>
                    <small>Lat: ${homeLatLng[0].toFixed(6)}<br>Lng: ${homeLatLng[1].toFixed(6)}</small>
                </div>
            `);
            // Center map on garden location (same zoom level as edit kebun)
            map.setView(homeLatLng, 16);
            map.invalidateSize();
        }
        
        updateButtons('idle');
    }

    function getStatusText(status) {
        const statusMap = {
            'idle': 'Idle',
            'arming': 'Arming...',
            'armed': 'Armed',
            'taking_off': 'Taking Off...',
            'flying': 'Flying',
            'landing': 'Landing...',
            'landed': 'Landed (Charging)',
            'emergency': 'Emergency!',
            'disconnected': 'Disconnected'
        };
        return statusMap[status] || status;
    }

    function getStatusColor(status) {
        const colorMap = {
            'idle': 'bg-gray-100 text-gray-700',
            'arming': 'bg-yellow-100 text-yellow-700',
            'armed': 'bg-blue-100 text-blue-700',
            'taking_off': 'bg-green-100 text-green-700',
            'flying': 'bg-green-100 text-green-700',
            'landing': 'bg-yellow-100 text-yellow-700',
            'landed': 'bg-gray-100 text-gray-700',
            'emergency': 'bg-red-100 text-red-700',
            'disconnected': 'bg-gray-100 text-gray-700'
        };
        return colorMap[status] || 'bg-gray-100 text-gray-700';
    }

    function updateButtons(status, battery = 100) {
        // Arm button: show when not armed, hide when armed
        const armBtn = document.getElementById('armBtn');
        const disarmBtn = document.getElementById('disarmBtn');
        
        if (armBtn && disarmBtn) {
            if (status === 'armed') {
                // Show disarm button, hide arm button
                armBtn.classList.add('hidden');
                disarmBtn.classList.remove('hidden');
            } else {
                // Show arm button, hide disarm button
                armBtn.classList.remove('hidden');
                disarmBtn.classList.add('hidden');
            }
            armBtn.disabled = ['armed', 'taking_off', 'flying', 'landing', 'landed'].includes(status);
        }
        
        // Start Mission button: enabled when armed and mission is available
        const startMissionBtn = document.getElementById('startMissionBtn');
        const missionSelect = document.getElementById('missionSelect');
        if (startMissionBtn && missionSelect) {
            // Check if there are missions available (more than just the default option)
            const hasMissions = missionSelect.options.length > 1;
            const hasSelectedMission = missionSelect.value && missionSelect.value !== '';
            
            // Auto-select first mission if available but none selected
            if (hasMissions && !hasSelectedMission) {
                missionSelect.value = missionSelect.options[1].value;
            }
            
            // Enable button if armed and has missions available
            startMissionBtn.disabled = status !== 'armed' || !hasMissions;
        }
        
        // Auto Scan button: enabled when armed, hidden when auto scan is active
        const autoScanBtn = document.getElementById('autoScanBtn');
        const stopAutoScanBtn = document.getElementById('stopAutoScanBtn');
        
        if (autoScanBtn && stopAutoScanBtn) {
            if (status === 'flying' && currentSession && currentSession.scan_mode === 'auto_scan') {
                // Auto scan is active - show stop button, hide start button
                autoScanBtn.classList.add('hidden');
                autoScanBtn.disabled = true;
                stopAutoScanBtn.classList.remove('hidden');
                stopAutoScanBtn.disabled = false;
            } else {
                // Auto scan not active - show start button, hide stop button
                autoScanBtn.classList.remove('hidden');
                autoScanBtn.disabled = status !== 'armed';
                stopAutoScanBtn.classList.add('hidden');
                stopAutoScanBtn.disabled = true;
            }
        }
        
        // Emergency button: enabled when drone is active
        const emergencyBtn = document.getElementById('emergencyBtn');
        if (emergencyBtn) {
            emergencyBtn.disabled = !['armed', 'taking_off', 'flying', 'landing'].includes(status);
        }
        
    }

    // Control buttons event listeners
    const armBtn = document.getElementById('armBtn');
    if (armBtn) {
        armBtn.addEventListener('click', async function() {
            try {
                const response = await fetch('{{ route("farmer.drone-control.arm") }}', { 
                    method: 'POST', 
                    headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'} 
                });
                const data = await response.json();
                if (data.success) {
                    Swal.fire('Success', data.message, 'success');
                    // Load missions after arming to enable Start Mission button
                    loadMissions();
                    setTimeout(checkStatus, 2000);
                } else {
                    Swal.fire('Error', data.message || 'Gagal arm drone', 'error');
                }
            } catch (error) {
                Swal.fire('Error', 'Gagal arm drone', 'error');
            }
        });
    }

    // Disarm button event listener
    const disarmBtn = document.getElementById('disarmBtn');
    if (disarmBtn) {
        disarmBtn.addEventListener('click', async function() {
            Swal.fire({
                title: 'Disarm Drone?',
                text: 'Drone akan di-disarm dan kembali ke status idle. Apakah Anda yakin?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#6b7280',
                cancelButtonColor: '#10b981',
                confirmButtonText: 'Ya, Disarm',
                cancelButtonText: 'Batal'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    try {
                        const response = await fetch('{{ route("farmer.drone-control.disarm") }}', { 
                            method: 'POST', 
                            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'} 
                        });
                        const data = await response.json();
                        if (data.success) {
                            Swal.fire('Success', data.message, 'success');
                            setTimeout(checkStatus, 1000);
                        } else {
                            Swal.fire('Error', data.message || 'Gagal disarm drone', 'error');
                        }
                    } catch (error) {
                        Swal.fire('Error', 'Gagal disarm drone', 'error');
                    }
                }
            });
        });
    }

    // Start Mission button
    const startMissionBtn = document.getElementById('startMissionBtn');
    if (startMissionBtn) {
        startMissionBtn.addEventListener('click', async function() {
            const missionSelect = document.getElementById('missionSelect');
            
            // Auto-select first mission if available but none selected
            if (missionSelect && missionSelect.options.length > 1 && !missionSelect.value) {
                missionSelect.value = missionSelect.options[1].value;
            }
            
            if (!missionSelect || !missionSelect.value) {
                Swal.fire('Error', 'Tidak ada mission yang tersedia. Silakan buat mission planner terlebih dahulu.', 'error');
                return;
            }
            
            Swal.fire({
                title: 'Start Mission?',
                text: 'Drone akan otomatis take off, melakukan spray ke semua titik, dan kembali ke titik awal untuk landing.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Start Mission!'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    try {
                        const response = await fetch(`{{ route('farmer.drone-control.mission.start', ':id') }}`.replace(':id', missionSelect.value), {
                            method: 'POST',
                            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}
                        });
                        const data = await response.json();
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Mission Dimulai',
                                text: data.message,
                                timer: 3000,
                                showConfirmButton: false
                            });
                            setTimeout(checkStatus, 1000);
                        } else {
                            Swal.fire('Error', data.message || 'Gagal start mission', 'error');
                        }
                    } catch (error) {
                        console.error('Error starting mission:', error);
                        Swal.fire('Error', 'Gagal start mission', 'error');
                    }
                }
            });
        });
    }

    // Auto Scan button
    const autoScanBtn = document.getElementById('autoScanBtn');
    if (autoScanBtn) {
        autoScanBtn.addEventListener('click', async function() {
            Swal.fire({
                title: 'Start Auto Scan?',
                text: 'Drone akan otomatis keliling kebun dan mendeteksi bercak. Setelah selesai, drone akan kembali ke titik awal dan landing.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Start Auto Scan!'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    try {
                        const response = await fetch('{{ route("farmer.drone-control.auto-scan.start") }}', {
                            method: 'POST',
                            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}
                        });
                        const data = await response.json();
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Auto Scan Dimulai',
                                text: data.message,
                                timer: 3000,
                                showConfirmButton: false
                            });
                            setTimeout(checkStatus, 1000);
                        } else {
                            Swal.fire('Error', data.message || 'Gagal start auto scan', 'error');
                        }
                    } catch (error) {
                        console.error('Error starting auto scan:', error);
                        Swal.fire('Error', 'Gagal start auto scan', 'error');
                    }
                }
            });
        });
    }

    // Emergency button
    const emergencyBtn = document.getElementById('emergencyBtn');
    if (emergencyBtn) {
        emergencyBtn.addEventListener('click', async function() {
            Swal.fire({
                title: 'Emergency Stop?',
                text: 'Ini akan menghentikan drone secara darurat!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Emergency Stop!'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    try {
                        const response = await fetch('{{ route("farmer.drone-control.emergency") }}', { 
                            method: 'POST', 
                            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'} 
                        });
                        const data = await response.json();
                        if (data.success) {
                            Swal.fire('Emergency Stop', data.message, 'warning');
                        } else {
                            Swal.fire('Error', data.message || 'Gagal emergency stop', 'error');
                        }
                    } catch (error) {
                        Swal.fire('Error', 'Gagal emergency stop', 'error');
                    }
                }
            });
        });
    }

    // Stop Auto Scan button
    const stopAutoScanBtn = document.getElementById('stopAutoScanBtn');
    if (stopAutoScanBtn) {
        stopAutoScanBtn.addEventListener('click', async function() {
            Swal.fire({
                title: 'Stop Auto Scan?',
                text: 'Drone akan menghentikan scan dan kembali ke titik awal.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f97316',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Stop Auto Scan!'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    try {
                        const response = await fetch('{{ route("farmer.drone-control.auto-scan.stop") }}', {
                            method: 'POST',
                            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}
                        });
                        const data = await response.json();
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Auto Scan Dihentikan',
                                text: data.message,
                                timer: 3000,
                                showConfirmButton: false
                            });
                            setTimeout(checkStatus, 1000);
                        } else {
                            Swal.fire('Error', data.message || 'Gagal stop auto scan', 'error');
                        }
                    } catch (error) {
                        console.error('Error stopping auto scan:', error);
                        Swal.fire('Error', 'Gagal stop auto scan', 'error');
                    }
                }
            });
        });
    }


    // Mission select change handler
    const missionSelect = document.getElementById('missionSelect');
    if (missionSelect) {
        missionSelect.addEventListener('change', function() {
            // Update start mission button state
            const currentStatus = currentSession?.status || 'idle';
            if (startMissionBtn) {
                startMissionBtn.disabled = currentStatus !== 'armed' || !this.value;
            }
        });
    }

    // Refresh mission list periodically and on focus
    setInterval(loadMissions, 30000); // Every 30 seconds
    document.addEventListener('visibilitychange', function() {
        if (!document.hidden) {
            loadMissions();
        }
    });
    window.addEventListener('focus', function() {
        loadMissions();
    });

    // Cleanup on page unload
    window.addEventListener('beforeunload', function() {
        if (telemetryInterval) {
            clearInterval(telemetryInterval);
        }
    });
</script>
@endpush
