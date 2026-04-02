<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;

class PengaduanController extends Controller
{
    // ================= INDEX UMUM =================
    /**
     * Menampilkan semua data pengaduan (untuk Admin/Petugas)
     */
    public function index()
    {
        $data = Pengaduan::all();
        return view('pengaduan.index', compact('data'));
    }

    // ================= RIWAYAT USER =================
    /**
     * Menampilkan riwayat pengaduan khusus masyarakat yang sedang login
     */
    public function indexUser()
    {
        if (!session()->has('user') || session('user')->level != 'masyarakat') {
            return redirect('/login');
        }

        // Filter data berdasarkan user yang sedang login (petugas_id di sini diasumsikan sebagai pengirim)
        $data = Pengaduan::where('petugas_id', session('user')->id)->get(); 
        
        return view('masyarakat.riwayat', compact('data'));
    }

    // ================= FORM TAMBAH =================
    public function create()
    {
        if (!session()->has('user') || session('user')->level != 'masyarakat') {
            return redirect('/login');
        }

        return view('masyarakat.pengaduan');
    }

    // ================= SIMPAN DATA =================
    public function store(Request $request)
    {
        if (!session()->has('user') || session('user')->level != 'masyarakat') {
            return redirect('/login');
        }

        $request->validate([
            'isi'  => 'required',
            'foto' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $namaFoto = null;
        if ($request->hasFile('foto')) {
            $namaFoto = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('foto'), $namaFoto);
        }

        Pengaduan::create([
            'tgl_pengaduan' => now(),
            'isi_laporan'   => $request->isi,
            'foto'          => $namaFoto,
            'status'        => '0',
            'petugas_id'    => session('user')->id 
        ]);

        return redirect('/masyarakat/riwayat')->with('success', 'Pengaduan berhasil dikirim!');
    }

    // ================= UPDATE STATUS (PETUGAS) =================
    /**
     * Mengubah status pengaduan (proses/selesai/ditolak)
     */
    public function updateStatus(Request $request)
    {
        // Validasi: Hanya petugas atau admin yang boleh akses
        if (!session()->has('user') || (session('user')->level != 'petugas' && session('user')->level != 'admin')) {
            return redirect('/login');
        }

        $data = Pengaduan::find($request->id);

        if (!$data) {
            return back()->with('error', 'Data tidak ditemukan');
        }

        $data->status = $request->status;
        $data->save();

        return back()->with('success', 'Status laporan berhasil diperbarui menjadi: ' . $request->status);
    }

    // ================= FITUR CHAT / DETAIL =================
    public function chat($id)
    {
        if (!session()->has('user')) {
            return redirect('/login');
        }

        $pengaduan = Pengaduan::find($id);

        if (!$pengaduan) {
            return redirect()->back()->with('error', 'Data tidak ditemukan');
        }

        // Eager Loading 'petugas' untuk menghemat query saat loop nama pengirim
        $chat = $pengaduan->tanggapan()->with('petugas')->get();

        return view('chat.index', compact('pengaduan', 'chat'));
    }
}