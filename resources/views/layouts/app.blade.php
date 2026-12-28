<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Profil UMKM')</title>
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
        }
        nav a {
            color: #ffffff;
            text-decoration: none;
            margin-left: 18px;
            font-size: 14px;
            font-weight: 500;
        }
        nav a:hover {
            text-decoration: underline;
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
        <div><strong>JasaKita.</strong></div>
        <div>
            <a href="/">Beranda</a>
            <a href="{{ route('shop-profile.edit') }}">Profil UMKM</a>
            <a href="{{ route('bookings.index') }}">Booking</a>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer>
        &copy; {{ date('Y') }} JasaKita. All rights reserved.
    </footer>
</body>
</html>
