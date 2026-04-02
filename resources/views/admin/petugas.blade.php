<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Petugas | Admin Pro</title>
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
            margin-bottom: 2rem;
        }

        .header-section h2 {
            font-size: 1.75rem;
            font-weight: 700;
            margin: 0;
        }

        /* CARDS */
        .card {
            background: var(--white);
            border-radius: 24px;
            padding: 2rem;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
        }

        .card h3 {
            margin-top: 0;
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
            color: var(--text-main);
        }

        /* FORM STYLING */
        .grid-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-light);
        }

        input {
            padding: 12px 16px;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            font-family: inherit;
            font-size: 0.95rem;
            transition: 0.2s;
            outline: none;
        }

        input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 4px var(--accent-soft);
        }

        .btn-submit {
            grid-column: span 2;
            background: var(--accent);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-submit:hover {
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.3);
        }

        /* TABLE STYLING */
        .table-container {
            overflow-x: auto;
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
            background: var(--bg-body);
            letter-spacing: 0.05em;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid #f1f5f9;
        }

        .avatar-circle {
            width: 42px;
            height: 42px;
            background: var(--accent-soft);
            color: var(--accent);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.1rem;
        }

        /* ACTIONS */
        .action-group {
            display: flex;
            gap: 10px;
        }

        .btn-edit, .btn-delete {
            padding: 8px 14px;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s;
            border: none;
            cursor: pointer;
        }

        .btn-edit { background: #fef3c7; color: var(--warning); }
        .btn-delete { background: #fee2e2; color: var(--danger); }

        .btn-edit:hover { background: var(--warning); color: white; }
        .btn-delete:hover { background: var(--danger); color: white; }

        .alert {
            background: #ecfdf5;
            color: var(--success);
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            font-weight: 600;
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        @media (max-width: 992px) {
            aside { width: 80px; }
            aside span, aside b { display: none; }
            main { margin-left: 80px; width: calc(100% - 80px); }
            .grid-form { grid-template-columns: 1fr; }
            .btn-submit { grid-column: span 1; }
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
        <a href="/admin/petugas" class="active"><span>👥</span> <span>Petugas</span></a>
        <a href="/admin/pengaduan"><span>📩</span> <span>Pengaduan</span></a>
        <a href="/logout" style="margin-top:auto; color:#f87171;"><span>🚪</span> <span>Logout</span></a>
    </nav>
</aside>

<main>
    <div class="header-section">
        <h2>Manajemen Petugas</h2>
        <p style="color: var(--text-light); margin-top: 5px;">Tambah dan kelola akses akun petugas lapangan.</p>
    </div>

    @if(session('success'))
        <div class="alert">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <h3>+ Registrasi Petugas Baru</h3>
        <form method="POST" action="/admin/petugas/store" class="grid-form">
            @csrf
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Contoh: Budi Santoso" required>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="budi_petugas" required>
            </div>
            <div class="form-group">
                <label>Nomor Telepon</label>
                <input type="text" name="telp" placeholder="0812..." required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-submit">Simpan & Beri Akses</button>
        </form>
    </div>

    <div class="card" style="padding: 1rem 0;">
        <div style="padding: 1rem 2rem;">
            <h3>Daftar Petugas Aktif</h3>
        </div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Petugas</th>
                        <th>Username</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $p)
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 15px;">
                                <div class="avatar-circle">{{ strtoupper(substr($p->nama, 0, 1)) }}</div>
                                <div>
                                    <div style="font-weight: 700;">{{ $p->nama }}</div>
                                    <div style="font-size: 0.85rem; color: var(--text-light);">{{ $p->telp }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span style="font-family: monospace; background: var(--bg-body); padding: 4px 10px; border-radius: 8px; font-size: 0.9rem; color: var(--accent);">
                                @ {{ $p->username }}
                            </span>
                        </td>
                        <td>
                            <div class="action-group">
                                <a href="/admin/petugas/edit/{{ $p->id }}" class="btn-edit">Edit</a>
                                <form action="/admin/petugas/delete/{{ $p->id }}" method="POST" onsubmit="return confirm('Hapus petugas ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-delete">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="text-align: center; padding: 3rem; color: var(--text-light); font-style: italic;">
                            Belum ada data petugas.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</main>

</body>
</html>