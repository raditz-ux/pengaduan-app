<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Petugas;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // ================= LOGIN =================

    /**
     * Menampilkan halaman login
     */
    public function loginForm()
    {
        return view('auth.login');
    }

    /**
     * Memproses data login dan redirect sesuai role
     */
    public function login(Request $request)
    {
        // Mencari user berdasarkan username
        $user = Petugas::where('username', $request->username)->first();

        // Verifikasi keberadaan user dan kecocokan password (Hash)
        if ($user && Hash::check($request->password, $user->password)) {
            
            // Menyimpan data user ke dalam session secara manual
            session(['user' => $user]);

            // Redirect otomatis sesuai dengan level/role user
            if ($user->level == 'admin') {
                return redirect('/admin')->with('success', 'Selamat datang Admin, ' . $user->nama);
            } elseif ($user->level == 'petugas') {
                return redirect('/petugas')->with('success', 'Selamat datang Petugas, ' . $user->nama);
            } else {
                return redirect('/masyarakat')->with('success', 'Selamat datang, ' . $user->nama);
            }
        }

        // Jika gagal, kembali dengan pesan error
        return back()->with('error', 'Username atau password salah!');
    }

    // ================= REGISTER =================

    /**
     * Menampilkan halaman register
     */
    public function registerForm()
    {
        return view('auth.register');
    }

    /**
     * Memproses pendaftaran user baru
     */
    public function register(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama'     => 'required|string|max:255',
            'username' => 'required|string|unique:petugas,username|max:255',
            'password' => 'required|string|min:4',
            'telp'     => 'required|string|max:15',
            'level'    => 'required|in:admin,petugas,masyarakat' // Validasi pilihan level lengkap
        ]);

        // Simpan data ke database
        Petugas::create([
            'nama'     => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password), // Enkripsi password
            'telp'     => $request->telp,
            'level'    => $request->level // Menggunakan level dari input form
        ]);

        return redirect('/login')->with('success', 'Register berhasil, silakan login!');
    }

    // ================= LOGOUT =================

    /**
     * Memproses logout
     */
    public function logout()
    {
        // Menghapus data user dari session
        session()->forget('user');
        
        // Menjamin session benar-benar bersih
        session()->flush();

        return redirect('/login')->with('success', 'Anda telah berhasil logout');
    }
}