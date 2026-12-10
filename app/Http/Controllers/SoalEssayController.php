<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Matkul;
use App\Models\SoalEssay;
use App\Services\DataTableService;
use App\Services\ImportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SoalEssayController extends Controller
{
    public function __construct(
        protected DataTableService $dataTables,
        protected ImportService $importService,
    ) {
    }

    public function index(Request $request): View
    {
        $user = $request->user();

        return view('essay.data', [
            'user' => $user,
            'judul' => 'Soal Essay',
            'subjudul' => 'Bank Soal Essay',
            'matkul' => $user->isAdmin()
                ? Matkul::all()
                : $this->getMatkulDosen($user->username),
        ]);
    }

    public function data(Request $request, ?string $id = null, ?string $dosen = null): JsonResponse
    {
        $query = DB::table('soal_essay as a')
            ->select(
                'a.id_soal_essay',
                'a.essay_soal',
                DB::raw('FROM_UNIXTIME(a.created_on) as created_on'),
                DB::raw('FROM_UNIXTIME(a.updated_on) as updated_on'),
                'b.nama_matkul',
                'c.nama_dosen'
            )
            ->join('matkul as b', 'b.id_matkul', '=', 'a.matkul_id')
            ->join('dosen as c', 'c.id_dosen', '=', 'a.dosen_id');

        if ($id !== null && $id !== 'null' && ($dosen === null || $dosen === 'null')) {
            $query->where('a.matkul_id', $id);
        } elseif ($id !== null && $dosen !== null && $dosen !== 'null') {
            $query->where('a.dosen_id', $dosen);
        }

        return $this->dataTables->make($request, $query, [
            'id_soal_essay' => 'a.id_soal_essay',
            'essay_soal' => 'a.essay_soal',
            'created_on' => 'a.created_on',
            'updated_on' => 'a.updated_on',
            'nama_matkul' => 'b.nama_matkul',
            'nama_dosen' => 'c.nama_dosen',
        ]);
    }

    public function add(Request $request): View
    {
        $user = $request->user();

        return view('essay.add', [
            'user' => $user,
            'judul' => 'Soal Essay',
            'subjudul' => 'Buat Soal Essay',
            'dosen' => $user->isAdmin()
                ? $this->getAllDosen()
                : $this->getMatkulDosen($user->username),
        ]);
    }

    public function detail(Request $request, int $id): View
    {
        return view('essay.detail', [
            'user' => $request->user(),
            'judul' => 'Soal Essay',
            'subjudul' => 'Edit Soal Essay',
            'soal' => SoalEssay::findOrFail($id),
        ]);
    }

    public function edit(Request $request, int $id): View
    {
        $user = $request->user();

        return view('essay.edit', [
            'user' => $user,
            'judul' => 'Soal Essay',
            'subjudul' => 'Edit Soal Essay',
            'soal' => SoalEssay::findOrFail($id),
            'dosen' => $user->isAdmin()
                ? $this->getAllDosen()
                : $this->getMatkulDosen($user->username),
        ]);
    }

    public function save(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'method' => ['required', 'in:add,edit'],
            'dosen_id' => ['required'],
            'file_soal' => ['nullable', 'file', 'mimes:jpeg,jpg,png,gif,mpeg,mpg,mp3,wav,mp4'],
        ]);

        $method = $validated['method'];
        $destDir = public_path('uploads/soalessay');
        if (! is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }

        $data = [
            'essay_soal' => $request->input('soal'),
        ];

        $existing = $method === 'edit'
            ? SoalEssay::findOrFail((int) $request->input('id_soal_essay'))
            : null;

        if ($request->hasFile('file_soal')) {
            $file = $request->file('file_soal');
            if ($existing && ! empty($existing->file_essay)) {
                $oldPath = $destDir . DIRECTORY_SEPARATOR . $existing->file_essay;
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }
            $mime = $file->getMimeType() ?: '';
            $fileName = $file->hashName();
            $file->move($destDir, $fileName);
            $data['file_essay'] = $fileName;
            $data['tipe_file_essay'] = $mime;
        }

        if ($request->user()->isAdmin()) {
            $pecah = explode(':', (string) $validated['dosen_id']);
            $data['dosen_id'] = (int) $pecah[0];
            $data['matkul_id'] = (int) end($pecah);
        } else {
            $data['dosen_id'] = (int) $validated['dosen_id'];
            $data['matkul_id'] = (int) $request->input('matkul_id');
        }

        if ($method === 'add') {
            $data['created_on'] = time();
            $data['updated_on'] = time();
            SoalEssay::create($data);
        } else {
            $data['updated_on'] = time();
            $existing?->update($data);
        }

        return redirect()->route('soalessay.index');
    }

    public function import(Request $request, ?array $importData = null): View
    {
        $user = $request->user();

        $data = [
            'user' => $user,
            'judul' => 'Soal Essay',
            'subjudul' => 'Import Soal essay',
            'dosen' => $user->isAdmin()
                ? $this->getAllDosen()
                : Dosen::where('nip', $user->username)->get(),
        ];

        if ($importData !== null) {
            $data['import'] = $importData;
        }

        return view('essay.import', $data);
    }

    public function preview(Request $request): View
    {
        $request->validate([
            'upload_file' => ['required', 'file', 'mimes:xls,xlsx,csv', 'max:2048'],
        ]);

        $file = $request->file('upload_file');
        $ext = strtolower($file->getClientOriginalExtension());
        $destDir = public_path('uploads/soalessay');
        if (! is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }

        $fileName = $file->hashName();
        $file->move($destDir, $fileName);
        $fullPath = $destDir . DIRECTORY_SEPARATOR . $fileName;

        try {
            $rows = $this->importService->bacaBarisExcel(
                $this->importService->bukaSpreadsheet($fullPath, $ext),
                [
                    'dosen_id' => [1, 'teks'],
                    'matkul_id' => [2, 'teks'],
                    'file' => [3, 'teks'],
                    'tipe_file' => [4, 'teks'],
                    'essay_soal' => [5, 'html'],
                ]
            );
        } finally {
            @unlink($fullPath);
        }

        $now = time();
        $data = [];
        foreach ($rows as $row) {
            unset($row['_baris']);
            $row['created_on'] = $now;
            $row['updated_on'] = $now;
            $data[] = $row;
        }

        return $this->import($request, $data);
    }

    public function doImport(Request $request): RedirectResponse
    {
        $input = json_decode((string) $request->input('data'));
        if (empty($input) || ! is_array($input)) {
            return redirect()->route('soalessay.import');
        }

        $data = [];
        foreach ($input as $d) {
            $data[] = [
                'dosen_id' => $d->dosen_id,
                'matkul_id' => $d->matkul_id,
                'file_essay' => '',
                'tipe_file_essay' => '',
                'essay_soal' => $d->essay_soal,
                'created_on' => $d->created_on,
                'updated_on' => $d->updated_on,
            ];
        }

        $saved = SoalEssay::insert($data);

        return $saved
            ? redirect()->route('soalessay.index')
            : redirect()->route('soalessay.import');
    }

    public function delete(Request $request): JsonResponse
    {
        $checked = $request->input('checked', []);
        if (! is_array($checked) || $checked === []) {
            return response()->json(['status' => false]);
        }

        $path = public_path('uploads/soalessay') . DIRECTORY_SEPARATOR;
        $soals = SoalEssay::whereIn('id_soal_essay', $checked)->get();
        foreach ($soals as $soal) {
            if (! empty($soal->file_essay) && is_file($path . $soal->file_essay)) {
                @unlink($path . $soal->file_essay);
            }
        }

        $deleted = SoalEssay::whereIn('id_soal_essay', $checked)->delete();

        return response()->json([
            'status' => $deleted > 0,
            'total' => count($checked),
        ]);
    }

    private function getMatkulDosen(string $nip): ?object
    {
        return DB::table('dosen')
            ->select('dosen.matkul_id', 'matkul.nama_matkul', 'dosen.id_dosen', 'dosen.nama_dosen')
            ->join('matkul', 'dosen.matkul_id', '=', 'matkul.id_matkul')
            ->where('dosen.nip', $nip)
            ->first();
    }

    private function getAllDosen(): Collection
    {
        return DB::table('dosen as a')
            ->join('matkul as b', 'a.matkul_id', '=', 'b.id_matkul')
            ->select('a.*', 'b.nama_matkul')
            ->get();
    }
}
