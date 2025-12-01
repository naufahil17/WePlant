@extends('layouts.dashboard')

@section('title', 'Drone Feed | WePlan(t)')
@section('page-title', 'Drone Feed')

@section('content')
    <div class="space-y-6">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-2xl p-6 text-white animate-fade-in">
            <h2 class="text-2xl font-bold mb-2">Live Drone Feed</h2>
            <p class="text-green-50">Pantau kondisi kebun Anda secara real-time melalui drone</p>
        </div>

        {{-- Live Feed --}}
        <div class="bg-green-200 rounded-2xl p-8 animate-fade-in">
            <div class="aspect-video rounded-xl overflow-hidden bg-green-300 shadow-lg relative">
                {{-- Video Element --}}
                <video id="liveFeed" autoplay playsinline class="w-full h-full object-cover hidden"></video>
                
                {{-- Canvas for ML Detection Overlay --}}
                <canvas id="detectionCanvas" class="absolute inset-0 w-full h-full pointer-events-none" style="z-index: 10;"></canvas>
                
                {{-- Detection Info Overlay --}}
                <div id="detectionInfo" class="absolute top-4 left-4 bg-black/80 backdrop-blur-sm text-white px-4 py-3 rounded-lg shadow-lg hidden z-10">
                    <div class="flex flex-col gap-2">
                        <div class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="text-sm font-semibold">ML Detection Aktif</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-gray-300">Bercak:</span>
                                <span id="detectionCount" class="px-2 py-1 bg-green-600 rounded text-sm font-bold">0</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-gray-300">Confidence:</span>
                                <span id="detectionConfidence" class="px-2 py-1 bg-blue-600 rounded text-sm font-bold">-</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                {{-- Placeholder when camera is off --}}
                <div id="cameraPlaceholder" class="w-full h-full flex items-center justify-center bg-green-300">
                    <div class="text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 mx-auto text-green-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                        </svg>
                        <p class="text-green-700 font-semibold text-xl mb-4">Kamera Belum Aktif</p>
                        
                        {{-- Camera Selection --}}
                        <div class="mb-4 flex flex-col items-center gap-2">
                            <label class="text-green-700 font-medium text-sm">Pilih Kamera:</label>
                            <select id="cameraSelect" class="px-4 py-2 border border-green-500 rounded-lg text-green-900 bg-white focus:outline-none focus:ring-2 focus:ring-green-500 min-w-[200px]">
                                <option value="">Memuat kamera...</option>
                            </select>
                        </div>
                        
                        <button id="startCameraBtn" class="px-6 py-3 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition">
                            Aktifkan Kamera
                        </button>
                    </div>
                </div>
                
                {{-- Overlay Controls --}}
                <div id="cameraOverlay" class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent hidden">
                    <div class="absolute bottom-4 left-4 right-4">
                        <div class="flex items-center justify-between text-white">
                            <div>
                                <p class="font-semibold text-lg">Live Feed - Kebun Utama</p>
                                <p class="text-sm text-green-100" id="cameraNameDisplay">Kamera: -</p>
                            </div>
                            <div class="flex items-center gap-2 bg-green-600/80 px-3 py-2 rounded-lg">
                                <span class="w-2 h-2 bg-red-500 rounded-full animate-pulse"></span>
                                <span class="text-sm font-semibold">LIVE</span>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Control Buttons --}}
                    <div class="absolute top-4 right-4 flex gap-2">
                        <button id="switchCameraBtn" class="bg-white/20 backdrop-blur-sm text-white p-2 rounded-lg hover:bg-white/30 transition" title="Ganti Kamera">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                        </button>
                        <button id="toggleDetectionBtn" class="bg-white/20 backdrop-blur-sm text-white p-2 rounded-lg hover:bg-white/30 transition" title="Toggle ML Detection">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </button>
                        <button id="captureBtn" class="bg-white/20 backdrop-blur-sm text-white p-2 rounded-lg hover:bg-white/30 transition" title="Capture">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </button>
                        <button id="stopCameraBtn" class="bg-white/20 backdrop-blur-sm text-white p-2 rounded-lg hover:bg-white/30 transition" title="Stop Camera">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 10a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            
            {{-- Camera Info --}}
            <div id="cameraInfo" class="mt-4 grid grid-cols-3 gap-4 hidden">
                <div class="bg-white rounded-lg p-4 text-center">
                    <p class="text-sm text-green-600 mb-1">Status</p>
                    <p class="text-xl font-bold text-green-900" id="cameraStatus">Aktif</p>
                </div>
                <div class="bg-white rounded-lg p-4 text-center">
                    <p class="text-sm text-green-600 mb-1">Resolusi</p>
                    <p class="text-xl font-bold text-green-900" id="cameraResolution">-</p>
                </div>
                <div class="bg-white rounded-lg p-4 text-center">
                    <p class="text-sm text-green-600 mb-1">FPS</p>
                    <p class="text-xl font-bold text-green-900">30</p>
                </div>
            </div>
        </div>

        {{-- Upload Image for Testing --}}
        <div class="bg-white rounded-2xl shadow-lg p-6 animate-fade-in">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-xl font-bold text-green-900">Test Deteksi Bercak</h3>
                    <p class="text-sm text-green-600 mt-1">Upload gambar untuk mengetes deteksi bercak daun</p>
                </div>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Upload Section --}}
                    <div class="space-y-4">
                    <div class="border-2 border-dashed border-green-300 rounded-xl p-6 text-center hover:border-green-500 transition">
                        <input type="file" id="imageUpload" accept="image/*" class="hidden">
                        <label for="imageUpload" class="cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-green-500 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <p class="text-green-700 font-semibold mb-2">Klik untuk Upload Gambar</p>
                            <p class="text-sm text-green-600">Format: JPG, PNG, JPEG</p>
                        </label>
                    </div>
                    
                    {{-- Preview Uploaded Image --}}
                    <div id="uploadPreview" class="hidden">
                        <img id="uploadedImage" src="" alt="Uploaded" class="w-full rounded-lg shadow-md">
                        <div class="mt-2 flex gap-2">
                            <button id="detectImageBtn" class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold">
                                Deteksi Bercak
                            </button>
                            <button id="clearUploadBtn" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition font-semibold">
                                Hapus
                            </button>
                        </div>
                    </div>
                    
                    {{-- Loading Indicator --}}
                    <div id="detectionLoading" class="hidden text-center py-4">
                        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-green-600"></div>
                        <p class="text-green-600 mt-2">Memproses deteksi...</p>
                    </div>
                </div>
                
                {{-- Detection Result --}}
                <div class="space-y-4">
                    <div id="detectionResult" class="hidden">
                        <div class="bg-green-50 rounded-lg p-4 mb-4">
                            <h4 class="font-bold text-green-900 mb-3">Hasil Deteksi</h4>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm text-green-600">Jumlah Bercak</p>
                                    <p class="text-2xl font-bold text-green-900" id="resultCount">0</p>
                                </div>
                                <div>
                                    <p class="text-sm text-green-600">Confidence Rata-rata</p>
                                    <p class="text-2xl font-bold text-green-900" id="resultConfidence">0%</p>
                                </div>
                            </div>
                            <div class="mt-3">
                                <p class="text-sm text-green-600 mb-2">Jenis Bercak</p>
                                <div id="resultClasses" class="flex flex-wrap gap-2"></div>
                            </div>
                        </div>
                        
                        {{-- Image with Detection Overlay --}}
                        <div class="relative rounded-lg overflow-hidden shadow-lg">
                            <img id="resultImage" src="" alt="Detection Result" class="w-full">
                            <canvas id="resultCanvas" class="absolute inset-0 w-full h-full pointer-events-none"></canvas>
                        </div>
                    </div>
                    
                    {{-- Empty State --}}
                    <div id="detectionEmpty" class="border-2 border-dashed border-gray-300 rounded-xl p-12 text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <p class="text-gray-500 font-medium">Hasil deteksi akan muncul di sini</p>
                        <p class="text-sm text-gray-400 mt-1">Upload gambar dan klik "Deteksi Bercak"</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Data Scan --}}
        <div>
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-xl font-bold text-green-900">Data Scan</h3>
                    @if(isset($totalScans))
                        <p class="text-sm text-green-600 mt-1">Total: {{ $totalScans }} data scan</p>
                    @endif
                </div>
                @if(isset($scans) && $scans->count() > 0)
                    <div class="flex gap-2">
                        <a href="{{ route('farmer.drone.export-pdf') }}" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-red-700 transition text-sm font-semibold flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            Export PDF
                        </a>
                        <a href="{{ route('farmer.drone.export-excel') }}" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition text-sm font-semibold flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Export Excel
                        </a>
                        <form action="{{ route('farmer.drone.scan.destroy-all') }}" method="POST" class="inline delete-all-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition text-sm font-semibold flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Hapus Semua
                            </button>
                        </form>
                    </div>
                @endif
            </div>
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-green-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-green-700 uppercase tracking-wider">ID Scan</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-green-700 uppercase tracking-wider">Waktu Scan</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-green-700 uppercase tracking-wider">Lat/Long</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-green-700 uppercase tracking-wider">Deteksi ML</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-green-700 uppercase tracking-wider">Nilai Confidence</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-green-700 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-green-100">
                            @forelse($scans as $index => $scan)
                                <tr class="hover:bg-green-50 transition-colors animate-fade-in" style="animation-delay: {{ $index * 0.05 }}s">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm font-semibold text-green-900">#{{ $scan->scan_id }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-green-900">
                                            <div class="font-medium">{{ $scan->scan_time->format('d M Y') }}</div>
                                            <div class="text-green-600 text-xs">{{ $scan->scan_time->format('H:i:s') }}</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($scan->latitude && $scan->longitude)
                                            <div class="text-sm text-green-900">
                                                <div class="font-medium">{{ number_format($scan->latitude, 6) }}</div>
                                                <div class="text-green-600 text-xs">{{ number_format($scan->longitude, 6) }}</div>
                                            </div>
                                        @else
                                            <span class="text-sm text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex flex-col gap-1">
                                            @if($scan->detection_count > 0)
                                                <div class="flex items-center gap-2">
                                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-semibold">
                                                        {{ $scan->detection_count }} bercak
                                                    </span>
                                                    @if($scan->detection_type)
                                                        <span class="px-2 py-1 rounded text-xs font-semibold
                                                            {{ $scan->detection_type === 'brown' ? 'bg-amber-100 text-amber-800' : 
                                                               ($scan->detection_type === 'white' ? 'bg-gray-100 text-gray-800' : 'bg-purple-100 text-purple-800') }}">
                                                            {{ ucfirst($scan->detection_type) }}
                                                        </span>
                                                    @endif
                                                </div>
                                                @if($scan->ml_model_version)
                                                    <span class="text-xs text-gray-500">Model: {{ $scan->ml_model_version }}</span>
                                                @endif
                                            @else
                                                <span class="text-sm text-gray-400">-</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            <div class="flex-1 bg-green-100 rounded-full h-2.5 overflow-hidden">
                                                <div class="h-full rounded-full transition-all duration-300
                                                    {{ $scan->confidence >= 80 ? 'bg-green-600' : 
                                                       ($scan->confidence >= 60 ? 'bg-yellow-500' : 'bg-red-500') }}" 
                                                    style="width: {{ $scan->confidence }}%">
                                                </div>
                                            </div>
                                            <span class="text-sm font-semibold text-green-900 min-w-[3rem] text-right">
                                                {{ number_format($scan->confidence, 1) }}%
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <form action="{{ route('farmer.drone.scan.destroy', $scan->id) }}" method="POST" class="inline delete-scan-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 bg-red-500 text-white rounded-lg hover:bg-red-600 transition text-xs font-semibold flex items-center gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-green-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <p class="text-green-600 font-medium">Belum ada data scan</p>
                                        <p class="text-green-500 text-sm mt-1">Data scan akan muncul setelah melakukan scan</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Global state variables
        let stream = null;
        let detectionInterval = null;
        let mlDetectionEnabled = false;
        let isProcessingDetection = false;
        let animationFrameId = null;
        let cachedDetections = null;
        let lastDetectionTime = 0;
        let frameCounter = 0;
        let frameSkipCounter = 0;
        let lastFrameTime = 0;
        let isUsingOverlayImage = false; // Flag to track if overlay image is being used
        let availableCameras = []; // List of available cameras
        let currentCameraId = null; // Currently selected camera device ID
        
        const video = document.getElementById('liveFeed');
        const placeholder = document.getElementById('cameraPlaceholder');
        const overlay = document.getElementById('cameraOverlay');
        const cameraInfo = document.getElementById('cameraInfo');
        const startBtn = document.getElementById('startCameraBtn');
        const stopBtn = document.getElementById('stopCameraBtn');
        const captureBtn = document.getElementById('captureBtn');
        const toggleDetectionBtn = document.getElementById('toggleDetectionBtn');
        const switchCameraBtn = document.getElementById('switchCameraBtn');
        const cameraSelect = document.getElementById('cameraSelect');
        const cameraNameDisplay = document.getElementById('cameraNameDisplay');
        const cameraStatus = document.getElementById('cameraStatus');
        const cameraResolution = document.getElementById('cameraResolution');
        const detectionCanvas = document.getElementById('detectionCanvas');
        const detectionInfo = document.getElementById('detectionInfo');
        const detectionCount = document.getElementById('detectionCount');
        const detectionConfidence = document.getElementById('detectionConfidence');
        
        const ML_API_URL = '{{ config("services.ml_detection.url", "http://127.0.0.1:8000") }}';
        
        // Load available cameras on page load
        async function loadAvailableCameras() {
            try {
                const devices = await navigator.mediaDevices.enumerateDevices();
                const videoDevices = devices.filter(device => device.kind === 'videoinput');
                
                availableCameras = videoDevices;
                cameraSelect.innerHTML = '';
                
                if (videoDevices.length === 0) {
                    cameraSelect.innerHTML = '<option value="">Tidak ada kamera ditemukan</option>';
                    return;
                }
                
                // Add default options
                const defaultOption = document.createElement('option');
                defaultOption.value = '';
                defaultOption.textContent = 'Pilih Kamera...';
                cameraSelect.appendChild(defaultOption);
                
                // Add camera options
                videoDevices.forEach((device, index) => {
                    const option = document.createElement('option');
                    option.value = device.deviceId;
                    option.textContent = device.label || `Kamera ${index + 1}`;
                    cameraSelect.appendChild(option);
                });
                
                // Auto-select first camera if available
                if (videoDevices.length > 0 && !currentCameraId) {
                    currentCameraId = videoDevices[0].deviceId;
                    cameraSelect.value = currentCameraId;
                }
                
                console.log(`Loaded ${videoDevices.length} camera(s)`);
            } catch (error) {
                console.error('Error loading cameras:', error);
                cameraSelect.innerHTML = '<option value="">Error memuat kamera</option>';
            }
        }
        
        // Call on page load
        loadAvailableCameras();
        
        // Reload cameras when permission is granted
        navigator.mediaDevices.addEventListener('devicechange', loadAvailableCameras);

        // Start Camera with selected device
        async function startCamera(deviceId = null) {
            try {
                // Stop current stream if any
                if (stream) {
                    stream.getTracks().forEach(track => track.stop());
                }
                
                // Build video constraints
                const constraints = {
                    video: {
                        width: { ideal: 1280, max: 1280 },
                        height: { ideal: 720, max: 720 },
                        frameRate: { ideal: 30, max: 30 }
                    }
                };
                
                // Add device ID if specified
                if (deviceId) {
                    constraints.video.deviceId = { exact: deviceId };
                } else {
                    // Try to use environment camera first (back camera on mobile)
                    constraints.video.facingMode = 'environment';
                }
                
                // Get camera stream
                stream = await navigator.mediaDevices.getUserMedia(constraints);
                
                // Get selected camera info
                const track = stream.getVideoTracks()[0];
                const settings = track.getSettings();
                const selectedDeviceId = settings.deviceId || track.getSettings().deviceId;
                
                // Update current camera ID
                currentCameraId = selectedDeviceId;
                
                // Find camera name
                const camera = availableCameras.find(cam => cam.deviceId === selectedDeviceId);
                const cameraName = camera ? (camera.label || 'Kamera') : 'Kamera';
                
                // Update camera select dropdown
                if (cameraSelect) {
                    cameraSelect.value = selectedDeviceId || '';
                }
                
                // Set video source
                video.srcObject = stream;
                await video.play();
                
                // Show video and hide placeholder
                video.classList.remove('hidden');
                placeholder.classList.add('hidden');
                overlay.classList.remove('hidden');
                cameraInfo.classList.remove('hidden');
                
                // Update camera info
                cameraResolution.textContent = `${settings.width}x${settings.height}`;
                cameraStatus.textContent = 'Aktif';
                cameraNameDisplay.textContent = `Kamera: ${cameraName}`;
                
                // Wait for video to be ready before setting canvas size
                video.addEventListener('loadedmetadata', () => {
                    updateCanvasSize();
                }, { once: true });
                
                console.log('Camera started:', cameraName);
                
            } catch (error) {
                console.error('Error accessing camera:', error);
                let errorMessage = 'Tidak dapat mengakses kamera.';
                
                if (error.name === 'NotAllowedError') {
                    errorMessage += ' Pastikan Anda memberikan izin akses kamera.';
                } else if (error.name === 'NotFoundError') {
                    errorMessage += ' Kamera tidak ditemukan.';
                } else if (error.name === 'NotReadableError') {
                    errorMessage += ' Kamera sedang digunakan aplikasi lain.';
                }
                
                alert(errorMessage);
            }
        }
        
        // Start Camera Button
        startBtn.addEventListener('click', async () => {
            const selectedDeviceId = cameraSelect.value || null;
            await startCamera(selectedDeviceId);
        });
        
        // Switch Camera Button (when camera is active)
        switchCameraBtn.addEventListener('click', async () => {
            if (!stream) {
                alert('Aktifkan kamera terlebih dahulu!');
                return;
            }
            
            // Get current camera index
            const currentIndex = availableCameras.findIndex(cam => cam.deviceId === currentCameraId);
            
            // Find next camera
            let nextIndex = (currentIndex + 1) % availableCameras.length;
            if (nextIndex === currentIndex && availableCameras.length > 0) {
                nextIndex = 0;
            }
            
            if (nextIndex >= 0 && nextIndex < availableCameras.length) {
                const nextCamera = availableCameras[nextIndex];
                
                // Stop ML detection temporarily
                const wasDetectionEnabled = mlDetectionEnabled;
                if (wasDetectionEnabled) {
                    stopMLDetection();
                }
                
                // Switch to next camera
                await startCamera(nextCamera.deviceId);
                
                // Restart ML detection if it was enabled
                if (wasDetectionEnabled) {
                    startMLDetection();
                }
            }
        });

        // Stop Camera
        stopBtn.addEventListener('click', () => {
            // Stop ML detection first
            stopMLDetection();
            
            // Stop camera stream
            if (stream) {
                stream.getTracks().forEach(track => {
                    track.stop();
                    console.log('Camera track stopped:', track.label);
                });
                stream = null;
            }
            
            // Reset video
            video.srcObject = null;
            video.classList.add('hidden');
            
            // Show placeholder
            placeholder.classList.remove('hidden');
            overlay.classList.add('hidden');
            cameraInfo.classList.add('hidden');
            detectionCanvas.style.display = 'none';
            detectionInfo.classList.add('hidden');
            
            // Reset status
            cameraStatus.textContent = 'Nonaktif';
            cameraResolution.textContent = '-';
            
            // Clear canvas
            if (detectionCanvas) {
                const ctx = detectionCanvas.getContext('2d');
                if (ctx) {
                    ctx.clearRect(0, 0, detectionCanvas.width, detectionCanvas.height);
                }
            }
        });

        // Toggle ML Detection
        toggleDetectionBtn.addEventListener('click', () => {
            if (!stream) {
                alert('Aktifkan kamera terlebih dahulu!');
                return;
            }
            
            mlDetectionEnabled = !mlDetectionEnabled;
            
            if (mlDetectionEnabled) {
                startMLDetection();
                toggleDetectionBtn.classList.add('bg-green-600');
                toggleDetectionBtn.title = 'Nonaktifkan ML Detection';
            } else {
                stopMLDetection();
                toggleDetectionBtn.classList.remove('bg-green-600');
                toggleDetectionBtn.title = 'Aktifkan ML Detection';
            }
        });

        // Constants
        const MAX_FRAME_WIDTH = 416; // YOLO optimal size
        const DETECTION_COOLDOWN = 1000; // 1 second between detections
        const DETECTION_INTERVAL = 1000; // 1 second
        const FRAME_SKIP = 2; // Process every 2nd frame
        
        // Start ML Detection
        function startMLDetection() {
            // Prevent multiple starts
            if (detectionInterval || animationFrameId) {
                console.warn('ML Detection already running');
                return;
            }
            
            console.log('Starting ML Detection...');
            console.log('ML API URL:', ML_API_URL);
            
            // Reset state
            mlDetectionEnabled = true;
            lastDetectionTime = 0;
            frameCounter = 0;
            frameSkipCounter = 0;
            lastFrameTime = 0;
            isUsingOverlayImage = false;
            
            // Show canvas overlay
            detectionCanvas.style.display = 'block';
            detectionInfo.classList.remove('hidden');
            
            // Set initial values
            detectionCount.textContent = '...';
            detectionConfidence.textContent = 'Loading...';
            detectionConfidence.className = 'px-2 py-1 bg-yellow-600 rounded text-sm font-bold';
            
            // Set canvas size to match video
            updateCanvasSize();
            video.addEventListener('loadedmetadata', updateCanvasSize);
            
            // Start detection immediately
            processFrame();
            
            // Unified animation loop (single loop for everything)
            function unifiedAnimationLoop(timestamp) {
                if (!mlDetectionEnabled) {
                    animationFrameId = null;
                    return;
                }
                
                // Update canvas with cached detections (only if not using overlay image)
                if (!isUsingOverlayImage && cachedDetections) {
                    drawDetections(cachedDetections);
                }
                
                // Trigger ML detection at interval
                if (!isProcessingDetection && (timestamp - lastFrameTime >= DETECTION_INTERVAL)) {
                    lastFrameTime = timestamp;
                    processFrame();
                }
                
                // Continue loop
                animationFrameId = requestAnimationFrame(unifiedAnimationLoop);
            }
            
            // Start unified animation loop
            animationFrameId = requestAnimationFrame(unifiedAnimationLoop);
            
            // Backup interval (fallback)
            detectionInterval = setInterval(() => {
                if (!isProcessingDetection && mlDetectionEnabled) {
                    processFrame();
                }
            }, DETECTION_INTERVAL);
        }

        // Stop ML Detection
        function stopMLDetection() {
            console.log('Stopping ML Detection...');
            
            // Disable flag first
            mlDetectionEnabled = false;
            
            // Stop interval
            if (detectionInterval) {
                clearInterval(detectionInterval);
                detectionInterval = null;
            }
            
            // Stop animation frame loop
            if (animationFrameId) {
                cancelAnimationFrame(animationFrameId);
                animationFrameId = null;
            }
            
            // Reset state
            isProcessingDetection = false;
            isUsingOverlayImage = false;
            cachedDetections = null;
            lastDetectionTime = 0;
            frameCounter = 0;
            frameSkipCounter = 0;
            lastFrameTime = 0;
            
            // Hide UI
            detectionCanvas.style.display = 'none';
            detectionInfo.classList.add('hidden');
            
            // Clear canvas
            const ctx = detectionCanvas.getContext('2d');
            ctx.clearRect(0, 0, detectionCanvas.width, detectionCanvas.height);
            
            // Reset display
            detectionCount.textContent = '0';
            detectionConfidence.textContent = '0.0%';
            detectionConfidence.className = 'px-2 py-1 bg-gray-600 rounded text-sm font-bold';
            
            console.log('ML Detection stopped');
        }

        // Update canvas size to match video
        function updateCanvasSize() {
            if (video.videoWidth && video.videoHeight) {
                detectionCanvas.width = video.videoWidth;
                detectionCanvas.height = video.videoHeight;
                detectionCanvas.style.width = '100%';
                detectionCanvas.style.height = '100%';
            }
        }

        // Optimized frame processing with caching and downsizing
        // Roboflow-style optimization for smoother performance
        async function processFrame() {
            // Skip if already processing or video not ready
            if (isProcessingDetection || !video.videoWidth || !video.videoHeight || !mlDetectionEnabled) {
                // Always draw cached detections for smooth display
                if (cachedDetections) {
                    drawDetections(cachedDetections);
                }
                return;
            }
            
            frameCounter++;
            frameSkipCounter++;
            
            // Frame skipping for smoother video (like Roboflow)
            if (frameSkipCounter < FRAME_SKIP) {
                // Use cached detections for smooth display
                if (cachedDetections) {
                    drawDetections(cachedDetections);
                }
                return;
            }
            frameSkipCounter = 0;
            
            const now = Date.now();
            
            // Throttle: Don't process if last detection was too recent
            if (now - lastDetectionTime < DETECTION_COOLDOWN) {
                // Use cached detections for smooth display
                if (cachedDetections) {
                    drawDetections(cachedDetections);
                }
                return;
            }
            
            isProcessingDetection = true;
            
            try {
                // Optimized: Use smaller resolution for faster processing
                const videoWidth = video.videoWidth;
                const videoHeight = video.videoHeight;
                const scale = Math.min(1, MAX_FRAME_WIDTH / videoWidth);
                const targetWidth = Math.floor(videoWidth * scale);
                const targetHeight = Math.floor(videoHeight * scale);
                
                // Capture frame at reduced size
                const canvas = document.createElement('canvas');
                canvas.width = targetWidth;
                canvas.height = targetHeight;
                const ctx = canvas.getContext('2d', { willReadFrequently: false });
                ctx.drawImage(video, 0, 0, videoWidth, videoHeight, 0, 0, targetWidth, targetHeight);
                
                // Convert to blob with optimized quality for faster upload (Roboflow-style)
                // Lower quality for speed, but still good enough for detection
                canvas.toBlob(async (blob) => {
                    if (!blob) {
                        isProcessingDetection = false;
                        return;
                    }
                    
                    try {
                        // Send to ML API with timeout
                        const controller = new AbortController();
                        const timeoutId = setTimeout(() => controller.abort(), 10000); // 10s timeout
                        
                        const formData = new FormData();
                        formData.append('file', blob, 'frame.jpg');
                        formData.append('confidence_threshold', '0.5'); // 50% minimum
                        
                        const response = await fetch(`${ML_API_URL}/detect-camera-feed`, {
                            method: 'POST',
                            body: formData,
                            signal: controller.signal
                        });
                        
                        clearTimeout(timeoutId);
                        
                        if (!response.ok) {
                            throw new Error(`API error: ${response.status}`);
                        }
                        
                        const result = await response.json();
                        lastDetectionTime = now;
                        
                        if (result.success) {
                            const count = result.summary.count || 0;
                            const avgConf = result.summary.average_confidence || 0;
                            const detections = result.detections || [];
                            const confPercent = avgConf > 0 ? (avgConf * 100).toFixed(1) : '0.0';
                            
                            // Debug logging (only if detections found or first detection)
                            if (count > 0) {
                                console.log(`✅ Detected ${count} bercak (avg confidence: ${confPercent}%)`);
                                // Log first 3 detections only
                                detections.slice(0, 3).forEach((det, idx) => {
                                    console.log(`  [${idx + 1}] ${det.class_name}: ${(det.confidence * 100).toFixed(1)}%`);
                                });
                            } else {
                                // Only warn occasionally to avoid spam
                                if (frameCounter % 10 === 0) {
                                    console.log('ℹ️ No detections - arahkan kamera ke bercak daun');
                                }
                            }
                            
                            // Update UI efficiently
                            detectionCount.textContent = count;
                            
                            if (count > 0) {
                                detectionConfidence.textContent = confPercent + '%';
                                
                                // Update confidence badge color
                                const confClass = avgConf >= 0.8 ? 'bg-green-600' : 
                                                avgConf >= 0.5 ? 'bg-yellow-600' : 
                                                avgConf > 0 ? 'bg-orange-600' : 'bg-gray-600';
                                detectionConfidence.className = `px-2 py-1 ${confClass} rounded text-sm font-bold`;
                            } else {
                                detectionConfidence.textContent = '0.0%';
                                detectionConfidence.className = 'px-2 py-1 bg-gray-600 rounded text-sm font-bold';
                            }
                            
                            detectionInfo.classList.remove('hidden');
                            
                            // Cache detections for smooth display
                            cachedDetections = detections;
                            
                            // PRIORITY: Use overlay image from API if available (already has confidence labels drawn by FastAPI)
                            if (result.overlay_image) {
                                console.log('✅ Using overlay image from API (with confidence labels)');
                                isUsingOverlayImage = true;
                                displayOverlayImage(result.overlay_image);
                            } else {
                                // Fallback: Draw detections manually on canvas
                                console.log('⚠️ No overlay image, drawing detections manually');
                                isUsingOverlayImage = false;
                                drawDetections(cachedDetections);
                            }
                        } else {
                            // No detections
                            detectionCount.textContent = '0';
                            detectionConfidence.textContent = '0.0%';
                            detectionConfidence.className = 'px-2 py-1 bg-gray-600 rounded text-sm font-bold';
                            detectionInfo.classList.remove('hidden');
                            
                            cachedDetections = [];
                            isUsingOverlayImage = false;
                            drawDetections([]);
                        }
                    } catch (error) {
                        if (error.name === 'AbortError') {
                            console.warn('Detection request timeout');
                        } else {
                            console.error('ML Detection error:', error);
                        }
                        
                        detectionCount.textContent = 'Error';
                        detectionConfidence.textContent = 'API Error';
                        detectionConfidence.className = 'px-2 py-1 bg-red-600 rounded text-sm font-bold';
                    } finally {
                        isProcessingDetection = false;
                    }
                }, 'image/jpeg', 0.7); // Optimized quality for speed (0.7 = good balance)
                
            } catch (error) {
                console.error('Frame processing error:', error);
                isProcessingDetection = false;
            }
        }

        // Drawing throttling
        let lastDrawTime = 0;
        
        function drawDetections(detections) {
            // Don't draw if using overlay image (overlay image has priority)
            if (isUsingOverlayImage) {
                return;
            }
            
            // Skip if detection is disabled
            if (!mlDetectionEnabled) {
                return;
            }
            
            // Validate canvas and video
            if (!detectionCanvas || detectionCanvas.width === 0 || detectionCanvas.height === 0) {
                console.warn('Canvas not ready for drawing');
                return;
            }
            
            if (!video || !video.videoWidth || !video.videoHeight) {
                console.warn('Video not ready for drawing');
                return;
            }
            
            // Throttle drawing to avoid excessive redraws
            const now = Date.now();
            if (now - lastDrawTime < 100 && detections === cachedDetections) {
                return; // Skip if drawn recently with same data
            }
            lastDrawTime = now;
            
            const ctx = detectionCanvas.getContext('2d');
            if (!ctx) {
                console.error('Failed to get canvas context');
                return;
            }
            
            // Always clear canvas first
            ctx.clearRect(0, 0, detectionCanvas.width, detectionCanvas.height);
            
            // If no detections, just clear and return
            if (!detections || detections.length === 0) {
                return;
            }
            
            // Get video dimensions for proper scaling
            const videoWidth = video.videoWidth;
            const videoHeight = video.videoHeight;
            
            // Validate dimensions
            if (videoWidth <= 0 || videoHeight <= 0) {
                console.warn('Invalid video dimensions');
                return;
            }
            
            // Calculate scale factors
            const scaleX = detectionCanvas.width / videoWidth;
            const scaleY = detectionCanvas.height / videoHeight;
            
            // Validate scale factors
            if (!isFinite(scaleX) || !isFinite(scaleY) || scaleX <= 0 || scaleY <= 0) {
                console.warn('Invalid scale factors:', { scaleX, scaleY });
                return;
            }
            
            // Optimize: Use requestAnimationFrame for smooth drawing
            detections.forEach((det, index) => {
                const [x1, y1, x2, y2] = det.bbox;
                const confidence = parseFloat(det.confidence) || 0;
                let className = det.class_name || 'object';
                
                // Normalize class names (case-insensitive matching)
                const classNameLower = className.toLowerCase();
                
                // Validate bbox coordinates
                if (!Array.isArray(det.bbox) || det.bbox.length < 4) {
                    console.warn(`Invalid bbox for detection ${index}:`, det.bbox);
                    return; // Skip this detection
                }
                
                // Scale coordinates to match canvas
                const sx1 = Math.round(x1 * scaleX);
                const sy1 = Math.round(y1 * scaleY);
                const sx2 = Math.round(x2 * scaleX);
                const sy2 = Math.round(y2 * scaleY);
                
                // Validate scaled coordinates
                if (isNaN(sx1) || isNaN(sy1) || isNaN(sx2) || isNaN(sy2)) {
                    console.warn(`Invalid scaled coordinates for detection ${index}`);
                    return;
                }
                
                const width = sx2 - sx1;
                const height = sy2 - sy1;
                
                // Validate dimensions
                if (width <= 0 || height <= 0) {
                    console.warn(`Invalid dimensions for detection ${index}:`, { width, height });
                    return;
                }
                
                // Choose color based on class (Roboflow-style colors)
                let boxColor = '#EC4899'; // Pink/Purple default (Roboflow style)
                let labelBgColor = '#EC4899';
                
                if (classNameLower.includes('brown') || classNameLower.includes('coklat')) {
                    boxColor = '#D97706'; // Orange for brown
                    labelBgColor = '#D97706';
                } else if (classNameLower.includes('white') || classNameLower.includes('putih')) {
                    boxColor = '#9CA3AF'; // Gray for white
                    labelBgColor = '#9CA3AF';
                } else if (classNameLower.includes('bercak') || classNameLower.includes('spot')) {
                    boxColor = '#A855F7'; // Purple for spots
                    labelBgColor = '#A855F7';
                }
                
                // Format label text (like Roboflow: lowercase with spaces)
                className = className.toLowerCase().replace(/_/g, ' ').trim();
                const confidencePercent = Math.round(confidence * 100);
                const confidenceDecimal = (confidence * 100).toFixed(1); // 1 decimal place
                
                // Validate confidence value
                if (isNaN(confidence) || confidence <= 0) {
                    console.warn(`⚠️ Invalid confidence for detection ${index + 1}:`, confidence);
                    return; // Skip this detection
                }
                
                // Draw bounding box with thicker line (Roboflow style)
                ctx.strokeStyle = boxColor;
                ctx.lineWidth = 4;
                ctx.strokeRect(sx1, sy1, width, height);
                
                // Draw label with background - ALWAYS show confidence (Roboflow style)
                const labelText = `${className} ${confidenceDecimal}%`;
                
                // Set font for label
                ctx.font = 'bold 16px Arial, sans-serif';
                ctx.textBaseline = 'top';
                
                // Measure text
                const textMetrics = ctx.measureText(labelText);
                const textWidth = textMetrics.width;
                const textHeight = 22;
                const padding = 6;
                
                // Calculate label position (above bounding box)
                let labelY = sy1 - textHeight - padding;
                if (labelY < 0) {
                    // If label would be off-screen at top, place it inside the box
                    labelY = sy1 + padding;
                }
                
                // Draw label background (Roboflow style - solid color with rounded look)
                ctx.fillStyle = labelBgColor;
                ctx.fillRect(sx1, labelY, textWidth + padding * 2, textHeight + padding);
                
                // Draw label text (white text)
                ctx.fillStyle = '#FFFFFF';
                ctx.fillText(labelText, sx1 + padding, labelY + padding / 2);
                
                // Optional: Draw thin border around label for better visibility
                ctx.strokeStyle = '#FFFFFF';
                ctx.lineWidth = 1;
                ctx.strokeRect(sx1, labelY, textWidth + padding * 2, textHeight + padding);
                
                // Debug logging (only log first few detections to avoid spam)
                if (index < 3) {
                    console.log(`✓ Detection ${index + 1} drawn:`, {
                        class: className,
                        confidence: confidenceDecimal + '%',
                        bbox: [sx1, sy1, sx2, sy2],
                        label: labelText
                    });
                }
            });
        }

        // Display overlay image from API (with confidence already drawn by FastAPI)
        function displayOverlayImage(base64Image) {
            if (!base64Image) {
                console.warn('No overlay image provided');
                isUsingOverlayImage = false;
                return;
            }
            
            console.log('Displaying overlay image from API (has confidence labels)');
            const img = new Image();
            img.onload = function() {
                if (!mlDetectionEnabled || !detectionCanvas) return; // Don't draw if detection is stopped
                
                // Validate canvas dimensions
                if (detectionCanvas.width === 0 || detectionCanvas.height === 0) {
                    console.warn('Canvas dimensions invalid, skipping overlay image');
                    isUsingOverlayImage = false;
                    return;
                }
                
                const ctx = detectionCanvas.getContext('2d');
                if (!ctx) {
                    console.error('Failed to get canvas context');
                    isUsingOverlayImage = false;
                    return;
                }
                
                // Clear canvas first
                ctx.clearRect(0, 0, detectionCanvas.width, detectionCanvas.height);
                
                // Draw overlay image (already has bounding boxes and confidence)
                // Scale image to fit canvas
                try {
                    ctx.drawImage(img, 0, 0, detectionCanvas.width, detectionCanvas.height);
                    isUsingOverlayImage = true;
                    console.log('✅ Overlay image displayed successfully');
                } catch (drawError) {
                    console.error('Error drawing overlay image:', drawError);
                    isUsingOverlayImage = false;
                    // Fallback to canvas drawing
                    if (cachedDetections && cachedDetections.length > 0) {
                        drawDetections(cachedDetections);
                    }
                }
            };
            img.onerror = function() {
                console.error('Failed to load overlay image');
                isUsingOverlayImage = false;
                // Fallback to canvas drawing
                if (cachedDetections) {
                    drawDetections(cachedDetections);
                }
            };
            img.src = 'data:image/jpeg;base64,' + base64Image;
        }

        // ============================================
        // IMAGE UPLOAD & DETECTION
        // ============================================
        const imageUpload = document.getElementById('imageUpload');
        const uploadPreview = document.getElementById('uploadPreview');
        const uploadedImage = document.getElementById('uploadedImage');
        const detectImageBtn = document.getElementById('detectImageBtn');
        const clearUploadBtn = document.getElementById('clearUploadBtn');
        const detectionLoading = document.getElementById('detectionLoading');
        const detectionResult = document.getElementById('detectionResult');
        const detectionEmpty = document.getElementById('detectionEmpty');
        const resultImage = document.getElementById('resultImage');
        const resultCanvas = document.getElementById('resultCanvas');
        const resultCount = document.getElementById('resultCount');
        const resultConfidence = document.getElementById('resultConfidence');
        const resultClasses = document.getElementById('resultClasses');
        
        let uploadedFile = null;
        
        // Handle Image Upload
        imageUpload.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (!file) return;
            
            // Validate file type
            if (!file.type.startsWith('image/')) {
                alert('File harus berupa gambar!');
                return;
            }
            
            uploadedFile = file;
            
            // Show preview
            const reader = new FileReader();
            reader.onload = (e) => {
                uploadedImage.src = e.target.result;
                uploadPreview.classList.remove('hidden');
                detectionResult.classList.add('hidden');
                detectionEmpty.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        });
        
        // Clear Upload
        clearUploadBtn.addEventListener('click', () => {
            imageUpload.value = '';
            uploadedFile = null;
            uploadPreview.classList.add('hidden');
            detectionResult.classList.add('hidden');
            detectionEmpty.classList.remove('hidden');
        });
        
        // Detect Image
        detectImageBtn.addEventListener('click', async () => {
            if (!uploadedFile) {
                alert('Pilih gambar terlebih dahulu!');
                return;
            }
            
            // Show loading
            detectionLoading.classList.remove('hidden');
            detectionResult.classList.add('hidden');
            detectionEmpty.classList.add('hidden');
            detectImageBtn.disabled = true;
            
            try {
                // Validate file
                if (!uploadedFile || uploadedFile.size === 0) {
                    throw new Error('File kosong atau tidak valid');
                }
                
                // Check file type
                const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
                const fileType = uploadedFile.type || '';
                const fileName = uploadedFile.name || '';
                
                const isValidType = validTypes.includes(fileType) || 
                                   /\.(jpg|jpeg|png|gif|webp)$/i.test(fileName);
                
                if (!isValidType) {
                    throw new Error('Format file tidak didukung. Gunakan JPG, PNG, atau GIF');
                }
                
                console.log('Uploading file:', {
                    name: fileName,
                    type: fileType,
                    size: uploadedFile.size
                });
                
                // Prepare form data - confidence threshold 50% (minimum)
                const formData = new FormData();
                formData.append('file', uploadedFile, fileName); // Explicitly set filename
                formData.append('confidence_threshold', '0.5'); // 50% minimum seperti Roboflow
                
                console.log('Detection settings:', {
                    confidence_threshold: '0.5 (50% - minimum)'
                });
                
                // Send to API with better error handling
                const response = await fetch(`${ML_API_URL}/detect`, {
                    method: 'POST',
                    body: formData,
                    // Don't set Content-Type header - let browser set it automatically for FormData
                });
                
                // Get error message from response if available
                if (!response.ok) {
                    let errorMessage = `API error: ${response.status}`;
                    try {
                        const errorData = await response.json();
                        errorMessage = errorData.detail || errorMessage;
                    } catch (e) {
                        const errorText = await response.text();
                        errorMessage = errorText || errorMessage;
                    }
                    throw new Error(errorMessage);
                }
                
                const result = await response.json();
                
                // Hide loading
                detectionLoading.classList.add('hidden');
                detectImageBtn.disabled = false;
                
                if (result.success) {
                    // Display results
                    displayDetectionResult(result);
                } else {
                    alert('Gagal mendeteksi bercak. Coba lagi.');
                }
            } catch (error) {
                console.error('Detection error:', error);
                alert('Error: ' + error.message);
                detectionLoading.classList.add('hidden');
                detectImageBtn.disabled = false;
            }
        });
        
        // Display Detection Result
        function displayDetectionResult(result) {
            const detections = result.detections || [];
            const summary = result.summary || {};
            
            // Update stats
            resultCount.textContent = summary.count || 0;
            const avgConf = summary.average_confidence || 0;
            resultConfidence.textContent = (avgConf * 100).toFixed(1) + '%';
            
            // Update classes
            resultClasses.innerHTML = '';
            if (summary.classes && summary.classes.length > 0) {
                summary.classes.forEach(className => {
                    const badge = document.createElement('span');
                    badge.className = 'px-3 py-1 bg-green-200 text-green-800 rounded-full text-sm font-semibold';
                    badge.textContent = className;
                    resultClasses.appendChild(badge);
                });
            } else {
                resultClasses.innerHTML = '<span class="text-gray-500 text-sm">Tidak ada bercak terdeteksi</span>';
            }
            
            // Display image with overlay
            if (result.image_with_detections) {
                // If API returns base64 image
                resultImage.src = `data:image/jpeg;base64,${result.image_with_detections}`;
            } else {
                // Use original image and draw detections manually
                resultImage.src = uploadedImage.src;
                drawDetectionsOnCanvas(resultCanvas, detections, resultImage);
            }
            
            // Show result
            detectionResult.classList.remove('hidden');
            detectionEmpty.classList.add('hidden');
        }
        
        // Draw Detections on Canvas
        function drawDetectionsOnCanvas(canvas, detections, img) {
            if (!detections || detections.length === 0) {
                return;
            }
            
            // Wait for image to load
            img.onload = function() {
                canvas.width = img.width;
                canvas.height = img.height;
                canvas.style.width = '100%';
                canvas.style.height = 'auto';
                
                const ctx = canvas.getContext('2d');
                
                detections.forEach((det, index) => {
                    const [x1, y1, x2, y2] = det.bbox;
                    const confidence = parseFloat(det.confidence) || 0;
                    let className = det.class_name || 'object';
                    
                    // Choose color
                    let boxColor = '#EC4899';
                    if (className.toLowerCase().includes('brown')) boxColor = '#D97706';
                    if (className.toLowerCase().includes('white')) boxColor = '#9CA3AF';
                    if (className.toLowerCase().includes('bercak')) boxColor = '#A855F7';
                    
                    // Draw bounding box
                    ctx.strokeStyle = boxColor;
                    ctx.lineWidth = 4;
                    ctx.strokeRect(x1, y1, x2 - x1, y2 - y1);
                    
                    // Draw label
                    const confidencePercent = (confidence * 100).toFixed(1);
                    const labelText = `${className} ${confidencePercent}%`;
                    
                    ctx.font = 'bold 16px Arial, sans-serif';
                    ctx.textBaseline = 'top';
                    
                    const textMetrics = ctx.measureText(labelText);
                    const textWidth = textMetrics.width;
                    const textHeight = 22;
                    const padding = 6;
                    
                    let labelY = y1 - textHeight - padding;
                    if (labelY < 0) labelY = y1 + padding;
                    
                    // Label background
                    ctx.fillStyle = boxColor;
                    ctx.fillRect(x1, labelY, textWidth + padding * 2, textHeight + padding);
                    
                    // Label text
                    ctx.fillStyle = '#FFFFFF';
                    ctx.fillText(labelText, x1 + padding, labelY + padding / 2);
                });
            };
            
            // Trigger load if already loaded
            if (img.complete) {
                img.onload();
            }
        }

        // Capture Screenshot
        captureBtn.addEventListener('click', () => {
            const canvas = document.createElement('canvas');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(video, 0, 0);
            
            // Convert to blob and download
            canvas.toBlob((blob) => {
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = `drone-capture-${Date.now()}.jpg`;
                a.click();
                URL.revokeObjectURL(url);
            }, 'image/jpeg', 0.9);
        });

        // Cleanup on page unload
        window.addEventListener('beforeunload', () => {
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
            }
        });

        // Handle delete scan confirmation
        const deleteForms = document.querySelectorAll('.delete-scan-form');
        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                Swal.fire({
                    title: 'Hapus Data Scan?',
                    text: "Apakah Anda yakin ingin menghapus data scan ini? Tindakan ini tidak dapat dibatalkan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Show loading
                        Swal.fire({
                            title: 'Menghapus...',
                            text: 'Sedang menghapus data scan',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                        
                        // Submit form
                        form.submit();
                    }
                });
            });
        });

        // Handle delete all scans confirmation
        const deleteAllForm = document.querySelector('.delete-all-form');
        if (deleteAllForm) {
            deleteAllForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                Swal.fire({
                    title: 'Hapus Semua Data Scan?',
                    text: "Apakah Anda yakin ingin menghapus SEMUA data scan? Tindakan ini tidak dapat dibatalkan dan akan menghapus semua data scan Anda!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Hapus Semua!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    dangerMode: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Show loading
                        Swal.fire({
                            title: 'Menghapus...',
                            text: 'Sedang menghapus semua data scan',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                        
                        // Submit form
                        deleteAllForm.submit();
                    }
                });
            });
        }
    </script>
    @endpush
@endsection

