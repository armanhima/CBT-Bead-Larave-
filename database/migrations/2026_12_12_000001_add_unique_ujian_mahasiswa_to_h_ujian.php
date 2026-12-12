<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Satu siswa hanya boleh punya satu hasil per ujian (mencegah record ganda akibat klik ganda).
 *
 * Jika migrasi gagal "Duplicate entry", berarti data ganda sudah ada. Cek dengan:
 *   SELECT ujian_id, mahasiswa_id, COUNT(*) FROM h_ujian
 *   GROUP BY ujian_id, mahasiswa_id HAVING COUNT(*) > 1;
 * Putuskan record mana yang disimpan, hapus sisanya, lalu jalankan ulang migrasi.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('h_ujian', function (Blueprint $table) {
            $table->unique(['ujian_id', 'mahasiswa_id'], 'ujian_mahasiswa');
        });
    }

    public function down(): void
    {
        Schema::table('h_ujian', function (Blueprint $table) {
            $table->dropUnique('ujian_mahasiswa');
        });
    }
};
