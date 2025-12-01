@extends('layouts.dashboard')

@section('title', 'Keranjang | WePlan(t)')
@section('page-title', 'Keranjang Belanja')

@section('content')
    <div class="space-y-6">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-2xl p-6 text-white animate-fade-in">
            <h2 class="text-2xl font-bold mb-2">Keranjang Belanja</h2>
            <p class="text-green-50">Kelola produk yang akan Anda beli</p>
        </div>

        {{-- Stock Warnings --}}
        @if(isset($messages) && !empty($messages))
            <div class="space-y-3">
                @if(isset($messages['out_of_stock']))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg">
                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div>
                                <p class="font-semibold">Peringatan Stok Habis</p>
                                <p class="text-sm">{{ $messages['out_of_stock'] }}</p>
                            </div>
                        </div>
                    </div>
                @endif
                @if(isset($messages['low_stock']))
                    <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded-lg">
                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <div>
                                <p class="font-semibold">Peringatan Stok Terbatas</p>
                                <p class="text-sm">{{ $messages['low_stock'] }}</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endif

        @if(count($cartItems) > 0)
            <div class="grid lg:grid-cols-3 gap-6">
                {{-- Cart Items --}}
                <div class="lg:col-span-2 space-y-4">
                    @foreach($cartItems as $id => $item)
                        <div class="bg-white rounded-2xl shadow-lg p-6 flex flex-col md:flex-row gap-6 {{ $item['product']->stock < 1 ? 'opacity-60 border-2 border-red-300' : ($item['product']->stock < $item['quantity'] ? 'border-2 border-yellow-300' : '') }}">
                            <div class="w-full md:w-32 h-32 rounded-xl overflow-hidden bg-green-100 flex-shrink-0 relative">
                                <img src="{{ $item['product']->image }}" alt="{{ $item['product']->name }}" 
                                     class="w-full h-full object-cover">
                                @if($item['product']->stock < 1)
                                    <div class="absolute inset-0 bg-red-500 bg-opacity-70 flex items-center justify-center">
                                        <span class="text-white font-bold text-sm">Stok Habis</span>
                                    </div>
                                @elseif($item['product']->stock < $item['quantity'])
                                    <div class="absolute top-2 left-2 bg-yellow-500 text-white text-xs px-2 py-1 rounded-full font-semibold">
                                        Stok Terbatas
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-start justify-between mb-2">
                                        <h3 class="text-xl font-semibold text-green-900">{{ $item['product']->name }}</h3>
                                        @if($item['product']->stock < 1)
                                            <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">
                                                Stok Habis
                                            </span>
                                        @elseif($item['product']->stock < $item['quantity'])
                                            <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-semibold">
                                                Stok: {{ $item['product']->stock }} unit
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-green-600 mb-2">{{ $item['product']->category }}</p>
                                    <p class="text-sm text-green-600 mb-2">Harga: Rp {{ number_format($item['product']->price, 0, ',', '.') }} / unit</p>
                                    @if($item['product']->stock < 1)
                                        <p class="text-sm text-red-600 mb-2">Produk ini sudah habis stok dan akan dihapus dari keranjang</p>
                                    @elseif($item['product']->stock < $item['quantity'])
                                        <p class="text-sm text-yellow-600 mb-2">Stok tersedia hanya {{ $item['product']->stock }} unit. Quantity telah disesuaikan.</p>
                                    @endif
                                    <p class="text-2xl font-bold text-green-700 item-subtotal" data-product-id="{{ $id }}">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</p>
                                </div>
                                <div class="flex items-center gap-4 mt-4">
                                    @if($item['product']->stock > 0)
                                        <form action="{{ route('farmer.cart.update', $id) }}" method="POST" class="flex items-center gap-2 update-quantity-form" data-product-id="{{ $id }}" data-product-price="{{ $item['product']->price }}">
                                            @csrf
                                            @method('PUT')
                                            <label class="text-green-700 font-medium">Qty:</label>
                                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $item['product']->stock }}"
                                                   class="quantity-input w-20 px-3 py-2 border border-green-300 rounded-lg focus:ring-2 focus:ring-green-500 {{ $item['product']->stock < 1 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                                   data-original-value="{{ $item['quantity'] }}"
                                                   {{ $item['product']->stock < 1 ? 'disabled' : '' }}>
                                        </form>
                                    @else
                                        <div class="px-4 py-2 bg-gray-200 text-gray-500 rounded-lg">
                                            Stok Habis
                                        </div>
                                    @endif
                                    <form action="{{ route('farmer.cart.remove', $id) }}" method="POST" class="delete-item-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition font-semibold">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    {{-- Clear Cart Button --}}
                    <div class="bg-white rounded-2xl shadow-lg p-4">
                        <form action="{{ route('farmer.cart.clear') }}" method="POST" class="clear-cart-form">
                            @csrf
                            <button type="submit" class="w-full px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition font-semibold">
                                Kosongkan Keranjang
                            </button>
                        </form>
                    </div>
                </div>
                
                {{-- Order Summary --}}
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-24">
                        <h2 class="text-2xl font-bold text-green-900 mb-6">Ringkasan Pesanan</h2>
                        <div class="space-y-4 mb-6">
                            <div class="flex justify-between text-green-700">
                                <span>Subtotal</span>
                                <span class="cart-subtotal">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-green-700">
                                <span>Ongkir</span>
                                <span class="text-sm">-</span>
                            </div>
                            <div class="border-t border-green-200 pt-4">
                                <div class="flex justify-between text-xl font-bold text-green-900">
                                    <span>Total</span>
                                    <span class="cart-total">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('checkout') }}" 
                           class="block w-full bg-green-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-green-700 transition transform hover:scale-105 mb-3">
                            Lanjut ke Checkout
                        </a>
                        <a href="{{ route('farmer.shop') }}" 
                           class="block w-full text-center py-3 text-green-600 hover:text-green-700 transition border border-green-300 rounded-lg hover:bg-green-50">
                            Lanjut Belanja
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 mx-auto text-green-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <p class="text-green-600 text-xl mb-4 font-semibold">Keranjang Anda kosong</p>
                <p class="text-green-500 mb-6">Mulai belanja dan tambahkan produk ke keranjang Anda</p>
                <a href="{{ route('farmer.shop') }}" class="inline-block bg-green-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-700 transition">
                    Mulai Belanja
                </a>
            </div>
        @endif
    </div>

    @push('scripts')
    <script>
        // Auto-update quantity on change
        const quantityInputs = document.querySelectorAll('.quantity-input');
        quantityInputs.forEach(input => {
            let isUpdating = false;
            
            const updateQuantity = function() {
                if (isUpdating) return;
                
                const form = this.closest('.update-quantity-form');
                let newValue = parseInt(this.value);
                const maxValue = parseInt(this.getAttribute('max'));
                const minValue = parseInt(this.getAttribute('min'));
                const originalValue = parseInt(this.getAttribute('data-original-value'));
                
                // Validate and fix value
                if (isNaN(newValue) || newValue < minValue) {
                    this.value = minValue;
                    newValue = minValue;
                }
                
                if (newValue > maxValue) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Stok Tidak Mencukupi',
                        text: `Stok tersedia hanya ${maxValue} unit`,
                        timer: 2000,
                        showConfirmButton: false
                    });
                    this.value = maxValue;
                    newValue = maxValue;
                }
                
                // Only update if value actually changed
                if (newValue === originalValue) {
                    return;
                }
                
                // Show loading indicator
                isUpdating = true;
                this.disabled = true;
                this.style.opacity = '0.6';
                this.style.cursor = 'not-allowed';
                
                // Prepare form data
                const formData = new FormData(form);
                formData.set('quantity', newValue);
                
                // Get CSRF token
                const csrfToken = form.querySelector('input[name="_token"]').value;
                
                // Update via AJAX
                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(data => {
                            throw new Error(data.error || 'Update failed');
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    // Update original value to prevent reset
                    input.setAttribute('data-original-value', newValue);
                    
                    // Update subtotal for this item
                    const productId = form.getAttribute('data-product-id');
                    const subtotalElement = document.querySelector(`.item-subtotal[data-product-id="${productId}"]`);
                    if (subtotalElement && data.formatted_subtotal) {
                        subtotalElement.textContent = data.formatted_subtotal;
                    }
                    
                    // Update cart totals
                    const cartSubtotal = document.querySelector('.cart-subtotal');
                    const cartTotal = document.querySelector('.cart-total');
                    if (cartSubtotal && data.formatted_total) {
                        cartSubtotal.textContent = data.formatted_total;
                    }
                    if (cartTotal && data.formatted_total) {
                        cartTotal.textContent = data.formatted_total;
                    }
                    
                    // Show success message
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message || 'Quantity berhasil diperbarui',
                        timer: 1500,
                        showConfirmButton: false
                    });
                })
                .catch(error => {
                    console.error('Error:', error);
                    // Revert value on error
                    this.value = originalValue;
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Update',
                        text: error.message || 'Terjadi kesalahan saat memperbarui quantity',
                        timer: 2000,
                        showConfirmButton: false
                    });
                })
                .finally(() => {
                    isUpdating = false;
                    this.disabled = false;
                    this.style.opacity = '1';
                    this.style.cursor = 'default';
                });
            };
            
            input.addEventListener('change', updateQuantity);
            
            // Handle blur event (when user leaves the input)
            input.addEventListener('blur', function() {
                let newValue = parseInt(this.value);
                const minValue = parseInt(this.getAttribute('min'));
                const maxValue = parseInt(this.getAttribute('max'));
                
                // Fix value if invalid
                if (isNaN(newValue) || newValue < minValue) {
                    this.value = minValue;
                    newValue = minValue;
                }
                
                if (newValue > maxValue) {
                    this.value = maxValue;
                    newValue = maxValue;
                }
                
                // Update if value changed
                if (newValue !== parseInt(this.getAttribute('data-original-value'))) {
                    updateQuantity.call(this);
                }
            });
        });

        // Handle delete item confirmation
        const deleteForms = document.querySelectorAll('.delete-item-form');
        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                Swal.fire({
                    title: 'Hapus Produk?',
                    text: "Apakah Anda yakin ingin menghapus produk ini dari keranjang?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // Handle clear cart confirmation
        const clearCartForm = document.querySelector('.clear-cart-form');
        if (clearCartForm) {
            clearCartForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                Swal.fire({
                    title: 'Kosongkan Keranjang?',
                    text: "Apakah Anda yakin ingin mengosongkan seluruh keranjang? Tindakan ini tidak dapat dibatalkan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Kosongkan!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    dangerMode: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        clearCartForm.submit();
                    }
                });
            });
        }

        // Show success/error messages
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                timer: 3000,
                showConfirmButton: false
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                timer: 3000,
                showConfirmButton: false
            });
        @endif
    </script>
    @endpush
@endsection

