<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Petugas | Admin Pro</title>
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

        .btn-cancel {
            text-decoration: none;
            color: var(--text-light);
            font-weight: 600;
            font-size: 0.9rem;
            padding: 10px 18px;
            border-radius: 10px;
            transition: 0.2s;
        }

        .btn-cancel:hover {
            background: #e2e8f0;
            color: var(--text-main);
        }

        /* CARD EDIT */
        .card {
            background: var(--white);
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.05);
            max-width: 800px;
        }

        .grid-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group.full {
            grid-column: span 2;
        }

        .form-group label {
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }

        input {
            padding: 14px 16px;
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            font-family: inherit;
            font-size: 0.95rem;
            transition: 0.2s;
            outline: none;
            background: #f8fafc;
        }

        input:focus {
            border-color: var(--accent);
            background: var(--white);
            box-shadow: 0 0 0 4px var(--accent-soft);
        }

        .help-text {
            font-size: 0.8rem;
            color: var(--warning);
            margin: 0;
            font-weight: 500;
        }

        .btn-submit {
            grid-column: span 2;
            background: var(--accent);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 14px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.4);
        }

        @media (max-width: 992px) {
            aside { width: 80px; }
            aside span, aside b { display: none; }
            main { margin-left: 80px; width: calc(100% - 80px); }
            .grid-form { grid-template-columns: 1fr; }
            .form-group.full, .btn-submit { grid-column: span 1; }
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
        <div>
            <h2>Perbarui Data Petugas</h2>
            <p style="color: var(--text-light); margin-top: 5px;">Mengubah informasi akun petugas <b>{{ $petugas->nama }}</b></p>
        </div>
        <a href="/admin/petugas" class="btn-cancel">&larr; Batal</a>
    </div>

    <div class="card">
        <form method="POST" action="/admin/petugas/update/{{ $petugas->id }}" class="grid-form">
            @csrf
            
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" value="{{ $petugas->nama }}" required>
            </div>

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" value="{{ $petugas->username }}" required>
            </div>

            <div class="form-group">
                <label>Nomor Telepon</label>
                <input type="text" name="telp" value="{{ $petugas->telp }}" required>
            </div>

            <div class="form-group">
                <label>Password Baru</label>
                <input type="password" name="password" placeholder="Biarkan kosong jika tidak diganti">
                <p class="help-text">⚠️ Kosongkan jika tidak ingin mengubah password</p>
            </div>

            <button type="submit" class="btn-submit">Simpan Perubahan Data</button>
        </form>
    </div>
</main>

</body>
</html>