<?php

use Illuminate\Support\Facades\Route;
use App\Models\Pengaduan; 
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\TanggapanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PetugasController;

/*
|--------------------------------------------------------------------------
| Authentication Routes (Akses Publik)
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| Application & Role Based Routes (Akses Terbatas)
|--------------------------------------------------------------------------
*/

// Dashboard Umum
Route::get('/dashboard', function () {
    if (!session()->has('user')) return redirect('/login');
    return view('dashboard');
})->name('dashboard');

// --- Halaman Khusus ADMIN ---
Route::get('/admin', function () {
    if (!session()->has('user') || session('user')->level != 'admin') {
        return redirect('/login')->with('error', 'Akses khusus Admin!');
    }
    return view('admin.dashboard');
});

// Fitur Manajemen Admin (Petugas & Pengaduan)
Route::get('/admin/petugas', [AdminController::class, 'petugas']);
Route::post('/admin/petugas/store', [AdminController::class, 'storePetugas']);
Route::get('/admin/petugas/edit/{id}', [AdminController::class, 'editPetugas']); // Rute Edit
Route::post('/admin/petugas/update/{id}', [AdminController::class, 'updatePetugas']); // Rute Update
Route::get('/admin/pengaduan', [AdminController::class, 'pengaduan']);


// --- Halaman Khusus PETUGAS ---
Route::get('/petugas', function () {
    if (!session()->has('user') || session('user')->level != 'petugas') {
        return redirect('/login')->with('error', 'Akses khusus Petugas!');
    }

    // Mengambil semua data pengaduan untuk ditampilkan di dashboard petugas
    $data = Pengaduan::all(); 
    return view('petugas.dashboard', compact('data'));
});

// Fitur Kerja Petugas
Route::get('/petugas/laporan', [PetugasController::class, 'index']); 
Route::post('/petugas/status', [PengaduanController::class, 'updateStatus']);


// --- Halaman Khusus MASYARAKAT ---
Route::get('/masyarakat', function () {
    if (!session()->has('user') || session('user')->level != 'masyarakat') {
        return redirect('/login')->with('error', 'Akses khusus Masyarakat!');
    }
    return view('masyarakat.dashboard');
});

// Fitur Pengaduan Masyarakat
Route::get('/masyarakat/pengaduan', [PengaduanController::class, 'create']);
Route::post('/masyarakat/pengaduan/store', [PengaduanController::class, 'store']);
Route::get('/masyarakat/riwayat', [PengaduanController::class, 'indexUser']);


/*
|--------------------------------------------------------------------------
| Fitur Umum / Shared (Chat & Tanggapan)
|--------------------------------------------------------------------------
*/

// Melihat daftar pengaduan secara umum
Route::get('/pengaduan', [PengaduanController::class, 'index']);

// Fitur Chat / Diskusi Tanggapan
Route::get('/chat/{id}', [PengaduanController::class, 'chat']);
Route::post('/chat/store', [TanggapanController::class, 'store']);

// Cadangan rute tanggapan lama (jika masih digunakan)
Route::post('/tanggapan/store', [TanggapanController::class, 'store']);