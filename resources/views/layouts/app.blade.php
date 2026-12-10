
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard KasFlow')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fa;
            font-family: 'Segoe UI', sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #172033;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 18px;
        }

        .sidebar h4 {
            font-weight: 700;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: #aeb8ca;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 7px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2c3b55;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .stat-card {
            border: none;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .user-info {
            border-top: 1px solid #354158;
            margin-top: 25px;
            padding-top: 20px;
        }

        .logout-button {
            background: #dc3545;
            color: white;
            border: none;
            width: 100%;
            padding: 10px;
            border-radius: 8px;
        }

        .logout-button:hover {
            background: #bb2d3b;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

    @auth
    <aside class="sidebar">
        <h4>Kas<span class="text-success">Flow.</span></h4>

        <small class="text-secondary">MENU UTAMA</small>

        <a href="{{ route('home') }}">Dashboard</a>

        @if(auth()->user()->role == 'admin')
            <a href="{{ route('anggota.index') }}">Data Anggota</a>
        @endif

        <a href="{{ route('tagihan.index') }}">Tagihan</a>
        <a href="{{ route('pengeluaran.index') }}">Pengeluaran</a>

        @if(auth()->user()->role == 'admin')
            <a href="{{ route('pembayaran.index') }}">
                Verifikasi Pembayaran
            </a>
        @endif

        <a href="{{ route('transaksi.index') }}">Transaksi</a>
        <a href="{{ route('laporan.index') }}">Laporan</a>

        <div class="user-info">
            <small class="text-secondary">LOGIN SEBAGAI</small>

            <div class="fw-bold mt-2">
                {{ auth()->user()->name }}
            </div>

            <span class="badge bg-success mt-1">
                {{ ucfirst(auth()->user()->role) }}
            </span>

            <form action="{{ route('logout') }}" method="POST" class="mt-3"
                  onsubmit="return confirm('Apakah kamu yakin ingin logout?')">
                @csrf

                <button type="submit" class="logout-button">
                    Logout
                </button>
            </form>
        </div>
    </aside>
    @endauth

    <main class="{{ auth()->check() ? 'main-content' : '' }}">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
