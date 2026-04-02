<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas | SuaraWarga</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-body: #f8fafc;
            --sidebar-bg: #0f172a; /* Slate Darker */
            --accent: #6366f1; /* Indigo */
            --accent-soft: rgba(99, 102, 241, 0.1);
            --text-main: #1e293b;
            --text-light: #64748b;
            --white: #ffffff;
            /* Status Colors */
            --pending: #94a3b8;
            --proses: #3b82f6;
            --selesai: #10b981;
            --ditolak: #ef4444;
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
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 3rem;
            display: flex; align-items: center; gap: 10px;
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
            color: #94a3b8;
            padding: 12px 16px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: 0.2s;
        }

        aside nav a.active {
            background-color: var(--accent);
            color: var(--white);
        }

        /* MAIN CONTENT */
        main {
            margin-left: 280px;
            padding: 2.5rem 3.5rem;
            width: calc(100% - 280px);
        }

        .header-section {
            margin-bottom: 2.5rem;
        }

        .header-section h1 { font-size: 1.8rem; margin: 0; }
        .header-section p { color: var(--text-light); margin: 5px 0 0; }

        /* CARD TABLE */
        .card-container {
            background: var(--white);
            border-radius: 24px;
            padding: 1.5rem;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.03);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 16px;
            font-size: 0.75rem;
            text-transform: uppercase;
            color: var(--text-light);
            border-bottom: 2px solid #f1f5f9;
            letter-spacing: 0.05em;
        }

        td {
            padding: 20px 16px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: top;
        }

        /* PHOTO THUMBNAIL */
        .img-box {
            width: 80px;
            height: 80px;
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid #f1f5f9;
            transition: 0.3s;
        }

        .img-box:hover { transform: scale(1.05); border-color: var(--accent); }
        .img-box img { width: 100%; height: 100%; object-fit: cover; }

        /* STATUS BADGE */
        .badge {
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 700;
            display: inline-block;
            margin-bottom: 10px;
        }

        .status-0 { background: #f1f5f9; color: var(--pending); }
        .status-proses { background: #dbeafe; color: var(--proses); }
        .status-selesai { background: #d1fae5; color: var(--selesai); }
        .status-ditolak { background: #fee2e2; color: var(--ditolak); }

        /* ACTION FORM */
        .action-form {
            display: flex;
            gap: 8px;
        }

        select {
            padding: 8px 12px;
            border-radius: 10px;
            border: 1.5px solid #e2e8f0;
            font-family: inherit;
            font-size: 0.85rem;
            outline: none;
        }

        .btn-update {
            background: var(--accent);
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.85rem;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-update:hover { opacity: 0.9; }

        .btn-chat {
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--accent);
            background: var(--accent-soft);
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 700;
            transition: 0.2s;
        }

        .btn-chat:hover { background: var(--accent); color: white; }

        @media (max-width: 992px) {
            aside { width: 80px; }
            aside span, aside b { display: none; }
            main { margin-left: 80px; width: calc(100% - 80px); }
        }
    </style>
</head>
<body>

<aside>
    <div class="logo">
        <span>👷</span> <b>Panel<span>Petugas</span></b>
    </div>
    
    <nav>
        <a href="/petugas" class="active"><span>📊</span> <span>Dashboard</span></a>
        <a href="/pengaduan"><span>📩</span> <span>Semua Laporan</span></a>
        <a href="/logout" style="margin-top:auto; color:#f87171;"><span>🚪</span> <span>Keluar</span></a>
    </nav>
</aside>

<main>
    <div class="header-section">
        <h1>Halo, {{ session('user')->nama }} 👋</h1>
        <p>Ada laporan baru yang memerlukan perhatian Anda hari ini.</p>
    </div>

    <div class="card-container">
        <h3 style="margin: 0 0 1.5rem 0; font-size: 1.1rem;">Daftar Laporan Masuk</h3>
        
        <table>
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th width="350">Detail Laporan</th>
                    <th width="120">Foto Bukti</th>
                    <th>Status & Perubahan</th>
                    <th width="150">Komunikasi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $i => $d)
                <tr>
                    <td style="font-weight: 600; color: var(--text-light);">{{ $i + 1 }}</td>
                    <td>
                        <div style="font-size: 0.95rem; line-height: 1.6; margin-bottom: 8px;">
                            {{ $d->isi_laporan }}
                        </div>
                        <span style="font-family: monospace; font-size: 0.75rem; background: #f1f5f9; padding: 2px 6px; border-radius: 4px; color: var(--text-light);">
                            ID: #{{ $d->id }}
                        </span>
                    </td>
                    <td>
                        @if($d->foto)
                            <a href="/foto/{{ $d->foto }}" target="_blank">
                                <div class="img-box">
                                    <img src="/foto/{{ $d->foto }}" alt="Bukti">
                                </div>
                            </a>
                        @else
                            <span style="font-size: 0.75rem; color: #cbd5e1; font-style: italic;">Tanpa Foto</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge status-{{ $d->status }}">
                            {{ $d->status == '0' ? 'Tertunda' : $d->status }}
                        </span>

                        <form method="POST" action="/petugas/status" class="action-form">
                            @csrf
                            <input type="hidden" name="id" value="{{ $d->id }}">
                            <select name="status">
                                <option value="proses" {{ $d->status == 'proses' ? 'selected' : '' }}>Proses</option>
                                <option value="selesai" {{ $d->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="ditolak" {{ $d->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                            <button type="submit" class="btn-update">OK</button>
                        </form>
                    </td>
                    <td>
                        <a href="/chat/{{ $d->id }}" class="btn-chat">
                            💬 Diskusi
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</main>

</body>
</html>