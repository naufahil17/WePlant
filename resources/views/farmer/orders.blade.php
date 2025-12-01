@extends('layouts.dashboard')

@section('title', 'Riwayat Pesanan | WePlan(t)')
@section('page-title', 'Riwayat Pesanan')

@section('content')
    <div class="space-y-6">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-2xl p-6 text-white animate-fade-in">
            <h2 class="text-2xl font-bold mb-2">Riwayat Pesanan</h2>
            <p class="text-green-50">Lihat semua pesanan yang telah Anda buat</p>
        </div>

        {{-- Filter Tabs --}}
        <div class="bg-white rounded-2xl p-4 shadow-sm">
            <div class="flex gap-2 overflow-x-auto">
                <a href="{{ route('farmer.orders', ['status' => 'all']) }}" 
                   class="px-6 py-2 rounded-lg font-semibold whitespace-nowrap transition {{ $selectedStatus === 'all' ? 'bg-green-600 text-white' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                    Semua
                </a>
                <a href="{{ route('farmer.orders', ['status' => 'pending']) }}" 
                   class="px-6 py-2 rounded-lg font-semibold whitespace-nowrap transition {{ $selectedStatus === 'pending' ? 'bg-green-600 text-white' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                    Menunggu
                </a>
                <a href="{{ route('farmer.orders', ['status' => 'payment_confirmed']) }}" 
                   class="px-6 py-2 rounded-lg font-semibold whitespace-nowrap transition {{ $selectedStatus === 'payment_confirmed' ? 'bg-green-600 text-white' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                    Dikonfirmasi
                </a>
                <a href="{{ route('farmer.orders', ['status' => 'processing']) }}" 
                   class="px-6 py-2 rounded-lg font-semibold whitespace-nowrap transition {{ $selectedStatus === 'processing' ? 'bg-green-600 text-white' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                    Diproses
                </a>
                <a href="{{ route('farmer.orders', ['status' => 'shipped']) }}" 
                   class="px-6 py-2 rounded-lg font-semibold whitespace-nowrap transition {{ $selectedStatus === 'shipped' ? 'bg-green-600 text-white' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                    Dikirim
                </a>
                <a href="{{ route('farmer.orders', ['status' => 'completed']) }}" 
                   class="px-6 py-2 rounded-lg font-semibold whitespace-nowrap transition {{ $selectedStatus === 'completed' ? 'bg-green-600 text-white' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                    Selesai
                </a>
                <a href="{{ route('farmer.orders', ['status' => 'cancelled']) }}" 
                   class="px-6 py-2 rounded-lg font-semibold whitespace-nowrap transition {{ $selectedStatus === 'cancelled' ? 'bg-green-600 text-white' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                    Dibatalkan
                </a>
            </div>
        </div>

        {{-- Orders List --}}
        <div class="space-y-4">
            @forelse($orders as $index => $order)
                <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 animate-fade-in" style="animation-delay: {{ $index * 0.1 }}s">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-4 mb-3">
                                <h3 class="text-xl font-bold text-green-900">Pesanan {{ $order->order_number }}</h3>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                       ($order->status === 'shipped' ? 'bg-indigo-100 text-indigo-800' : 
                                       ($order->status === 'processing' ? 'bg-purple-100 text-purple-800' : 
                                       ($order->status === 'payment_confirmed' ? 'bg-blue-100 text-blue-800' : 
                                       ($order->status === 'pending' ? 'bg-gray-100 text-gray-800' : 'bg-red-100 text-red-800')))) }}">
                                    {{ $statusMap[$order->status] ?? $order->status }}
                                </span>
                            </div>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 text-sm">
                                <div>
                                    <p class="text-green-600">Tanggal</p>
                                    <p class="font-semibold text-green-900">{{ $order->created_at->format('d M Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-green-600">Jumlah Item</p>
                                    <p class="font-semibold text-green-900">{{ $order->items->sum('quantity') }} produk</p>
                                </div>
                                <div>
                                    <p class="text-green-600">Total</p>
                                    <p class="font-semibold text-green-900">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <button class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold" onclick="showOrderDetail({{ $order->id }})">
                                Detail
                            </button>
                            @if($order->status === 'pending')
                                <form action="{{ route('farmer.orders.cancel', $order->id) }}" method="POST" class="inline cancel-order-form">
                                    @csrf
                                    @method('POST')
                                    <button type="submit" class="px-4 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition font-semibold">
                                        Batal
                                    </button>
                                </form>
                            @endif
                            @if($order->status === 'shipped')
                                <button class="px-4 py-2 border border-green-600 text-green-600 rounded-lg hover:bg-green-50 transition font-semibold">
                                    Lacak
                                </button>
                            @endif
                            @if(in_array($order->status, ['completed', 'cancelled']))
                                <form action="{{ route('farmer.orders.destroy', $order->id) }}" method="POST" class="inline delete-order-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition font-semibold">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
            <div class="bg-white rounded-2xl p-12 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 mx-auto text-green-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <p class="text-green-600 text-lg mb-4">Belum ada pesanan</p>
                <a href="{{ route('shop') }}" class="inline-block bg-green-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-700 transition">
                    Mulai Belanja
                </a>
            </div>
            @endforelse
        </div>

        {{-- Modal Detail Pesanan --}}
        <div id="orderDetailModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto custom-scrollbar">
                <div class="p-6 md:p-8">
                    <div class="flex justify-between items-center mb-6 border-b border-green-200 pb-4">
                        <div>
                            <h3 class="text-2xl font-bold text-green-900">Detail Pesanan</h3>
                            <p class="text-sm text-green-600 mt-1" id="orderDetailNumber">-</p>
                        </div>
                        <button onclick="closeOrderDetail()" class="text-gray-500 hover:text-gray-700 transition p-2 hover:bg-gray-100 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <div id="orderDetailContent" class="space-y-6">
                        {{-- Content will be loaded here --}}
                    </div>
                </div>
            </div>
        </div>

        @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Handle cancel order confirmation
                const cancelForms = document.querySelectorAll('.cancel-order-form');
                cancelForms.forEach(form => {
                    form.addEventListener('submit', function(e) {
                        e.preventDefault();
                        
                        Swal.fire({
                            title: 'Batalkan Pesanan?',
                            text: "Apakah Anda yakin ingin membatalkan pesanan ini? Stok produk akan dikembalikan.",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#f97316',
                            cancelButtonColor: '#6b7280',
                            confirmButtonText: 'Ya, Batalkan!',
                            cancelButtonText: 'Tidak',
                            reverseButtons: true
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Show loading
                                Swal.fire({
                                    title: 'Membatalkan...',
                                    text: 'Sedang membatalkan pesanan',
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
                
                // Handle delete order confirmation
                const deleteForms = document.querySelectorAll('.delete-order-form');
                deleteForms.forEach(form => {
                    form.addEventListener('submit', function(e) {
                        e.preventDefault();
                        
                        Swal.fire({
                            title: 'Hapus Pesanan?',
                            text: "Apakah Anda yakin ingin menghapus pesanan ini? Tindakan ini tidak dapat dibatalkan!",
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
                                    text: 'Sedang menghapus pesanan',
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
            });

            function showOrderDetail(orderId) {
                // Show loading
                document.getElementById('orderDetailContent').innerHTML = `
                    <div class="flex items-center justify-center py-12">
                        <div class="text-center">
                            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-green-600 mx-auto mb-4"></div>
                            <p class="text-green-600">Memuat detail pesanan...</p>
                        </div>
                    </div>
                `;
                document.getElementById('orderDetailModal').classList.remove('hidden');
                
                // Fetch order detail via AJAX
                fetch(`/farmer/orders/${orderId}`)
                    .then(response => response.json())
                    .then(data => {
                        document.getElementById('orderDetailNumber').textContent = data.order_number;
                        
                        const content = `
                            {{-- Status & Date --}}
                            <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-xl p-6 border border-green-200">
                                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                    <div>
                                        <p class="text-sm text-green-600 mb-1">Status Pesanan</p>
                                        <span class="inline-block px-4 py-2 rounded-full text-sm font-semibold ${data.status_color}">
                                            ${data.status_text}
                                        </span>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm text-green-600 mb-1">Tanggal Pemesanan</p>
                                        <p class="font-semibold text-green-900">${data.created_at} ${data.created_at_time}</p>
                                    </div>
                                </div>
                            </div>

                            {{-- Order Items --}}
                            <div class="bg-white border border-green-200 rounded-xl p-6">
                                <h4 class="text-lg font-bold text-green-900 mb-4 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                    </svg>
                                    Item Pesanan (${data.items.length} produk)
                                </h4>
                                <div class="space-y-4">
                                    ${data.items.map(item => `
                                        <div class="flex gap-4 p-4 bg-green-50 rounded-lg border border-green-200 hover:bg-green-100 transition">
                                            <div class="w-20 h-20 rounded-lg overflow-hidden bg-green-100 flex-shrink-0">
                                                <img src="${item.product_image}" alt="${item.product_name}" 
                                                     class="w-full h-full object-cover" 
                                                     onerror="this.src='https://via.placeholder.com/100'">
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="flex-1">
                                                    <h5 class="font-semibold text-green-900 mb-1 truncate">${item.product_name}</h5>
                                                    <p class="text-sm text-green-600 mb-2">${item.product_category}</p>
                                                    <div class="flex items-center gap-4 text-sm">
                                                        <span class="text-green-700">Qty: <strong>${item.quantity}</strong></span>
                                                        <span class="text-green-700">Harga: <strong>Rp ${item.price}</strong></span>
                                                    </div>
                                                </div>
                                                <div class="text-right ml-4">
                                                    <p class="text-sm text-green-600 mb-1">Subtotal</p>
                                                    <p class="text-lg font-bold text-green-900">Rp ${item.subtotal}</p>
                                                </div>
                                            </div>
                                        </div>
                                    `).join('')}
                                </div>
                            </div>

                            {{-- Shipping Information --}}
                            <div class="bg-white border border-green-200 rounded-xl p-6">
                                <h4 class="text-lg font-bold text-green-900 mb-4 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    Informasi Pengiriman
                                </h4>
                                <div class="grid md:grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-sm text-green-600 mb-1">Nama Penerima</p>
                                        <p class="font-semibold text-green-900">${data.name}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-green-600 mb-1">No. Telepon</p>
                                        <p class="font-semibold text-green-900">${data.phone}</p>
                                    </div>
                                    <div class="md:col-span-2">
                                        <p class="text-sm text-green-600 mb-1">Email</p>
                                        <p class="font-semibold text-green-900">${data.email}</p>
                                    </div>
                                    <div class="md:col-span-2">
                                        <p class="text-sm text-green-600 mb-1">Alamat Lengkap</p>
                                        <p class="font-semibold text-green-900">${data.address}</p>
                                        <p class="text-green-700 mt-1">${data.city}, ${data.postal_code}</p>
                                    </div>
                                </div>
                            </div>

                            {{-- Payment Information --}}
                            <div class="bg-white border border-green-200 rounded-xl p-6">
                                <h4 class="text-lg font-bold text-green-900 mb-4 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                    </svg>
                                    Informasi Pembayaran
                                </h4>
                                <div class="space-y-4">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <p class="text-sm text-green-600 mb-1">Metode Pembayaran</p>
                                            <p class="font-semibold text-green-900">${data.payment_method_text}</p>
                                            ${data.selected_bank ? `<p class="text-xs text-green-500 mt-1">Bank: ${data.selected_bank}</p>` : ''}
                                        </div>
                                        <div class="text-right">
                                            <p class="text-sm text-green-600 mb-1">Total Pembayaran</p>
                                            <p class="text-2xl font-bold text-green-900">Rp ${data.total}</p>
                                        </div>
                                    </div>
                                    ${data.status === 'pending' && (data.payment_method === 'transfer' || data.payment_method === 'bank') ? `
                                        <div class="border-t border-green-200 pt-4">
                                            <button onclick="confirmPayment(${data.order_id})" 
                                                    class="w-full px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold flex items-center justify-center gap-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                Konfirmasi Pembayaran
                                            </button>
                                            <p class="text-xs text-green-600 text-center mt-2">Klik tombol ini setelah Anda melakukan transfer pembayaran</p>
                                        </div>
                                    ` : ''}
                                </div>
                            </div>
                        `;
                        document.getElementById('orderDetailContent').innerHTML = content;
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        document.getElementById('orderDetailContent').innerHTML = `
                            <div class="bg-red-50 border border-red-200 rounded-xl p-6 text-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-red-500 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <p class="text-red-700 font-semibold mb-2">Gagal memuat detail pesanan</p>
                                <p class="text-sm text-red-600">Silakan coba lagi atau hubungi customer service</p>
                            </div>
                        `;
                    });
            }

            function closeOrderDetail() {
                document.getElementById('orderDetailModal').classList.add('hidden');
            }

            function confirmPayment(orderId) {
                Swal.fire({
                    title: 'Konfirmasi Pembayaran?',
                    text: 'Apakah Anda yakin sudah melakukan pembayaran?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#10b981',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Saya Sudah Bayar',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'px-6 py-2 rounded-lg font-semibold',
                        cancelButton: 'px-6 py-2 rounded-lg font-semibold'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Show loading
                        Swal.fire({
                            title: 'Mengkonfirmasi...',
                            text: 'Sedang memproses konfirmasi pembayaran',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        // Send confirmation request
                        fetch(`/payment/${orderId}/confirm`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                                'Accept': 'application/json'
                            }
                        })
                        .then(response => {
                            if (!response.ok) {
                                return response.json().then(err => {
                                    throw new Error(err.message || 'Gagal mengkonfirmasi pembayaran');
                                });
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    title: 'Berhasil!',
                                    text: 'Pembayaran berhasil dikonfirmasi. Pesanan Anda akan segera diproses oleh mitra.',
                                    icon: 'success',
                                    confirmButtonColor: '#10b981',
                                    confirmButtonText: 'OK',
                                    customClass: {
                                        popup: 'rounded-2xl',
                                        confirmButton: 'px-6 py-2 rounded-lg font-semibold'
                                    }
                                }).then(() => {
                                    // Reload page to update order status
                                    window.location.reload();
                                });
                            } else {
                                throw new Error(data.message || 'Gagal mengkonfirmasi pembayaran');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            Swal.fire({
                                title: 'Gagal!',
                                text: error.message || 'Terjadi kesalahan saat mengkonfirmasi pembayaran. Silakan coba lagi.',
                                icon: 'error',
                                confirmButtonColor: '#ef4444',
                                confirmButtonText: 'OK',
                                customClass: {
                                    popup: 'rounded-2xl',
                                    confirmButton: 'px-6 py-2 rounded-lg font-semibold'
                                }
                            });
                        });
                    }
                });
            }

            // Close modal when clicking outside
            document.getElementById('orderDetailModal')?.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeOrderDetail();
                }
            });
        </script>
        @endpush
    </div>
@endsection





