@extends('layouts.dashboard')

@section('title', 'Dashboard Admin | WePlan(t)')
@section('page-title', 'Welcome')

@section('content')
            {{-- Summary Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                <div class="bg-white rounded-2xl p-6 shadow-lg animate-fade-in">
                    <h3 class="text-lg font-semibold text-green-600 mb-2">Total User</h3>
                    <p class="text-3xl font-bold text-green-900">{{ $stats['total_users'] }}</p>
                </div>
                <div class="bg-white rounded-2xl p-6 shadow-lg animate-fade-in" style="animation-delay: 0.1s">
                    <h3 class="text-lg font-semibold text-green-600 mb-2">Total Petani</h3>
                    <p class="text-3xl font-bold text-green-900">{{ $stats['total_farmers'] }}</p>
                </div>
                <div class="bg-white rounded-2xl p-6 shadow-lg animate-fade-in" style="animation-delay: 0.2s">
                    <h3 class="text-lg font-semibold text-green-600 mb-2">Total Mitra</h3>
                    <p class="text-3xl font-bold text-green-900">{{ $stats['total_partners'] }}</p>
                </div>
                <div class="bg-white rounded-2xl p-6 shadow-lg animate-fade-in" style="animation-delay: 0.3s">
                    <h3 class="text-lg font-semibold text-green-600 mb-2">Total Produk</h3>
                    <p class="text-3xl font-bold text-green-900">{{ $stats['total_products'] }}</p>
                </div>
            </div>
            
            @if($stats['pending_products'] > 0)
                <div class="mb-6 bg-yellow-100 border border-yellow-400 text-yellow-800 px-4 py-3 rounded-lg">
                    <p class="font-semibold">Ada {{ $stats['pending_products'] }} produk yang menunggu persetujuan. <a href="{{ route('admin.products') }}" class="underline">Lihat sekarang</a></p>
                </div>
            @endif

    {{-- Sales Graph --}}
    <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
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
                <div class="h-full flex items-center justify-center text-green-600">
                    <p>Belum ada data penjualan</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Registration Graphs --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <h3 class="text-xl font-semibold text-green-900 mb-4">Grafik Pendaftar Petani (6 Bulan Terakhir)</h3>
            <div class="h-80">
                @if(isset($farmerRegistrations) && count($farmerRegistrations) > 0)
                    @php
                        $labels = array_column($farmerRegistrations, 'month');
                        $farmerData = array_column($farmerRegistrations, 'count');
                    @endphp
                    <canvas id="farmerChart"></canvas>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const ctx = document.getElementById('farmerChart');
                            const farmerData = @json($farmerData);
                            const labels = @json($labels);
                            
                            new Chart(ctx, {
                                type: 'bar',
                                data: {
                                    labels: labels,
                                    datasets: [{
                                        label: 'Petani',
                                        data: farmerData,
                                        backgroundColor: 'rgba(34, 197, 94, 0.7)',
                                        borderColor: 'rgb(34, 197, 94)',
                                        borderWidth: 2,
                                        borderRadius: 6,
                                        borderSkipped: false,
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
                                                    return context.parsed.y + ' petani';
                                                }
                                            },
                                            displayColors: false,
                                            borderColor: 'rgb(34, 197, 94)',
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
                                                stepSize: 1,
                                                precision: 0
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
                                    animation: {
                                        duration: 1500,
                                        easing: 'easeInOutQuart'
                                    }
                                }
                            });
                        });
                    </script>
                @else
                    <div class="h-full flex items-center justify-center text-green-600">
                        <p>Belum ada data pendaftaran</p>
                    </div>
                @endif
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <h3 class="text-xl font-semibold text-green-900 mb-4">Grafik Pendaftar Mitra (6 Bulan Terakhir)</h3>
            <div class="h-80">
                @if(isset($partnerRegistrations) && count($partnerRegistrations) > 0)
                    @php
                        $labels = array_column($partnerRegistrations, 'month');
                        $partnerData = array_column($partnerRegistrations, 'count');
                    @endphp
                    <canvas id="partnerChart"></canvas>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const ctx = document.getElementById('partnerChart');
                            const partnerData = @json($partnerData);
                            const labels = @json($labels);
                            
                            new Chart(ctx, {
                                type: 'bar',
                                data: {
                                    labels: labels,
                                    datasets: [{
                                        label: 'Mitra',
                                        data: partnerData,
                                        backgroundColor: 'rgba(31, 184, 107, 0.7)',
                                        borderColor: 'rgb(42, 161, 109)',
                                        borderWidth: 2,
                                        borderRadius: 6,
                                        borderSkipped: false,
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
                                                    return context.parsed.y + ' mitra';
                                                }
                                            },
                                            displayColors: false,
                                            borderColor: 'rgb(59, 130, 246)',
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
                                                stepSize: 1,
                                                precision: 0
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
                                    animation: {
                                        duration: 1500,
                                        easing: 'easeInOutQuart'
                                    }
                                }
                            });
                        });
                    </script>
                @else
                    <div class="h-full flex items-center justify-center text-green-600">
                        <p>Belum ada data pendaftaran</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

