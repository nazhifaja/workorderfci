<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Inventory - FirstFCI</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f4f8;
            min-height: 100vh;
        }

        .navbar {
            background: linear-gradient(135deg, #065f46 0%, #047857 100%);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .navbar-brand svg {
            width: 32px;
            height: 32px;
            fill: white;
        }

        .navbar-user {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-info {
            color: white;
            text-align: right;
        }

        .user-info .name {
            font-weight: 600;
            font-size: 1rem;
        }

        .user-info .role {
            font-size: 0.8rem;
            opacity: 0.8;
            text-transform: uppercase;
        }

        .btn-logout {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-logout:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .main-content {
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        .welcome-section {
            margin-bottom: 2rem;
        }

        .welcome-section h1 {
            color: #065f46;
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .welcome-section p {
            color: #64748b;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 1.8rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border-left: 4px solid;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .stat-card.teal { border-left-color: #14b8a6; }
        .stat-card.blue { border-left-color: #3b82f6; }
        .stat-card.red { border-left-color: #ef4444; }
        .stat-card.amber { border-left-color: #f59e0b; }

        .stat-card .icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }

        .stat-card.teal .icon { background: #f0fdfa; }
        .stat-card.blue .icon { background: #eff6ff; }
        .stat-card.red .icon { background: #fef2f2; }
        .stat-card.amber .icon { background: #fffbeb; }

        .stat-card .icon svg {
            width: 24px;
            height: 24px;
        }

        .stat-card.teal .icon svg { fill: #14b8a6; }
        .stat-card.blue .icon svg { fill: #3b82f6; }
        .stat-card.red .icon svg { fill: #ef4444; }
        .stat-card.amber .icon svg { fill: #f59e0b; }

        .stat-card .label {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .stat-card .value {
            font-size: 2rem;
            font-weight: 700;
            color: #1e293b;
        }

        .stat-card .unit {
            font-size: 0.9rem;
            color: #94a3b8;
            font-weight: 400;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M20 2H4c-1 0-2 .9-2 2v3.01c0 .72.43 1.34 1 1.69V20c0 1.1 1.1 2 2 2h14c.9 0 2-.9 2-2V8.7c.57-.35 1-.97 1-1.69V4c0-1.1-1-2-2-2zm-5 12H9v-2h6v2zm5-7H4V4h16v3z"/>
            </svg>
            FirstFCI
        </div>
        <div class="navbar-user">
            <div class="user-info">
                <div class="name">{{ Auth::user()->username }}</div>
                <div class="role">Inventory</div>
            </div>
            <a href="{{ url('/logout') }}" class="btn-logout"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                Logout
            </a>
            <form id="logout-form" action="{{ url('/logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>
    </nav>

    <main class="main-content">
        <div class="welcome-section">
            <h1>Dashboard Inventory</h1>
            <p>Selamat datang di panel kontrol inventaris</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card teal">
                <div class="icon">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20 2H4c-1 0-2 .9-2 2v3.01c0 .72.43 1.34 1 1.69V20c0 1.1 1.1 2 2 2h14c.9 0 2-.9 2-2V8.7c.57-.35 1-.97 1-1.69V4c0-1.1-1-2-2-2zm-5 12H9v-2h6v2zm5-7H4V4h16v3z"/>
                    </svg>
                </div>
                <div class="label">Total Stok</div>
                <div class="value">{{ number_format($stats['total_stok']) }} <span class="unit">item</span></div>
            </div>

            <div class="stat-card blue">
                <div class="icon">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-2 10h-4v4h-2v-4H7v-2h4V7h2v4h4v2z"/>
                    </svg>
                </div>
                <div class="label">Barang Masuk Hari Ini</div>
                <div class="value">{{ number_format($stats['barang_masuk_hari_ini']) }} <span class="unit">item</span></div>
            </div>

            <div class="stat-card red">
                <div class="icon">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-2 10H7v-2h10v2z"/>
                    </svg>
                </div>
                <div class="label">Barang Keluar Hari Ini</div>
                <div class="value">{{ number_format($stats['barang_keluar_hari_ini']) }} <span class="unit">item</span></div>
            </div>

            <div class="stat-card amber">
                <div class="icon">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/>
                    </svg>
                </div>
                <div class="label">Stok Menipis</div>
                <div class="value">{{ number_format($stats['stok_menipis']) }} <span class="unit">item</span></div>
            </div>
        </div>
    </main>
</body>
</html>
