@extends('layouts.app')

@section('title', 'Checkout | WePlan(t)')

@section('content')
    <section class="bg-green-50 py-16 min-h-screen">
        <div class="max-w-6xl mx-auto px-4 md:px-6">
            <h1 class="text-4xl font-bold text-green-900 mb-8">Checkout</h1>
            
            <form action="{{ route('checkout.store') }}" method="POST" class="grid lg:grid-cols-3 gap-8">
                @csrf
                
                {{-- Order Items --}}
                <div class="lg:col-span-2 space-y-6">
                    {{-- Shipping Information --}}
                    <div class="bg-white rounded-2xl shadow-lg p-6 animate-fade-in">
                        <h2 class="text-2xl font-bold text-green-900 mb-6">Informasi Pengiriman</h2>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-green-700 font-medium mb-2">Nama Lengkap *</label>
                                <input type="text" name="name" value="{{ auth()->user()->name ?? old('name') }}" required
                                       class="w-full px-4 py-3 border border-green-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-green-700 font-medium mb-2">Email *</label>
                                <input type="email" name="email" value="{{ auth()->user()->email ?? old('email') }}" required
                                       class="w-full px-4 py-3 border border-green-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-green-700 font-medium mb-2">Nomor Telepon *</label>
                                <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" required
                                       class="w-full px-4 py-3 border border-green-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                                @error('phone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-green-700 font-medium mb-2">Alamat Lengkap *</label>
                                <textarea name="address" rows="3" required
                                          class="w-full px-4 py-3 border border-green-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">{{ old('address', auth()->user()->address ?? '') }}</textarea>
                                @error('address')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-green-700 font-medium mb-2">Kota *</label>
                                    <input type="text" name="city" value="{{ old('city', auth()->user()->city ?? '') }}" required
                                           class="w-full px-4 py-3 border border-green-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                                    @error('city')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-green-700 font-medium mb-2">Kode Pos *</label>
                                    <input type="text" name="postal_code" value="{{ old('postal_code', auth()->user()->postal_code ?? '') }}" required
                                           class="w-full px-4 py-3 border border-green-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                                    @error('postal_code')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Payment Method --}}
                    <div class="bg-white rounded-2xl shadow-lg p-6 animate-fade-in">
                        <h2 class="text-2xl font-bold text-green-900 mb-6">Metode Pembayaran</h2>
                        <div class="space-y-3">
                            <label class="flex items-center p-4 border-2 border-green-300 rounded-lg cursor-pointer hover:bg-green-50 transition payment-method-option" data-method="transfer">
                                <input type="radio" name="payment_method" value="transfer" {{ old('payment_method') === 'transfer' ? 'checked' : '' }} required class="mr-3 payment-method-radio">
                                <div class="flex-1">
                                    <p class="font-semibold text-green-900">Transfer Bank</p>
                                    <p class="text-sm text-green-600">Transfer melalui bank yang tersedia</p>
                                </div>
                            </label>
                            
                            {{-- Bank Selection (shown when transfer is selected) --}}
                            <div id="bankSelection" class="ml-8 mt-3 p-4 bg-green-50 rounded-lg border border-green-200 {{ old('payment_method') !== 'transfer' ? 'hidden' : '' }}">
                                <label class="block text-sm font-semibold text-green-900 mb-3">Pilih Bank *</label>
                                <div class="space-y-2">
                                    @forelse($bankAccounts as $bank)
                                        <label class="flex items-center p-3 bg-white rounded-lg border border-green-200 cursor-pointer hover:bg-green-100 transition bank-option" data-bank-code="{{ $bank->code }}">
                                            <input type="radio" name="selected_bank" value="{{ $bank->code }}" {{ old('selected_bank') === $bank->code ? 'checked' : '' }} class="mr-3 bank-radio">
                                            <div class="flex items-center gap-3 flex-1">
                                                <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white font-bold text-sm" style="background-color: {{ $bank->color ?? '#059669' }}">
                                                    {{ $bank->code }}
                                                </div>
                                                <div class="flex-1">
                                                    <p class="font-semibold text-green-900">{{ $bank->name }}</p>
                                                    <p class="text-xs text-green-600">No. Rek: {{ $bank->account_number }}</p>
                                                    <p class="text-xs text-green-500">a.n. {{ $bank->account_name }}</p>
                                                </div>
                                            </div>
                                        </label>
                                    @empty
                                        <p class="text-sm text-green-600">Tidak ada bank tersedia</p>
                                    @endforelse
                                </div>
                                @error('selected_bank')
                                    <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <label class="flex items-center p-4 border-2 border-green-300 rounded-lg cursor-pointer hover:bg-green-50 transition payment-method-option" data-method="bank">
                                <input type="radio" name="payment_method" value="bank" {{ old('payment_method') === 'bank' ? 'checked' : '' }} required class="mr-3 payment-method-radio">
                                <div>
                                    <p class="font-semibold text-green-900">Virtual Account</p>
                                    <p class="text-sm text-green-600">Bayar melalui virtual account</p>
                                </div>
                            </label>
                            
                            {{-- Virtual Account Selection (shown when virtual account is selected) --}}
                            <div id="virtualAccountSelection" class="ml-8 mt-3 p-4 bg-blue-50 rounded-lg border border-blue-200 {{ old('payment_method') !== 'bank' ? 'hidden' : '' }}">
                                <label class="block text-sm font-semibold text-blue-900 mb-3">Pilih Virtual Account *</label>
                                <div class="space-y-2">
                                    @forelse($virtualAccounts as $va)
                                        <label class="flex items-center p-3 bg-white rounded-lg border border-blue-200 cursor-pointer hover:bg-blue-100 transition va-option" data-va-code="{{ $va->code }}">
                                            <input type="radio" name="selected_bank" value="{{ $va->code }}" {{ old('selected_bank') === $va->code ? 'checked' : '' }} class="mr-3 va-radio">
                                            <div class="flex items-center gap-3 flex-1">
                                                <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white font-bold text-sm" style="background-color: {{ $va->color ?? '#3B82F6' }}">
                                                    {{ $va->code }}
                                                </div>
                                                <div class="flex-1">
                                                    <p class="font-semibold text-blue-900">{{ $va->name }}</p>
                                                    <p class="text-xs text-blue-600">VA: {{ $va->account_number }}</p>
                                                    <p class="text-xs text-blue-500">a.n. {{ $va->account_name }}</p>
                                                </div>
                                            </div>
                                        </label>
                                    @empty
                                        <p class="text-sm text-blue-600">Tidak ada virtual account tersedia</p>
                                    @endforelse
                                </div>
                                @error('selected_bank')
                                    <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                            <label class="flex items-center p-4 border-2 border-green-300 rounded-lg cursor-pointer hover:bg-green-50 transition payment-method-option" data-method="cod">
                                <input type="radio" name="payment_method" value="cod" {{ old('payment_method') === 'cod' ? 'checked' : '' }} required class="mr-3 payment-method-radio">
                                <div>
                                    <p class="font-semibold text-green-900">Cash on Delivery (COD)</p>
                                    <p class="text-sm text-green-600">Bayar saat barang diterima</p>
                                </div>
                            </label>
                            @error('payment_method')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
                
                {{-- Order Summary --}}
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-24">
                        <h2 class="text-2xl font-bold text-green-900 mb-6">Ringkasan Pesanan</h2>
                        <div class="space-y-3 mb-6">
                            @foreach($cartItems as $item)
                                <div class="flex justify-between text-sm text-green-700">
                                    <span>{{ $item['product']->name }} (x{{ $item['quantity'] }})</span>
                                    <span>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                            <div class="border-t border-green-200 pt-3 mt-3">
                                <div class="flex justify-between text-lg font-bold text-green-900">
                                    <span>Total</span>
                                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                        <button type="submit" 
                                class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition transform hover:scale-105">
                            Buat Pesanan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const paymentMethodRadios = document.querySelectorAll('.payment-method-radio');
            const bankSelection = document.getElementById('bankSelection');
            const virtualAccountSelection = document.getElementById('virtualAccountSelection');
            
            // Function to toggle bank/virtual account selection
            function togglePaymentSelection() {
                const transferSelected = document.querySelector('input[name="payment_method"][value="transfer"]').checked;
                const virtualAccountSelected = document.querySelector('input[name="payment_method"][value="bank"]').checked;
                
                if (transferSelected) {
                    bankSelection.classList.remove('hidden');
                    virtualAccountSelection.classList.add('hidden');
                    // Make bank selection required
                    bankSelection.querySelectorAll('input[name="selected_bank"]').forEach(radio => {
                        radio.setAttribute('required', 'required');
                    });
                    // Remove required from virtual account
                    virtualAccountSelection.querySelectorAll('input[name="selected_bank"]').forEach(radio => {
                        radio.removeAttribute('required');
                        radio.checked = false;
                    });
                } else if (virtualAccountSelected) {
                    virtualAccountSelection.classList.remove('hidden');
                    bankSelection.classList.add('hidden');
                    // Make virtual account selection required
                    virtualAccountSelection.querySelectorAll('input[name="selected_bank"]').forEach(radio => {
                        radio.setAttribute('required', 'required');
                    });
                    // Remove required from bank
                    bankSelection.querySelectorAll('input[name="selected_bank"]').forEach(radio => {
                        radio.removeAttribute('required');
                        radio.checked = false;
                    });
                } else {
                    bankSelection.classList.add('hidden');
                    virtualAccountSelection.classList.add('hidden');
                    // Remove required attribute from all
                    document.querySelectorAll('input[name="selected_bank"]').forEach(radio => {
                        radio.removeAttribute('required');
                        radio.checked = false;
                    });
                }
            }
            
            // Add event listeners to payment method labels to allow collapsing
            document.querySelectorAll('.payment-method-option').forEach(option => {
                const radio = option.querySelector('input[type="radio"]');
                let wasCheckedBeforeClick = false;
                
                // Capture state before click
                option.addEventListener('mousedown', function(e) {
                    if (e.target !== radio && e.target.tagName !== 'INPUT') {
                        wasCheckedBeforeClick = radio.checked;
                    }
                });
                
                // Handle toggle on click
                option.addEventListener('click', function(e) {
                    // Don't interfere if clicking directly on the radio button
                    if (e.target === radio || e.target.tagName === 'INPUT') {
                        return;
                    }
                    
                    // If radio was already checked before click, prevent default and uncheck it
                    if (wasCheckedBeforeClick) {
                        e.preventDefault();
                        e.stopPropagation();
                        // Uncheck the radio
                        radio.checked = false;
                        // Manually trigger change event to update UI
                        setTimeout(() => {
                            radio.dispatchEvent(new Event('change', { bubbles: true }));
                        }, 0);
                    }
                    // If radio was not checked, let default behavior happen (check it)
                }, true); // Use capture phase to intercept before default behavior
            });
            
            // Add event listeners to bank/virtual account labels to allow unselecting
            // Use a Set to track which elements already have listeners
            const bankListenersSet = new Set();
            const vaListenersSet = new Set();
            
            function setupBankSelectionToggle() {
                // Bank selection - allow unselecting by clicking the label again
                bankSelection.querySelectorAll('.bank-option').forEach(bankLabel => {
                    const bankRadio = bankLabel.querySelector('.bank-radio');
                    
                    // Only add listener once
                    if (bankRadio && !bankListenersSet.has(bankLabel)) {
                        bankListenersSet.add(bankLabel);
                        
                        bankLabel.addEventListener('click', function(e) {
                            // Don't interfere if clicking directly on the radio button
                            if (e.target === bankRadio || e.target.tagName === 'INPUT') {
                                return;
                            }
                            
                            // If radio is already checked, uncheck it
                            if (bankRadio.checked) {
                                e.preventDefault();
                                e.stopPropagation();
                                bankRadio.checked = false;
                                bankRadio.removeAttribute('required');
                            }
                        }, true);
                    }
                });
                
                // Virtual account selection - allow unselecting by clicking the label again
                virtualAccountSelection.querySelectorAll('.va-option').forEach(vaLabel => {
                    const vaRadio = vaLabel.querySelector('.va-radio');
                    
                    // Only add listener once
                    if (vaRadio && !vaListenersSet.has(vaLabel)) {
                        vaListenersSet.add(vaLabel);
                        
                        vaLabel.addEventListener('click', function(e) {
                            // Don't interfere if clicking directly on the radio button
                            if (e.target === vaRadio || e.target.tagName === 'INPUT') {
                                return;
                            }
                            
                            // If radio is already checked, uncheck it
                            if (vaRadio.checked) {
                                e.preventDefault();
                                e.stopPropagation();
                                vaRadio.checked = false;
                                vaRadio.removeAttribute('required');
                            }
                        }, true);
                    }
                });
            }
            
            // Add event listeners to payment method radios
            paymentMethodRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    togglePaymentSelection();
                    // Re-setup bank selection toggle after payment method changes
                    setTimeout(setupBankSelectionToggle, 50);
                });
            });
            
            // Initial check
            togglePaymentSelection();
            // Setup bank selection toggle
            setupBankSelectionToggle();
        });
    </script>
    @endpush
@endsection

