<?php

namespace App\Http\Controllers;

use App\Http\Requests\Relasi\SaveJurusanMatkulRequest;
use App\Models\Jurusan;
use App\Models\JurusanMatkul;
use App\Models\Matkul;
use App\Services\DataTableService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class JurusanMatkulController extends Controller
{
    public function __construct(protected DataTableService $dataTables)
    {
    }

    public function index(Request $request): View
    {
        return view('relasi.jurusanmatkul.data', [
            'user' => $request->user(),
            'judul' => 'Jurusan Mata Pelajaran',
            'subjudul' => 'Data Jurusan Mata Pelajaran',
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $query = DB::table('jurusan_matkul')
            ->select(
                DB::raw('MIN(jurusan_matkul.id) as id'),
                'matkul.id_matkul',
                'matkul.nama_matkul',
                DB::raw('MIN(jurusan.id_jurusan) as id_jurusan'),
                DB::raw('GROUP_CONCAT(jurusan.nama_jurusan) as nama_jurusan')
            )
            ->join('matkul', 'jurusan_matkul.matkul_id', '=', 'matkul.id_matkul')
            ->join('jurusan', 'jurusan_matkul.jurusan_id', '=', 'jurusan.id_jurusan')
            ->groupBy('matkul.id_matkul', 'matkul.nama_matkul');

        return $this->dataTables->make(
            $request,
            $query,
            [
                'id' => 'id',
                'nama_matkul' => 'matkul.nama_matkul',
                'id_matkul' => 'matkul.id_matkul',
            ],
            [],
            ['matkul.nama_matkul', 'jurusan.nama_jurusan'],
            true
        );
    }

    public function getJurusanId(int $id): JsonResponse
    {
        $existingIds = JurusanMatkul::where('matkul_id', $id)->pluck('jurusan_id')->all();

        $query = Jurusan::query();
        if (! empty($existingIds)) {
            $query->whereNotIn('id_jurusan', $existingIds);
        }

        return response()->json($query->get());
    }

    public function add(Request $request): View
    {
        $usedMatkulIds = JurusanMatkul::pluck('matkul_id')->unique()->all();
        $matkul = Matkul::query()
            ->when(! empty($usedMatkulIds), fn ($q) => $q->whereNotIn('id_matkul', $usedMatkulIds))
            ->get();

        return view('relasi.jurusanmatkul.add', [
            'user' => $request->user(),
            'judul' => 'Tambah Jurusan Mata Pelajaran',
            'subjudul' => 'Tambah Data Jurusan Mata Pelajaran',
            'matkul' => $matkul,
        ]);
    }

    public function edit(Request $request, int $id): View
    {
        return view('relasi.jurusanmatkul.edit', [
            'user' => $request->user(),
            'judul' => 'Edit Jurusan Mata Pelajaran',
            'subjudul' => 'Edit Data Jurusan Mata Pelajaran',
            'matkul' => Matkul::findOrFail($id),
            'id_matkul' => $id,
            'all_jurusan' => Jurusan::orderBy('nama_jurusan', 'asc')->get(),
            'jurusan' => JurusanMatkul::where('matkul_id', $id)->get(['jurusan_id as id_jurusan']),
        ]);
    }

    public function save(SaveJurusanMatkulRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $matkulId = (int) $validated['matkul_id'];
        $jurusanIds = $validated['jurusan_id'];

        $input = [];
        foreach ($jurusanIds as $jurusanId) {
            $input[] = [
                'matkul_id' => $matkulId,
                'jurusan_id' => $jurusanId,
            ];
        }

        if ($validated['method'] === 'edit') {
            JurusanMatkul::where('matkul_id', $matkulId)->delete();
        }

        $action = JurusanMatkul::insert($input);

        return response()->json(['status' => (bool) $action]);
    }

    public function delete(Request $request): JsonResponse
    {
        $chk = $request->input('checked', []);
        if (empty($chk) || ! is_array($chk)) {
            return response()->json(['status' => false]);
        }

        $deleted = JurusanMatkul::whereIn('matkul_id', $chk)->delete();

        return response()->json(['status' => true, 'total' => $deleted]);
    }
}
