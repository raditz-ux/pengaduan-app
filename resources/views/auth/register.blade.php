<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | Layanan Pengaduan Masyarakat</title>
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
        /* Custom styling untuk select agar serasi dengan input */
        select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1.5rem center;
            background-size: 1.2rem;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6 relative overflow-x-hidden">

    <div class="blob -top-20 -right-20"></div>
    <div class="blob -bottom-20 -left-20" style="background: linear-gradient(180deg, rgba(16, 185, 129, 0.1) 0%, rgba(5, 150, 105, 0.05) 100%);"></div>

    <div class="w-full max-w-[550px] soft-card rounded-[2.5rem] p-8 md:p-12 relative z-10 my-10">
        
        <div class="flex justify-center mb-6">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-emerald-50 rounded-2xl">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
            </div>
        </div>

        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-slate-800 mb-2">Buat Akun Baru</h1>
            <p class="text-slate-500 text-sm font-medium">Lengkapi data diri Anda untuk mulai melapor</p>
        </div>

        {{-- Pesan Error Validasi --}}
        @if($errors->any())
            <div class="mb-6 p-4 text-sm text-red-600 bg-red-50 border border-red-100 rounded-2xl">
                <ul class="list-disc list-inside space-y-1 font-medium">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="/register" class="space-y-4">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-400 uppercase tracking-widest ml-2">Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required
                        class="w-full px-6 py-3.5 bg-slate-50 border-none rounded-2xl text-slate-700 placeholder-slate-400 focus:bg-white focus:ring-4 focus:ring-blue-100 outline-none transition-all font-medium"
                        placeholder="Nama Anda">
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-400 uppercase tracking-widest ml-2">Username</label>
                    <input type="text" name="username" value="{{ old('username') }}" required
                        class="w-full px-6 py-3.5 bg-slate-50 border-none rounded-2xl text-slate-700 placeholder-slate-400 focus:bg-white focus:ring-4 focus:ring-blue-100 outline-none transition-all font-medium"
                        placeholder="Username">
                </div>
            </div>

            <div class="space-y-1">
                <label class="text-xs font-bold text-slate-400 uppercase tracking-widest ml-2">Nomor Telepon</label>
                <input type="text" name="telp" value="{{ old('telp') }}" required
                    class="w-full px-6 py-3.5 bg-slate-50 border-none rounded-2xl text-slate-700 placeholder-slate-400 focus:bg-white focus:ring-4 focus:ring-blue-100 outline-none transition-all font-medium"
                    placeholder="0812xxxx">
            </div>

            <div class="space-y-1">
                <label class="text-xs font-bold text-slate-400 uppercase tracking-widest ml-2">Kata Sandi</label>
                <input type="password" name="password" required
                    class="w-full px-6 py-3.5 bg-slate-50 border-none rounded-2xl text-slate-700 placeholder-slate-400 focus:bg-white focus:ring-4 focus:ring-blue-100 outline-none transition-all font-medium"
                    placeholder="••••••••">
            </div>

            <div class="space-y-1">
                <label class="text-xs font-bold text-slate-400 uppercase tracking-widest ml-2">Daftar Sebagai</label>
                <select name="level" id="level" 
                    class="w-full px-6 py-3.5 bg-slate-50 border-none rounded-2xl text-slate-700 outline-none focus:bg-white focus:ring-4 focus:ring-blue-100 transition-all font-medium cursor-pointer">
                    <option value="masyarakat">Masyarakat</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <button type="submit" 
                class="w-full py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-2xl shadow-xl shadow-blue-100 transition-all active:scale-[0.97] mt-6 flex items-center justify-center gap-2 group">
                <span>Daftar Sekarang</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-slate-100 text-center">
            <p class="text-sm text-slate-500 font-medium">
                Sudah memiliki akun? 
                <a href="/login" class="text-blue-500 font-bold hover:text-blue-600">Masuk di sini</a>
            </p>
        </div>
    </div>

    <div class="absolute bottom-6 text-slate-400 text-xs font-medium">
        &copy; 2026 Pemerintah Kota Masa Depan
    </div>

</body>
</html>