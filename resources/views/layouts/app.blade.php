<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'JasaKita.')</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            margin: 0;
            background-color: #f3f4f6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        nav {
            background-color: #1f2937;
            color: #ffffff;
            padding: 14px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }
        nav .brand {
            font-size: 18px;
            font-weight: 700;
            color: #ffffff;
            text-decoration: none;
            margin-left: 0;
        }
        nav .nav-links {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
        }
        nav a {
            color: #d1d5db;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.15s;
        }
        nav a:hover,
        nav a.active {
            color: #ffffff;
            text-decoration: none;
        }
        nav a.active {
            font-weight: 600;
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 2px;
        }
        .nav-divider {
            color: #4b5563;
            font-size: 14px;
            user-select: none;
        }
        .nav-badge-notif {
            background-color: #ef4444;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            padding: 1px 6px;
            border-radius: 999px;
            margin-left: 4px;
        }
        .nav-user {
            color: #d1d5db;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .nav-role-badge {
            font-size: 11px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 999px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .role-admin {
            background-color: #f59e0b;
            color: #1f2937;
        }
        .role-pelanggan {
            background-color: #10b981;
            color: #ffffff;
        }
        .btn-nav-primary {
            background-color: #2563eb;
            color: #ffffff !important;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
        }
        .btn-nav-primary:hover {
            background-color: #1d4ed8;
        }
        .btn-nav-logout {
            background: transparent;
            border: 1px solid #4b5563;
            color: #d1d5db;
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.15s;
        }
        .btn-nav-logout:hover {
            border-color: #ef4444;
            color: #fca5a5;
        }
        main {
            flex: 1;
            padding: 28px 20px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }
        footer {
            background-color: #1f2937;
            color: #d1d5db;
            text-align: center;
            padding: 16px;
            font-size: 13px;
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav>
        <a href="{{ route('home') }}" class="brand">JasaKita.</a>
        <div class="nav-links">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('shop-profile.show') }}" class="{{ request()->routeIs('shop-profile.show') ? 'active' : '' }}">Profil Usaha</a>
            <a href="{{ route('catalog.index') }}" class="{{ request()->routeIs('catalog.*') ? 'active' : '' }}">Katalog</a>

            {{-- Menu Booking hanya tampil untuk Customer atau pengunjung yang belum login --}}
            @if(!auth()->check() || auth()->user()->role !== 'admin')
                <a href="{{ route('bookings.index') }}" class="{{ request()->routeIs('bookings.*') ? 'active' : '' }}">Booking</a>
            @endif

            <a href="{{ route('reviews.index') }}" class="{{ request()->routeIs('reviews.*') ? 'active' : '' }}">Ulasan</a>

            {{-- Menu khusus Owner (Admin) + Badge Notifikasi Pesanan Masuk --}}
            @if(auth()->check() && auth()->user()->role === 'admin')
                @php
                    $pendingCount = \App\Models\Booking::where('status', 'pending')->count();
                @endphp
                <span class="nav-divider">|</span>
                <a href="{{ route('bookings.index') }}" class="{{ request()->routeIs('bookings.*') ? 'active' : '' }}">
                    Pesanan Masuk
                    @if($pendingCount > 0)
                        <span class="nav-badge-notif">{{ $pendingCount }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">Admin Kategori</a>
                <a href="{{ route('admin.services.index') }}" class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}">Admin Layanan</a>
                <a href="{{ route('shop-profile.edit') }}" class="{{ request()->routeIs('shop-profile.edit') ? 'active' : '' }}">Profil UMKM</a>
            @endif

            <span class="nav-divider">|</span>

            @guest
                <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">Masuk</a>
                <a href="{{ route('register') }}" class="btn-nav-primary">Daftar</a>
            @endguest

            @auth
                <span class="nav-user">
                    Halo, {{ auth()->user()->name }}
                    <span class="nav-role-badge {{ auth()->user()->role === 'admin' ? 'role-admin' : 'role-pelanggan' }}">
                        {{ auth()->user()->role === 'admin' ? 'Owner' : 'Customer' }}
                    </span>
                </span>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-nav-logout">Logout</button>
                </form>
            @endauth
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer>
        &copy; {{ date('Y') }} JasaKita. All rights reserved.
    </footer>

    @stack('scripts')
</body>
</html>
