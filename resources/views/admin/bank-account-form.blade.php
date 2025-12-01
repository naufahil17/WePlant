@extends('layouts.dashboard')

@section('title', ($bankAccount ? 'Edit' : 'Tambah') . ' Rekening Bank | Admin')

@section('content')
    <div class="max-w-3xl mx-auto">
        {{-- Header --}}
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-green-900">
                {{ $bankAccount ? 'Edit Rekening Bank' : 'Tambah Rekening Bank' }}
            </h1>
            <p class="text-green-600 mt-1">
                {{ $bankAccount ? 'Perbarui informasi rekening bank' : 'Tambahkan rekening bank transfer atau virtual account baru' }}
            </p>
        </div>

        {{-- Form --}}
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <form action="{{ $bankAccount ? route('admin.bank-accounts.update', $bankAccount->id) : route('admin.bank-accounts.store') }}" 
                  method="POST" class="space-y-6">
                @csrf
                @if($bankAccount)
                    @method('PUT')
                @endif

                {{-- Name --}}
                <div>
                    <label for="name" class="block text-sm font-semibold text-green-900 mb-2">
                        Nama Bank <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           value="{{ old('name', $bankAccount->name ?? '') }}" 
                           required
                           class="w-full px-4 py-3 border-2 border-green-200 rounded-lg focus:border-green-500 focus:ring-2 focus:ring-green-200 transition text-green-900"
                           placeholder="Contoh: BCA, Mandiri, BRI, BNI">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Code --}}
                <div>
                    <label for="code" class="block text-sm font-semibold text-green-900 mb-2">
                        Kode Bank <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="code" 
                           name="code" 
                           value="{{ old('code', $bankAccount->code ?? '') }}" 
                           required
                           class="w-full px-4 py-3 border-2 border-green-200 rounded-lg focus:border-green-500 focus:ring-2 focus:ring-green-200 transition text-green-900 uppercase"
                           placeholder="Contoh: BCA, MANDIRI, BRI, BNI">
                    @error('code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-green-600">Kode harus unik dan tidak boleh sama dengan rekening lain</p>
                </div>

                {{-- Account Number --}}
                <div>
                    <label for="account_number" class="block text-sm font-semibold text-green-900 mb-2">
                        Nomor Rekening <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="account_number" 
                           name="account_number" 
                           value="{{ old('account_number', $bankAccount->account_number ?? '') }}" 
                           required
                           class="w-full px-4 py-3 border-2 border-green-200 rounded-lg focus:border-green-500 focus:ring-2 focus:ring-green-200 transition text-green-900 font-mono"
                           placeholder="Contoh: 1234567890">
                    @error('account_number')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Account Name --}}
                <div>
                    <label for="account_name" class="block text-sm font-semibold text-green-900 mb-2">
                        Nama Pemilik Rekening <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="account_name" 
                           name="account_name" 
                           value="{{ old('account_name', $bankAccount->account_name ?? '') }}" 
                           required
                           class="w-full px-4 py-3 border-2 border-green-200 rounded-lg focus:border-green-500 focus:ring-2 focus:ring-green-200 transition text-green-900"
                           placeholder="Contoh: PT WePlant Indonesia">
                    @error('account_name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Type --}}
                <div>
                    <label for="type" class="block text-sm font-semibold text-green-900 mb-2">
                        Tipe <span class="text-red-500">*</span>
                    </label>
                    <select id="type" 
                            name="type" 
                            required
                            class="w-full px-4 py-3 border-2 border-green-200 rounded-lg focus:border-green-500 focus:ring-2 focus:ring-green-200 transition text-green-900">
                        <option value="">Pilih Tipe</option>
                        <option value="bank_transfer" {{ old('type', $bankAccount->type ?? '') === 'bank_transfer' ? 'selected' : '' }}>
                            Bank Transfer
                        </option>
                        <option value="virtual_account" {{ old('type', $bankAccount->type ?? '') === 'virtual_account' ? 'selected' : '' }}>
                            Virtual Account
                        </option>
                    </select>
                    @error('type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Color --}}
                <div>
                    <label for="color" class="block text-sm font-semibold text-green-900 mb-2">
                        Warna (Hex Code)
                    </label>
                    <div class="flex gap-3">
                        <input type="color" 
                               id="color_picker" 
                               value="{{ old('color', $bankAccount->color ?? '#10b981') }}" 
                               class="w-20 h-12 border-2 border-green-200 rounded-lg cursor-pointer">
                        <input type="text" 
                               id="color" 
                               name="color" 
                               value="{{ old('color', $bankAccount->color ?? '#10b981') }}" 
                               pattern="^#[0-9A-Fa-f]{6}$"
                               class="flex-1 px-4 py-3 border-2 border-green-200 rounded-lg focus:border-green-500 focus:ring-2 focus:ring-green-200 transition text-green-900 font-mono"
                               placeholder="#10b981">
                    </div>
                    @error('color')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-green-600">Warna untuk icon bank (opsional)</p>
                </div>

                {{-- Is Active --}}
                <div class="flex items-center gap-3">
                    <input type="checkbox" 
                           id="is_active" 
                           name="is_active" 
                           value="1"
                           {{ old('is_active', $bankAccount->is_active ?? true) ? 'checked' : '' }}
                           class="w-5 h-5 text-green-600 border-green-300 rounded focus:ring-green-500">
                    <label for="is_active" class="text-sm font-semibold text-green-900">
                        Aktifkan rekening ini
                    </label>
                </div>

                {{-- Actions --}}
                <div class="flex gap-4 pt-4 border-t border-green-200">
                    <a href="{{ route('admin.bank-accounts.index') }}" 
                       class="flex-1 px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-semibold text-center">
                        Batal
                    </a>
                    <button type="submit" 
                            class="flex-1 px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold">
                        {{ $bankAccount ? 'Perbarui' : 'Simpan' }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        // Sync color picker with text input
        const colorPicker = document.getElementById('color_picker');
        const colorInput = document.getElementById('color');
        
        colorPicker.addEventListener('input', function(e) {
            colorInput.value = e.target.value;
        });

        colorInput.addEventListener('input', function(e) {
            const color = e.target.value;
            if (/^#[0-9A-Fa-f]{6}$/.test(color)) {
                colorPicker.value = color;
            }
        });
    </script>
    @endpush
@endsection

