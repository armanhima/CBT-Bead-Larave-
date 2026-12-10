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
        Schema::create('jurusan', function (Blueprint $table) {
            $table->increments('id_jurusan');
            $table->string('nama_jurusan', 30);
        });

        Schema::create('matkul', function (Blueprint $table) {
            $table->increments('id_matkul');
            $table->string('nama_matkul', 50);
        });

        Schema::create('jurusan_matkul', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('matkul_id');
            $table->unsignedInteger('jurusan_id');

            $table->foreign('matkul_id')->references('id_matkul')->on('matkul')->cascadeOnDelete();
            $table->foreign('jurusan_id')->references('id_jurusan')->on('jurusan')->cascadeOnDelete();
        });

        Schema::create('kelas', function (Blueprint $table) {
            $table->increments('id_kelas');
            $table->string('nama_kelas', 30);
            $table->string('code_kelas', 30)->nullable();
            $table->unsignedInteger('jurusan_id');

            $table->foreign('jurusan_id')->references('id_jurusan')->on('jurusan')->cascadeOnDelete();
        });

        Schema::create('dosen', function (Blueprint $table) {
            $table->increments('id_dosen');
            $table->string('nip', 12)->unique();
            $table->string('nama_dosen', 50);
            $table->string('email', 254)->unique();
            $table->unsignedInteger('matkul_id');

            $table->foreign('matkul_id')->references('id_matkul')->on('matkul')->cascadeOnDelete();
        });

        Schema::create('kelas_dosen', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('kelas_id');
            $table->unsignedInteger('dosen_id');

            $table->foreign('kelas_id')->references('id_kelas')->on('kelas')->cascadeOnDelete();
            $table->foreign('dosen_id')->references('id_dosen')->on('dosen')->cascadeOnDelete();
        });

        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->increments('id_mahasiswa');
            $table->string('nama', 50);
            $table->string('nim', 20)->unique();
            $table->string('email', 254)->unique();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->unsignedInteger('kelas_id')->comment('kelas&jurusan');

            $table->foreign('kelas_id')->references('id_kelas')->on('kelas')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mahasiswa');
        Schema::dropIfExists('kelas_dosen');
        Schema::dropIfExists('dosen');
        Schema::dropIfExists('kelas');
        Schema::dropIfExists('jurusan_matkul');
        Schema::dropIfExists('matkul');
        Schema::dropIfExists('jurusan');
    }
};
