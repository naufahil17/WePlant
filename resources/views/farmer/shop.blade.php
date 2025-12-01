@extends('layouts.dashboard')

@section('title', 'Toko | WePlan(t)')
@section('page-title', 'Toko')

@section('content')
    <div class="space-y-6">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-2xl p-6 text-white animate-fade-in">
            <h2 class="text-2xl font-bold mb-2">Toko WePlan(t)</h2>
            <p class="text-green-50">Produk agrikultur berkualitas untuk mendukung produktivitas kebun kelapa sawit Anda</p>
        </div>

        {{-- Filters --}}
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <form method="GET" action="{{ route('farmer.shop') }}" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Cari produk..." 
                           class="w-full px-4 py-3 rounded-lg border border-green-300 focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                </div>
                <select name="category" class="px-4 py-3 rounded-lg border border-green-300 focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="px-6 py-3 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition transform hover:scale-105">
                    Cari
                </button>
                @if(request('search') || request('category'))
                    <a href="{{ route('farmer.shop') }}" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg font-semibold hover:bg-gray-300 transition">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Products Grid --}}
        <div class="bg-white rounded-2xl shadow-lg p-6">
            @if($products->count() > 0)
                <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                    @foreach($products as $product)
                        <a href="{{ route('farmer.shop.show', $product->id) }}" class="block bg-white rounded-xl border border-green-200 overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 cursor-pointer">
                            <div class="relative aspect-square overflow-hidden bg-green-100">
                                <img src="{{ $product->image }}" alt="{{ $product->name }}" 
                                     class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                                @if($product->stock < 10)
                                    <span class="absolute top-2 right-2 bg-red-500 text-white text-xs px-2 py-1 rounded-full font-semibold">
                                        Stok Terbatas
                                    </span>
                                @endif
                            </div>
                            <div class="p-4 space-y-3">
                                <div>
                                    <h3 class="font-semibold text-green-900 line-clamp-2 min-h-[3rem]">{{ $product->name }}</h3>
                                    <p class="text-xs text-green-600 mt-1">{{ $product->category }}</p>
                                </div>
                                <div class="flex items-center justify-between">
                                    <p class="text-xl font-bold text-green-700">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                    <span class="text-xs text-green-600 bg-green-50 px-2 py-1 rounded">Stok: {{ $product->stock }}</span>
                                </div>
                                <form action="{{ route('farmer.cart.add', $product->id) }}" method="POST" class="mt-2" onclick="event.stopPropagation();">
                                    @csrf
                                    <button type="submit" 
                                            class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition transform hover:scale-105 active:scale-95 flex items-center justify-center gap-2"
                                            {{ $product->stock < 1 ? 'disabled' : '' }}>
                                        @if($product->stock < 1)
                                            <span>Stok Habis</span>
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                            </svg>
                                            Tambah ke Keranjang
                                        @endif
                                    </button>
                                </form>
                            </div>
                        </a>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-6">
                    {{ $products->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 mx-auto text-green-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                    </svg>
                    <h3 class="text-xl font-bold text-green-900 mb-2">Produk Tidak Ditemukan</h3>
                    <p class="text-green-600 mb-4">Coba gunakan kata kunci atau kategori yang berbeda</p>
                    @if(request('search') || request('category'))
                        <a href="{{ route('farmer.shop') }}" class="inline-block px-6 py-3 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition">
                            Lihat Semua Produk
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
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

