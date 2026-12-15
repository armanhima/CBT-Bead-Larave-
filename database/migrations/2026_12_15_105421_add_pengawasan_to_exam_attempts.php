<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['h_ujian', 'h_ujian_essay'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->char('sesi_ujian', 64)->nullable();
                $table->unsignedInteger('versi_sesi')->default(0);
                $table->char('kode_pemulihan', 64)->nullable();
                $table->dateTime('pemulihan_kedaluwarsa')->nullable();
                $table->dateTime('aktivitas_terakhir')->nullable();
                $table->unsignedInteger('jumlah_keluar_tampilan')->default(0);
                $table->dateTime('terakhir_keluar_tampilan')->nullable();
            });
        }

        Schema::table('h_ujian', function (Blueprint $table) {
            $table->dateTime('simpan_terakhir')->nullable();
            $table->dateTime('dikumpulkan_pada')->nullable();
            $table->json('kunci_penilaian')->nullable();
        });

        Schema::create('pemulihan_ujian', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('hasil_ujian_id')->nullable();
            $table->unsignedInteger('hasil_ujian_essay_id')->nullable();
            $table->foreign('hasil_ujian_id')->references('id')->on('h_ujian')->cascadeOnDelete();
            $table->foreign('hasil_ujian_essay_id')->references('id')->on('h_ujian_essay')->cascadeOnDelete();
            $table->foreignId('pengawas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('alasan', 250);
            $table->dateTime('diterbitkan_pada');
            $table->dateTime('dipakai_pada')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemulihan_ujian');

        Schema::table('h_ujian', fn (Blueprint $table) => $table->dropColumn(['simpan_terakhir', 'dikumpulkan_pada', 'kunci_penilaian']));

        foreach (['h_ujian', 'h_ujian_essay'] as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->dropColumn([
                'sesi_ujian', 'versi_sesi', 'kode_pemulihan', 'pemulihan_kedaluwarsa', 'aktivitas_terakhir',
                'jumlah_keluar_tampilan', 'terakhir_keluar_tampilan',
            ]));
        }
    }
};
