<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Group;
use App\Models\Jurusan;
use App\Models\JurusanMatkul;
use App\Models\Kelas;
use App\Models\KelasDosen;
use App\Models\Mahasiswa;
use App\Models\Matkul;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminGroup = Group::firstOrCreate(
            ['name' => 'admin'],
            ['description' => 'Administrator']
        );
        $dosenGroup = Group::firstOrCreate(
            ['name' => 'dosen'],
            ['description' => 'Pembuat Soal dan ujian']
        );
        $mahasiswaGroup = Group::firstOrCreate(
            ['name' => 'mahasiswa'],
            ['description' => 'Peserta Ujian']
        );
        $sppGroup = Group::firstOrCreate(
            ['name' => 'spp'],
            ['description' => 'Admin SPP']
        );

        $now = time();

        $admin = User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Admin Istrator',
                'ip_address' => '127.0.0.1',
                'username' => 'Administrator',
                'password' => Hash::make('password'),
                'created_on' => $now,
                'active' => 1,
                'first_name' => 'Admin',
                'last_name' => 'Istrator',
                'company' => 'ADMIN',
                'phone' => '0',
            ]
        );
        $admin->groups()->syncWithoutDetaching([$adminGroup->id]);

        // Data awal referensi dari ci_online_test.sql
        $jurusanSI = Jurusan::firstOrCreate(['nama_jurusan' => 'Sistem Informasi']);
        $jurusanTI = Jurusan::firstOrCreate(['nama_jurusan' => 'Teknik Informatika']);

        $matkulInggris = Matkul::firstOrCreate(['nama_matkul' => 'Bahasa Inggris']);
        $matkulDaspro = Matkul::firstOrCreate(['nama_matkul' => 'Dasar Pemrograman']);
        Matkul::firstOrCreate(['nama_matkul' => 'Enterpreneurship']);
        $matkulMat = Matkul::firstOrCreate(['nama_matkul' => 'Matematika Advanced']);

        JurusanMatkul::firstOrCreate(['matkul_id' => $matkulInggris->id_matkul, 'jurusan_id' => $jurusanSI->id_jurusan]);
        JurusanMatkul::firstOrCreate(['matkul_id' => $matkulInggris->id_matkul, 'jurusan_id' => $jurusanTI->id_jurusan]);
        JurusanMatkul::firstOrCreate(['matkul_id' => $matkulDaspro->id_matkul, 'jurusan_id' => $jurusanTI->id_jurusan]);
        JurusanMatkul::firstOrCreate(['matkul_id' => $matkulMat->id_matkul, 'jurusan_id' => $jurusanTI->id_jurusan]);

        $kelas1 = Kelas::firstOrCreate(
            ['nama_kelas' => '12.1E.13', 'jurusan_id' => $jurusanSI->id_jurusan],
            ['code_kelas' => '3']
        );
        $kelas2 = Kelas::firstOrCreate(
            ['nama_kelas' => '11.1A.13', 'jurusan_id' => $jurusanSI->id_jurusan],
            ['code_kelas' => '2']
        );
        $kelas3 = Kelas::firstOrCreate(
            ['nama_kelas' => '10.1D.13', 'jurusan_id' => $jurusanSI->id_jurusan],
            ['code_kelas' => '1']
        );

        $dosen1 = Dosen::firstOrCreate(
            ['nip' => '12345678'],
            [
                'nama_dosen' => 'Koro Sensei',
                'email' => 'korosensei@gmail.com',
                'matkul_id' => $matkulInggris->id_matkul,
            ]
        );
        $dosen2 = Dosen::firstOrCreate(
            ['nip' => '01234567'],
            [
                'nama_dosen' => 'Tobirama Sensei',
                'email' => 'tobirama@gmail.com',
                'matkul_id' => $matkulMat->id_matkul,
            ]
        );

        KelasDosen::firstOrCreate(['kelas_id' => $kelas3->id_kelas, 'dosen_id' => $dosen1->id_dosen]);
        KelasDosen::firstOrCreate(['kelas_id' => $kelas2->id_kelas, 'dosen_id' => $dosen1->id_dosen]);
        KelasDosen::firstOrCreate(['kelas_id' => $kelas1->id_kelas, 'dosen_id' => $dosen1->id_dosen]);
        KelasDosen::firstOrCreate(['kelas_id' => $kelas2->id_kelas, 'dosen_id' => $dosen2->id_dosen]);
        KelasDosen::firstOrCreate(['kelas_id' => $kelas1->id_kelas, 'dosen_id' => $dosen2->id_dosen]);

        $dosenUser = User::firstOrCreate(
            ['email' => 'korosensei@gmail.com'],
            [
                'name' => 'Koro Sensei',
                'ip_address' => '127.0.0.1',
                'username' => '12345678',
                'password' => Hash::make('12345678'),
                'created_on' => $now,
                'active' => 1,
                'first_name' => 'Koro',
                'last_name' => 'Sensei',
            ]
        );
        $dosenUser->groups()->syncWithoutDetaching([$dosenGroup->id]);

        Mahasiswa::firstOrCreate(
            ['nim' => '12183018'],
            [
                'nama' => 'Muhammad Ghifari Arfananda',
                'email' => 'mghifariarfan@gmail.com',
                'jenis_kelamin' => 'L',
                'kelas_id' => $kelas1->id_kelas,
            ]
        );

        $mhsUser = User::firstOrCreate(
            ['email' => 'mghifariarfan@gmail.com'],
            [
                'name' => 'Muhammad Arfananda',
                'ip_address' => '127.0.0.1',
                'username' => '12183018',
                'password' => Hash::make('12183018'),
                'created_on' => $now,
                'active' => 1,
                'first_name' => 'Muhammad',
                'last_name' => 'Arfananda',
            ]
        );
        $mhsUser->groups()->syncWithoutDetaching([$mahasiswaGroup->id]);

        $sppUser = User::firstOrCreate(
            ['email' => 'spp@admin.com'],
            [
                'name' => 'Admin SPP',
                'ip_address' => '127.0.0.1',
                'username' => 'spp_admin',
                'password' => Hash::make('password'),
                'created_on' => $now,
                'active' => 1,
                'first_name' => 'Admin',
                'last_name' => 'SPP',
            ]
        );
        $sppUser->groups()->syncWithoutDetaching([$sppGroup->id]);
    }
}
