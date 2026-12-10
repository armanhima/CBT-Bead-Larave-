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
        Schema::create('m_ujian', function (Blueprint $table) {
            $table->increments('id_ujian');
            $table->unsignedInteger('dosen_id');
            $table->unsignedInteger('matkul_id');
            $table->string('nama_ujian', 200);
            $table->integer('jumlah_soal');
            $table->integer('waktu');
            $table->enum('jenis', ['acak', 'urut']);
            $table->dateTime('tgl_mulai');
            $table->dateTime('terlambat');
            $table->string('token', 5);
            $table->string('status_essay', 1)->default('0');
            $table->string('status_curang', 1)->default('0');
            $table->string('status_ujian', 1)->default('1');

            $table->foreign('dosen_id')->references('id_dosen')->on('dosen')->cascadeOnDelete();
            $table->foreign('matkul_id')->references('id_matkul')->on('matkul')->cascadeOnDelete();
        });

        Schema::create('h_ujian', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('ujian_id');
            $table->unsignedInteger('mahasiswa_id');
            $table->longText('list_soal');
            $table->longText('list_jawaban');
            $table->integer('jml_benar')->default(0);
            $table->decimal('nilai', 10, 2)->default(0);
            $table->decimal('nilai_bobot', 10, 2)->default(0);
            $table->decimal('nilai_essay', 10, 2)->nullable();
            $table->dateTime('tgl_mulai');
            $table->dateTime('tgl_selesai');
            $table->enum('status', ['Y', 'N']);

            $table->foreign('ujian_id')->references('id_ujian')->on('m_ujian')->cascadeOnDelete();
            $table->foreign('mahasiswa_id')->references('id_mahasiswa')->on('mahasiswa')->cascadeOnDelete();
        });

        Schema::create('m_ujian_essay', function (Blueprint $table) {
            $table->increments('id_ujian_essay');
            $table->unsignedInteger('dosen_id');
            $table->unsignedInteger('matkul_id');
            $table->string('nama_ujian_essay', 200);
            $table->integer('jumlah_soal_essay');
            $table->integer('waktu_essay');
            $table->enum('jenis_essay', ['acak', 'urut']);
            $table->dateTime('tgl_mulai_essay');
            $table->dateTime('tgl_akhir_essay');
            $table->string('token_essay', 5);

            $table->foreign('dosen_id')->references('id_dosen')->on('dosen')->cascadeOnDelete();
            $table->foreign('matkul_id')->references('id_matkul')->on('matkul')->cascadeOnDelete();
        });

        Schema::create('h_ujian_essay', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('ujian_id_essay');
            $table->unsignedInteger('mahasiswa_id');
            $table->longText('list_soal_essay');
            $table->dateTime('tgl_mulai');
            $table->dateTime('tgl_selesai');
            $table->enum('status', ['Y', 'N']);

            $table->foreign('ujian_id_essay')->references('id_ujian_essay')->on('m_ujian_essay')->cascadeOnDelete();
            $table->foreign('mahasiswa_id')->references('id_mahasiswa')->on('mahasiswa')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('h_ujian_essay');
        Schema::dropIfExists('m_ujian_essay');
        Schema::dropIfExists('h_ujian');
        Schema::dropIfExists('m_ujian');
    }
};
