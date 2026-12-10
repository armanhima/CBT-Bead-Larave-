<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Services\DataTableService;
use App\Services\ImportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class JurusanController extends Controller
{
    public function __construct(
        protected DataTableService $dataTables,
        protected ImportService $importService,
    ) {
    }

    public function index(Request $request): View
    {
        return view('master.jurusan.data', [
            'user' => $request->user(),
            'judul' => 'Program Keahlian',
            'subjudul' => 'Data Program Keahlian',
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $query = DB::table('jurusan')->select('id_jurusan', 'nama_jurusan');

        return $this->dataTables->make(
            $request,
            $query,
            [
                'id_jurusan' => 'id_jurusan',
                'nama_jurusan' => 'nama_jurusan',
            ],
            [
                'bulk_select' => fn ($row) => '<div class="text-center"><input type="checkbox" class="check" name="checked[]" value="' . e($row->id_jurusan) . '"/></div>',
            ]
        );
    }

    public function add(Request $request): View
    {
        return view('master.jurusan.add', [
            'user' => $request->user(),
            'judul' => 'Tambah Program Keahlian',
            'subjudul' => 'Tambah Data Program Keahlian',
            'banyak' => (int) $request->input('banyak', 1),
        ]);
    }

    public function edit(Request $request): View|RedirectResponse
    {
        $chk = $request->input('checked', []);
        if (empty($chk) || ! is_array($chk)) {
            return redirect()->route('jurusan.index');
        }

        return view('master.jurusan.edit', [
            'user' => $request->user(),
            'judul' => 'Edit Program Keahlian',
            'subjudul' => 'Edit Program Keahlian',
            'jurusan' => Jurusan::whereIn('id_jurusan', $chk)->orderBy('nama_jurusan')->get(),
        ]);
    }

    public function save(Request $request): JsonResponse
    {
        $namaInputs = $request->input('nama_jurusan', []);
        $idInputs = $request->input('id_jurusan', []);
        $mode = $request->input('mode');
        $rows = is_array($namaInputs) ? count($namaInputs) : 0;

        $errors = [];
        $insert = [];
        $update = [];
        $status = false;

        for ($i = 1; $i <= $rows; $i++) {
            $val = trim((string) ($namaInputs[$i] ?? ''));
            if ($val === '') {
                $errors[] = ["nama_jurusan[{$i}]" => 'Jurusan Wajib diisi'];
                $status = false;
            } else {
                if ($mode === 'add') {
                    $insert[] = ['nama_jurusan' => $val];
                } elseif ($mode === 'edit') {
                    $update[] = [
                        'id_jurusan' => $idInputs[$i] ?? null,
                        'nama_jurusan' => $val,
                    ];
                }
                $status = empty($errors);
            }
        }

        $data = ['status' => $status];

        if ($status) {
            if ($mode === 'add') {
                Jurusan::insert($insert);
                $data['insert'] = $insert;
            } elseif ($mode === 'edit') {
                foreach ($update as $item) {
                    if ($item['id_jurusan']) {
                        Jurusan::where('id_jurusan', $item['id_jurusan'])
                            ->update(['nama_jurusan' => $item['nama_jurusan']]);
                    }
                }
                $data['update'] = $update;
            }
        } else {
            $data['errors'] = $errors;
        }

        return response()->json($data);
    }

    public function delete(Request $request): JsonResponse
    {
        $chk = $request->input('checked', []);
        if (empty($chk) || ! is_array($chk)) {
            return response()->json(['status' => false]);
        }

        $deleted = Jurusan::whereIn('id_jurusan', $chk)->delete();

        return response()->json(['status' => true, 'total' => $deleted]);
    }

    public function loadJurusan(): JsonResponse
    {
        $data = DB::table('kelas')
            ->select('jurusan.id_jurusan', 'jurusan.nama_jurusan')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id_jurusan')
            ->groupBy('jurusan.id_jurusan', 'jurusan.nama_jurusan')
            ->orderBy('jurusan.nama_jurusan', 'asc')
            ->get();

        return response()->json($data);
    }

    public function jurusanByKelas(string $kelas): JsonResponse
    {
        $data = DB::table('kelas')
            ->distinct()
            ->select('jurusan.*')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id_jurusan')
            ->where('kelas.code_kelas', $kelas)
            ->get();

        return response()->json($data);
    }

    public function import(Request $request, ?array $importData = null): View
    {
        return view('master.jurusan.import', [
            'user' => $request->user(),
            'judul' => 'Program Keahlian',
            'subjudul' => 'Import Program Keahlian',
            'import' => $importData,
        ]);
    }

    public function preview(Request $request): View
    {
        $request->validate([
            'upload_file' => ['required', 'file', 'mimes:xls,xlsx,csv', 'max:2048'],
        ]);

        $file = $request->file('upload_file');
        $sheetData = $this->importService->bacaArraySpreadsheet(
            $file->getRealPath(),
            $file->getClientOriginalExtension(),
        );

        $jurusan = [];
        for ($i = 1; $i < count($sheetData); $i++) {
            if (($sheetData[$i][0] ?? null) !== null && $sheetData[$i][0] !== '') {
                $jurusan[] = $sheetData[$i][0];
            }
        }

        return $this->import($request, $jurusan);
    }

    public function doImport(Request $request): RedirectResponse
    {
        $data = json_decode((string) $request->input('jurusan', '[]'));
        if (! is_array($data) || empty($data)) {
            return redirect()->route('jurusan.import');
        }

        $jurusan = [];
        foreach ($data as $j) {
            $jurusan[] = ['nama_jurusan' => $j];
        }

        Jurusan::insert($jurusan);

        return redirect()->route('jurusan.index');
    }
}
