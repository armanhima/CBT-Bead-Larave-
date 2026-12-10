<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Kelas;
use App\Services\DataTableService;
use App\Services\ImportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KelasController extends Controller
{
    public function __construct(
        protected DataTableService $dataTables,
        protected ImportService $importService,
    ) {
    }

    public function index(Request $request): View
    {
        return view('master.kelas.data', [
            'user' => $request->user(),
            'judul' => 'Kelas',
            'subjudul' => 'Data Kelas',
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $query = DB::table('kelas')
            ->select('kelas.id_kelas', 'kelas.nama_kelas', 'jurusan.id_jurusan', 'jurusan.nama_jurusan')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id_jurusan');

        return $this->dataTables->make(
            $request,
            $query,
            [
                'id_kelas' => 'kelas.id_kelas',
                'nama_kelas' => 'kelas.nama_kelas',
                'nama_jurusan' => 'jurusan.nama_jurusan',
            ],
            [
                'bulk_select' => fn ($row) => '<div class="text-center"><input type="checkbox" class="check" name="checked[]" value="' . e($row->id_kelas) . '"/></div>',
            ]
        );
    }

    public function add(Request $request): View
    {
        return view('master.kelas.add', [
            'user' => $request->user(),
            'judul' => 'Tambah Kelas',
            'subjudul' => 'Tambah Data Kelas',
            'banyak' => (int) $request->input('banyak', 1),
            'jurusan' => Jurusan::orderBy('nama_jurusan', 'asc')->get(),
        ]);
    }

    public function edit(Request $request): View|RedirectResponse
    {
        $chk = $request->input('checked', []);
        if (empty($chk) || ! is_array($chk)) {
            return redirect()->route('kelas.index');
        }

        return view('master.kelas.edit', [
            'user' => $request->user(),
            'judul' => 'Edit Kelas',
            'subjudul' => 'Edit Data Kelas',
            'jurusan' => Jurusan::orderBy('nama_jurusan', 'asc')->get(),
            'kelas' => Kelas::whereIn('id_kelas', $chk)->orderBy('nama_kelas')->get(),
        ]);
    }

    public function save(Request $request): JsonResponse
    {
        $namaInputs = $request->input('nama_kelas', []);
        $jurusanInputs = $request->input('jurusan_id', []);
        $idInputs = $request->input('id_kelas', []);
        $mode = $request->input('mode');
        $rows = is_array($namaInputs) ? count($namaInputs) : 0;

        $errors = [];
        $insert = [];
        $update = [];

        for ($i = 1; $i <= $rows; $i++) {
            $nama = trim((string) ($namaInputs[$i] ?? ''));
            $jurusanId = $jurusanInputs[$i] ?? '';
            $rowError = [];

            if ($nama === '') {
                $rowError["nama_kelas[{$i}]"] = 'Kelas Wajib diisi';
            }
            if ($jurusanId === '' || $jurusanId === null) {
                $rowError["jurusan_id[{$i}]"] = 'Jurusan Wajib diisi';
            }

            if ($rowError !== []) {
                $errors[] = $rowError;
            } else {
                if ($mode === 'add') {
                    $insert[] = [
                        'nama_kelas' => $nama,
                        'code_kelas' => $nama,
                        'jurusan_id' => $jurusanId,
                    ];
                } elseif ($mode === 'edit') {
                    $update[] = [
                        'id_kelas' => $idInputs[$i] ?? null,
                        'nama_kelas' => $nama,
                        'jurusan_id' => $jurusanId,
                    ];
                }
            }
        }

        $status = empty($errors);
        $data = ['status' => $status];

        if ($status) {
            if ($mode === 'add') {
                Kelas::insert($insert);
                $data['insert'] = $insert;
            } elseif ($mode === 'edit') {
                foreach ($update as $item) {
                    if ($item['id_kelas']) {
                        Kelas::where('id_kelas', $item['id_kelas'])->update([
                            'nama_kelas' => $item['nama_kelas'],
                            'jurusan_id' => $item['jurusan_id'],
                        ]);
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

        $deleted = Kelas::whereIn('id_kelas', $chk)->delete();

        return response()->json(['status' => true, 'total' => $deleted]);
    }

    public function kelasByJurusan(int $id): JsonResponse
    {
        return response()->json(Kelas::where('jurusan_id', $id)->get());
    }

    public function import(Request $request, ?array $importData = null): View
    {
        return view('master.kelas.import', [
            'user' => $request->user(),
            'judul' => 'Kelas',
            'subjudul' => 'Import Kelas',
            'jurusan' => Jurusan::orderBy('nama_jurusan', 'asc')->get(),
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

        $data = [];
        for ($i = 1; $i < count($sheetData); $i++) {
            $data[] = [
                'kelas' => $sheetData[$i][0] ?? null,
                'jurusan' => $sheetData[$i][1] ?? null,
            ];
        }

        return $this->import($request, $data);
    }

    public function doImport(Request $request): RedirectResponse
    {
        $input = json_decode((string) $request->input('data', '[]'));
        if (! is_array($input) || empty($input)) {
            return redirect()->route('kelas.import');
        }

        $data = [];
        foreach ($input as $d) {
            $data[] = [
                'nama_kelas' => $d->kelas,
                'code_kelas' => $d->kelas,
                'jurusan_id' => $d->jurusan,
            ];
        }

        Kelas::insert($data);

        return redirect()->route('kelas.index');
    }
}
