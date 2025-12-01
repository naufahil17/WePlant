@extends('layouts.app')

@section('title', 'Daftar Sebagai Mitra | WePlan(t)')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-green-50 py-12 px-4">
        <div class="w-full max-w-lg">
            <div class="bg-green-600 rounded-3xl p-8 md:p-12 shadow-xl">
                {{-- Header --}}
                <div class="text-center mb-8">
                    <h1 class="text-3xl md:text-4xl font-bold text-white mb-3">Daftar Sebagai Mitra</h1>
                    <p class="text-green-100 text-sm">Bergabung sebagai mitra untuk menjual produk pertanian Anda</p>
                </div>

                {{-- Registration Form --}}
                <form method="POST" action="{{ route('register.partner') }}" class="space-y-6">
                    @csrf

                    {{-- Company/Organization Name --}}
                    <div>
                        <label for="name" class="block text-white text-sm font-medium mb-2">
                            Nama Perusahaan/Organisasi *
                        </label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}"
                               placeholder="PT. Sawit Makmur"
                               class="w-full px-4 py-3 rounded-lg bg-green-50 text-green-900 placeholder-green-500 focus:outline-none focus:ring-2 focus:ring-green-400"
                               required>
                        @error('name')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-white text-sm font-medium mb-2">
                            Email *
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="{{ old('email') }}"
                               placeholder="info@perusahaan.com"
                               class="w-full px-4 py-3 rounded-lg bg-green-50 text-green-900 placeholder-green-500 focus:outline-none focus:ring-2 focus:ring-green-400"
                               required>
                        @error('email')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Phone Number --}}
                    <div>
                        <label for="phone" class="block text-white text-sm font-medium mb-2">
                            Nomor Telepon *
                        </label>
                        <input type="text" 
                               id="phone" 
                               name="phone" 
                               value="{{ old('phone') }}"
                               placeholder="081234567890"
                               class="w-full px-4 py-3 rounded-lg bg-green-50 text-green-900 placeholder-green-500 focus:outline-none focus:ring-2 focus:ring-green-400"
                               required>
                        @error('phone')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Address --}}
                    <div>
                        <label for="address" class="block text-white text-sm font-medium mb-2">
                            Alamat *
                        </label>
                        <textarea id="address" 
                                  name="address" 
                                  rows="3"
                                  placeholder="Jl. Raya Sawit No. 123, Jakarta"
                                  class="w-full px-4 py-3 rounded-lg bg-green-50 text-green-900 placeholder-green-500 focus:outline-none focus:ring-2 focus:ring-green-400"
                                  required>{{ old('address') }}</textarea>
                        @error('address')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- City --}}
                    <div>
                        <label for="city" class="block text-white text-sm font-medium mb-2">
                            Kota *
                        </label>
                        <select id="city" 
                                name="city" 
                                class="w-full px-4 py-3 rounded-lg bg-green-50 text-green-900 focus:outline-none focus:ring-2 focus:ring-green-400"
                                required>
                            <option value="">Pilih Kota</option>
                            <option value="Jakarta" {{ old('city') === 'Jakarta' ? 'selected' : '' }}>Jakarta</option>
                            <option value="Bandung" {{ old('city') === 'Bandung' ? 'selected' : '' }}>Bandung</option>
                            <option value="Surabaya" {{ old('city') === 'Surabaya' ? 'selected' : '' }}>Surabaya</option>
                            <option value="Medan" {{ old('city') === 'Medan' ? 'selected' : '' }}>Medan</option>
                            <option value="Semarang" {{ old('city') === 'Semarang' ? 'selected' : '' }}>Semarang</option>
                            <option value="Makassar" {{ old('city') === 'Makassar' ? 'selected' : '' }}>Makassar</option>
                            <option value="Palembang" {{ old('city') === 'Palembang' ? 'selected' : '' }}>Palembang</option>
                            <option value="Padang" {{ old('city') === 'Padang' ? 'selected' : '' }}>Padang</option>
                            <option value="Denpasar" {{ old('city') === 'Denpasar' ? 'selected' : '' }}>Denpasar</option>
                            <option value="Yogyakarta" {{ old('city') === 'Yogyakarta' ? 'selected' : '' }}>Yogyakarta</option>
                            <option value="Malang" {{ old('city') === 'Malang' ? 'selected' : '' }}>Malang</option>
                            <option value="Pontianak" {{ old('city') === 'Pontianak' ? 'selected' : '' }}>Pontianak</option>
                            <option value="Banjarmasin" {{ old('city') === 'Banjarmasin' ? 'selected' : '' }}>Banjarmasin</option>
                            <option value="Pekanbaru" {{ old('city') === 'Pekanbaru' ? 'selected' : '' }}>Pekanbaru</option>
                            <option value="Jambi" {{ old('city') === 'Jambi' ? 'selected' : '' }}>Jambi</option>
                            <option value="Bandar Lampung" {{ old('city') === 'Bandar Lampung' ? 'selected' : '' }}>Bandar Lampung</option>
                            <option value="Bengkulu" {{ old('city') === 'Bengkulu' ? 'selected' : '' }}>Bengkulu</option>
                            <option value="Manado" {{ old('city') === 'Manado' ? 'selected' : '' }}>Manado</option>
                            <option value="Palu" {{ old('city') === 'Palu' ? 'selected' : '' }}>Palu</option>
                            <option value="Kendari" {{ old('city') === 'Kendari' ? 'selected' : '' }}>Kendari</option>
                            <option value="Ambon" {{ old('city') === 'Ambon' ? 'selected' : '' }}>Ambon</option>
                            <option value="Jayapura" {{ old('city') === 'Jayapura' ? 'selected' : '' }}>Jayapura</option>
                            <option value="Mataram" {{ old('city') === 'Mataram' ? 'selected' : '' }}>Mataram</option>
                            <option value="Kupang" {{ old('city') === 'Kupang' ? 'selected' : '' }}>Kupang</option>
                            <option value="Tanjung Pinang" {{ old('city') === 'Tanjung Pinang' ? 'selected' : '' }}>Tanjung Pinang</option>
                            <option value="Serang" {{ old('city') === 'Serang' ? 'selected' : '' }}>Serang</option>
                            <option value="Cirebon" {{ old('city') === 'Cirebon' ? 'selected' : '' }}>Cirebon</option>
                            <option value="Tasikmalaya" {{ old('city') === 'Tasikmalaya' ? 'selected' : '' }}>Tasikmalaya</option>
                            <option value="Sukabumi" {{ old('city') === 'Sukabumi' ? 'selected' : '' }}>Sukabumi</option>
                            <option value="Bogor" {{ old('city') === 'Bogor' ? 'selected' : '' }}>Bogor</option>
                            <option value="Depok" {{ old('city') === 'Depok' ? 'selected' : '' }}>Depok</option>
                            <option value="Tangerang" {{ old('city') === 'Tangerang' ? 'selected' : '' }}>Tangerang</option>
                            <option value="Bekasi" {{ old('city') === 'Bekasi' ? 'selected' : '' }}>Bekasi</option>
                            <option value="Karawang" {{ old('city') === 'Karawang' ? 'selected' : '' }}>Karawang</option>
                            <option value="Subang" {{ old('city') === 'Subang' ? 'selected' : '' }}>Subang</option>
                            <option value="Indramayu" {{ old('city') === 'Indramayu' ? 'selected' : '' }}>Indramayu</option>
                            <option value="Ciamis" {{ old('city') === 'Ciamis' ? 'selected' : '' }}>Ciamis</option>
                            <option value="Garut" {{ old('city') === 'Garut' ? 'selected' : '' }}>Garut</option>
                            <option value="Sumedang" {{ old('city') === 'Sumedang' ? 'selected' : '' }}>Sumedang</option>
                            <option value="Purwakarta" {{ old('city') === 'Purwakarta' ? 'selected' : '' }}>Purwakarta</option>
                            <option value="Lainnya" {{ old('city') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('city')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="block text-white text-sm font-medium mb-2">
                            Kata Sandi *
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
                            Ulangi Kata Sandi *
                        </label>
                        <input type="password" 
                               id="password_confirmation" 
                               name="password_confirmation"
                               class="w-full px-4 py-3 rounded-lg bg-green-50 text-green-900 placeholder-green-500 focus:outline-none focus:ring-2 focus:ring-green-400"
                               required>
                    </div>

                    {{-- Terms Checkbox --}}
                    <div class="flex items-start">
                        <input type="checkbox" 
                               id="terms" 
                               name="terms"
                               class="mt-1 w-4 h-4 rounded-full bg-green-50 border-green-300 text-green-900 focus:ring-green-400"
                               required>
                        <label for="terms" class="ml-2 text-sm text-white">
                            Saya menyetujui Ketentuan Layanan & Kebijakan Privasi *
                        </label>
                    </div>
                    @error('terms')
                        <p class="text-sm text-red-400">{{ $message }}</p>
                    @enderror

                    {{-- Submit Button --}}
                    <button type="submit" 
                            class="w-full bg-green-50 text-green-900 font-semibold py-3 rounded-lg hover:bg-green-100 transition">
                        Daftar Sebagai Mitra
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
                    <p class="mt-2">
                        Setelah pendaftaran, akun Anda akan ditinjau oleh admin sebelum dapat digunakan.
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

