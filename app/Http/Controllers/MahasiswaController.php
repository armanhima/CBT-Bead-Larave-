<?php

namespace App\Http\Controllers;

use App\Http\Requests\Master\SaveMahasiswaRequest;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\Mahasiswa;
use App\Models\User;
use App\Services\AuthService;
use App\Services\DataTableService;
use App\Services\ImportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MahasiswaController extends Controller
{
    public function __construct(
        protected DataTableService $dataTables,
        protected AuthService $authService,
        protected ImportService $importService,
    ) {
    }

    public function index(Request $request): View
    {
        return view('master.mahasiswa.data', [
            'user' => $request->user(),
            'judul' => 'Siswa',
            'subjudul' => 'Siswa',
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $query = DB::table('mahasiswa as a')
            ->select(
                'a.id_mahasiswa',
                'a.nama',
                'a.nim',
                'a.email',
                'b.nama_kelas',
                'c.nama_jurusan',
                DB::raw('(SELECT COUNT(id) FROM users WHERE username = a.nim) AS ada')
            )
            ->join('kelas as b', 'a.kelas_id', '=', 'b.id_kelas')
            ->join('jurusan as c', 'b.jurusan_id', '=', 'c.id_jurusan');

        return $this->dataTables->make($request, $query, [
            'id_mahasiswa' => 'a.id_mahasiswa',
            'nim' => 'a.nim',
            'nama' => 'a.nama',
            'email' => 'a.email',
            'nama_kelas' => 'b.nama_kelas',
            'nama_jurusan' => 'c.nama_jurusan',
        ]);
    }

    public function add(Request $request): View
    {
        return view('master.mahasiswa.add', [
            'user' => $request->user(),
            'judul' => 'Siswa',
            'subjudul' => 'Tambah Data Siswa',
        ]);
    }

    public function edit(Request $request, int $id): View
    {
        $mhs = DB::table('mahasiswa')
            ->join('kelas', 'mahasiswa.kelas_id', '=', 'kelas.id_kelas')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id_jurusan')
            ->where('mahasiswa.id_mahasiswa', $id)
            ->first();

        abort_if(! $mhs, 404);

        $jurusan = DB::table('kelas')
            ->select('jurusan.id_jurusan', 'jurusan.nama_jurusan')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id_jurusan')
            ->groupBy('jurusan.id_jurusan', 'jurusan.nama_jurusan')
            ->orderBy('jurusan.nama_jurusan', 'asc')
            ->get();

        return view('master.mahasiswa.edit', [
            'user' => $request->user(),
            'judul' => 'Siswa',
            'subjudul' => 'Edit Data Siswa',
            'jurusan' => $jurusan,
            'kelas' => Kelas::where('jurusan_id', $mhs->jurusan_id)->get(),
            'mahasiswa' => $mhs,
        ]);
    }

    public function save(SaveMahasiswaRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $payload = [
            'nim' => $validated['nim'],
            'email' => $validated['email'],
            'nama' => $validated['nama'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'kelas_id' => $validated['kelas'],
        ];

        if ($validated['method'] === 'add') {
            $action = (bool) Mahasiswa::create($payload);
        } else {
            $mhs = Mahasiswa::findOrFail($validated['id_mahasiswa']);
            $action = $mhs->update($payload);
        }

        return response()->json(['status' => $action]);
    }

    public function delete(Request $request): JsonResponse
    {
        $chk = $request->input('checked', []);
        if (empty($chk) || ! is_array($chk)) {
            return response()->json(['status' => false]);
        }

        $deleted = Mahasiswa::whereIn('id_mahasiswa', $chk)->delete();

        return response()->json(['status' => true, 'total' => $deleted]);
    }

    public function createUser(Request $request): JsonResponse
    {
        $mhs = Mahasiswa::find((int) $request->input('id'));
        if (! $mhs) {
            return response()->json(['status' => false, 'msg' => 'Data siswa tidak ditemukan.']);
        }

        return response()->json($this->buatAkun($mhs, (string) $request->ip()));
    }

    /**
     * Membuat akun untuk semua siswa yang belum punya akun.
     */
    public function buatSemuaAkun(Request $request): JsonResponse
    {
        set_time_limit(0);

        $sudahAda = User::pluck('username')->flip();
        $dibuat = 0;
        $gagal = [];

        foreach (Mahasiswa::cursor() as $mhs) {
            if ($sudahAda->has($mhs->nim)) {
                continue;
            }
            $hasil = $this->buatAkun($mhs, (string) $request->ip());
            if ($hasil['status']) {
                $dibuat++;
            } else {
                $gagal[] = $mhs->nim . ': ' . $hasil['msg'];
            }
        }

        return response()->json([
            'status' => true,
            'msg' => $dibuat . ' akun dibuat.' . ($gagal ? ' Gagal: ' . implode('; ', $gagal) : ''),
        ]);
    }

    /**
     * Membuat akun login siswa. Password = NIS (sesuai pola yang dipakai sekolah).
     *
     * @return array{status: bool, msg: string}
     */
    private function buatAkun(Mahasiswa $mhs, string $ip): array
    {
        $nama = explode(' ', trim($mhs->nama));

        $result = $this->authService->createUserForMember(
            $mhs->nim,
            $mhs->nim,
            $mhs->email,
            $nama[0],
            end($nama),
            'mahasiswa',
            $ip,
        );

        if ($result['status']) {
            $result['msg'] = 'User berhasil dibuat. NIS digunakan sebagai password pada saat login.';
        }

        return $result;
    }

    public function import(Request $request, ?array $importData = null): View
    {
        $kelas = DB::table('kelas')
            ->select('id_kelas', 'nama_kelas', 'nama_jurusan')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id_jurusan')
            ->orderBy('nama_kelas')
            ->get();

        return view('master.mahasiswa.import', [
            'user' => $request->user(),
            'judul' => 'Siswa',
            'subjudul' => 'Import Data Siswa',
            'kelas' => $kelas,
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
                'nim' => $sheetData[$i][0] ?? null,
                'nama' => $sheetData[$i][1] ?? null,
                'email' => $sheetData[$i][2] ?? null,
                'jenis_kelamin' => $sheetData[$i][3] ?? null,
                'kelas_id' => $sheetData[$i][4] ?? null,
            ];
        }

        return $this->import($request, $data);
    }

    public function doImport(Request $request): RedirectResponse
    {
        $input = json_decode((string) $request->input('data', '[]'));
        if (! is_array($input) || empty($input)) {
            return redirect()->route('mahasiswa.import');
        }

        $rows = [];
        foreach ($input as $d) {
            $rows[] = [
                'nim' => $d->nim,
                'nama' => $d->nama,
                'email' => $d->email,
                'jenis_kelamin' => $d->jenis_kelamin,
                'kelas_id' => $d->kelas_id,
            ];
        }

        Mahasiswa::insert($rows);

        return redirect()->route('mahasiswa.index');
    }

    public function naikKelas(Request $request): View
    {
        return view('master.mahasiswa.naikkelas', [
            'user' => $request->user(),
            'judul' => 'Siswa',
            'subjudul' => 'Siswa',
        ]);
    }
}
