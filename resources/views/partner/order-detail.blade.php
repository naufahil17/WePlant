@extends('layouts.dashboard')

@section('title', 'Detail Pesanan | WePlan(t)')
@section('page-title', 'Detail Pesanan')

@section('content')
    <div class="space-y-6">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-2xl p-6 text-white animate-fade-in">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold mb-2">Detail Pesanan</h2>
                    <p class="text-green-50">Pesanan {{ $order->order_number }}</p>
                </div>
                <a href="{{ route('partner.orders') }}" class="px-4 py-2 bg-white text-green-600 rounded-lg hover:bg-green-50 transition font-semibold">
                    ← Kembali
                </a>
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-6">
            {{-- Order Info --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Order Items --}}
                <div class="bg-white rounded-2xl shadow-lg p-6 animate-fade-in">
                    <h3 class="text-xl font-bold text-green-900 mb-4">Item Pesanan</h3>
                    <div class="space-y-4">
                        @php
                            $partnerItems = $order->items->filter(function($item) {
                                return $item->product && $item->product->partner_id === auth()->id();
                            });
                        @endphp
                        @foreach($partnerItems as $item)
                            <div class="flex gap-4 p-4 border border-green-200 rounded-lg">
                                <div class="w-20 h-20 rounded-lg overflow-hidden bg-green-100 flex-shrink-0">
                                    <img src="{{ $item->product->image }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-green-900">{{ $item->product->name }}</h4>
                                    <p class="text-sm text-green-600">{{ $item->product->category }}</p>
                                    <div class="flex items-center justify-between mt-2">
                                        <span class="text-sm text-green-600">Qty: {{ $item->quantity }}</span>
                                        <span class="font-bold text-green-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Customer Info --}}
                <div class="bg-white rounded-2xl shadow-lg p-6 animate-fade-in">
                    <h3 class="text-xl font-bold text-green-900 mb-4">Informasi Pelanggan</h3>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-green-600">Nama</p>
                            <p class="font-semibold text-green-900">{{ $order->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-green-600">Email</p>
                            <p class="font-semibold text-green-900">{{ $order->email }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-green-600">Telepon</p>
                            <p class="font-semibold text-green-900">{{ $order->phone }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-green-600">Metode Pembayaran</p>
                            <p class="font-semibold text-green-900">
                                @if($order->payment_method === 'transfer')
                                    Transfer Bank
                                @elseif($order->payment_method === 'bank')
                                    Virtual Account
                                @else
                                    COD
                                @endif
                            </p>
                        </div>
                        <div class="md:col-span-2">
                            <p class="text-sm text-green-600">Alamat</p>
                            <p class="font-semibold text-green-900">{{ $order->address }}, {{ $order->city }} {{ $order->postal_code }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Order Summary --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-lg p-6 animate-fade-in sticky top-6">
                    <h3 class="text-xl font-bold text-green-900 mb-4">Ringkasan Pesanan</h3>
                    <div class="space-y-3 mb-4">
                        <div class="flex justify-between">
                            <span class="text-green-600">Status</span>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                   ($order->status === 'shipped' ? 'bg-indigo-100 text-indigo-800' : 
                                   ($order->status === 'processing' ? 'bg-purple-100 text-purple-800' : 
                                   ($order->status === 'payment_confirmed' ? 'bg-blue-100 text-blue-800' : 
                                   ($order->status === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800')))) }}">
                                @if($order->status === 'pending')
                                    Menunggu Konfirmasi
                                @elseif($order->status === 'payment_confirmed')
                                    Pembayaran Dikonfirmasi
                                @elseif($order->status === 'processing')
                                    Diproses
                                @elseif($order->status === 'shipped')
                                    Dikirim
                                @elseif($order->status === 'completed')
                                    Selesai
                                @else
                                    Dibatalkan
                                @endif
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-green-600">Tanggal Pesanan</span>
                            <span class="font-semibold text-green-900">{{ $order->created_at->format('d M Y H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-green-600">Jumlah Item</span>
                            <span class="font-semibold text-green-900">{{ $partnerItems->sum('quantity') }}</span>
                        </div>
                        <div class="border-t border-green-200 pt-3">
                            <div class="flex justify-between">
                                <span class="text-lg font-bold text-green-900">Total</span>
                                <span class="text-lg font-bold text-green-900">Rp {{ number_format($partnerItems->sum('subtotal'), 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="space-y-3 mt-6 pt-6 border-t border-green-200">
                        @if($order->status === 'pending')
                            {{-- Konfirmasi Pesanan (Pending) --}}
                            <form action="{{ route('partner.orders.update-status', $order->id) }}" method="POST" class="confirm-order-form" id="confirmOrderForm{{ $order->id }}">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="payment_confirmed">
                                <button type="submit" class="w-full px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold flex items-center justify-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Konfirmasi Pesanan
                                </button>
                            </form>
                            <p class="text-xs text-green-600 text-center mt-2">Klik untuk mengkonfirmasi pesanan yang menunggu</p>
                        @elseif($order->status === 'payment_confirmed')
                            {{-- Proses Pesanan (Payment Confirmed) --}}
                            <form action="{{ route('partner.orders.update-status', $order->id) }}" method="POST" class="process-order-form" id="processOrderForm{{ $order->id }}">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="processing">
                                <button type="submit" class="w-full px-6 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition font-semibold flex items-center justify-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Proses Pesanan
                                </button>
                            </form>
                            <p class="text-xs text-green-600 text-center mt-2">Klik untuk memproses pesanan yang sudah dikonfirmasi</p>
                        @elseif($order->status === 'processing')
                            {{-- Kirim Pesanan --}}
                            <form action="{{ route('partner.orders.update-status', $order->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="shipped">
                                <button type="submit" class="w-full px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-semibold flex items-center justify-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Kirim Pesanan
                                </button>
                            </form>
                        @elseif($order->status === 'shipped')
                            {{-- Selesaikan Pesanan --}}
                            <form action="{{ route('partner.orders.update-status', $order->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="completed">
                                <button type="submit" class="w-full px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold flex items-center justify-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Selesaikan Pesanan
                                </button>
                            </form>
                        @endif

                        {{-- Cancel Button --}}
                        @if(in_array($order->status, ['pending', 'payment_confirmed', 'processing', 'shipped']))
                            <form action="{{ route('partner.orders.cancel', $order->id) }}" method="POST" class="cancel-order-form">
                                @csrf
                                @method('POST')
                                <button type="submit" class="w-full px-6 py-3 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition font-semibold">
                                    Batal Pesanan
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        (function() {
            'use strict';
            
            // Confirm order form (for pending status) - use once to prevent double binding
            const confirmForm = document.querySelector('.confirm-order-form');
            if (confirmForm && !confirmForm.dataset.listenerAttached) {
                confirmForm.dataset.listenerAttached = 'true';
                confirmForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const form = this;
                    
                    // Check if SweetAlert2 is available
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Konfirmasi Pesanan?',
                            text: 'Apakah Anda yakin ingin mengkonfirmasi pesanan ini?',
                            icon: 'question',
                            showCancelButton: true,
                            confirmButtonColor: '#2563eb',
                            cancelButtonColor: '#6b7280',
                            confirmButtonText: 'Ya, Konfirmasi',
                            cancelButtonText: 'Batal',
                            reverseButtons: true,
                            customClass: {
                                popup: 'rounded-2xl',
                                confirmButton: 'px-6 py-2 rounded-lg font-semibold',
                                cancelButton: 'px-6 py-2 rounded-lg font-semibold'
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                form.submit();
                            }
                        });
                    } else {
                        // Fallback if SweetAlert2 is not loaded
                        if (confirm('Apakah Anda yakin ingin mengkonfirmasi pesanan ini?')) {
                            form.submit();
                        }
                    }
                });
            }

            // Process order form (for payment_confirmed status) - use once to prevent double binding
            const processForm = document.querySelector('.process-order-form');
            if (processForm && !processForm.dataset.listenerAttached) {
                processForm.dataset.listenerAttached = 'true';
                processForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const form = this;
                    
                    // Check if SweetAlert2 is available
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Proses Pesanan?',
                            text: 'Apakah Anda yakin ingin memproses pesanan ini?',
                            icon: 'question',
                            showCancelButton: true,
                            confirmButtonColor: '#7c3aed',
                            cancelButtonColor: '#6b7280',
                            confirmButtonText: 'Ya, Proses',
                            cancelButtonText: 'Batal',
                            reverseButtons: true,
                            customClass: {
                                popup: 'rounded-2xl',
                                confirmButton: 'px-6 py-2 rounded-lg font-semibold',
                                cancelButton: 'px-6 py-2 rounded-lg font-semibold'
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                form.submit();
                            }
                        });
                    } else {
                        // Fallback if SweetAlert2 is not loaded
                        if (confirm('Apakah Anda yakin ingin memproses pesanan ini?')) {
                            form.submit();
                        }
                    }
                });
            }

            // Cancel order form - use once to prevent double binding
            const cancelForm = document.querySelector('.cancel-order-form');
            if (cancelForm && !cancelForm.dataset.listenerAttached) {
                cancelForm.dataset.listenerAttached = 'true';
                cancelForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const form = this;
                    
                    // Check if SweetAlert2 is available
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Batalkan Pesanan?',
                            text: 'Apakah Anda yakin ingin membatalkan pesanan ini?',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#ef4444',
                            cancelButtonColor: '#6b7280',
                            confirmButtonText: 'Ya, Batalkan',
                            cancelButtonText: 'Batal',
                            reverseButtons: true,
                            customClass: {
                                popup: 'rounded-2xl',
                                confirmButton: 'px-6 py-2 rounded-lg font-semibold',
                                cancelButton: 'px-6 py-2 rounded-lg font-semibold'
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                form.submit();
                            }
                        });
                    } else {
                        // Fallback if SweetAlert2 is not loaded
                        if (confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')) {
                            form.submit();
                        }
                    }
                });
            }
        })();
    </script>
    @endpush
@endsection


