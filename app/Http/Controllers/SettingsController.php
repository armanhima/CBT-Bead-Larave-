<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(Request $request): View
    {
        return view('settings', [
            'user' => $request->user(),
            'judul' => 'Settings',
            'subjudul' => 'Hapus data',
        ]);
    }

    public function truncate(): JsonResponse
    {
        $tables = [
            'h_ujian_essay',
            'h_ujian',
            'm_ujian_essay',
            'm_ujian',
            'tb_soal_essay',
            'tb_soal',
            'kelas_dosen',
            'dosen',
            'mahasiswa',
            'kelas',
            'jurusan_matkul',
            'matkul',
            'jurusan',
        ];

        Schema::disableForeignKeyConstraints();
        try {
            foreach ($tables as $table) {
                if (Schema::hasTable($table)) {
                    DB::table($table)->truncate();
                }
            }
        } finally {
            Schema::enableForeignKeyConstraints();
        }

        return response()->json(['status' => true]);
    }
}
