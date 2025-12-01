@extends('layouts.dashboard')

@section('title', 'Kelola Rekening Bank | Admin')

@section('content')
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-green-900">Kelola Rekening Bank</h1>
                <p class="text-green-600 mt-1">Kelola rekening bank transfer dan virtual account</p>
            </div>
            <a href="{{ route('admin.bank-accounts.create') }}" 
               class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Tambah Rekening
            </a>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <div class="bg-white rounded-xl p-4 shadow-lg">
                <p class="text-xs text-green-600 mb-1">Total</p>
                <p class="text-2xl font-bold text-green-900">{{ $stats['total'] }}</p>
            </div>
            <div class="bg-white rounded-xl p-4 shadow-lg">
                <p class="text-xs text-blue-600 mb-1">Bank Transfer</p>
                <p class="text-2xl font-bold text-blue-900">{{ $stats['bank_transfer'] }}</p>
            </div>
            <div class="bg-white rounded-xl p-4 shadow-lg">
                <p class="text-xs text-purple-600 mb-1">Virtual Account</p>
                <p class="text-2xl font-bold text-purple-900">{{ $stats['virtual_account'] }}</p>
            </div>
            <div class="bg-white rounded-xl p-4 shadow-lg">
                <p class="text-xs text-green-600 mb-1">Aktif</p>
                <p class="text-2xl font-bold text-green-900">{{ $stats['active'] }}</p>
            </div>
            <div class="bg-white rounded-xl p-4 shadow-lg">
                <p class="text-xs text-gray-600 mb-1">Nonaktif</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['inactive'] }}</p>
            </div>
        </div>

        {{-- Filter Tabs --}}
        <div class="bg-white rounded-2xl p-4 shadow-sm">
            <div class="flex gap-2 overflow-x-auto">
                <a href="{{ route('admin.bank-accounts.index', ['type' => 'all']) }}" 
                   class="px-6 py-2 rounded-lg font-semibold whitespace-nowrap transition
                   {{ ($type ?? 'all') === 'all' ? 'bg-green-600 text-white' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                    Semua
                </a>
                <a href="{{ route('admin.bank-accounts.index', ['type' => 'bank_transfer']) }}" 
                   class="px-6 py-2 rounded-lg font-semibold whitespace-nowrap transition
                   {{ ($type ?? '') === 'bank_transfer' ? 'bg-green-600 text-white' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                    Bank Transfer
                </a>
                <a href="{{ route('admin.bank-accounts.index', ['type' => 'virtual_account']) }}" 
                   class="px-6 py-2 rounded-lg font-semibold whitespace-nowrap transition
                   {{ ($type ?? '') === 'virtual_account' ? 'bg-green-600 text-white' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                    Virtual Account
                </a>
            </div>
        </div>

        {{-- Bank Accounts List --}}
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-green-100">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-green-900 uppercase">Bank</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-green-900 uppercase">Kode</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-green-900 uppercase">Nomor Rekening</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-green-900 uppercase">Nama Pemilik</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-green-900 uppercase">Tipe</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-green-900 uppercase">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-green-900 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-green-100">
                        @forelse($bankAccounts as $bankAccount)
                            <tr class="hover:bg-green-50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        @if($bankAccount->color)
                                            <div class="w-8 h-8 rounded-full" style="background-color: {{ $bankAccount->color }}"></div>
                                        @else
                                            <div class="w-8 h-8 rounded-full bg-green-500"></div>
                                        @endif
                                        <span class="font-semibold text-green-900">{{ $bankAccount->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-green-700">{{ $bankAccount->code }}</td>
                                <td class="px-6 py-4 text-green-700 font-mono">{{ $bankAccount->account_number }}</td>
                                <td class="px-6 py-4 text-green-700">{{ $bankAccount->account_name }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        {{ $bankAccount->type === 'bank_transfer' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                                        {{ $bankAccount->type === 'bank_transfer' ? 'Bank Transfer' : 'Virtual Account' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        {{ $bankAccount->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                        {{ $bankAccount->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex gap-2">
                                        <a href="{{ route('admin.bank-accounts.edit', $bankAccount->id) }}" 
                                           class="px-3 py-1 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition text-sm font-semibold">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.bank-accounts.destroy', $bankAccount->id) }}" 
                                              method="POST" class="inline delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="px-3 py-1 bg-red-500 text-white rounded-lg hover:bg-red-600 transition text-sm font-semibold">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="text-green-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto mb-3 text-green-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                        </svg>
                                        <p class="font-semibold text-lg mb-1">Belum ada rekening bank</p>
                                        <p class="text-sm">Tambahkan rekening bank pertama Anda</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- Pagination --}}
            @if($bankAccounts->hasPages())
                <div class="px-6 py-4 border-t border-green-100">
                    {{ $bankAccounts->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection


