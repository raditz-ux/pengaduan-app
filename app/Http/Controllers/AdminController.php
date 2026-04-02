<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Petugas;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Konstruktor atau Middleware bisa diletakkan di sini untuk 
     * mengecek session secara global di controller ini.
     */

    // ================= DATA & TAMBAH PETUGAS =================

    public function petugas() {
        if(!session()->has('user') || session('user')->level != 'admin'){
            return redirect('/login');
        }

        $data = Petugas::where('level','petugas')->get();
        return view('admin.petugas', compact('data'));
    }

    public function storePetugas(Request $request) {
        $request->validate([
            'nama' => 'required',
            'username' => 'required|unique:petugas,username',
            'password' => 'required|min:6',
            'telp' => 'required'
        ]);

        Petugas::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'telp' => $request->telp,
            'level' => 'petugas'
        ]);

        return back()->with('success', 'Petugas berhasil ditambahkan');
    }

    // ================= EDIT & UPDATE PETUGAS =================

    public function editPetugas($id) {
        $petugas = Petugas::findOrFail($id); 
        return view('admin.petugas.edit', compact('petugas'));
    }

    public function updatePetugas(Request $request, $id) {
        $petugas = Petugas::findOrFail($id);

        $petugas->nama = $request->nama;
        $petugas->username = $request->username;
        $petugas->telp = $request->telp;

        // Cek jika password diisi, baru diupdate (menggunakan Hash::make agar konsisten)
        if($request->filled('password')) {
            $petugas->password = Hash::make($request->password);
        }

        $petugas->save();
        return redirect('/admin/petugas')->with('success', 'Data petugas berhasil diperbarui!');
    }

    // ================= DATA PENGADUAN =================

    public function pengaduan() {
        if(!session()->has('user') || session('user')->level != 'admin'){
            return redirect('/login');
        }

        $data = Pengaduan::all();
        return view('admin.pengaduan', compact('data'));
    }
}