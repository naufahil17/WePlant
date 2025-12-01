@extends('layouts.app')

@section('title', 'Daftar Sebagai Petani | WePlan(t)')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-green-50 py-12 px-4">
        <div class="w-full max-w-lg">
            <div class="bg-green-600 rounded-3xl p-8 md:p-12 shadow-xl">
                {{-- Header --}}
                <div class="text-center mb-8">
                    <h1 class="text-3xl md:text-4xl font-bold text-white mb-3">Daftar Sebagai Petani</h1>
                </div>

                {{-- Registration Form --}}
                <form method="POST" action="{{ route('register.farmer') }}" class="space-y-6">
                    @csrf

                    {{-- Full Name --}}
                    <div>
                        <label for="name" class="block text-white text-sm font-medium mb-2">
                            Nama Lengkap
                        </label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}"
                               placeholder="John Wick"
                               class="w-full px-4 py-3 rounded-lg bg-green-50 text-green-900 placeholder-green-500 focus:outline-none focus:ring-2 focus:ring-green-400"
                               required>
                        @error('name')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-white text-sm font-medium mb-2">
                            Email
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="{{ old('email') }}"
                               placeholder="test@example.com"
                               class="w-full px-4 py-3 rounded-lg bg-green-50 text-green-900 placeholder-green-500 focus:outline-none focus:ring-2 focus:ring-green-400"
                               required>
                        @error('email')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="block text-white text-sm font-medium mb-2">
                            Kata Sandi
                        </label>
                        <input type="password" 
                               id="password" 
                               name="password"
                               class="w-full px-4 py-3 rounded-lg bg-green-50 text-green-900 placeholder-green-500 focus:outline-none focus:ring-2 focus:ring-green-400"
                               required>
                        @error('password')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Confirm Password --}}
                    <div>
                        <label for="password_confirmation" class="block text-white text-sm font-medium mb-2">
                            Ulangi Kata Sandi
                        </label>
                        <input type="password" 
                               id="password_confirmation" 
                               name="password_confirmation"
                               class="w-full px-4 py-3 rounded-lg bg-green-50 text-green-900 placeholder-green-500 focus:outline-none focus:ring-2 focus:ring-green-400"
                               required>
                    </div>

                    {{-- Land Area --}}
                    <div>
                        <label for="land_area" class="block text-white text-sm font-medium mb-2">
                            Luas Lahan (ha)
                        </label>
                        <input type="number" 
                               id="land_area" 
                               name="land_area" 
                               value="{{ old('land_area') }}"
                               placeholder="Contoh: 2"
                               step="0.01"
                               min="0"
                               class="w-full px-4 py-3 rounded-lg bg-green-50 text-green-900 placeholder-green-500 focus:outline-none focus:ring-2 focus:ring-green-400">
                        @error('land_area')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Garden Location (City) --}}
                    <div>
                        <label for="garden_location" class="block text-white text-sm font-medium mb-2">
                            Kota Lokasi Kebun
                        </label>
                        <select id="garden_location" 
                                name="garden_location" 
                                class="w-full px-4 py-3 rounded-lg bg-green-50 text-green-900 focus:outline-none focus:ring-2 focus:ring-green-400">
                            <option value="">Pilih Kota</option>
                            <option value="Jakarta" {{ old('garden_location') === 'Jakarta' ? 'selected' : '' }}>Jakarta</option>
                            <option value="Bandung" {{ old('garden_location') === 'Bandung' ? 'selected' : '' }}>Bandung</option>
                            <option value="Surabaya" {{ old('garden_location') === 'Surabaya' ? 'selected' : '' }}>Surabaya</option>
                            <option value="Medan" {{ old('garden_location') === 'Medan' ? 'selected' : '' }}>Medan</option>
                            <option value="Semarang" {{ old('garden_location') === 'Semarang' ? 'selected' : '' }}>Semarang</option>
                            <option value="Makassar" {{ old('garden_location') === 'Makassar' ? 'selected' : '' }}>Makassar</option>
                            <option value="Palembang" {{ old('garden_location') === 'Palembang' ? 'selected' : '' }}>Palembang</option>
                            <option value="Padang" {{ old('garden_location') === 'Padang' ? 'selected' : '' }}>Padang</option>
                            <option value="Denpasar" {{ old('garden_location') === 'Denpasar' ? 'selected' : '' }}>Denpasar</option>
                            <option value="Yogyakarta" {{ old('garden_location') === 'Yogyakarta' ? 'selected' : '' }}>Yogyakarta</option>
                            <option value="Malang" {{ old('garden_location') === 'Malang' ? 'selected' : '' }}>Malang</option>
                            <option value="Pontianak" {{ old('garden_location') === 'Pontianak' ? 'selected' : '' }}>Pontianak</option>
                            <option value="Banjarmasin" {{ old('garden_location') === 'Banjarmasin' ? 'selected' : '' }}>Banjarmasin</option>
                            <option value="Pekanbaru" {{ old('garden_location') === 'Pekanbaru' ? 'selected' : '' }}>Pekanbaru</option>
                            <option value="Jambi" {{ old('garden_location') === 'Jambi' ? 'selected' : '' }}>Jambi</option>
                            <option value="Bandar Lampung" {{ old('garden_location') === 'Bandar Lampung' ? 'selected' : '' }}>Bandar Lampung</option>
                            <option value="Bengkulu" {{ old('garden_location') === 'Bengkulu' ? 'selected' : '' }}>Bengkulu</option>
                            <option value="Manado" {{ old('garden_location') === 'Manado' ? 'selected' : '' }}>Manado</option>
                            <option value="Palu" {{ old('garden_location') === 'Palu' ? 'selected' : '' }}>Palu</option>
                            <option value="Kendari" {{ old('garden_location') === 'Kendari' ? 'selected' : '' }}>Kendari</option>
                            <option value="Ambon" {{ old('garden_location') === 'Ambon' ? 'selected' : '' }}>Ambon</option>
                            <option value="Jayapura" {{ old('garden_location') === 'Jayapura' ? 'selected' : '' }}>Jayapura</option>
                            <option value="Mataram" {{ old('garden_location') === 'Mataram' ? 'selected' : '' }}>Mataram</option>
                            <option value="Kupang" {{ old('garden_location') === 'Kupang' ? 'selected' : '' }}>Kupang</option>
                            <option value="Tanjung Pinang" {{ old('garden_location') === 'Tanjung Pinang' ? 'selected' : '' }}>Tanjung Pinang</option>
                            <option value="Serang" {{ old('garden_location') === 'Serang' ? 'selected' : '' }}>Serang</option>
                            <option value="Cirebon" {{ old('garden_location') === 'Cirebon' ? 'selected' : '' }}>Cirebon</option>
                            <option value="Tasikmalaya" {{ old('garden_location') === 'Tasikmalaya' ? 'selected' : '' }}>Tasikmalaya</option>
                            <option value="Sukabumi" {{ old('garden_location') === 'Sukabumi' ? 'selected' : '' }}>Sukabumi</option>
                            <option value="Bogor" {{ old('garden_location') === 'Bogor' ? 'selected' : '' }}>Bogor</option>
                            <option value="Depok" {{ old('garden_location') === 'Depok' ? 'selected' : '' }}>Depok</option>
                            <option value="Tangerang" {{ old('garden_location') === 'Tangerang' ? 'selected' : '' }}>Tangerang</option>
                            <option value="Bekasi" {{ old('garden_location') === 'Bekasi' ? 'selected' : '' }}>Bekasi</option>
                            <option value="Karawang" {{ old('garden_location') === 'Karawang' ? 'selected' : '' }}>Karawang</option>
                            <option value="Subang" {{ old('garden_location') === 'Subang' ? 'selected' : '' }}>Subang</option>
                            <option value="Indramayu" {{ old('garden_location') === 'Indramayu' ? 'selected' : '' }}>Indramayu</option>
                            <option value="Ciamis" {{ old('garden_location') === 'Ciamis' ? 'selected' : '' }}>Ciamis</option>
                            <option value="Garut" {{ old('garden_location') === 'Garut' ? 'selected' : '' }}>Garut</option>
                            <option value="Sumedang" {{ old('garden_location') === 'Sumedang' ? 'selected' : '' }}>Sumedang</option>
                            <option value="Purwakarta" {{ old('garden_location') === 'Purwakarta' ? 'selected' : '' }}>Purwakarta</option>
                            <option value="Lainnya" {{ old('garden_location') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('garden_location')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Terms Checkbox --}}
                    <div class="flex items-start">
                        <input type="checkbox" 
                               id="terms" 
                               name="terms"
                               class="mt-1 w-4 h-4 rounded-full bg-green-50 border-green-300 text-green-900 focus:ring-green-400"
                               required>
                        <label for="terms" class="ml-2 text-sm text-white">
                            Saya menyetujui Ketentuan Layanan & Kebijakan Privasi
                        </label>
                    </div>
                    @error('terms')
                        <p class="text-sm text-red-400">{{ $message }}</p>
                    @enderror

                    {{-- Submit Button --}}
                    <button type="submit" 
                            class="w-full bg-green-50 text-green-900 font-semibold py-3 rounded-lg hover:bg-green-100 transition">
                        Daftar Sebagai Petani
                    </button>
                </form>

                {{-- Footer Note --}}
                <div class="mt-6 text-xs text-green-200 text-center">
                    <p>
                        Dengan masuk, Anda menyetujui 
                        <a href="#" class="text-white hover:underline">Ketentuan Layanan</a> 
                        dan 
                        <a href="#" class="text-white hover:underline">Kebijakan Privasi</a>.
                    </p>
                </div>

                {{-- Back to Login --}}
                <div class="mt-4 text-center">
                    <a href="{{ route('login') }}" class="text-sm text-white hover:text-green-200 transition">
                        ← Kembali ke Masuk
                    </a>
                </div>
            </div>
        </div>
    </div>

@endsection

