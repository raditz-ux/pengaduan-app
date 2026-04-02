<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tanggapan', function (Blueprint $table) {
    $table->id('id_tanggapan');
    $table->dateTime('tgl_tanggapan');
    $table->string('isi_tanggapan',1000);
    $table->foreignId('petugas_id')->constrained('petugas');
    $table->foreignId('pengaduan_id')->constrained('pengaduan');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tanggapan');
    }
};
