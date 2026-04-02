<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    // Nama tabel di database
    protected $table = 'pengaduan';

    // Kolom yang boleh diisi secara massal
    protected $fillable = [
        'tgl_pengaduan',
        'isi_laporan',
        'foto',
        'status',
        'petugas_id'
    ];

    /**
     * Relasi One-to-Many ke Model Tanggapan.
     * Satu pengaduan bisa memiliki banyak tanggapan/chat.
     */
    public function tanggapan()
    {
        // Menentukan foreign key 'pengaduan_id' secara eksplisit
        return $this->hasMany(Tanggapan::class, 'pengaduan_id');
    }
}