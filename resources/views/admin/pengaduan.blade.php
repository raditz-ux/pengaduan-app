<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengaduan | Admin Pro</title>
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
            --danger: #ef4444;
            --success: #10b981;
            --warning: #f59e0b;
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

        /* SIDEBAR (Konsisten dengan tema sebelumnya) */
        aside {
            width: 280px;
            background-color: var(--sidebar-bg);
            color: var(--white);
            display: flex;
            flex-direction: column;
            padding: 2rem 1.5rem;
            position: fixed;
            height: 100vh;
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
        }

        /* MAIN CONTENT */
        main {
            margin-left: 280px;
            padding: 2rem 3rem;
            width: calc(100% - 280px);
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .header-section h2 {
            font-size: 1.75rem;
            font-weight: 700;
            margin: 0;
        }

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
            text-align: left;
        }

        thead {
            background-color: var(--bg-body);
        }

        th {
            padding: 16px;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-light);
            border-radius: 12px 0 0 12px;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.95rem;
            vertical-align: middle;
        }

        tr:hover {
            background-color: #fafafa;
        }

        /* IMAGE PREVIEW */
        .img-preview {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 12px;
            transition: transform 0.2s;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .img-preview:hover {
            transform: scale(1.1);
        }

        /* BADGE STATUS */
        .badge {
            padding: 6px 12px;
            border-radius: 100px;
            font-size: 0.75rem;
            font-weight: 700;
            display: inline-block;
        }

        .status-0 { background: #f1f5f9; color: var(--text-light); } /* Pending */
        .status-proses { background: #fff7ed; color: var(--warning); }
        .status-selesai { background: #ecfdf5; color: var(--success); }

        /* BUTTON ACTION */
        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: var(--accent-soft);
            color: var(--accent);
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: 0.2s;
        }

        .btn-action:hover {
            background: var(--accent);
            color: var(--white);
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
            <h2>Data Pengaduan</h2>
            <p style="color: var(--text-light); margin: 5px 0 0;">Kelola laporan masyarakat secara real-time.</p>
        </div>
    </div>

    <div class="card-table">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th width="35%">Isi Laporan</th>
                    <th>Foto</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $i => $d)
                <tr>
                    <td style="font-weight: 600; color: var(--text-light);">{{ $i + 1 }}</td>
                    <td>
                        <div style="font-weight: 600;">{{ date('d M Y', strtotime($d->tgl_pengaduan)) }}</div>
                        <small style="color: var(--text-light);">ID: #{{ $d->id }}</small>
                    </td>
                    <td style="line-height: 1.5; color: var(--text-main);">
                        {{ Str::limit($d->isi_laporan, 80) }}
                    </td>
                    <td>
                        @if($d->foto)
                            <a href="/foto/{{ $d->foto }}" target="_blank">
                                <img src="/foto/{{ $d->foto }}" class="img-preview" alt="Laporan">
                            </a>
                        @else
                            <span style="font-size: 0.8rem; color: var(--text-light); font-style: italic;">No Image</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge status-{{ $d->status }}">
                            ● {{ $d->status == '0' ? 'Pending' : ucfirst($d->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="/chat/{{ $d->id }}" class="btn-action">
                            <span>💬</span> Detail & Chat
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