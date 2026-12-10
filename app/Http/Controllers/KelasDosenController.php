<?php

namespace App\Http\Controllers;

use App\Http\Requests\Relasi\SaveKelasDosenRequest;
use App\Models\Dosen;
use App\Models\KelasDosen;
use App\Services\DataTableService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KelasDosenController extends Controller
{
    public function __construct(protected DataTableService $dataTables)
    {
    }

    public function index(Request $request): View
    {
        return view('relasi.kelasdosen.data', [
            'user' => $request->user(),
            'judul' => 'Kelas Guru',
            'subjudul' => 'Data Kelas Guru',
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $query = DB::table('kelas_dosen')
            ->select(
                DB::raw('MIN(kelas_dosen.id) as id'),
                'dosen.id_dosen',
                'dosen.nip',
                'dosen.nama_dosen',
                DB::raw('GROUP_CONCAT(kelas.nama_kelas) as kelas')
            )
            ->join('kelas', 'kelas_dosen.kelas_id', '=', 'kelas.id_kelas')
            ->join('dosen', 'kelas_dosen.dosen_id', '=', 'dosen.id_dosen')
            ->groupBy('dosen.id_dosen', 'dosen.nip', 'dosen.nama_dosen');

        return $this->dataTables->make(
            $request,
            $query,
            [
                'id' => 'id',
                'nip' => 'dosen.nip',
                'nama_dosen' => 'dosen.nama_dosen',
                'id_dosen' => 'dosen.id_dosen',
            ],
            [],
            ['dosen.nip', 'dosen.nama_dosen', 'kelas.nama_kelas'],
            true
        );
    }

    public function add(Request $request): View
    {
        $usedDosenIds = KelasDosen::pluck('dosen_id')->unique()->all();
        $dosen = Dosen::query()
            ->select('id_dosen', 'nip', 'nama_dosen')
            ->when(! empty($usedDosenIds), fn ($q) => $q->whereNotIn('id_dosen', $usedDosenIds))
            ->get();

        $kelas = DB::table('kelas')
            ->select('id_kelas', 'nama_kelas', 'nama_jurusan')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id_jurusan')
            ->orderBy('nama_kelas')
            ->get();

        return view('relasi.kelasdosen.add', [
            'user' => $request->user(),
            'judul' => 'Tambah Kelas Guru',
            'subjudul' => 'Tambah Data Kelas Guru',
            'dosen' => $dosen,
            'kelas' => $kelas,
        ]);
    }

    public function edit(Request $request, int $id): View
    {
        $allKelas = DB::table('kelas')
            ->select('id_kelas', 'nama_kelas', 'nama_jurusan')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id_jurusan')
            ->orderBy('nama_kelas')
            ->get();

        return view('relasi.kelasdosen.edit', [
            'user' => $request->user(),
            'judul' => 'Edit Kelas Guru',
            'subjudul' => 'Edit Data Kelas Guru',
            'dosen' => Dosen::findOrFail($id),
            'id_dosen' => $id,
            'all_kelas' => $allKelas,
            'kelas' => KelasDosen::where('dosen_id', $id)->get(['kelas_id as id_kelas']),
        ]);
    }

    public function save(SaveKelasDosenRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $dosenId = (int) $validated['dosen_id'];
        $kelasIds = $validated['kelas_id'];

        $input = [];
        foreach ($kelasIds as $kelasId) {
            $input[] = [
                'dosen_id' => $dosenId,
                'kelas_id' => $kelasId,
            ];
        }

        if ($validated['method'] === 'edit') {
            KelasDosen::where('dosen_id', $dosenId)->delete();
        }

        $action = KelasDosen::insert($input);

        return response()->json(['status' => (bool) $action]);
    }

    public function delete(Request $request): JsonResponse
    {
        $chk = $request->input('checked', []);
        if (empty($chk) || ! is_array($chk)) {
            return response()->json(['status' => false]);
        }

        $deleted = KelasDosen::whereIn('dosen_id', $chk)->delete();

        return response()->json(['status' => true, 'total' => $deleted]);
    }
}
