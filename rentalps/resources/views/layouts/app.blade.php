<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Rental PS - Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #121212; color: #e0e0e0; font-family: 'Segoe UI', sans-serif; }
        .sidebar { height: 100vh; background: #1a1d20; position: fixed; width: 240px; padding-top: 20px; border-right: 1px solid #333; }
        .main-content { margin-left: 240px; padding: 40px; }
        .nav-link { color: #888; padding: 12px 20px; border-radius: 0 25px 25px 0; margin-right: 10px; transition: 0.3s; }
        .nav-link:hover { background: #2c3034; color: #fff; }
        .nav-link.active { background: #198754; color: white; box-shadow: 0 4px 15px rgba(25, 135, 84, 0.3); }
        .card { background: #1e2227; border: 1px solid #333; border-radius: 15px; }
        .countdown { font-family: 'Courier New', Courier, monospace; font-size: 1.2rem; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="px-4 mb-4 text-center">
            <h4 class="text-success fw-bold">🎮 RENTAL PS</h4>
            <hr class="text-secondary">
        </div>
        <nav class="nav flex-column">
            <a class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}" href="/dashboard">📊 Dashboard</a>
            <a class="nav-link {{ Request::is('transaksi') ? 'active' : '' }}" href="/transaksi">📋 Data Rental</a>
            <a class="nav-link {{ Request::is('transaksi/create') ? 'active' : '' }}" href="/transaksi/create">➕ Booking Baru</a>
            <a class="nav-link {{ Request::is('playstation*') ? 'active' : '' }}" href="/playstation">🕹️ Kelola PS</a>
            <a class="nav-link {{ Request::is('riwayat') ? 'active' : '' }}" href="/riwayat">📜 Riwayat Rental</a>
        </nav>
    </div>

    <div class="main-content">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>