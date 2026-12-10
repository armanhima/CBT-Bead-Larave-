<?php

namespace App\Http\Controllers;

use App\Models\Matkul;
use App\Services\DataTableService;
use App\Services\ImportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MatkulController extends Controller
{
    public function __construct(
        protected DataTableService $dataTables,
        protected ImportService $importService,
    ) {
    }

    public function index(Request $request): View
    {
        return view('master.matkul.data', [
            'user' => $request->user(),
            'judul' => 'Mata Pelajaran',
            'subjudul' => 'Data Mata Pelajaran',
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $query = DB::table('matkul')->select('id_matkul', 'nama_matkul');

        return $this->dataTables->make($request, $query, [
            'id_matkul' => 'id_matkul',
            'nama_matkul' => 'nama_matkul',
        ]);
    }

    public function add(Request $request): View
    {
        return view('master.matkul.add', [
            'user' => $request->user(),
            'judul' => 'Tambah Mata Pelajaran',
            'subjudul' => 'Tambah Data Mata Pelajaran',
            'banyak' => (int) $request->input('banyak', 1),
        ]);
    }

    public function edit(Request $request): View|RedirectResponse
    {
        $chk = $request->input('checked', []);
        if (empty($chk) || ! is_array($chk)) {
            return redirect()->route('matkul.index');
        }

        return view('master.matkul.edit', [
            'user' => $request->user(),
            'judul' => 'Edit Mata Pelajaran',
            'subjudul' => 'Edit Data Mata Pelajaran',
            'matkul' => Matkul::whereIn('id_matkul', $chk)->orderBy('nama_matkul')->get(),
        ]);
    }

    public function save(Request $request): JsonResponse
    {
        $namaInputs = $request->input('nama_matkul', []);
        $idInputs = $request->input('id_matkul', []);
        $mode = $request->input('mode');
        $rows = is_array($namaInputs) ? count($namaInputs) : 0;

        $errors = [];
        $insert = [];
        $update = [];

        for ($i = 1; $i <= $rows; $i++) {
            $val = trim((string) ($namaInputs[$i] ?? ''));
            if ($val === '') {
                $errors[] = ["nama_matkul[{$i}]" => 'Mata Pelajaran Wajib diisi'];
            } else {
                if ($mode === 'add') {
                    $insert[] = ['nama_matkul' => $val];
                } elseif ($mode === 'edit') {
                    $update[] = [
                        'id_matkul' => $idInputs[$i] ?? null,
                        'nama_matkul' => $val,
                    ];
                }
            }
        }

        $status = empty($errors);
        $data = ['status' => $status];

        if ($status) {
            if ($mode === 'add') {
                Matkul::insert($insert);
                $data['insert'] = $insert;
            } elseif ($mode === 'edit') {
                foreach ($update as $item) {
                    if ($item['id_matkul']) {
                        Matkul::where('id_matkul', $item['id_matkul'])
                            ->update(['nama_matkul' => $item['nama_matkul']]);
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

        $deleted = Matkul::whereIn('id_matkul', $chk)->delete();

        return response()->json(['status' => true, 'total' => $deleted]);
    }

    public function import(Request $request, ?array $importData = null): View
    {
        return view('master.matkul.import', [
            'user' => $request->user(),
            'judul' => 'Mata Pelajaran',
            'subjudul' => 'Import Mata Pelajaran',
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

        $matkul = [];
        for ($i = 1; $i < count($sheetData); $i++) {
            if (($sheetData[$i][0] ?? null) !== null && $sheetData[$i][0] !== '') {
                $matkul[] = $sheetData[$i][0];
            }
        }

        return $this->import($request, $matkul);
    }

    public function doImport(Request $request): RedirectResponse
    {
        $data = json_decode((string) $request->input('matkul', '[]'));
        if (! is_array($data) || empty($data)) {
            return redirect()->route('matkul.import');
        }

        $rows = [];
        foreach ($data as $m) {
            $rows[] = ['nama_matkul' => $m];
        }

        Matkul::insert($rows);

        return redirect()->route('matkul.index');
    }
}
