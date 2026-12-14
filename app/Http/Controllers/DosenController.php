<?php

namespace App\Http\Controllers;

use App\Http\Requests\Master\SaveDosenRequest;
use App\Models\Dosen;
use App\Models\Matkul;
use App\Services\AuthService;
use App\Services\DataTableService;
use App\Services\ImportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DosenController extends Controller
{
    public function __construct(
        protected DataTableService $dataTables,
        protected AuthService $authService,
        protected ImportService $importService,
    ) {
    }

    public function index(Request $request): View
    {
        return view('master.dosen.data', [
            'user' => $request->user(),
            'judul' => 'Guru',
            'subjudul' => 'Data Guru',
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $query = DB::table('dosen as a')
            ->select(
                'a.id_dosen',
                'a.nip',
                'a.nama_dosen',
                'a.email',
                'a.matkul_id',
                'b.nama_matkul',
                DB::raw('(SELECT COUNT(id) FROM users WHERE username = a.nip OR email = a.email) AS ada')
            )
            ->join('matkul as b', 'a.matkul_id', '=', 'b.id_matkul');

        return $this->dataTables->make($request, $query, [
            'id_dosen' => 'a.id_dosen',
            'nip' => 'a.nip',
            'nama_dosen' => 'a.nama_dosen',
            'email' => 'a.email',
            'nama_matkul' => 'b.nama_matkul',
        ]);
    }

    public function add(Request $request): View
    {
        return view('master.dosen.add', [
            'user' => $request->user(),
            'judul' => 'Tambah Guru',
            'subjudul' => 'Tambah Data Guru',
            'matkul' => Matkul::all(),
        ]);
    }

    public function edit(Request $request, int $id): View
    {
        return view('master.dosen.edit', [
            'user' => $request->user(),
            'judul' => 'Edit Guru',
            'subjudul' => 'Edit Data Guru',
            'matkul' => Matkul::all(),
            'data' => Dosen::findOrFail($id),
        ]);
    }

    public function save(SaveDosenRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $payload = [
            'nip' => $validated['nip'],
            'nama_dosen' => $validated['nama_dosen'],
            'email' => $validated['email'],
            'matkul_id' => $validated['matkul'],
        ];

        if ($validated['method'] === 'add') {
            $action = (bool) Dosen::create($payload);
        } else {
            $dosen = Dosen::findOrFail($validated['id_dosen']);
            $action = $dosen->update($payload);
        }

        return response()->json(['status' => $action]);
    }

    public function delete(Request $request): JsonResponse
    {
        $chk = $request->input('checked', []);
        if (empty($chk) || ! is_array($chk)) {
            return response()->json(['status' => false]);
        }

        $dosens = Dosen::whereIn('id_dosen', $chk)->get();
        foreach ($dosens as $dosen) {
            $dosen->delete();
        }

        return response()->json(['status' => true, 'total' => $dosens->count()]);
    }

    public function createUser(Request $request): JsonResponse
    {
        $id = (int) $request->input('id');
        $dosen = Dosen::findOrFail($id);

        $nama = explode(' ', trim($dosen->nama_dosen));
        $firstName = $nama[0];
        $lastName = end($nama);

        $result = $this->authService->createUserForMember(
            $dosen->nip,
            $dosen->nip,
            $dosen->email,
            $firstName,
            $lastName,
            'dosen',
            (string) $request->ip(),
        );

        if ($result['status']) {
            $result['msg'] = 'User berhasil dibuat. NIP digunakan sebagai password pada saat login.';
        }

        return response()->json($result);
    }

    public function import(Request $request, ?array $importData = null): View
    {
        return view('master.dosen.import', [
            'user' => $request->user(),
            'judul' => 'Guru',
            'subjudul' => 'Import Data Guru',
            'matkul' => Matkul::all(),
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
                'nip' => $sheetData[$i][0] ?? null,
                'nama_dosen' => $sheetData[$i][1] ?? null,
                'email' => $sheetData[$i][2] ?? null,
                'matkul_id' => $sheetData[$i][3] ?? null,
            ];
        }

        return $this->import($request, $data);
    }

    public function doImport(Request $request): RedirectResponse
    {
        $input = json_decode((string) $request->input('data', '[]'));
        if (! is_array($input) || empty($input)) {
            return redirect()->route('dosen.import');
        }

        $rows = [];
        foreach ($input as $d) {
            $rows[] = [
                'nip' => $d->nip,
                'nama_dosen' => $d->nama_dosen,
                'email' => $d->email,
                'matkul_id' => $d->matkul_id,
            ];
        }

        Dosen::insert($rows);

        return redirect()->route('dosen.index');
    }
}
