@extends('layouts.dashboard')

@section('title', 'Dashboard Mitra | WePlan(t)')
@section('page-title', 'Welcome')

@section('content')
    {{-- Top Row Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-2xl p-6 shadow-lg animate-fade-in">
            <h3 class="text-lg font-semibold text-green-600 mb-4">Total Produk</h3>
            <p class="text-3xl font-bold text-green-900 mb-2">{{ $stats['total_products'] }}</p>
            <a href="{{ route('partner.products') }}" class="text-sm text-green-600 hover:text-green-700">Lihat semua →</a>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg animate-fade-in" style="animation-delay: 0.1s">
            <h3 class="text-lg font-semibold text-green-600 mb-4">Produk Disetujui</h3>
            <p class="text-3xl font-bold text-green-900 mb-2">{{ $stats['approved_products'] }}</p>
            <p class="text-sm text-green-600">Aktif di toko</p>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg animate-fade-in" style="animation-delay: 0.2s">
            <h3 class="text-lg font-semibold text-yellow-600 mb-4">Menunggu Persetujuan</h3>
            <p class="text-3xl font-bold text-yellow-900 mb-2">{{ $stats['pending_products'] }}</p>
            <p class="text-sm text-yellow-600">Dalam review admin</p>
        </div>
    </div>
    
    {{-- Notifications --}}
    <div class="mb-6 space-y-3">
        @if($stats['pending_products'] > 0)
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-800 px-4 py-3 rounded-lg">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <div>
                        <p class="font-semibold">Produk Menunggu Persetujuan</p>
                        <p class="text-sm">Anda memiliki {{ $stats['pending_products'] }} produk yang menunggu persetujuan admin.</p>
                    </div>
                </div>
            </div>
        @endif

        @if(isset($outOfStockProducts) && $outOfStockProducts->count() > 0)
            <div class="bg-red-100 border-l-4 border-red-500 text-red-800 px-4 py-3 rounded-lg">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="flex-1">
                        <p class="font-semibold">Peringatan Stok Habis</p>
                        <p class="text-sm">Anda memiliki {{ $outOfStockProducts->count() }} produk yang stoknya sudah habis:</p>
                        <ul class="text-sm mt-1 list-disc list-inside">
                            @foreach($outOfStockProducts->take(3) as $product)
                                <li>{{ $product->name }}</li>
                            @endforeach
                            @if($outOfStockProducts->count() > 3)
                                <li>dan {{ $outOfStockProducts->count() - 3 }} produk lainnya</li>
                            @endif
                        </ul>
                        <a href="{{ route('partner.products') }}" class="text-sm font-semibold underline mt-2 inline-block">Kelola Produk →</a>
                    </div>
                </div>
            </div>
        @endif

        @if(isset($lowStockProducts) && $lowStockProducts->count() > 0)
            <div class="bg-orange-100 border-l-4 border-orange-500 text-orange-800 px-4 py-3 rounded-lg">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <div class="flex-1">
                        <p class="font-semibold">Peringatan Stok Terbatas</p>
                        <p class="text-sm">Anda memiliki {{ $lowStockProducts->count() }} produk dengan stok terbatas (≤10 unit):</p>
                        <ul class="text-sm mt-1 list-disc list-inside">
                            @foreach($lowStockProducts->take(3) as $product)
                                <li>{{ $product->name }} ({{ $product->stock }} unit)</li>
                            @endforeach
                            @if($lowStockProducts->count() > 3)
                                <li>dan {{ $lowStockProducts->count() - 3 }} produk lainnya</li>
                            @endif
                        </ul>
                        <a href="{{ route('partner.products') }}" class="text-sm font-semibold underline mt-2 inline-block">Kelola Produk →</a>
                    </div>
                </div>
            </div>
        @endif

        @if(isset($newOrdersCount) && $newOrdersCount > 0)
            <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-800 px-4 py-3 rounded-lg">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <div class="flex-1">
                        <p class="font-semibold">Pesanan Baru Perlu Ditangani</p>
                        <p class="text-sm">Anda memiliki {{ $newOrdersCount }} pesanan yang perlu ditangani (menunggu atau sedang diproses).</p>
                        <a href="{{ route('partner.orders', ['status' => 'pending']) }}" class="text-sm font-semibold underline mt-2 inline-block">Lihat Pesanan →</a>
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- Revenue Card --}}
    @if(isset($totalRevenue) && $totalRevenue > 0)
        <div class="mb-6 bg-gradient-to-r from-green-500 to-green-600 rounded-2xl p-6 text-white animate-fade-in">
            <h3 class="text-lg font-semibold mb-2">Total Pendapatan</h3>
            <p class="text-3xl font-bold">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            <p class="text-green-50 text-sm mt-1">Dari pesanan yang selesai</p>
        </div>
    @endif

    {{-- Recent Orders --}}
    @if(isset($recentOrders) && $recentOrders->count() > 0)
        <div class="mb-6 bg-white rounded-2xl shadow-lg p-6 animate-fade-in">
            <h3 class="text-xl font-bold text-green-900 mb-4">Pesanan Terbaru</h3>
            <div class="space-y-3">
                @foreach($recentOrders as $order)
                    <div class="flex items-center justify-between p-4 bg-green-50 rounded-lg border border-green-200">
                        <div class="flex-1">
                            <p class="font-semibold text-green-900">#{{ $order->id }}</p>
                            <p class="text-sm text-green-600">{{ $order->user->name ?? 'Guest' }}</p>
                            <p class="text-xs text-green-500">{{ $order->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-green-900">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                            <span class="inline-block px-2 py-1 text-xs rounded-full 
                                @if($order->status === 'completed') bg-green-100 text-green-800
                                @elseif($order->status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($order->status === 'processing') bg-blue-100 text-blue-800
                                @elseif($order->status === 'shipped') bg-indigo-100 text-indigo-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-4">
                <a href="{{ route('partner.orders') }}" class="text-sm text-green-600 hover:text-green-700 font-semibold">
                    Lihat semua pesanan →
                </a>
            </div>
        </div>
    @endif

    {{-- Bottom Row Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Sales Graph (Chart.js Line Chart) --}}
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <h3 class="text-xl font-semibold text-green-900 mb-4">Grafik Penjualan (6 Bulan Terakhir)</h3>
            <div class="h-80">
                @if(isset($monthlySales) && count($monthlySales) > 0)
                    @php
                        $labels = array_column($monthlySales, 'month');
                        $salesData = array_column($monthlySales, 'sales');
                    @endphp
                    <canvas id="salesChart"></canvas>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const ctx = document.getElementById('salesChart');
                            const salesData = @json($salesData);
                            const labels = @json($labels);
                            
                            new Chart(ctx, {
                                type: 'line',
                                data: {
                                    labels: labels,
                                    datasets: [{
                                        label: 'Penjualan',
                                        data: salesData,
                                        borderColor: 'rgb(16, 185, 129)',
                                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                                        borderWidth: 3,
                                        fill: true,
                                        tension: 0.4,
                                        pointRadius: 5,
                                        pointHoverRadius: 7,
                                        pointBackgroundColor: 'rgb(16, 185, 129)',
                                        pointBorderColor: '#fff',
                                        pointBorderWidth: 2,
                                        pointHoverBackgroundColor: 'rgb(5, 150, 105)',
                                        pointHoverBorderColor: '#fff',
                                        pointHoverBorderWidth: 3,
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,
                                    plugins: {
                                        legend: {
                                            display: false
                                        },
                                        tooltip: {
                                            backgroundColor: 'rgba(31, 41, 55, 0.95)',
                                            padding: 12,
                                            titleFont: {
                                                size: 14,
                                                weight: 'bold'
                                            },
                                            bodyFont: {
                                                size: 13
                                            },
                                            callbacks: {
                                                label: function(context) {
                                                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y);
                                                }
                                            },
                                            displayColors: false,
                                            borderColor: 'rgb(16, 185, 129)',
                                            borderWidth: 1,
                                            cornerRadius: 8,
                                            titleColor: '#fff',
                                            bodyColor: '#fff'
                                        }
                                    },
                                    scales: {
                                        y: {
                                            beginAtZero: true,
                                            grid: {
                                                color: 'rgba(229, 231, 235, 0.5)',
                                                lineWidth: 1,
                                                drawBorder: false
                                            },
                                            ticks: {
                                                color: '#059669',
                                                font: {
                                                    size: 11,
                                                    weight: '500'
                                                },
                                                callback: function(value) {
                                                    if (value >= 1000000) {
                                                        return 'Rp ' + (value / 1000000).toFixed(1) + 'Jt';
                                                    } else if (value >= 1000) {
                                                        return 'Rp ' + (value / 1000).toFixed(0) + 'Rb';
                                                    }
                                                    return 'Rp ' + value;
                                                }
                                            }
                                        },
                                        x: {
                                            grid: {
                                                display: false,
                                                drawBorder: false
                                            },
                                            ticks: {
                                                color: '#059669',
                                                font: {
                                                    size: 11,
                                                    weight: '500'
                                                }
                                            }
                                        }
                                    },
                                    interaction: {
                                        intersect: false,
                                        mode: 'index'
                                    },
                                    animation: {
                                        duration: 1500,
                                        easing: 'easeInOutQuart'
                                    }
                                }
                            });
                        });
                    </script>
                @else
                    <div class="h-full flex items-center justify-center">
                        <div class="text-center text-green-600">
                            <svg class="w-16 h-16 mx-auto mb-4 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path>
                            </svg>
                            <p class="text-sm font-medium">Belum ada data penjualan</p>
                            <p class="text-xs text-green-500 mt-1">Data akan muncul setelah ada pesanan yang selesai</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Best Selling Products --}}
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <h3 class="text-xl font-semibold text-green-900 mb-4">Produk Terlaris</h3>
            <div class="space-y-4">
                @if(isset($bestSellingProducts) && $bestSellingProducts->count() > 0)
                    @php
                        $maxSold = max(1, (int)($bestSellingProducts->max('total_sold') ?? 1));
                    @endphp
                    @foreach($bestSellingProducts as $index => $item)
                        @php
                            $totalSold = (int)($item->total_sold ?? 0);
                            $percentage = $maxSold > 0 ? ($totalSold / $maxSold) * 100 : 0;
                        @endphp
                        <div class="flex items-center gap-3">
                            <span class="text-sm font-semibold text-green-900 w-8">{{ $index + 1 }}.</span>
                            <span class="text-sm text-green-800 flex-1 truncate">{{ $item->product->name ?? 'Produk tidak ditemukan' }}</span>
                            <div class="flex-1 bg-green-200 rounded-full h-3">
                                <div class="bg-green-700 h-3 rounded-full" style="width: {{ $percentage }}%;"></div>
                            </div>
                            <span class="text-xs text-green-600 w-16 text-right">{{ $totalSold }} terjual</span>
                        </div>
                    @endforeach
                @else
                    <div class="text-center text-green-600 py-8">
                        <p class="text-sm">Belum ada produk yang terjual</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

