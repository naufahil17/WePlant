@extends('layouts.app')

@section('title', 'Detail Pembayaran | WePlan(t)')

@section('content')
    <section class="bg-green-50 py-16 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 md:px-6">
            @if(session('success'))
                <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-800 p-4 rounded-lg">
                    <div class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="font-semibold">{{ session('success') }}</p>
                    </div>
                </div>
            @endif
            
            @if(session('error'))
                <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-800 p-4 rounded-lg">
                    <div class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="font-semibold">{{ session('error') }}</p>
                    </div>
                </div>
            @endif
            
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h1 class="text-4xl font-bold text-green-900 mb-2">Pesanan Berhasil Dibuat!</h1>
                <p class="text-green-600">Silakan lakukan pembayaran sesuai instruksi di bawah ini</p>
            </div>

            {{-- Payment Information Card --}}
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-6 border-2 border-green-200">
                <div class="text-center mb-6">
                    <h2 class="text-2xl font-bold text-green-900 mb-2">Informasi Pembayaran</h2>
                    <p class="text-green-600">Nomor Pesanan: <span class="font-semibold text-green-900">{{ $order->order_number }}</span></p>
                </div>

                @if($bankAccount)
                    <div class="bg-gradient-to-r from-green-50 to-blue-50 rounded-xl p-6 mb-6 border border-green-200">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-16 rounded-xl flex items-center justify-center text-white font-bold text-lg" style="background-color: {{ $bankAccount->color ?? '#059669' }}">
                                    {{ $bankAccount->code }}
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-green-900">{{ $bankAccount->name }}</h3>
                                    <p class="text-sm text-green-600">
                                        @if($order->payment_method === 'bank')
                                            Virtual Account
                                        @else
                                            Bank Transfer
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="space-y-4">
                            <div class="bg-white rounded-lg p-4 border border-green-200">
                                <p class="text-sm text-green-600 mb-1">Nomor {{ $order->payment_method === 'bank' ? 'Virtual Account' : 'Rekening' }}</p>
                                <div class="flex items-center justify-between">
                                    <p class="text-2xl font-bold text-green-900 font-mono">{{ $bankAccount->account_number }}</p>
                                    <button onclick="copyToClipboard('{{ $bankAccount->account_number }}')" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition text-sm font-semibold flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                        </svg>
                                        Salin
                                    </button>
                                </div>
                            </div>
                            
                            <div class="bg-white rounded-lg p-4 border border-green-200">
                                <p class="text-sm text-green-600 mb-1">Nama Penerima</p>
                                <p class="text-lg font-semibold text-green-900">{{ $bankAccount->account_name }}</p>
                            </div>
                            
                            <div class="bg-white rounded-lg p-4 border border-green-200">
                                <p class="text-sm text-green-600 mb-1">Total Pembayaran</p>
                                <p class="text-3xl font-bold text-green-900">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Payment Instructions --}}
                <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded-lg mb-6">
                    <div class="flex items-start">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-600 mr-3 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <div>
                            <p class="font-semibold text-yellow-900 mb-2">Instruksi Pembayaran:</p>
                            <ol class="list-decimal list-inside space-y-1 text-sm text-yellow-800">
                                <li>Lakukan transfer sebesar <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></li>
                                <li>Ke {{ $bankAccount ? $bankAccount->name : 'rekening yang dipilih' }} dengan nomor {{ $bankAccount ? $bankAccount->account_number : '-' }}</li>
                                <li>Pastikan nominal transfer sesuai dengan total pembayaran</li>
                                <li>Simpan bukti transfer untuk konfirmasi</li>
                                <li>Pesanan akan diproses setelah pembayaran dikonfirmasi</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Order Details --}}
            <div class="bg-white rounded-2xl shadow-lg p-8 mb-6">
                <h3 class="text-xl font-bold text-green-900 mb-6 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    Detail Pesanan
                </h3>
                
                <div class="space-y-4 mb-6">
                    @foreach($order->items as $item)
                        <div class="flex gap-4 p-4 bg-green-50 rounded-lg border border-green-200">
                            <div class="w-20 h-20 rounded-lg overflow-hidden bg-green-100 flex-shrink-0">
                                <img src="{{ $item->product->image ?? 'https://via.placeholder.com/100' }}" 
                                     alt="{{ $item->product->name }}" 
                                     class="w-full h-full object-cover"
                                     onerror="this.src='https://via.placeholder.com/100'">
                            </div>
                            <div class="flex-1">
                                <h4 class="font-semibold text-green-900 mb-1">{{ $item->product->name }}</h4>
                                <p class="text-sm text-green-600 mb-2">{{ $item->product->category ?? '-' }}</p>
                                <div class="flex items-center justify-between">
                                    <div class="text-sm text-green-700">
                                        <span>Qty: <strong>{{ $item->quantity }}</strong></span>
                                        <span class="mx-2">×</span>
                                        <span>Rp <strong>{{ number_format($item->price, 0, ',', '.') }}</strong></span>
                                    </div>
                                    <p class="font-bold text-green-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <div class="border-t border-green-200 pt-4">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-green-700">Subtotal</span>
                        <span class="text-green-900 font-semibold">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center text-xl font-bold text-green-900">
                        <span>Total Pembayaran</span>
                        <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            {{-- Shipping Information --}}
            <div class="bg-white rounded-2xl shadow-lg p-8 mb-6">
                <h3 class="text-xl font-bold text-green-900 mb-6 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Informasi Pengiriman
                </h3>
                <div class="grid md:grid-cols-2 gap-4 text-green-700">
                    <div>
                        <p class="text-sm text-green-600 mb-1">Nama Penerima</p>
                        <p class="font-semibold text-green-900">{{ $order->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-green-600 mb-1">No. Telepon</p>
                        <p class="font-semibold text-green-900">{{ $order->phone }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-sm text-green-600 mb-1">Alamat Lengkap</p>
                        <p class="font-semibold text-green-900">{{ $order->address }}</p>
                        <p class="text-green-700">{{ $order->city }}, {{ $order->postal_code }}</p>
                    </div>
                </div>
            </div>

            {{-- Payment Confirmation Button (only for pending orders) --}}
            @if($order->status === 'pending')
                <div class="bg-blue-50 border-l-4 border-blue-500 p-6 rounded-lg mb-6">
                    <div class="flex items-start">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 mr-3 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div class="flex-1">
                            <p class="font-semibold text-blue-900 mb-2">Simulasi Pembayaran</p>
                            <p class="text-sm text-blue-800 mb-4">Untuk keperluan simulasi, klik tombol di bawah untuk mengkonfirmasi pembayaran. Status pesanan akan otomatis berubah menjadi "Diproses".</p>
                            <form action="{{ route('payment.confirm', $order->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Konfirmasi Pembayaran (Simulasi)
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-green-50 border-l-4 border-green-500 p-6 rounded-lg mb-6">
                    <div class="flex items-start">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600 mr-3 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div>
                            <p class="font-semibold text-green-900 mb-1">Pembayaran Sudah Dikonfirmasi</p>
                            <p class="text-sm text-green-800">
                                @php
                                    $statusMap = [
                                        'processing' => 'Pesanan sedang diproses',
                                        'shipped' => 'Pesanan sedang dikirim',
                                        'completed' => 'Pesanan sudah selesai',
                                    ];
                                @endphp
                                {{ $statusMap[$order->status] ?? 'Status: ' . ucfirst($order->status) }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Action Buttons --}}
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('tracking') }}" class="flex-1 text-center px-6 py-3 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition">
                    Lacak Pesanan
                </a>
                <a href="{{ route('shop') }}" class="flex-1 text-center px-6 py-3 border-2 border-green-600 text-green-600 rounded-lg font-semibold hover:bg-green-50 transition">
                    Lanjut Belanja
                </a>
            </div>
        </div>
    </section>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Nomor rekening/VA berhasil disalin',
                    timer: 2000,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end'
                });
            }, function(err) {
                // Fallback for older browsers
                const textArea = document.createElement('textarea');
                textArea.value = text;
                textArea.style.position = 'fixed';
                textArea.style.left = '-999999px';
                document.body.appendChild(textArea);
                textArea.select();
                try {
                    document.execCommand('copy');
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Nomor rekening/VA berhasil disalin',
                        timer: 2000,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end'
                    });
                } catch (err) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Gagal menyalin nomor rekening/VA',
                        timer: 2000,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end'
                    });
                }
                document.body.removeChild(textArea);
            });
        }
    </script>
    @endpush
@endsection

