<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pengaduan | SuaraWarga</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-body: #f8fafc;
            --sidebar-bg: #064e3b;
            --accent: #10b981;
            --accent-soft: rgba(16, 185, 129, 0.1);
            --text-main: #1e293b;
            --text-light: #64748b;
            --white: #ffffff;
            /* Status Colors */
            --pending: #f59e0b;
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

        /* SIDEBAR (Konsisten) */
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
            align-items: center; gap: 10px;
        }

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
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-new {
            text-decoration: none;
            background-color: var(--accent);
            color: white;
            padding: 12px 20px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.9rem;
            transition: 0.3s;
        }

        .btn-new:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.3);
        }

        /* CARD TABLE */
        .card-table {
            background: var(--white);
            border-radius: 24px;
            padding: 1.5rem;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.03);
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
            padding: 20px 16px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        /* BADGES */
        .badge {
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 700;
            display: inline-block;
        }

        .bg-pending { background: #fef3c7; color: var(--pending); }
        .bg-proses { background: #dbeafe; color: var(--proses); }
        .bg-selesai { background: #d1fae5; color: var(--selesai); }
        .bg-ditolak { background: #fee2e2; color: var(--danger); }

        /* ACTIONS */
        .btn-detail {
            text-decoration: none;
            color: var(--accent);
            background: var(--accent-soft);
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 700;
            transition: 0.2s;
        }

        .btn-detail:hover {
            background: var(--accent);
            color: var(--white);
        }

        .img-preview {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid #f1f5f9;
            transition: 0.3s;
        }

        .img-preview:hover { transform: scale(1.1); }

        .alert {
            background: #ecfdf5;
            color: var(--selesai);
            padding: 1rem 1.5rem;
            border-radius: 16px;
            margin-bottom: 2rem;
            font-weight: 600;
            border-left: 5px solid var(--selesai);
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
        <span>🌱</span> <b>Suara<span>Warga</span></b>
    </div>
    
    <nav>
        <a href="/masyarakat"><span>🏠</span> <span>Beranda</span></a>
        <a href="/masyarakat/pengaduan"><span>📝</span> <span>Buat Laporan</span></a>
        <a href="/masyarakat/riwayat" class="active"><span>⏳</span> <span>Riwayat Saya</span></a>
        <a href="/logout" style="margin-top:auto; color:#fca5a5;"><span>🚪</span> <span>Keluar Sistem</span></a>
    </nav>
</aside>

<main>
    <div class="header-section">
        <div>
            <h2 style="margin: 0; font-size: 1.75rem;">Riwayat Laporan</h2>
            <p style="margin: 5px 0 0; color: var(--text-light);">Pantau perkembangan pengaduan yang telah Anda kirim.</p>
        </div>
        <a href="/masyarakat/pengaduan" class="btn-new">+ Laporan Baru</a>
    </div>

    @if(session('success'))
        <div class="alert">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="card-table">
        <table>
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th width="150">Tanggal</th>
                    <th>Detail Laporan</th>
                    <th width="100">Foto</th>
                    <th width="120">Status</th>
                    <th width="100">Opsi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $i => $d)
                <tr>
                    <td style="color: var(--text-light); font-weight: 600;">{{ $i + 1 }}</td>
                    <td>
                        <div style="font-weight: 600; font-size: 0.9rem;">{{ date('d M Y', strtotime($d->tgl_pengaduan)) }}</div>
                    </td>
                    <td>
                        <div style="font-size: 0.95rem; color: var(--text-main); line-height: 1.5; max-width: 400px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            {{ $d->isi_laporan }}
                        </div>
                    </td>
                    <td>
                        @if($d->foto)
                            <a href="/foto/{{ $d->foto }}" target="_blank">
                                <img src="/foto/{{ $d->foto }}" class="img-preview" alt="Lampiran">
                            </a>
                        @else
                            <span style="font-size: 0.75rem; color: #cbd5e1; font-style: italic;">No Media</span>
                        @endif
                    </td>
                    <td>
                        @if($d->status == '0')
                            <span class="badge bg-pending">Tertunda</span>
                        @elseif($d->status == 'proses')
                            <span class="badge bg-proses">Diproses</span>
                        @elseif($d->status == 'selesai')
                            <span class="badge bg-selesai">Selesai</span>
                        @else
                            <span class="badge bg-ditolak">Ditolak</span>
                        @endif
                    </td>
                    <td>
                        <a href="/chat/{{ $d->id }}" class="btn-detail">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 4rem;">
                        <div style="font-size: 3rem; margin-bottom: 1rem;">📂</div>
                        <p style="color: var(--text-light); margin: 0;">Anda belum memiliki riwayat pengaduan.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</main>

</body>
</html>