@extends('layouts.app')

@section('title', $product->name . ' | WePlan(t)')

@section('content')
    {{-- Breadcrumb --}}
    <section class="bg-white border-b border-green-200 py-4">
        <div class="max-w-6xl mx-auto px-4 md:px-6">
            <nav class="flex items-center space-x-2 text-sm text-green-600">
                <a href="{{ route('home') }}" class="hover:text-green-800">Beranda</a>
                <span>/</span>
                <a href="{{ route('shop') }}" class="hover:text-green-800">Toko</a>
                <span>/</span>
                <span class="text-green-900 font-semibold">{{ $product->name }}</span>
            </nav>
        </div>
    </section>

    {{-- Product Detail --}}
    <section class="bg-green-50 py-16">
        <div class="max-w-6xl mx-auto px-4 md:px-6">
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="grid md:grid-cols-2 gap-8 p-6 md:p-8">
                    {{-- Product Image --}}
                    <div class="space-y-4">
                        <div class="relative aspect-square rounded-xl overflow-hidden bg-green-100 border-2 border-green-200">
                            <img src="{{ $product->image }}" alt="{{ $product->name }}" 
                                 class="w-full h-full object-cover">
                        </div>
                    </div>

                    {{-- Product Info --}}
                    <div class="space-y-6">
                        <div>
                            <h1 class="text-3xl font-bold text-green-900 mb-2">{{ $product->name }}</h1>
                            <div class="flex items-center gap-3 mb-4">
                                <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-semibold">
                                    {{ $product->category }}
                                </span>
                                @if($product->stock < 10 && $product->stock > 0)
                                    <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-sm font-semibold">
                                        Stok Terbatas
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Price --}}
                        <div class="border-t border-b border-green-200 py-4">
                            <div class="flex items-baseline gap-3">
                                <span class="text-4xl font-bold text-green-700">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        {{-- Stock Info --}}
                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-4 bg-green-50 rounded-lg">
                                <span class="font-semibold text-green-900">Stok Tersedia:</span>
                                <span class="text-xl font-bold {{ $product->stock > 0 ? 'text-green-700' : 'text-red-600' }}">
                                    {{ $product->stock > 0 ? $product->stock . ' unit' : 'Stok Habis' }}
                                </span>
                            </div>
                        </div>

                        {{-- Description --}}
                        @if($product->description)
                            <div class="space-y-2">
                                <h3 class="font-bold text-green-900 text-lg">Deskripsi Produk</h3>
                                <p class="text-green-700 leading-relaxed">{{ $product->description }}</p>
                            </div>
                        @endif

                        {{-- Quantity Selector --}}
                        @if($product->stock > 0)
                            <div class="space-y-2">
                                <label class="font-semibold text-green-900 text-lg">Jumlah:</label>
                                <div class="flex items-center gap-3">
                                    <button type="button" 
                                            class="quantity-decrease w-12 h-12 bg-green-100 text-green-700 rounded-lg font-bold hover:bg-green-200 transition flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed"
                                            data-product-id="{{ $product->id }}"
                                            data-max-stock="{{ $product->stock }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                        </svg>
                                    </button>
                                    <input type="number" 
                                           name="quantity" 
                                           id="quantity-input"
                                           value="1" 
                                           min="1" 
                                           max="{{ $product->stock }}"
                                           class="w-24 px-4 py-3 text-center text-lg font-bold border-2 border-green-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                           data-product-id="{{ $product->id }}"
                                           data-max-stock="{{ $product->stock }}">
                                    <button type="button" 
                                            class="quantity-increase w-12 h-12 bg-green-100 text-green-700 rounded-lg font-bold hover:bg-green-200 transition flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed"
                                            data-product-id="{{ $product->id }}"
                                            data-max-stock="{{ $product->stock }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                        </svg>
                                    </button>
                                </div>
                                <p class="text-sm text-green-600">Maksimal: {{ $product->stock }} unit</p>
                            </div>
                        @endif

                        {{-- Action Buttons --}}
                        <div class="space-y-3 pt-4">
                            @if($product->stock > 0)
                                <form action="{{ route('cart.add', $product->id) }}" method="POST" id="add-to-cart-form">
                                    @csrf
                                    <input type="hidden" name="quantity" id="hidden-quantity" value="1">
                                    <button type="submit" 
                                            class="w-full bg-green-600 text-white py-4 rounded-lg font-bold text-lg hover:bg-green-700 transition transform hover:scale-105 active:scale-95 flex items-center justify-center gap-3 shadow-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                        Tambah ke Keranjang
                                    </button>
                                </form>
                            @else
                                <button disabled 
                                        class="w-full bg-gray-400 text-white py-4 rounded-lg font-bold text-lg cursor-not-allowed flex items-center justify-center gap-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    Stok Habis
                                </button>
                            @endif
                            <a href="{{ route('shop') }}" 
                               class="block w-full text-center py-3 text-green-600 hover:text-green-700 transition border-2 border-green-300 rounded-lg hover:bg-green-50 font-semibold">
                                Kembali ke Toko
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Related Products --}}
            @if($relatedProducts->count() > 0)
                <div class="mt-12">
                    <h2 class="text-3xl font-bold text-green-900 mb-8 text-center">Produk Terkait</h2>
                    <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-4">
                        @foreach($relatedProducts as $relatedProduct)
                            <a href="{{ route('shop.show', $relatedProduct->id) }}" class="block bg-white rounded-xl border border-green-200 overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                                <div class="relative aspect-square overflow-hidden bg-green-100">
                                    <img src="{{ $relatedProduct->image }}" alt="{{ $relatedProduct->name }}" 
                                         class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                                </div>
                                <div class="p-4 space-y-2">
                                    <h3 class="font-semibold text-green-900 line-clamp-2">{{ $relatedProduct->name }}</h3>
                                    <p class="text-xs text-green-600">{{ $relatedProduct->category }}</p>
                                    <p class="text-lg font-bold text-green-700">Rp {{ number_format($relatedProduct->price, 0, ',', '.') }}</p>
                                    <span class="text-xs text-green-600 bg-green-50 px-2 py-1 rounded">Stok: {{ $relatedProduct->stock }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const quantityInput = document.getElementById('quantity-input');
            const hiddenQuantity = document.getElementById('hidden-quantity');
            const decreaseBtn = document.querySelector('.quantity-decrease');
            const increaseBtn = document.querySelector('.quantity-increase');
            const maxStock = parseInt(quantityInput?.getAttribute('data-max-stock') || 1);

            // Update hidden input when quantity changes
            function updateQuantity() {
                if (quantityInput && hiddenQuantity) {
                    const value = parseInt(quantityInput.value) || 1;
                    hiddenQuantity.value = value;
                }
            }

            // Decrease quantity
            if (decreaseBtn) {
                decreaseBtn.addEventListener('click', function() {
                    if (quantityInput) {
                        let currentValue = parseInt(quantityInput.value) || 1;
                        if (currentValue > 1) {
                            quantityInput.value = currentValue - 1;
                            updateQuantity();
                            updateButtons();
                        }
                    }
                });
            }

            // Increase quantity
            if (increaseBtn) {
                increaseBtn.addEventListener('click', function() {
                    if (quantityInput) {
                        let currentValue = parseInt(quantityInput.value) || 1;
                        if (currentValue < maxStock) {
                            quantityInput.value = currentValue + 1;
                            updateQuantity();
                            updateButtons();
                        } else {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Stok Terbatas',
                                text: `Stok tersedia hanya ${maxStock} unit`,
                                timer: 2000,
                                showConfirmButton: false
                            });
                        }
                    }
                });
            }

            // Update buttons state
            function updateButtons() {
                if (!quantityInput) return;
                const currentValue = parseInt(quantityInput.value) || 1;
                
                if (decreaseBtn) {
                    decreaseBtn.disabled = currentValue <= 1;
                }
                if (increaseBtn) {
                    increaseBtn.disabled = currentValue >= maxStock;
                }
            }

            // Handle manual input
            if (quantityInput) {
                quantityInput.addEventListener('change', function() {
                    let value = parseInt(this.value) || 1;
                    
                    if (value < 1) {
                        value = 1;
                    } else if (value > maxStock) {
                        value = maxStock;
                        Swal.fire({
                            icon: 'warning',
                            title: 'Stok Terbatas',
                            text: `Stok tersedia hanya ${maxStock} unit`,
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }
                    
                    this.value = value;
                    updateQuantity();
                    updateButtons();
                });

                quantityInput.addEventListener('input', function() {
                    updateQuantity();
                });
            }

            // Initialize buttons state
            updateButtons();
        });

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


