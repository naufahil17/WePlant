@extends('layouts.dashboard')

@section('title', 'Dashboard Petani | WePlan(t)')
@section('page-title', 'Welcome')

@section('content')
    {{-- Drone Status Card --}}
    <div class="mb-6">
        @php
            $isOnline = $droneInfo['is_online'] ?? false;
            $hasScans = $droneInfo['has_scans'] ?? false;
            $bgClass = $isOnline ? 'from-emerald-500 via-green-500 to-emerald-600' : 'from-slate-500 via-gray-500 to-slate-600';
            $statusText = $isOnline ? 'Online' : 'Offline';
            $statusDotClass = $isOnline ? 'bg-emerald-400 shadow-emerald-400/50' : 'bg-slate-400 shadow-slate-400/50';
            $pulseClass = $isOnline ? 'animate-pulse' : '';
            $iconPath = $isOnline 
                ? 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'
                : 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z';
        @endphp
        <div class="bg-gradient-to-br {{ $bgClass }} rounded-3xl shadow-2xl p-8 text-white overflow-hidden relative animate-fade-in">
            {{-- Decorative background pattern --}}
            <div class="absolute top-0 right-0 -mt-4 -mr-4 w-32 h-32 bg-white opacity-5 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 -mb-4 -ml-4 w-24 h-24 bg-white opacity-5 rounded-full blur-2xl"></div>
            
            <div class="relative z-10">
                <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
                    {{-- Left Section: Status Info --}}
                    <div class="flex items-start gap-5 flex-1">
                        {{-- Status Text --}}
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-3 mb-2">
                                <p class="text-white text-sm font-semibold uppercase tracking-wider opacity-80">Status Drone</p>
                                <div class="flex items-center gap-2">
                                    <span class="relative flex h-3 w-3">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full {{ $statusDotClass }} opacity-75 {{ $pulseClass }}"></span>
                                        <span class="relative inline-flex rounded-full h-3 w-3 {{ $statusDotClass }}"></span>
                                    </span>
                                </div>
                            </div>
                            <h2 class="text-4xl font-extrabold mb-4 tracking-tight">{{ $statusText }}</h2>
                            @if(!$hasScans)
                                <div class="flex items-center gap-2 text-white/90">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <p class="text-sm font-medium">Belum ada data scan</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    {{-- Right Section: Action Button --}}
                    <div class="flex-shrink-0 w-full lg:w-auto">
                        @php
                            $buttonTextColor = $isOnline ? 'text-emerald-600' : 'text-slate-600';
                        @endphp
                        <a href="{{ route('farmer.drone') }}" class="group inline-flex items-center justify-center gap-3 px-8 py-4 bg-white {{ $buttonTextColor }} rounded-xl font-bold text-base shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 hover:bg-opacity-95 transform">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:scale-110 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                            <span>Drone Feed</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:translate-x-1 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-600 text-sm font-medium">Total Data Scan</p>
                    <p class="text-3xl font-bold text-green-900 mt-2">{{ $totalScans }}</p>
                </div>
                <div class="bg-green-100 p-3 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-600 text-sm font-medium">Total Pesanan</p>
                    <p class="text-3xl font-bold text-blue-900 mt-2">{{ $totalOrders }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-600 text-sm font-medium">Pesanan Menunggu</p>
                    <p class="text-3xl font-bold text-yellow-900 mt-2">{{ $pendingOrders }}</p>
                </div>
                <div class="bg-yellow-100 p-3 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-green-600">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-600 text-sm font-medium">Pesanan Selesai</p>
                    <p class="text-3xl font-bold text-green-900 mt-2">{{ $completedOrders }}</p>
                </div>
                <div class="bg-green-100 p-3 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6 mb-6">
        {{-- Scan Statistics --}}
        <div class="lg:col-span-1 bg-white rounded-2xl shadow-lg p-6">
            <h3 class="text-lg font-bold text-green-900 mb-4">Statistik Scan</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                    <div class="flex items-center gap-3">
                        <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                        <span class="text-green-700 font-medium">Tinggi (≥80%)</span>
                    </div>
                    <span class="text-green-900 font-bold">{{ $highConfidenceScans }}</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg">
                    <div class="flex items-center gap-3">
                        <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                        <span class="text-yellow-700 font-medium">Sedang (60-79%)</span>
                    </div>
                    <span class="text-yellow-900 font-bold">{{ $mediumConfidenceScans }}</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                    <div class="flex items-center gap-3">
                        <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                        <span class="text-red-700 font-medium">Rendah (<60%)</span>
                    </div>
                    <span class="text-red-900 font-bold">{{ $lowConfidenceScans }}</span>
                </div>
            </div>
        </div>

        {{-- Recent Scans --}}
        <div class="lg:col-span-1 bg-white rounded-2xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-green-900">Scan Terbaru</h3>
                <a href="{{ route('farmer.drone') }}" class="text-green-600 hover:text-green-800 text-sm font-medium">Lihat Semua →</a>
            </div>
            <div class="space-y-3">
                @forelse($recentScans as $scan)
                    <div class="p-3 bg-green-50 rounded-lg border border-green-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-semibold text-green-900 text-sm">{{ $scan->scan_id }}</p>
                                <p class="text-xs text-green-600 mt-1">{{ $scan->scan_time->format('d M Y H:i') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-sm {{ $scan->confidence >= 80 ? 'text-green-600' : ($scan->confidence >= 60 ? 'text-yellow-600' : 'text-red-600') }}">
                                    {{ number_format($scan->confidence, 1) }}%
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-green-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto mb-2 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <p class="text-sm">Belum ada data scan</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Recent Orders --}}
        <div class="lg:col-span-1 bg-white rounded-2xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-green-900">Pesanan Terbaru</h3>
                <a href="{{ route('farmer.orders') }}" class="text-green-600 hover:text-green-800 text-sm font-medium">Lihat Semua →</a>
            </div>
            <div class="space-y-3">
                @forelse($recentOrders as $order)
                    <div class="p-3 bg-blue-50 rounded-lg border border-blue-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-semibold text-blue-900 text-sm">{{ $order->order_number }}</p>
                                <p class="text-xs text-blue-600 mt-1">{{ $order->created_at->format('d M Y') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-sm text-blue-900">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                                @php
                                    $statusMap = [
                                        'pending' => 'Menunggu',
                                        'processing' => 'Diproses',
                                        'shipped' => 'Dikirim',
                                        'completed' => 'Selesai',
                                        'cancelled' => 'Dibatalkan',
                                    ];
                                    $statusColor = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'processing' => 'bg-blue-100 text-blue-800',
                                        'shipped' => 'bg-blue-100 text-blue-800',
                                        'completed' => 'bg-green-100 text-green-800',
                                        'cancelled' => 'bg-red-100 text-red-800',
                                    ];
                                @endphp
                                <span class="text-xs px-2 py-1 rounded-full {{ $statusColor[$order->status] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ $statusMap[$order->status] ?? ucfirst($order->status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto mb-2 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        <p class="text-sm">Belum ada pesanan</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Garden Information and Map --}}
    <div class="grid lg:grid-cols-2 gap-6">
        {{-- Garden Information --}}
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <h3 class="text-lg font-bold text-green-900 mb-4">Informasi Kebun</h3>
            <div class="space-y-4">
                @if($gardenInfo['land_area'])
                    <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                        <span class="text-green-700 font-medium">Luas Lahan</span>
                        <span class="text-green-900 font-bold">{{ number_format($gardenInfo['land_area'], 2) }} ha</span>
                    </div>
                @endif
                @if($gardenInfo['garden_location'])
                    <div class="p-3 bg-green-50 rounded-lg">
                        <p class="text-green-700 font-medium mb-1">Lokasi</p>
                        <p class="text-green-900">{{ $gardenInfo['garden_location'] }}</p>
                    </div>
                @endif
                @if($gardenInfo['soil_type'])
                    <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                        <span class="text-green-700 font-medium">Jenis Tanah</span>
                        <span class="text-green-900 font-bold">{{ ucfirst(str_replace('_', ' ', $gardenInfo['soil_type'])) }}</span>
                    </div>
                @endif
                @if($gardenInfo['planting_year'])
                    <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                        <span class="text-green-700 font-medium">Tahun Tanam</span>
                        <span class="text-green-900 font-bold">{{ $gardenInfo['planting_year'] }}</span>
                    </div>
                @endif
                @if(!$gardenInfo['land_area'] && !$gardenInfo['garden_location'])
                    <div class="text-center py-8 text-green-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto mb-2 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0012 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75z" />
                        </svg>
                        <p class="text-sm mb-3">Belum ada informasi kebun</p>
                        <a href="{{ route('farmer.garden') }}" class="inline-block px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition text-sm font-semibold">
                            Lengkapi Data Kebun
                        </a>
                    </div>
                @endif
            </div>
        </div>

        {{-- Farm Map --}}
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <h3 class="text-lg font-bold text-green-900 mb-4">Peta Kebun</h3>
            <div class="aspect-video rounded-xl overflow-hidden bg-green-200 border-2 border-green-300">
                @if($gardenInfo['latitude'] && $gardenInfo['longitude'])
                    <iframe 
                        width="100%" 
                        height="100%" 
                        style="border:0; margin:0; padding:0;" 
                        loading="lazy" 
                        allowfullscreen
                        referrerpolicy="no-referrer-when-downgrade"
                        src="https://www.openstreetmap.org/export/embed.html?bbox={{ $gardenInfo['longitude'] - 0.01 }},{{ $gardenInfo['latitude'] - 0.01 }},{{ $gardenInfo['longitude'] + 0.01 }},{{ $gardenInfo['latitude'] + 0.01 }}&layer=mapnik&marker={{ $gardenInfo['latitude'] }},{{ $gardenInfo['longitude'] }}">
                    </iframe>
                @else
                    <div class="w-full h-full flex items-center justify-center">
                        <div class="text-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-green-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                            </svg>
                            <p class="text-green-600 font-semibold">Peta akan muncul di sini</p>
                            <p class="text-sm text-green-500 mt-1">Setelah koordinat diisi</p>
                            <a href="{{ route('farmer.garden') }}" class="mt-3 inline-block px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition text-sm font-semibold">
                                Tambah Koordinat
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

@endsection

