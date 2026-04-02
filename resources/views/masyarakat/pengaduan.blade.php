<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pengaduan | SuaraWarga</title>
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
            --danger: #ef4444;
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
            align-items: center;
            gap: 15px;
        }

        .btn-back {
            text-decoration: none;
            color: var(--text-light);
            background: var(--white);
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            transition: 0.2s;
        }

        .btn-back:hover {
            color: var(--accent);
            transform: translateX(-3px);
        }

        /* FORM CARD */
        .card-form {
            background: var(--white);
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.03);
            max-width: 800px;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            font-weight: 700;
            margin-bottom: 10px;
            font-size: 0.9rem;
            color: var(--text-main);
        }

        textarea {
            width: 100%;
            min-height: 180px;
            padding: 1.2rem;
            border: 2px solid #f1f5f9;
            border-radius: 16px;
            background-color: #f8fafc;
            font-family: inherit;
            font-size: 1rem;
            resize: vertical;
            outline: none;
            transition: 0.3s;
        }

        textarea:focus {
            border-color: var(--accent);
            background-color: var(--white);
            box-shadow: 0 0 0 4px var(--accent-soft);
        }

        /* CUSTOM FILE INPUT */
        .file-upload-wrapper {
            position: relative;
            width: 100%;
            border: 2px dashed #cbd5e1;
            border-radius: 16px;
            padding: 2rem;
            text-align: center;
            transition: 0.3s;
            cursor: pointer;
        }

        .file-upload-wrapper:hover {
            border-color: var(--accent);
            background-color: var(--accent-soft);
        }

        .file-upload-wrapper input[type="file"] {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .upload-icon {
            font-size: 1.5rem;
            margin-bottom: 10px;
            display: block;
        }

        .btn-send {
            background-color: var(--accent);
            color: var(--white);
            border: none;
            padding: 14px 40px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-send:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.3);
            opacity: 0.9;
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
        <a href="/masyarakat/pengaduan" class="active"><span>📝</span> <span>Buat Laporan</span></a>
        <a href="/masyarakat/riwayat"><span>⏳</span> <span>Riwayat Saya</span></a>
        <a href="/logout" style="margin-top:auto; color:#fca5a5;"><span>🚪</span> <span>Keluar Sistem</span></a>
    </nav>
</aside>

<main>
    <div class="header-section">
        <a href="/masyarakat" class="btn-back" title="Kembali ke Beranda">←</a>
        <div>
            <h2 style="margin: 0; font-size: 1.75rem;">Sampaikan Laporan Anda</h2>
            <p style="margin: 5px 0 0; color: var(--text-light);">Pastikan data yang Anda berikan jujur dan akurat.</p>
        </div>
    </div>

    <div class="card-form">
        <form method="POST" action="/masyarakat/pengaduan/store" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>Deskripsi Kejadian / Keluhan</label>
                <textarea name="isi" placeholder="Tuliskan detail laporan Anda di sini (lokasi, waktu, dan kronologi)..." required></textarea>
            </div>

            <div class="form-group">
                <label>Lampiran Foto Pendukung (Opsional)</label>
                <div class="file-upload-wrapper">
                    <span class="upload-icon">📸</span>
                    <p style="margin: 0; font-weight: 600;">Pilih foto atau tarik ke sini</p>
                    <p style="margin: 5px 0 0; font-size: 0.8rem; color: var(--text-light);">Format: JPG, PNG, atau JPEG (Maks. 2MB)</p>
                    <input type="file" name="foto">
                </div>
            </div>

            <div style="margin-top: 2rem; display: flex; justify-content: flex-end;">
                <button type="submit" class="btn-send">
                    Kirim Pengaduan <span>🚀</span>
                </button>
            </div>
        </form>
    </div>
</main>

</body>
</html>