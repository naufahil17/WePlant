@extends('layouts.app')

@section('title', 'Hasil Lacak Pengiriman | WePlan(t)')

@section('content')
    <section class="bg-green-50 py-16 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 md:px-6">
            @auth
                @if(auth()->user()->role === 'farmer')
                    <div class="mb-6">
                        <a href="{{ route('farmer.dashboard') }}" class="inline-flex items-center gap-2 text-green-600 hover:text-green-800 font-semibold transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Kembali ke Dashboard
                        </a>
                    </div>
                @endif
            @endauth
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold text-green-900 mb-4">Status Pesanan</h1>
                <a href="{{ route('tracking') }}" class="text-green-600 hover:text-green-800 text-sm font-medium inline-flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Lacak Pesanan Lain
                </a>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12 mb-6">
                {{-- Order Info --}}
                <div class="border-b border-green-200 pb-6 mb-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-4">
                        <div>
                            <h2 class="text-2xl font-bold text-green-900 mb-2">Pesanan {{ $order->order_number }}</h2>
                            <p class="text-green-600 text-sm">Tanggal Pemesanan: {{ $order->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    @php
                        $statusMap = [
                            'pending' => ['label' => 'Menunggu Konfirmasi', 'color' => 'bg-gray-100 text-gray-800'],
                            'payment_confirmed' => ['label' => 'Pembayaran Dikonfirmasi', 'color' => 'bg-blue-100 text-blue-800'],
                            'processing' => ['label' => 'Diproses', 'color' => 'bg-purple-100 text-purple-800'],
                            'shipped' => ['label' => 'Dikirim', 'color' => 'bg-indigo-100 text-indigo-800'],
                            'completed' => ['label' => 'Selesai', 'color' => 'bg-green-100 text-green-800'],
                            'cancelled' => ['label' => 'Dibatalkan', 'color' => 'bg-red-100 text-red-800'],
                        ];
                        $status = $statusMap[$order->status] ?? ['label' => ucfirst($order->status), 'color' => 'bg-gray-100 text-gray-800'];
                    @endphp
                        <span class="px-4 py-2 rounded-full text-sm font-semibold {{ $status['color'] }}">
                            {{ $status['label'] }}
                        </span>
                    </div>
                </div>

                {{-- Order Items --}}
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-green-900 mb-4">Detail Pesanan</h3>
                    <div class="space-y-4">
                        @foreach($order->items as $item)
                            <div class="flex items-center gap-4 p-4 bg-green-50 rounded-lg">
                                <div class="w-20 h-20 rounded-lg overflow-hidden bg-green-100 flex-shrink-0">
                                    <img src="{{ $item->product->image ?? 'https://via.placeholder.com/80' }}" 
                                         alt="{{ $item->product->name ?? 'Produk' }}" 
                                         class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-green-900">{{ $item->product->name ?? 'Produk tidak ditemukan' }}</h4>
                                    <p class="text-sm text-green-600">Qty: {{ $item->quantity }} × Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-green-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Order Summary --}}
                <div class="border-t border-green-200 pt-6">
                    <div class="space-y-3">
                        <div class="flex justify-between text-green-700">
                            <span>Subtotal</span>
                            <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-green-700">
                            <span>Ongkir</span>
                            <span>Termasuk dalam total</span>
                        </div>
                        <div class="border-t border-green-200 pt-3">
                            <div class="flex justify-between text-xl font-bold text-green-900">
                                <span>Total</span>
                                <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Shipping Info --}}
            <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12 mb-6">
                <h3 class="text-lg font-semibold text-green-900 mb-4">Informasi Pengiriman</h3>
                <div class="space-y-3 text-green-700">
                    <div>
                        <p class="font-semibold text-green-900 mb-1">Nama Penerima</p>
                        <p>{{ $order->name }}</p>
                    </div>
                    <div>
                        <p class="font-semibold text-green-900 mb-1">Alamat</p>
                        <p>{{ $order->address }}, {{ $order->city }}, {{ $order->postal_code }}</p>
                    </div>
                    <div>
                        <p class="font-semibold text-green-900 mb-1">Telepon</p>
                        <p>{{ $order->phone }}</p>
                    </div>
                    <div>
                        <p class="font-semibold text-green-900 mb-1">Email</p>
                        <p>{{ $order->email }}</p>
                    </div>
                    <div>
                        <p class="font-semibold text-green-900 mb-1">Metode Pembayaran</p>
                        <p class="capitalize">
                            @if($order->payment_method === 'transfer')
                                Transfer Bank
                            @elseif($order->payment_method === 'bank')
                                Bank Transfer
                            @else
                                {{ strtoupper($order->payment_method) }}
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            {{-- Status Timeline --}}
            <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12">
                <h3 class="text-lg font-semibold text-green-900 mb-6">Timeline Status</h3>
                <div class="relative">
                    @php
                        $statuses = [
                            'pending' => ['label' => 'Pesanan Diterima', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                            'payment_confirmed' => ['label' => 'Pembayaran Dikonfirmasi', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                            'processing' => ['label' => 'Pesanan Diproses', 'icon' => 'M12 6v6m0 0v6m0-6h6m-6 0H6'],
                            'shipped' => ['label' => 'Pesanan Dikirim', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
                            'completed' => ['label' => 'Pesanan Selesai', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                            'cancelled' => ['label' => 'Pesanan Dibatalkan', 'icon' => 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z'],
                        ];
                        $currentStatusIndex = array_search($order->status, array_keys($statuses));
                    @endphp
                    @foreach($statuses as $key => $statusInfo)
                        @php
                            $isActive = $currentStatusIndex !== false && array_search($key, array_keys($statuses)) <= $currentStatusIndex;
                            $isCurrent = $key === $order->status;
                        @endphp
                        <div class="flex items-start gap-4 mb-6 last:mb-0">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 rounded-full flex items-center justify-center {{ $isActive ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-400' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $statusInfo['icon'] }}" />
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1 pt-2">
                                <p class="font-semibold {{ $isActive ? 'text-green-900' : 'text-gray-400' }}">
                                    {{ $statusInfo['label'] }}
                                </p>
                                @if($isCurrent && $order->updated_at)
                                    <p class="text-sm text-green-600 mt-1">
                                        {{ $order->updated_at->format('d M Y, H:i') }}
                                    </p>
                                @endif
                            </div>
                        </div>
                        @if(!$loop->last)
                            <div class="ml-6 mb-6">
                                <div class="w-0.5 h-8 {{ $isActive ? 'bg-green-600' : 'bg-gray-200' }}"></div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection

