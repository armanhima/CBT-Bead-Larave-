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
        Schema::create('tb_soal', function (Blueprint $table) {
            $table->increments('id_soal');
            $table->unsignedInteger('dosen_id');
            $table->unsignedInteger('matkul_id');
            $table->integer('bobot')->default(1);
            $table->string('file', 255)->default('');
            $table->string('tipe_file', 50)->default('');
            $table->longText('soal')->nullable();
            $table->longText('opsi_a')->nullable();
            $table->longText('opsi_b')->nullable();
            $table->longText('opsi_c')->nullable();
            $table->longText('opsi_d')->nullable();
            $table->longText('opsi_e')->nullable();
            $table->string('file_a', 255)->default('');
            $table->string('file_b', 255)->default('');
            $table->string('file_c', 255)->default('');
            $table->string('file_d', 255)->default('');
            $table->string('file_e', 255)->default('');
            $table->string('jawaban', 5);
            $table->integer('created_on');
            $table->integer('updated_on')->nullable();

            $table->foreign('matkul_id')->references('id_matkul')->on('matkul')->cascadeOnDelete();
            $table->foreign('dosen_id')->references('id_dosen')->on('dosen')->cascadeOnDelete();
        });

        Schema::create('soal_essay', function (Blueprint $table) {
            $table->increments('id_soal_essay');
            $table->unsignedInteger('dosen_id');
            $table->unsignedInteger('matkul_id');
            $table->longText('essay_soal');
            $table->string('file_essay', 255)->default('');
            $table->string('tipe_file_essay', 50)->default('');
            $table->integer('created_on');
            $table->integer('updated_on');

            $table->foreign('matkul_id')->references('id_matkul')->on('matkul')->cascadeOnDelete();
            $table->foreign('dosen_id')->references('id_dosen')->on('dosen')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('soal_essay');
        Schema::dropIfExists('tb_soal');
    }
};
