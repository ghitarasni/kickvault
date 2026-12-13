<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KickVault') - Footwear Distribution & Inventory</title>
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
    <style>
        /* Mobile Navbar adjustments */
        @media (max-width: 900px) {
            .navbar-inner {
                flex-direction: column;
                align-items: stretch;
            }
            .nav-links {
                display: flex;
                flex-wrap: wrap;
                gap: 6px;
                justify-content: flex-start;
                margin-top: 10px;
                padding-top: 10px;
                border-top: 1px solid rgba(255,255,255,0.1);
            }
            .nav-item {
                font-size: 0.825rem;
                padding: 6px 10px;
            }
        }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="navbar-inner">
            <a href="{{ auth()->check() && auth()->user()->role === 'customer' ? route('catalog.index') : (auth()->check() ? route('dashboard') : route('catalog.index')) }}" class="nav-brand">
                <span class="nav-logo-badge">KV</span>
                <span class="nav-title">KickVault</span>
            </a>

            <nav class="nav-links">
                @auth
                    @if(auth()->user()->role === 'admin')
                        {{-- Menu Khusus Admin --}}
                        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                        <a href="{{ route('products.index') }}" class="nav-item {{ request()->routeIs('products.*') ? 'active' : '' }}">Produk Sepatu</a>
                        <a href="{{ route('categories.index') }}" class="nav-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">Kategori</a>
                        <a href="{{ route('suppliers.index') }}" class="nav-item {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">Supplier</a>
                        <a href="{{ route('purchases.index') }}" class="nav-item {{ request()->routeIs('purchases.*') ? 'active' : '' }}">Stock-In (Pembelian)</a>
                        <a href="{{ route('sales.index') }}" class="nav-item {{ request()->routeIs('sales.*') ? 'active' : '' }}">Kasir Offline</a>
                        <a href="{{ route('orders.index') }}" class="nav-item {{ request()->routeIs('orders.*') ? 'active' : '' }}">Pesanan</a>
                        <a href="{{ route('users.index') }}" class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">Pengguna</a>
                        <a href="{{ route('catalog.index') }}" class="nav-item {{ request()->routeIs('catalog.*') ? 'active' : '' }}">Lihat Katalog</a>
                    @elseif(auth()->user()->role === 'staff')
                        {{-- Menu Khusus Staff Gudang --}}
                        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard Stok</a>
                        <a href="{{ route('products.index') }}" class="nav-item {{ request()->routeIs('products.*') ? 'active' : '' }}">Stok Sepatu</a>
                        <a href="{{ route('categories.index') }}" class="nav-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">Kategori</a>
                        <a href="{{ route('suppliers.index') }}" class="nav-item {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">Supplier</a>
                        <a href="{{ route('purchases.index') }}" class="nav-item {{ request()->routeIs('purchases.*') ? 'active' : '' }}">Input Barang Masuk</a>
                        <a href="{{ route('sales.index') }}" class="nav-item {{ request()->routeIs('sales.*') ? 'active' : '' }}">Kasir Offline</a>
                        <a href="{{ route('orders.index') }}" class="nav-item {{ request()->routeIs('orders.*') ? 'active' : '' }}">Riwayat Pesanan</a>
                        <a href="{{ route('catalog.index') }}" class="nav-item {{ request()->routeIs('catalog.*') ? 'active' : '' }}">Lihat Katalog</a>
                    @else
                        {{-- Menu Khusus Customer --}}
                        <a href="{{ route('catalog.index') }}" class="nav-item {{ request()->routeIs('catalog.*') ? 'active' : '' }}">Katalog Sepatu</a>
                        <a href="{{ route('orders.index') }}" class="nav-item {{ request()->routeIs('orders.*') ? 'active' : '' }}">Pesanan Saya</a>
                    @endif

                    <span class="user-badge {{ auth()->user()->role === 'admin' ? 'role-admin' : (auth()->user()->role === 'staff' ? 'role-staff' : 'role-customer') }}">
                        {{ strtoupper(auth()->user()->role) }}: {{ auth()->user()->name ?: auth()->user()->username }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST" style="display: inline;" onsubmit="return confirm('Keluar dari sesi KickVault?');">
                        @csrf
                        <button type="submit" class="nav-item" style="background: none; border: none; cursor: pointer; color: #f87171;">Logout</button>
                    </form>
                @else
                    {{-- Menu Tamu (Guest) --}}
                    <a href="{{ route('catalog.index') }}" class="nav-item {{ request()->routeIs('catalog.*') ? 'active' : '' }}">Katalog Sepatu</a>
                    <a href="{{ route('login') }}" class="nav-item {{ request()->routeIs('login') ? 'active' : '' }}">Masuk (Login)</a>
                    <a href="{{ route('register') }}" class="nav-item {{ request()->routeIs('register') ? 'active' : '' }}" style="background: #2563eb; color: #fff; border-radius: var(--radius-sm);">Daftar Customer</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    @yield('scripts')
</body>
</html>
