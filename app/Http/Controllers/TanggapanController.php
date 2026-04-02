<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tanggapan;

class TanggapanController extends Controller
{
    /**
     * Memproses penyimpanan tanggapan dari petugas maupun masyarakat
     */
    public function store(Request $request)
    {
        // 1. Validasi keamanan session
        if (!session()->has('user')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        // 2. Validasi input sederhana
        $request->validate([
            'isi' => 'required',
            'pengaduan_id' => 'required'
        ]);

        // 3. Menentukan role pengirim berdasarkan level di session
        // Jika levelnya petugas/admin maka set 'petugas', selain itu 'masyarakat'
        $role = (session('user')->level == 'petugas' || session('user')->level == 'admin') 
                ? 'petugas' 
                : 'masyarakat';

        // 4. Simpan data tanggapan
        Tanggapan::create([
            'tgl_tanggapan' => now(),
            'isi_tanggapan' => $request->isi,
            'pengaduan_id'  => $request->pengaduan_id,
            'petugas_id'    => session('user')->id,
            'role'          => $role
        ]);

        // 5. Kembali ke halaman sebelumnya dengan pesan sukses
        return back()->with('success', 'Tanggapan berhasil dikirim');
    }
}