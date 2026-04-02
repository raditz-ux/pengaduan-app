<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Modern Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-body: #f1f5f9;
            --sidebar-bg: #1e293b;
            --accent: #6366f1;
            --accent-soft: rgba(99, 102, 241, 0.1);
            --text-main: #0f172a;
            --text-light: #64748b;
            --white: #ffffff;
        }

        * {
            box-sizing: border-box;
        }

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
            transition: all 0.3s;
        }

        aside .logo {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 3rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        aside .logo span {
            color: var(--accent);
        }

        aside nav {
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex-grow: 1;
        }

        aside nav a {
            text-decoration: none;
            color: #94a3b8;
            padding: 12px 16px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.2s;
        }

        aside nav a:hover, aside nav a.active {
            background-color: var(--accent);
            color: var(--white);
            box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.3);
        }

        aside .logout {
            margin-top: auto;
            color: #f87171;
            border: 1px solid rgba(248, 113, 113, 0.2);
            text-align: center;
        }

        aside .logout:hover {
            background-color: #ef4444;
            color: white;
            box-shadow: 0 10px 15px -3px rgba(239, 68, 68, 0.3);
        }

        /* MAIN CONTENT */
        main {
            margin-left: 280px;
            padding: 2rem 3rem;
            width: 100%;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .welcome-section h1 {
            margin: 0;
            font-size: 1.75rem;
            font-weight: 700;
        }

        .welcome-section p {
            color: var(--text-light);
            margin: 5px 0 0;
        }

        .card {
            background: var(--white);
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05), 0 20px 25px -5px rgba(0,0,0,0.05);
            position: relative;
            overflow: hidden;
        }

        /* Abstract Background Decoration */
        .card::before {
            content: "";
            position: absolute;
            top: -50px;
            right: -50px;
            width: 150px;
            height: 150px;
            background: var(--accent-soft);
            border-radius: 50%;
            z-index: 0;
        }

        .card-content {
            position: relative;
            z-index: 1;
        }

        .badge {
            background: var(--accent-soft);
            color: var(--accent);
            padding: 6px 14px;
            border-radius: 100px;
            font-size: 0.8rem;
            font-weight: 700;
            display: inline-block;
            margin-bottom: 1rem;
        }

        .title-hero {
            font-size: 2rem;
            color: var(--text-main);
            margin: 0 0 1rem;
        }

        /* responsive */
        @media (max-width: 992px) {
            aside { width: 80px; padding: 2rem 0.5rem; }
            aside .logo span, aside nav a span, aside .logo b { display: none; }
            main { margin-left: 80px; }
        }
    </style>
</head>
<body>

<aside>
    <div class="logo">
        <span>✦</span> <b>Admin<span>Pro</span></b>
    </div>
    
    <nav>
        <a href="/admin" class="active"><span>🏠</span> <span>Dashboard</span></a>
        <a href="/admin/petugas"><span>👥</span> <span>Petugas</span></a>
        <a href="/admin/pengaduan"><span>📩</span> <span>Pengaduan</span></a>
        
        <a href="/logout" class="logout"><span>🚪</span> <span>Logout</span></a>
    </nav>
</aside>

<main>
    <div class="header-top">
        <div class="welcome-section">
            <h1>Halo, {{ session('user')->nama }} 👋</h1>
            <p>Selamat datang di pusat kendali sistem.</p>
        </div>
    </div>

    <div class="card">
        <div class="card-content">
            <div class="badge">Sistem Pengaduan v2.0</div>
            <h2 class="title-hero">Kelola Data Anda dengan Lebih Cepat</h2>
            <p style="color: var(--text-light); max-width: 500px; line-height: 1.7;">
                Gunakan menu di samping untuk mengakses fitur manajemen. Kami telah memperbarui antarmuka untuk meningkatkan produktivitas Anda dalam menangani laporan masyarakat.
            </p>
        </div>
    </div>
</main>

</body>
</html>