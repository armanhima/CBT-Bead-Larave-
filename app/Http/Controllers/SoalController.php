<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\MilikDosen;
use App\Http\Requests\Soal\SaveSoalRequest;
use App\Models\Dosen;
use App\Models\Matkul;
use App\Models\Soal;
use App\Services\DataTableService;
use App\Services\ImportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class SoalController extends Controller
{
    use MilikDosen;

    /** @var array<string, array{0: int, 1: string}> */
    private const KOLOM_IMPORT = [
        'dosen_id' => [1, 'teks'],
        'matkul_id' => [2, 'teks'],
        'bobot' => [3, 'teks'],
        'file' => [4, 'teks'],
        'soal' => [6, 'html'],
        'opsi_a' => [7, 'html'],
        'opsi_b' => [8, 'html'],
        'opsi_c' => [9, 'html'],
        'opsi_d' => [10, 'html'],
        'opsi_e' => [11, 'html'],
        'file_a' => [12, 'teks'],
        'file_b' => [13, 'teks'],
        'file_c' => [14, 'teks'],
        'file_d' => [15, 'teks'],
        'file_e' => [16, 'teks'],
        'jawaban' => [17, 'teks'],
    ];

    /** @var array<int, string> */
    private const KOLOM_FILE = ['file', 'file_a', 'file_b', 'file_c', 'file_d', 'file_e'];

    public function __construct(
        protected DataTableService $dataTables,
        protected ImportService $importService,
    ) {
    }

    public function index(Request $request): View
    {
        $user = $request->user();

        return view('soal.data', [
            'user' => $user,
            'judul' => 'Soal',
            'subjudul' => 'Bank Soal',
            'matkul' => $user->isAdmin()
                ? Matkul::all()
                : $this->getMatkulDosen($user->username),
        ]);
    }

    public function detail(Request $request, int $id): View
    {
        $soal = Soal::findOrFail($id);
        $this->wajibMilikDosen($request, $soal);

        return view('soal.detail', [
            'user' => $request->user(),
            'judul' => 'Soal',
            'subjudul' => 'Edit Soal',
            'soal' => $soal,
        ]);
    }

    public function add(Request $request): View
    {
        $user = $request->user();

        return view('soal.add', [
            'user' => $user,
            'judul' => 'Soal',
            'subjudul' => 'Buat Soal',
            'dosen' => $user->isAdmin()
                ? $this->getAllDosen()
                : $this->getMatkulDosen($user->username),
            'daftar_bab' => $this->daftarBab($request, 'tb_soal'),
        ]);
    }

    public function edit(Request $request, int $id): View
    {
        $user = $request->user();
        $soal = Soal::findOrFail($id);
        $this->wajibMilikDosen($request, $soal);

        return view('soal.edit', [
            'user' => $user,
            'judul' => 'Soal',
            'subjudul' => 'Edit Soal',
            'soal' => $soal,
            'dosen' => $user->isAdmin()
                ? $this->getAllDosen()
                : $this->getMatkulDosen($user->username),
            'daftar_bab' => $this->daftarBab($request, 'tb_soal'),
        ]);
    }

    public function data(Request $request, ?string $id = null, ?string $dosen = null): JsonResponse
    {
        $query = DB::table('tb_soal as a')
            ->select(
                DB::raw('MAX(a.id_soal) as id_soal'),
                DB::raw('MAX(a.soal) as soal'),
                DB::raw('FROM_UNIXTIME(MAX(a.created_on)) as created_on'),
                DB::raw('FROM_UNIXTIME(MAX(a.updated_on)) as updated_on'),
                'b.nama_matkul',
                'c.nama_dosen',
                'c.nip'
            )
            ->join('matkul as b', 'b.id_matkul', '=', 'a.matkul_id')
            ->join('dosen as c', 'c.id_dosen', '=', 'a.dosen_id')
            ->groupBy('a.dosen_id', 'a.matkul_id', 'b.nama_matkul', 'c.nama_dosen', 'c.nip');

        if ($id !== null && $id !== 'null' && ($dosen === null || $dosen === 'null')) {
            $query->where('a.matkul_id', $id);
        } elseif ($id !== null && $dosen !== null && $dosen !== 'null') {
            $query->where('a.dosen_id', $dosen);
        }
        $this->batasiMilikDosen($request, $query, 'a.dosen_id');

        // Query ber-GROUP BY: urutkan dengan ekspresi agregat (wajib di mode ONLY_FULL_GROUP_BY)
        return $this->dataTables->make($request, $query, [
            'id_soal' => 'MAX(a.id_soal)',
            'soal' => 'MAX(a.soal)',
            'created_on' => 'MAX(a.created_on)',
            'updated_on' => 'MAX(a.updated_on)',
            'nama_matkul' => 'b.nama_matkul',
            'nama_dosen' => 'c.nama_dosen',
            'nip' => 'c.nip',
        ], [], [
            'b.nama_matkul',
            'c.nama_dosen',
            'c.nip',
        ], true);
    }

    public function detailSoal(Request $request, ?string $id = null, ?string $dosen = null): JsonResponse
    {
        $query = DB::table('tb_soal as a')
            ->select(
                'a.id_soal',
                'a.bab',
                'a.soal',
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
        $this->batasiMilikDosen($request, $query, 'a.dosen_id');

        return $this->dataTables->make($request, $query, [
            'id_soal' => 'a.id_soal',
            'bab' => 'a.bab',
            'soal' => 'a.soal',
            'created_on' => 'a.created_on',
            'updated_on' => 'a.updated_on',
            'nama_matkul' => 'b.nama_matkul',
            'nama_dosen' => 'c.nama_dosen',
        ]);
    }

    public function soalDetail(Request $request, string $idSoal): View
    {
        $user = $request->user();

        return view('soal.detailsoal', [
            'user' => $user,
            'judul' => 'Soal',
            'subjudul' => 'Detail Soal',
            'matkul' => $user->isAdmin()
                ? $this->getMatkulDosen($idSoal)
                : $this->getMatkulDosen($user->username),
        ]);
    }

    public function uploadGambar(Request $request, ?array $hasil = null): View
    {
        return view('soal.uploadgambar', [
            'user' => $request->user(),
            'judul' => 'Soal',
            'subjudul' => 'Upload Gambar Soal dan Jawaban',
            'hasil' => is_array($hasil) ? $hasil : null,
        ]);
    }

    public function uploadImage(Request $request): View
    {
        $allowedExt = ['jpeg', 'jpg', 'png', 'gif', 'bmp', 'mpeg', 'mpg', 'mpeg3', 'mp3', 'wav', 'wave', 'mp4'];
        $destDir = public_path('uploads/bank_soal');
        if (! is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }

        $hasil = [];
        foreach ($request->allFiles() as $field => $file) {
            if (! str_starts_with((string) $field, 'filefoto') || ! $file) {
                continue;
            }

            $originalName = $file->getClientOriginalName();
            $ext = strtolower($file->getClientOriginalExtension());

            if (! in_array($ext, $allowedExt, true)) {
                $hasil[] = [
                    'asal' => $originalName,
                    'nama' => '',
                    'error' => 'Format file tidak didukung: .' . $ext,
                ];
                continue;
            }

            $baseName = pathinfo($originalName, PATHINFO_FILENAME);
            $safeBase = preg_replace('/\s+/', '_', trim($baseName)) ?: 'file';
            $targetName = $safeBase . '.' . $ext;
            $counter = 1;
            while (is_file($destDir . DIRECTORY_SEPARATOR . $targetName)) {
                $targetName = $safeBase . '_' . $counter . '.' . $ext;
                $counter++;
            }

            try {
                $file->move($destDir, $targetName);
                $hasil[] = ['asal' => $originalName, 'nama' => $targetName, 'error' => ''];
            } catch (Throwable $e) {
                $hasil[] = ['asal' => $originalName, 'nama' => '', 'error' => $e->getMessage()];
            }
        }

        return $this->uploadGambar($request, $hasil);
    }

    public function save(SaveSoalRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $method = $validated['method'];
        $destDir = public_path('uploads/bank_soal');
        if (! is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }

        $data = [
            'soal' => $request->input('soal'),
            'jawaban' => $validated['jawaban'],
            'bobot' => $validated['bobot'],
            'bab' => normalisasi_bab($request->input('bab')),
        ];

        $abjad = ['a', 'b', 'c', 'd', 'e'];
        foreach ($abjad as $abj) {
            $data['opsi_' . $abj] = $request->input('jawaban_' . $abj);
        }

        $existingSoal = $method === 'edit'
            ? Soal::findOrFail((int) $request->input('id_soal'))
            : null;
        if ($existingSoal) {
            $this->wajibMilikDosen($request, $existingSoal);
        }

        if ($request->hasFile('file_soal')) {
            $file = $request->file('file_soal');
            if ($existingSoal && ! empty($existingSoal->file) && $existingSoal->file !== '0') {
                $oldPath = $destDir . DIRECTORY_SEPARATOR . $existingSoal->file;
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }
            $mimeType = $file->getMimeType() ?: '';
            $fileName = $file->hashName();
            $file->move($destDir, $fileName);
            $data['file'] = $fileName;
            $data['tipe_file'] = $mimeType;
        }

        foreach ($abjad as $abj) {
            $fileField = 'file_' . $abj;
            if ($request->hasFile($fileField)) {
                $file = $request->file($fileField);
                if ($existingSoal && ! empty($existingSoal->{$fileField}) && $existingSoal->{$fileField} !== '0') {
                    $oldPath = $destDir . DIRECTORY_SEPARATOR . $existingSoal->{$fileField};
                    if (is_file($oldPath)) {
                        @unlink($oldPath);
                    }
                }
                $fileName = $file->hashName();
                $file->move($destDir, $fileName);
                $data[$fileField] = $fileName;
            }
        }

        if ($request->user()->isAdmin()) {
            $pecah = explode(':', (string) $validated['dosen_id']);
            $data['dosen_id'] = (int) $pecah[0];
            $data['matkul_id'] = (int) end($pecah);
        } else {
            // Dosen hanya bisa menyimpan soal atas namanya sendiri
            $dosen = $this->wajibDosenLogin($request);
            $data['dosen_id'] = $dosen->id_dosen;
            $data['matkul_id'] = $dosen->matkul_id;
        }

        if ($method === 'add') {
            $data['created_on'] = time();
            $data['updated_on'] = time();
            Soal::create($data);
        } else {
            $data['updated_on'] = time();
            $existingSoal?->update($data);
        }

        return redirect()->route('soal.index');
    }

    public function delete(Request $request): JsonResponse
    {
        $checked = $request->input('checked', []);
        if (! is_array($checked) || $checked === []) {
            return response()->json(['status' => false]);
        }

        $path = public_path('uploads/bank_soal') . DIRECTORY_SEPARATOR;
        $abjad = ['a', 'b', 'c', 'd', 'e'];
        $soals = $this->batasiMilikDosen($request, Soal::whereIn('id_soal', $checked))->get();

        foreach ($soals as $soal) {
            if (! empty($soal->file) && is_file($path . $soal->file)) {
                @unlink($path . $soal->file);
            }
            foreach ($abjad as $abj) {
                $fileOpsi = 'file_' . $abj;
                if (! empty($soal->{$fileOpsi}) && is_file($path . $soal->{$fileOpsi})) {
                    @unlink($path . $soal->{$fileOpsi});
                }
            }
        }

        $deleted = Soal::whereIn('id_soal', $soals->pluck('id_soal'))->delete();

        return response()->json([
            'status' => $deleted > 0,
            'total' => $deleted,
        ]);
    }

    public function import(Request $request, ?array $importData = null, array $pesan = []): View
    {
        $user = $request->user();

        $data = [
            'user' => $user,
            'judul' => 'Soal',
            'subjudul' => 'Import Soal',
            'pesan' => $pesan,
            'dosen' => $user->isAdmin()
                ? $this->getAllDosen()
                : Dosen::where('nip', $user->username)->get(),
        ];

        if ($importData !== null) {
            $data['import'] = $importData;
        }

        return view('soal.import', $data);
    }

    public function preview(Request $request): View
    {
        $folderInduk = public_path('uploads/import/tmp') . DIRECTORY_SEPARATOR;
        if (! is_dir($folderInduk)) {
            mkdir($folderInduk, 0755, true);
        }
        $this->importService->bersihkanStagingImport($folderInduk);

        $token = bin2hex(random_bytes(8));
        $staging = $folderInduk . $token . DIRECTORY_SEPARATOR;
        mkdir($staging, 0755, true);

        if (! $request->hasFile('upload_file') || ! $request->file('upload_file')->isValid()) {
            $this->importService->hapusFolder($staging);

            return $this->import($request, null, ['error' => ['File unggahan tidak valid atau tidak ditemukan.']]);
        }

        $uploaded = $request->file('upload_file');
        $ext = strtolower($uploaded->getClientOriginalExtension());
        if (! in_array($ext, ['xls', 'xlsx', 'csv', 'zip'], true)) {
            $this->importService->hapusFolder($staging);

            return $this->import($request, null, ['error' => ['Format file harus .xls, .xlsx, .csv, atau .zip.']]);
        }

        $fileName = 'unggahan.' . $ext;
        $uploaded->move($staging, $fileName);
        $file = $staging . $fileName;

        $media = [];
        $peringatan = [];
        $isZip = $ext === 'zip';

        if ($isZip) {
            $zip = $this->importService->ekstrakZipImport($file, $staging);
            @unlink($file);
            $excel = $zip['excel'];
            $media = $zip['media'];
            $peringatan = $zip['error'];
        } else {
            $excel = $file;
        }

        try {
            if ($excel === null) {
                throw new RuntimeException(implode(' ', $peringatan));
            }
            $sheet = $this->importService->bukaSpreadsheet($excel);
            $rows = $this->importService->bacaBarisExcel(
                $sheet,
                $this->importService->tambahKolomBerjudul($sheet, self::KOLOM_IMPORT, 'bab', ['bab', 'kategori'])
            );
        } catch (Throwable $e) {
            $this->importService->hapusFolder($staging);

            return $this->import($request, null, ['error' => ['File tidak bisa dibaca. ' . $e->getMessage()]]);
        }

        @unlink($excel);

        $dipakai = [];
        $bankSoalDir = public_path('uploads/bank_soal') . DIRECTORY_SEPARATOR;

        foreach ($rows as &$row) {
            $row['error'] = [];
            $row['jawaban'] = strtoupper((string) ($row['jawaban'] ?? ''));
            if (! in_array($row['jawaban'], ['A', 'B', 'C', 'D', 'E'], true)) {
                $row['error'][] = 'Jawaban harus salah satu dari A, B, C, D, E.';
            }
            if ($row['soal'] === null && $row['file'] === '') {
                $row['error'][] = 'Soal kosong.';
            }

            foreach (self::KOLOM_FILE as $f) {
                $nama = (string) ($row[$f] ?? '');
                if ($nama === '') {
                    continue;
                }
                $kunci = strtolower(basename(str_replace('\\', '/', $nama)));
                if (isset($media[$kunci])) {
                    $row[$f] = $media[$kunci];
                    $dipakai[$media[$kunci]] = true;
                } elseif (is_file($bankSoalDir . basename($nama))) {
                    $row[$f] = basename($nama);
                } else {
                    $row['error'][] = 'File "' . $nama . '" tidak ditemukan' . ($isZip
                        ? ' di dalam ZIP. Pastikan nama file sama persis dan filenya ikut dimasukkan ke ZIP.'
                        : ' di server. Unggah lewat menu Gambar, atau import sebagai ZIP bersama gambarnya.');
                }
            }
            $row['tipe_file'] = $this->importService->tipeMedia((string) $row['file']);
        }
        unset($row);

        foreach ($media as $namaBaru) {
            if (! isset($dipakai[$namaBaru])) {
                @unlink($staging . $namaBaru);
            }
        }

        $request->session()->put('import_soal', [
            'token' => $token,
            'files' => array_keys($dipakai),
        ]);

        return $this->import($request, $rows, [
            'peringatan' => $peringatan,
            'staging' => 'uploads/import/tmp/' . $token . '/',
            'staging_files' => $dipakai,
        ]);
    }

    public function doImport(Request $request): RedirectResponse
    {
        $input = json_decode((string) $request->input('data'));
        if (empty($input) || ! is_array($input)) {
            return redirect()->route('soal.import');
        }

        $sesi = $request->session()->get('import_soal');
        $staging = $sesi ? public_path('uploads/import/tmp/' . $sesi['token']) . DIRECTORY_SEPARATOR : null;
        $bolehPindah = $sesi ? array_flip($sesi['files'] ?? []) : [];
        $bankSoalDir = public_path('uploads/bank_soal') . DIRECTORY_SEPARATOR;
        if (! is_dir($bankSoalDir)) {
            mkdir($bankSoalDir, 0755, true);
        }

        // Dosen hanya bisa mengimpor soal atas namanya sendiri; admin mengikuti kolom di file
        $dosenLogin = $request->user()->isAdmin() ? null : $this->wajibDosenLogin($request);

        $data = [];
        $now = time();
        foreach ($input as $d) {
            $row = [
                'dosen_id' => $dosenLogin->id_dosen ?? $d->dosen_id,
                'matkul_id' => $dosenLogin->matkul_id ?? $d->matkul_id,
                'bab' => normalisasi_bab($d->bab ?? null),
                'bobot' => $d->bobot,
                'soal' => $d->soal,
                'opsi_a' => $d->opsi_a,
                'opsi_b' => $d->opsi_b,
                'opsi_c' => $d->opsi_c,
                'opsi_d' => $d->opsi_d,
                'opsi_e' => $d->opsi_e,
                'jawaban' => strtoupper((string) $d->jawaban),
                'created_on' => $now,
                'updated_on' => $now,
            ];

            foreach (self::KOLOM_FILE as $f) {
                $nama = isset($d->{$f}) ? basename((string) $d->{$f}) : '';
                if ($nama !== '' && $staging !== null && isset($bolehPindah[$nama]) && is_file($staging . $nama)) {
                    @rename($staging . $nama, $bankSoalDir . $nama);
                }
                $row[$f] = $nama;
            }
            $row['tipe_file'] = $this->importService->tipeMedia($row['file']);
            $data[] = $row;
        }

        $saved = Soal::insert($data);

        if ($staging !== null) {
            $this->importService->hapusFolder($staging);
        }
        $request->session()->forget('import_soal');

        return $saved
            ? redirect()->route('soal.index')
            : redirect()->route('soal.import');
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
