<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Data Pengaduan | Admin Pro</title>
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
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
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
            transition: all 0.2s;
        }

        aside nav a.active {
            background-color: var(--accent);
            color: var(--white);
        }

        /* MAIN CONTENT */
        main {
            margin-left: 280px;
            padding: 2rem 3rem;
            width: calc(100% - 280px);
        }

        .header-section {
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-section h2 {
            font-size: 1.75rem;
            font-weight: 700;
            margin: 0;
        }

        .btn-back {
            text-decoration: none;
            color: var(--text-light);
            font-weight: 600;
            padding: 10px 15px;
            border-radius: 10px;
            transition: 0.2s;
        }

        .btn-back:hover { background: #e2e8f0; color: var(--text-main); }

        /* TABLE CARD */
        .card-table {
            background: var(--white);
            border-radius: 24px;
            padding: 1.5rem;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 16px;
            font-size: 0.8rem;
            text-transform: uppercase;
            color: var(--text-light);
            border-bottom: 2px solid #f1f5f9;
            letter-spacing: 0.05em;
        }

        td {
            padding: 18px 16px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.95rem;
        }

        /* STATUS BADGE */
        .badge {
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: capitalize;
        }

        .status-0 { background: #f1f5f9; color: var(--text-light); }
        .status-proses { background: #dbeafe; color: var(--info); }
        .status-selesai { background: #d1fae5; color: var(--success); }
        .status-ditolak { background: #fee2e2; color: var(--danger); }

        .date-text {
            color: var(--text-light);
            font-size: 0.85rem;
            font-weight: 500;
        }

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
        <span>✦</span> <b>Admin<span>Pro</span></b>
    </div>
    
    <nav>
        <a href="/admin"><span>🏠</span> <span>Dashboard</span></a>
        <a href="/admin/petugas"><span>👥</span> <span>Petugas</span></a>
        <a href="/admin/pengaduan" class="active"><span>📩</span> <span>Pengaduan</span></a>
        <a href="/logout" style="margin-top:auto; color:#f87171;"><span>🚪</span> <span>Logout</span></a>
    </nav>
</aside>

<main>
    <div class="header-section">
        <div>
            <h2>Data Pengaduan Masyarakat</h2>
            <p style="color: var(--text-light); margin-top: 5px;">Memantau seluruh laporan yang masuk ke sistem.</p>
        </div>
        <a href="/admin" class="btn-back">&larr; Dashboard</a>
    </div>

    <div class="card-table">
        <table>
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Isi Laporan</th>
                    <th width="150">Status</th>
                    <th width="200">Tanggal Lapor</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $i => $d)
                <tr>
                    <td style="font-weight: 700; color: var(--text-light);">{{ $i + 1 }}</td>
                    <td>
                        <div style="max-width: 500px; line-height: 1.5;">
                            {{ $d->isi_laporan }}
                        </div>
                    </td>
                    <td>
                        <span class="badge status-{{ $d->status }}">
                            {{ $d->status == '0' ? 'Pending' : $d->status }}
                        </span>
                    </td>
                    <td>
                        <span class="date-text">
                            📅 {{ date('d M Y', strtotime($d->tgl_pengaduan)) }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</main>

</body>
</html>