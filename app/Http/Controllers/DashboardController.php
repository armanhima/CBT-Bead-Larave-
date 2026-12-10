<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $user->loadMissing('groups');

        $data = [
            'user' => $user,
            'judul' => 'Dashboard',
            'subjudul' => 'Data Aplikasi',
        ];

        if ($user->isAdmin()) {
            $data['info_box'] = $this->adminBox();
        } elseif ($user->isDosen()) {
            $dosen = Dosen::with('matkul')->where('nip', $user->username)->first();
            $data['dosen'] = $dosen;
            $data['kelas'] = $dosen
                ? DB::table('kelas_dosen')
                    ->join('kelas', 'kelas_dosen.kelas_id', '=', 'kelas.id_kelas')
                    ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id_jurusan')
                    ->where('kelas_dosen.dosen_id', $dosen->id_dosen)
                    ->orderBy('kelas.nama_kelas', 'asc')
                    ->get()
                : collect();
        } elseif ($user->isSpp()) {
            $data['dosen'] = Dosen::with('matkul')->where('nip', $user->username)->first();
        } else {
            $data['mahasiswa'] = DB::table('mahasiswa as a')
                ->join('kelas as b', 'a.kelas_id', '=', 'b.id_kelas')
                ->join('jurusan as c', 'b.jurusan_id', '=', 'c.id_jurusan')
                ->where('a.nim', $user->username)
                ->first();
        }

        return view('dashboard', $data);
    }

    /**
     * @return array<int, object>
     */
    private function adminBox(): array
    {
        return [
            (object) [
                'box' => 'light-blue',
                'total' => Jurusan::count(),
                'title' => 'Program Keahlian',
                'icon' => 'graduation-cap',
                'url' => route('jurusan.index'),
            ],
            (object) [
                'box' => 'olive',
                'total' => Kelas::count(),
                'title' => 'Kelas',
                'icon' => 'building-o',
                'url' => route('kelas.index'),
            ],
            (object) [
                'box' => 'yellow-active',
                'total' => Dosen::count(),
                'title' => 'Guru',
                'icon' => 'user-secret',
                'url' => route('dosen.index'),
            ],
            (object) [
                'box' => 'red',
                'total' => Mahasiswa::count(),
                'title' => 'Siswa',
                'icon' => 'user',
                'url' => route('mahasiswa.index'),
            ],
        ];
    }
}
