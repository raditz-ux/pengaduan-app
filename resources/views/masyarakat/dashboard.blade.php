<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Masyarakat | Layanan Pengaduan</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-body: #f8fafc;
            --sidebar-bg: #064e3b; /* Hijau Tua Emerald */
            --accent: #10b981; /* Emerald */
            --accent-soft: rgba(16, 185, 129, 0.1);
            --text-main: #1e293b;
            --text-light: #64748b;
            --white: #ffffff;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            margin: 0;
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        aside {
            width: 280px;
            background-color: var(--sidebar-bg);
            color: var(--white);
            display: flex;
            flex-direction: column;
            padding: 2rem 1.5rem;
            position: fixed;
            height: 100vh;
            z-index: 100;
        }

        aside .logo {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 3rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        aside .logo span { color: var(--accent); }

        aside nav {
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex-grow: 1;
        }

        aside nav a {
            text-decoration: none;
            color: #a7f3d0;
            padding: 12px 16px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.2s;
        }

        aside nav a:hover, aside nav a.active {
            background-color: var(--accent);
            color: var(--white);
            box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.2);
        }

        aside .logout {
            margin-top: auto;
            color: #fca5a5;
            text-align: left;
            border: 1px solid rgba(252, 165, 165, 0.2);
        }

        aside .logout:hover {
            background-color: #ef4444;
            color: white;
        }

        /* MAIN CONTENT */
        main {
            margin-left: 280px;
            padding: 2.5rem 3.5rem;
            width: calc(100% - 280px);
        }

        .welcome-header {
            margin-bottom: 2.5rem;
        }

        .welcome-header h1 {
            font-size: 2rem;
            font-weight: 700;
            margin: 0;
        }

        .welcome-header p {
            color: var(--text-light);
            margin-top: 8px;
            font-size: 1.1rem;
        }

        /* DASHBOARD CARDS */
        .grid-cards {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .card {
            background: var(--white);
            border-radius: 24px;
            padding: 2rem;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.03);
            text-decoration: none;
            color: inherit;
            display: flex;
            align-items: center;
            gap: 20px;
            border: 1px solid transparent;
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            border-color: var(--accent);
            box-shadow: 0 25px 30px -10px rgba(16, 185, 129, 0.1);
        }

        .icon-box {
            width: 60px;
            height: 60px;
            background: var(--accent-soft);
            color: var(--accent);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .card-info h3 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 700;
        }

        .card-info p {
            margin: 5px 0 0;
            color: var(--text-light);
            font-size: 0.9rem;
        }

        @media (max-width: 992px) {
            aside { width: 80px; }
            aside span, aside b { display: none; }
            main { margin-left: 80px; width: calc(100% - 80px); }
            .grid-cards { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<aside>
    <div class="logo">
        <span>🌱</span> <b>Suara<span>Warga</span></b>
    </div>
    
    <nav>
        <a href="/masyarakat" class="active"><span>🏠</span> <span>Beranda</span></a>
        <a href="/masyarakat/pengaduan"><span>📝</span> <span>Buat Laporan</span></a>
        <a href="/masyarakat/riwayat"><span>⏳</span> <span>Riwayat Saya</span></a>
        
        <a href="/logout" class="logout"><span>🚪</span> <span>Keluar Sistem</span></a>
    </nav>
</aside>

<main>
    <div class="welcome-header">
        <h1>Halo, {{ session('user')->nama }} 👋</h1>
        <p>Ada aspirasi atau kendala hari ini? Sampaikan kepada kami.</p>
    </div>

    <div class="grid-cards">
        <a href="/masyarakat/pengaduan" class="card">
            <div class="icon-box">✍️</div>
            <div class="card-info">
                <h3>Buat Pengaduan</h3>
                <p>Laporkan kendala atau aspirasi Anda secara langsung ke petugas.</p>
            </div>
        </a>

        <a href="/masyarakat/riwayat" class="card">
            <div class="icon-box">📂</div>
            <div class="card-info">
                <h3>Riwayat Laporan</h3>
                <p>Pantau status dan tanggapan petugas atas laporan Anda sebelumnya.</p>
            </div>
        </a>
    </div>

    <div style="margin-top: 3rem; padding: 2rem; background: var(--accent-soft); border-radius: 24px; color: #065f46;">
        <h4 style="margin-top: 0;">💡 Tips Melapor</h4>
        <p style="margin-bottom: 0; font-size: 0.95rem; opacity: 0.8; line-height: 1.6;">
            Pastikan laporan Anda disertai dengan deskripsi yang jelas dan bukti foto yang valid agar petugas kami dapat memproses pengaduan Anda dengan lebih cepat dan akurat.
        </p>
    </div>
</main>

</body>
</html>