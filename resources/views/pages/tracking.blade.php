@extends('layouts.app')

@section('title', 'Lacak Pengiriman | WePlan(t)')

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
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-green-900 mb-4">Lacak Pengiriman</h1>
                <p class="text-green-600 text-lg">Masukkan nomor pesanan Anda untuk melihat status pengiriman</p>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12">
                @if(session('error'))
                    <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg">
                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="font-semibold">{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                <form action="{{ route('tracking.track') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label for="order_number" class="block text-sm font-semibold text-green-900 mb-2">
                            Nomor Pesanan
                        </label>
                        <input 
                            type="text" 
                            id="order_number" 
                            name="order_number" 
                            value="{{ old('order_number') }}"
                            placeholder="Contoh: ORD-ABC12345"
                            required
                            class="w-full px-4 py-3 border-2 border-green-200 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 text-green-900 placeholder-green-400 transition"
                        >
                        @error('order_number')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-2 text-sm text-green-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Nomor pesanan dapat Anda temukan di email konfirmasi pesanan
                        </p>
                    </div>

                    <button 
                        type="submit"
                        class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition transform hover:scale-105 flex items-center justify-center gap-2"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        Lacak Pesanan
                    </button>
                </form>
            </div>

            <div class="mt-8 bg-blue-50 border border-blue-200 rounded-2xl p-6">
                <h3 class="text-lg font-semibold text-blue-900 mb-3 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Informasi
                </h3>
                <ul class="space-y-2 text-sm text-blue-800">
                    <li class="flex items-start">
                        <span class="mr-2">•</span>
                        <span>Pastikan nomor pesanan yang Anda masukkan sudah benar</span>
                    </li>
                    <li class="flex items-start">
                        <span class="mr-2">•</span>
                        <span>Status pesanan akan diperbarui secara real-time</span>
                    </li>
                </ul>
            </div>
        </div>
    </section>
@endsection


