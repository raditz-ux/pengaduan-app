<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | Layanan Pengaduan Masyarakat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Quicksand', sans-serif;
            background-color: #f0f4f8;
        }
        .blob {
            position: absolute;
            width: 500px;
            height: 500px;
            background: linear-gradient(180deg, rgba(59, 130, 246, 0.2) 0%, rgba(37, 99, 235, 0.05) 100%);
            filter: blur(80px);
            border-radius: 50%;
            z-index: -1;
        }
        .soft-card {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid #ffffff;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.03);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6 relative overflow-hidden">

    <div class="blob -top-20 -left-20"></div>
    <div class="blob -bottom-20 -right-20" style="background: linear-gradient(180deg, rgba(16, 185, 129, 0.1) 0%, rgba(5, 150, 105, 0.05) 100%);"></div>

    <div class="w-full max-w-[480px] soft-card rounded-[2.5rem] p-10 md:p-14 text-center">
        
        <div class="inline-flex items-center justify-center w-20 h-20 bg-blue-50 rounded-full mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
            </svg>
        </div>

        <h1 class="text-3xl font-bold text-slate-800 mb-2">Halo, Warga!</h1>
        <p class="text-slate-500 mb-10 text-sm font-medium leading-relaxed">
            Satu laporan Anda sangat berarti untuk perubahan yang lebih baik. Silakan masuk.
        </p>

        <form method="POST" action="/login" class="space-y-4">
            @csrf
            <div class="relative group">
                <input type="text" name="username" required
                    class="w-full px-6 py-4 bg-slate-100 border-none rounded-2xl text-slate-700 placeholder-slate-400 focus:bg-white focus:ring-4 focus:ring-blue-100 outline-none transition-all font-medium"
                    placeholder="Nama Pengguna">
            </div>

            <div class="relative group">
                <input type="password" name="password" required
                    class="w-full px-6 py-4 bg-slate-100 border-none rounded-2xl text-slate-700 placeholder-slate-400 focus:bg-white focus:ring-4 focus:ring-blue-100 outline-none transition-all font-medium"
                    placeholder="Kata Sandi">
            </div>

            <button type="submit" 
                class="w-full py-4 bg-slate-800 hover:bg-slate-900 text-white font-bold rounded-2xl shadow-xl shadow-slate-200 transition-all active:scale-[0.97] mt-4">
                Masuk ke Portal
            </button>
        </form>

        <div class="flex items-center my-8">
            <div class="flex-grow h-[1px] bg-slate-200"></div>
            <span class="px-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Atau</span>
            <div class="flex-grow h-[1px] bg-slate-200"></div>
        </div>

        <a href="/register" 
            class="block w-full py-4 border-2 border-slate-100 text-slate-600 font-bold rounded-2xl hover:bg-slate-50 hover:border-slate-200 transition-all">
            Belum Punya Akun? Daftar
        </a>

        <div class="mt-10 flex items-center justify-center gap-2 opacity-50">
            <div class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></div>
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-tighter">Sistem Aktif Melayani 24/7</span>
        </div>
    </div>

    <div class="absolute bottom-6 text-slate-400 text-xs font-medium">
        &copy; 2026 Pemerintah Kota Masa Depan
    </div>

</body>
</html>