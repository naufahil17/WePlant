<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard | WePlan(t)')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>

<body class="bg-green-50 text-green-900 font-sans antialiased">
    @php
        $role = auth()->user()->role ?? 'guest';
    @endphp
    <div class="min-h-screen flex">
        {{-- Sidebar --}}
        <aside class="w-64 bg-green-200 rounded-r-3xl p-4 flex flex-col">
            <div class="mb-6">
                <div class="bg-green-600 text-white rounded-2xl px-4 py-2 text-center font-semibold mb-4">
                    WePlan(t)
                </div>
                <nav class="space-y-2">
                    @php
                        $menus = [];
                        
                        if ($role === 'admin') {
                            $menus = [
                                ['icon' => 'M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25', 'label' => 'Dashboard', 'route' => 'admin.dashboard'],
                                ['icon' => 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z', 'label' => 'User', 'route' => 'admin.users'],
                                ['icon' => 'M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z', 'label' => 'Product', 'route' => 'admin.products'],
                                ['icon' => 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z', 'label' => 'Artikel', 'route' => 'admin.articles'],
                                ['icon' => 'M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.4M7.5 14.25l2.895 8.6', 'label' => 'Marketplace', 'route' => 'admin.marketplace'],
                                ['icon' => 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z', 'label' => 'Laporan', 'route' => 'admin.reports'],
                                ['icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z', 'label' => 'Rekening Bank', 'route' => 'admin.bank-accounts.index'],
                                ['icon' => 'M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z', 'label' => 'Pengaturan Akun', 'route' => 'admin.settings'],
                            ];
                        } elseif ($role === 'farmer') {
                            $menus = [
                                ['icon' => 'M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25', 'label' => 'Dashboard', 'route' => 'farmer.dashboard'],
                                ['icon' => 'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z', 'label' => 'Kontrol Drone', 'route' => 'farmer.drone-control.index'],
                                ['icon' => 'M9 6.75a.75.75 0 100-1.5.75.75 0 000 1.5zM9 12.75a.75.75 0 100-1.5.75.75 0 000 1.5zM9 18.75a.75.75 0 100-1.5.75.75 0 000 1.5zM12 6.75a.75.75 0 100-1.5.75.75 0 000 1.5zM12 12.75a.75.75 0 100-1.5.75.75 0 000 1.5zM12 18.75a.75.75 0 100-1.5.75.75 0 000 1.5zM15 6.75a.75.75 0 100-1.5.75.75 0 000 1.5zM15 12.75a.75.75 0 100-1.5.75.75 0 000 1.5zM15 18.75a.75.75 0 100-1.5.75.75 0 000 1.5z', 'label' => 'Mission Planner', 'route' => 'farmer.missions.index'],
                                ['icon' => 'M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m4.5 0a12.06 12.06 0 00-4.5 0m0 0a6.01 6.01 0 00-1.5.189m1.5-.189a6.01 6.01 0 01-1.5.189m-9-3.75h16.5A2.25 2.25 0 0021 18v-1.5c0-1.036-.84-1.875-1.875-1.875H4.875A1.875 1.875 0 003 16.5v1.5A2.25 2.25 0 005.25 21z', 'label' => 'Drone Feed', 'route' => 'farmer.drone'],
                                ['icon' => 'M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z', 'label' => 'Toko', 'route' => 'farmer.shop'],
                                ['icon' => 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z', 'label' => 'Riwayat Pesanan', 'route' => 'farmer.orders'],
                                ['icon' => 'M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0012 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75z', 'label' => 'Edit Kebun', 'route' => 'farmer.garden'],
                                ['icon' => 'M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z', 'label' => 'Pengaturan Akun', 'route' => 'farmer.settings'],
                            ];
                        } elseif ($role === 'partner') {
                            $menus = [
                                ['icon' => 'M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25', 'label' => 'Dashboard', 'route' => 'partner.dashboard'],
                                ['icon' => 'M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z', 'label' => 'Produk', 'route' => 'partner.products'],
                                ['icon' => 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z', 'label' => 'Pesanan', 'route' => 'partner.orders'],
                                ['icon' => 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z', 'label' => 'Laporan Penjualan', 'route' => 'partner.sales-report'],
                                ['icon' => 'M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z', 'label' => 'Pengaturan Akun', 'route' => 'partner.settings'],
                            ];
                        }
                    @endphp
                    @foreach ($menus as $menu)
                        <a href="{{ route($menu['route']) }}"
                            class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs($menu['route']) ? 'bg-green-600 text-white' : 'text-green-800 hover:bg-green-300' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $menu['icon'] }}" />
                            </svg>
                            <span class="font-medium">{{ $menu['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>
            
            {{-- User Profile Section --}}
            <div class="mt-auto pt-4 border-t border-green-300">
                <a href="{{ route($role . '.settings') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition hover:bg-green-300 group">
                    <div class="w-12 h-12 rounded-full overflow-hidden bg-green-600 flex-shrink-0 flex items-center justify-center border-2 border-green-400 shadow-md">
                        @if(auth()->user()->avatar)
                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" 
                                 class="w-full h-full object-cover" 
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="w-full h-full bg-green-600 flex items-center justify-center text-white font-bold text-xl" style="display: none;">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @else
                            <div class="w-full h-full bg-green-600 flex items-center justify-center text-white font-bold text-xl">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-green-900 truncate text-sm">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-green-700 truncate">{{ auth()->user()->email }}</p>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-green-700 group-hover:text-green-900 transition flex-shrink-0">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                    </svg>
                </a>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col">
            {{-- Header --}}
            <header class="bg-white border-b border-green-200 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-6">
                        <h1 class="text-xl font-bold">
                        <span>
                            @if ($role === 'admin')
                                Welcome, Admin
                            @elseif ($role === 'farmer')
                                Welcome
                            @elseif ($role === 'partner')
                                Welcome, Partner
                            @endif
                        </span>
                        </h1>
                    </div>
                    <div class="flex items-center gap-4">
                        @if($role === 'farmer')
                            @php
                                $cart = session()->get('cart', []);
                                $cartCount = array_sum(array_column($cart, 'quantity'));
                                $cartItems = [];
                                $cartTotal = 0;
                                foreach ($cart as $id => $item) {
                                    $product = \App\Models\Product::where('status', 'approved')->find($id);
                                    if ($product) {
                                        $cartItems[$id] = [
                                            'product' => $product,
                                            'quantity' => $item['quantity'],
                                            'subtotal' => $product->price * $item['quantity'],
                                        ];
                                        $cartTotal += $cartItems[$id]['subtotal'];
                                    }
                                }
                            @endphp
                            <div class="relative" onmouseenter="showCartPopup()" onmouseleave="hideCartPopup()">
                                <a href="{{ route('farmer.cart') }}" class="relative p-2 text-green-600 hover:text-green-800 hover:bg-green-50 rounded-lg transition block">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.404M7.5 14.25l2.549 3.429A3.909 3.909 0 0110.5 21h-3a3.909 3.909 0 00-2.549-3.321L2.25 3m15.75 0v.75a2.25 2.25 0 01-2.25 2.25h-7.5a2.25 2.25 0 01-2.25-2.25V3m15.75 0h-7.5m-7.5 0h7.5" />
                                    </svg>
                                    @if($cartCount > 0)
                                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center">
                                            {{ $cartCount > 99 ? '99+' : $cartCount }}
                                        </span>
                                    @endif
                                </a>
                                
                                {{-- Cart Popup Dropdown --}}
                                <div id="cartPopup" class="absolute right-0 top-full mt-2 w-96 bg-white rounded-xl shadow-2xl border border-green-200 z-50 hidden overflow-hidden" style="max-height: 80vh;">
                                    {{-- Header --}}
                                    <div class="bg-gradient-to-r from-green-500 to-green-600 px-4 py-3 flex items-center justify-between">
                                        <h3 class="text-lg font-bold text-white">Keranjang Belanja</h3>
                                        <span class="text-white text-sm">{{ $cartCount }} item</span>
                                    </div>

                                    {{-- Cart Items --}}
                                    <div class="overflow-y-auto" style="max-height: calc(80vh - 180px);">
                                        @if(count($cartItems) > 0)
                                            <div class="p-4 space-y-3">
                                                @foreach($cartItems as $id => $item)
                                                    <div class="flex gap-3 p-3 bg-green-50 rounded-lg border border-green-200 hover:bg-green-100 transition">
                                                        <div class="w-16 h-16 rounded-lg overflow-hidden bg-green-100 flex-shrink-0">
                                                            <img src="{{ $item['product']->image }}" alt="{{ $item['product']->name }}" 
                                                                 class="w-full h-full object-cover">
                                                        </div>
                                                        <div class="flex-1 min-w-0">
                                                            <h4 class="font-semibold text-green-900 text-sm truncate">{{ $item['product']->name }}</h4>
                                                            <p class="text-xs text-green-600 mb-1">{{ $item['product']->category }}</p>
                                                            <div class="flex items-center justify-between">
                                                                <div>
                                                                    <p class="text-xs text-green-600">Qty: {{ $item['quantity'] }}</p>
                                                                    <p class="text-sm font-bold text-green-700">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</p>
                                                                </div>
                                                                <form action="{{ route('farmer.cart.remove', $id) }}" method="POST" class="inline remove-item-form" data-product-name="{{ $item['product']->name }}">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="text-red-500 hover:text-red-700 transition p-1">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                                        </svg>
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="text-center py-12 px-4">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-green-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                                </svg>
                                                <p class="text-green-600 font-semibold text-sm mb-1">Keranjang kosong</p>
                                                <p class="text-xs text-green-500">Tambahkan produk ke keranjang</p>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Footer --}}
                                    @if(count($cartItems) > 0)
                                        <div class="border-t border-green-200 p-4 bg-green-50">
                                            <div class="flex justify-between items-center mb-3">
                                                <span class="text-base font-bold text-green-900">Total:</span>
                                                <span class="text-lg font-bold text-green-700">Rp {{ number_format($cartTotal, 0, ',', '.') }}</span>
                                            </div>
                                            <div class="flex gap-2">
                                                <a href="{{ route('farmer.cart') }}" class="flex-1 text-center px-3 py-2 bg-white border-2 border-green-600 text-green-600 rounded-lg font-semibold hover:bg-green-50 transition text-sm">
                                                    Lihat Detail
                                                </a>
                                                <a href="{{ route('checkout') }}" class="flex-1 text-center px-3 py-2 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition text-sm">
                                                    Checkout
                                                </a>
                                            </div>
                                        </div>
                                    @else
                                        <div class="border-t border-green-200 p-4 bg-green-50">
                                            <a href="{{ route('farmer.shop') }}" class="block w-full text-center px-3 py-2 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition text-sm">
                                                Mulai Belanja
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                        <div class="flex items-center gap-3">
                            <a href="{{ route($role . '.settings') }}" class="flex items-center gap-2 hover:opacity-80 transition group">
                                <div class="w-10 h-10 rounded-full overflow-hidden bg-green-600 flex-shrink-0 flex items-center justify-center border-2 border-green-300 shadow-md">
                                    @if(auth()->user()->avatar)
                                        <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" 
                                             class="w-full h-full object-cover" 
                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <div class="w-full h-full bg-green-600 flex items-center justify-center text-white font-bold text-sm" style="display: none;">
                                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                        </div>
                                    @else
                                        <div class="w-full h-full bg-green-600 flex items-center justify-center text-white font-bold text-sm">
                                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                                <div class="flex flex-col items-start">
                                    <span class="font-semibold text-green-900 text-sm">
                                        {{ auth()->user()->name }}
                                    </span>
                                    <span class="text-xs text-green-600">
                                        {{ ucfirst($role) }}
                                    </span>
                                </div>
                            </a>
                            
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-sm text-green-600 hover:text-green-800 transition px-2 py-1 rounded hover:bg-green-50">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Content --}}
            <main class="flex-1 p-6">
                @if(session('success'))
                    <div class="mb-4 bg-green-200 border border-green-500 text-green-900 px-4 py-3 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('info'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded-lg">
                        {{ session('info') }}
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
    @stack('styles')
    
    <style>
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fade-in {
            animation: fade-in 0.6s ease-out;
        }
        
        .modal-overlay {
            opacity: 0;
            transition: opacity 0.2s ease-out;
        }
        
        .modal-panel {
            opacity: 0;
            transform: scale(0.95);
            transition: opacity 0.2s ease-out, transform 0.2s ease-out;
        }
        
        .modal-panel.scale-100 {
            transform: scale(1);
        }
    </style>
    
    <script>
        // Show Cart Popup on hover
        function showCartPopup() {
            const popup = document.getElementById('cartPopup');
            if (popup) {
                popup.classList.remove('hidden');
            }
        }

        // Hide Cart Popup when mouse leaves
        function hideCartPopup() {
            const popup = document.getElementById('cartPopup');
            if (popup) {
                // Add small delay to allow moving to popup
                setTimeout(() => {
                    if (!popup.matches(':hover') && !popup.parentElement.querySelector('a').matches(':hover')) {
                        popup.classList.add('hidden');
                    }
                }, 200);
            }
        }

        // Keep popup open when hovering over it
        document.addEventListener('DOMContentLoaded', function() {
            const popup = document.getElementById('cartPopup');
            if (popup) {
                popup.addEventListener('mouseenter', function() {
                    this.classList.remove('hidden');
                });
                
                popup.addEventListener('mouseleave', function() {
                    this.classList.add('hidden');
                });
            }

            // Handle remove item from cart popup
            const removeForms = document.querySelectorAll('.remove-item-form');
            removeForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const productName = this.getAttribute('data-product-name') || 'produk ini';
                    const form = this;
                    
                    Swal.fire({
                        title: 'Hapus Produk?',
                        html: `Apakah Anda yakin ingin menghapus <strong>${productName}</strong> dari keranjang?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal',
                        reverseButtons: true,
                        customClass: {
                            popup: 'rounded-2xl',
                            confirmButton: 'px-6 py-2 rounded-lg font-semibold',
                            cancelButton: 'px-6 py-2 rounded-lg font-semibold'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Show loading
                            Swal.fire({
                                title: 'Menghapus...',
                                text: 'Sedang menghapus produk dari keranjang',
                                allowOutsideClick: false,
                                didOpen: () => {
                                    Swal.showLoading();
                                }
                            });
                            
                            // Submit form
                            form.submit();
                        }
                    });
                });
            });
        });

        // SweetAlert2 untuk konfirmasi delete
        document.addEventListener('DOMContentLoaded', function() {
            const deleteForms = document.querySelectorAll('.delete-form');
            
            deleteForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const form = this;
                    const formData = new FormData(form);
                    const action = form.getAttribute('action');
                    const method = formData.get('_method') || 'POST';
                    
                    Swal.fire({
                        title: 'Apakah Anda yakin?',
                        text: "Tindakan ini tidak dapat dibatalkan!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc2626',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal',
                        reverseButtons: true,
                        customClass: {
                            popup: 'rounded-2xl',
                            confirmButton: 'px-6 py-2 rounded-lg font-semibold',
                            cancelButton: 'px-6 py-2 rounded-lg font-semibold'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Create a temporary form to submit
                            const tempForm = document.createElement('form');
                            tempForm.method = 'POST';
                            tempForm.action = action;
                            
                            formData.forEach((value, key) => {
                                const input = document.createElement('input');
                                input.type = 'hidden';
                                input.name = key;
                                input.value = value;
                                tempForm.appendChild(input);
                            });
                            
                            document.body.appendChild(tempForm);
                            tempForm.submit();
                        }
                    });
                });
            });
        });
    </script>
</body>

</html>

