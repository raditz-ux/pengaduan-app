<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tanggapan extends Model
{
    // Nama tabel di database
    protected $table = 'tanggapan';

    // Kolom yang dapat diisi secara massal
    protected $fillable = [
        'tgl_tanggapan',
        'isi_tanggapan',
        'pengaduan_id',
        'petugas_id',
        'role'
    ];

    /**
     * Relasi Many-to-One ke Model Petugas.
     * Setiap tanggapan dimiliki oleh satu petugas/user.
     */
    public function petugas()
    {
        // Menentukan foreign key 'petugas_id' agar relasi akurat
        return $this->belongsTo(User::class, 'petugas_id');
    }

    /**
     * Relasi Many-to-One ke Model Pengaduan.
     * Setiap tanggapan merujuk pada satu pengaduan tertentu.
     */
    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class, 'pengaduan_id');
    }
}