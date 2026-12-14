<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * - bab: pengelompokan soal (teks bebas, misal "Bab 1" atau "Pecahan"). Saat soal diacak dan
 *   jumlah soal ujian lebih sedikit dari bank soal, soal diambil proporsional dari tiap bab
 *   sehingga semua siswa mendapat komposisi bab yang sama.
 * - jml_buka_ulang: berapa kali siswa membuka ulang lembar soal (keluar lalu lanjut lagi),
 *   dicatat untuk ujian dengan Fitur Anti Curang aktif.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_soal', function (Blueprint $table) {
            $table->string('bab', 100)->nullable()->after('matkul_id');
        });

        Schema::table('soal_essay', function (Blueprint $table) {
            $table->string('bab', 100)->nullable()->after('matkul_id');
        });

        Schema::table('h_ujian', function (Blueprint $table) {
            $table->unsignedInteger('jml_buka_ulang')->default(0)->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('tb_soal', fn (Blueprint $table) => $table->dropColumn('bab'));
        Schema::table('soal_essay', fn (Blueprint $table) => $table->dropColumn('bab'));
        Schema::table('h_ujian', fn (Blueprint $table) => $table->dropColumn('jml_buka_ulang'));
    }
};
