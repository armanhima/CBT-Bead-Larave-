<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\MilikDosen;
use App\Http\Requests\Ujian\SaveUjianEssayRequest;
use App\Models\Dosen;
use App\Models\HasilUjianEssay;
use App\Models\Mahasiswa;
use App\Models\SoalEssay;
use App\Models\UjianEssay;
use App\Services\DataTableService;
use App\Services\PengawasanUjian;
use App\Services\UjianService;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UjianEssayController extends Controller
{
    use MilikDosen;

    public function __construct(
        protected DataTableService $dataTables,
        protected UjianService $ujianService,
        protected PengawasanUjian $pengawasan,
    ) {}

    public function master(Request $request): View
    {
        $user = $request->user();

        return view('ujianessay.data', [
            'user' => $user,
            'judul' => 'Ujian Essay',
            'subjudul' => 'Data Ujian Essay',
            'dosen' => Dosen::where('nip', $user->username)->first(),
        ]);
    }

    public function json(Request $request, ?int $id = null): JsonResponse
    {
        $query = DB::table('m_ujian_essay as a')
            ->select(
                'a.id_ujian_essay',
                'a.token_essay',
                'a.nama_ujian_essay',
                'b.nama_matkul',
                'a.jumlah_soal_essay',
                DB::raw('CONCAT(a.tgl_mulai_essay, " <br/> (", a.waktu_essay, " Menit)") as waktu'),
                'a.jenis_essay'
            )
            ->join('matkul as b', 'a.matkul_id', '=', 'b.id_matkul');

        if ($id !== null) {
            $query->where('a.dosen_id', $id);
        }
        $this->batasiMilikDosen($request, $query, 'a.dosen_id');

        return $this->dataTables->make($request, $query, [
            'id_ujian_essay' => 'a.id_ujian_essay',
            'token_essay' => 'a.token_essay',
            'nama_ujian_essay' => 'a.nama_ujian_essay',
            'nama_matkul' => 'b.nama_matkul',
            'jumlah_soal_essay' => 'a.jumlah_soal_essay',
            'waktu' => 'a.tgl_mulai_essay',
            'jenis_essay' => 'a.jenis_essay',
        ]);
    }

    public function add(Request $request): View
    {
        $user = $request->user();

        return view('ujianessay.add', [
            'user' => $user,
            'judul' => 'Ujian essay',
            'subjudul' => 'Tambah ujian esai',
            'matkul' => $this->getMatkulDosen($user->username),
            'dosen' => Dosen::where('nip', $user->username)->first(),
        ]);
    }

    public function edit(Request $request, int $id): View
    {
        $this->wajibMilikDosen($request, UjianEssay::find($id));
        $user = $request->user();

        return view('ujianessay.edit', [
            'user' => $user,
            'judul' => 'Ujian Essay',
            'subjudul' => 'Edit Ujian Essay',
            'matkul' => $this->getMatkulDosen($user->username),
            'dosen' => Dosen::where('nip', $user->username)->first(),
            'ujian' => $this->getUjianById($id),
        ]);
    }

    public function save(SaveUjianEssayRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $method = $validated['method'];

        $input = [
            'nama_ujian_essay' => $validated['nama_ujian'],
            'jumlah_soal_essay' => (int) $validated['jumlah_soal'],
            'tgl_mulai_essay' => date('Y-m-d H:i:s', strtotime($validated['tgl_mulai'])),
            'tgl_akhir_essay' => date('Y-m-d H:i:s', strtotime($validated['tgl_selesai'])),
            'waktu_essay' => (int) $validated['waktu'],
            'jenis_essay' => $validated['jenis'],
        ];

        if ($method === 'add') {
            // Ujian selalu dibuat atas nama dosen yang login
            $dosen = $this->wajibDosenLogin($request);
            $input['dosen_id'] = $dosen->id_dosen;
            $input['matkul_id'] = $dosen->matkul_id;
            $input['token_essay'] = strtoupper(Str::random(5));
            $action = (bool) UjianEssay::create($input);
        } else {
            $ujian = UjianEssay::findOrFail((int) $request->input('id_ujian_essay'));
            $this->wajibMilikDosen($request, $ujian);
            $action = $ujian->update($input);
        }

        return response()->json(['status' => $action]);
    }

    public function delete(Request $request): JsonResponse
    {
        $checked = $request->input('checked', []);
        if (! is_array($checked) || $checked === []) {
            return response()->json(['status' => false]);
        }

        $deleted = $this->batasiMilikDosen($request, UjianEssay::whereIn('id_ujian_essay', $checked))->delete();

        return response()->json([
            'status' => $deleted > 0,
            'total' => $deleted,
        ]);
    }

    public function refreshToken(Request $request, int $id): JsonResponse
    {
        $ujian = UjianEssay::find($id);
        $dosen = Dosen::where('nip', $request->user()->username)->first();
        if (! $ujian || ! $dosen || (int) $ujian->dosen_id !== (int) $dosen->id_dosen) {
            return response()->json(['status' => false, 'msg' => 'Ujian ini bukan milik Anda']);
        }

        $token = strtoupper(Str::random(5));
        $updated = UjianEssay::where('id_ujian_essay', $id)->update(['token_essay' => $token]);

        return response()->json([
            'token_essay' => $token,
            'status' => (bool) $updated,
        ]);
    }

    public function list(Request $request): View
    {
        $user = $request->user();
        $mhs = $this->getMahasiswa($user->username);

        $search = $request->query('q');
        $search = is_string($search) ? mb_substr(trim($search), 0, 100) : '';
        $sortColumns = [
            'nama' => 'a.nama_ujian_essay',
            'jadwal' => 'a.tgl_mulai_essay',
            'pelajaran' => 'b.nama_matkul',
            'guru' => 'e.nama_dosen',
            'jumlah' => 'a.jumlah_soal_essay',
        ];
        $sort = $request->query('sort');
        $sort = is_string($sort) && isset($sortColumns[$sort]) ? $sort : 'nama';
        $direction = $request->query('arah') === 'desc' ? 'desc' : 'asc';
        $perPage = $request->integer('per_halaman', 10);
        $perPage = in_array($perPage, [10, 25, 50, 100], true) ? $perPage : 10;
        $ujian = null;

        if ($mhs) {
            $query = $this->studentListQuery($mhs);
            if ($search !== '') {
                $query->where(function (Builder $query) use ($search): void {
                    $query->whereLike('a.nama_ujian_essay', '%'.$search.'%')
                        ->orWhereLike('b.nama_matkul', '%'.$search.'%')
                        ->orWhereLike('e.nama_dosen', '%'.$search.'%');
                });
            }
            $ujian = $query->orderBy($sortColumns[$sort], $direction)
                ->orderBy('a.id_ujian_essay')
                ->simplePaginate($perPage)
                ->appends(['q' => $search, 'sort' => $sort, 'arah' => $direction, 'per_halaman' => $perPage]);
        }

        return view('ujianessay.list', [
            'user' => $user,
            'judul' => 'Ujian esai',
            'mhs' => $mhs,
            'ujian' => $ujian,
            'search' => $search,
            'sort' => $sort,
            'direction' => $direction,
            'perPage' => $perPage,
        ]);
    }

    public function listJson(Request $request): JsonResponse
    {
        $mhs = $this->getMahasiswa($request->user()->username);
        if (! $mhs) {
            return response()->json(['data' => [], 'recordsTotal' => 0, 'recordsFiltered' => 0, 'draw' => (int) $request->input('draw', 0)]);
        }

        $query = $this->studentListQuery($mhs);

        return $this->dataTables->make($request, $query, [
            'id_ujian_essay' => 'a.id_ujian_essay',
            'nama_dosen' => 'e.nama_dosen',
            'nama_kelas' => 'd.nama_kelas',
            'nama_ujian_essay' => 'a.nama_ujian_essay',
            'nama_matkul' => 'b.nama_matkul',
            'jumlah_soal_essay' => 'a.jumlah_soal_essay',
            'waktu' => 'a.tgl_mulai_essay',
        ]);
    }

    private function studentListQuery(object $mhs): Builder
    {
        $mhsId = (int) $mhs->id_mahasiswa;

        return DB::table('m_ujian_essay as a')
            ->select(
                'a.id_ujian_essay',
                'e.nama_dosen',
                'd.nama_kelas',
                'a.nama_ujian_essay',
                'a.tgl_mulai_essay as mulai',
                'a.waktu_essay as durasi',
                'b.nama_matkul',
                'a.jumlah_soal_essay',
                DB::raw("CONCAT(a.tgl_mulai_essay, ' <br/> (', a.waktu_essay, ' Menit)') as waktu"),
                DB::raw("(SELECT COUNT(id) FROM h_ujian_essay h WHERE h.mahasiswa_id = {$mhsId} AND h.ujian_id_essay = a.id_ujian_essay) AS ada"),
                DB::raw("(SELECT COUNT(id) FROM h_ujian_essay h WHERE h.mahasiswa_id = {$mhsId} AND h.ujian_id_essay = a.id_ujian_essay AND h.status = 'Y' AND h.tgl_selesai > '".date('Y-m-d H:i:s')."') AS bisa_lanjut")
            )
            ->join('matkul as b', 'a.matkul_id', '=', 'b.id_matkul')
            ->join('kelas_dosen as c', 'a.dosen_id', '=', 'c.dosen_id')
            ->join('kelas as d', 'c.kelas_id', '=', 'd.id_kelas')
            ->join('dosen as e', 'e.id_dosen', '=', 'c.dosen_id')
            ->where('d.id_kelas', $mhs->kelas_id);
    }

    public function token(Request $request, int $id): View
    {
        $user = $request->user();
        $mhs = $this->getMahasiswa($user->username);
        $this->wajibUjianKelas($mhs, $id);

        // Kunci lembar soal tidak ditulis di halaman ini; baru diberikan oleh cektoken bila token benar.
        return view('ujianessay.token', [
            'user' => $user,
            'judul' => 'Ujian Essay',
            'subjudul' => 'Token Ujian Essay',
            'mhs' => $mhs,
            'ujian' => $this->getUjianById($id),
        ]);
    }

    public function cektoken(Request $request): JsonResponse
    {
        $id = (int) $request->input('id_ujian');
        $token = (string) $request->input('token');
        $this->wajibUjianKelas($this->getMahasiswa($request->user()->username), $id);
        $ujian = UjianEssay::findOrFail($id);

        if (time() < strtotime($ujian->tgl_mulai_essay) || time() > strtotime($ujian->tgl_akhir_essay)) {
            return response()->json(['status' => false, 'msg' => 'Di luar jadwal ujian.']);
        }
        if (! hash_equals((string) $ujian->token_essay, $token)) {
            return response()->json(['status' => false, 'msg' => 'Token Salah']);
        }

        $request->session()->put("essay_token_verified_{$id}", time());

        return response()->json([
            'status' => true,
            'key' => urlencode(Crypt::encryptString((string) $id)),
        ]);
    }

    /**
     * Ujian harus ada dan ditujukan untuk kelas siswa yang login.
     */
    private function wajibUjianKelas(?object $mhs, int $id): void
    {
        if (! $mhs || ! $this->ujianService->ujianEssayUntukKelas($id, (int) $mhs->kelas_id)) {
            abort(403, 'Ujian ini tidak tersedia untuk kelas Anda.');
        }
    }

    public function lanjutkanUjian(Request $request): RedirectResponse
    {
        $id = (string) (int) $request->query('key');

        return redirect()->route('ujianessay.sheet', ['key' => urlencode(Crypt::encryptString($id))]);
    }

    public function index(Request $request): Response|RedirectResponse
    {
        $key = (string) $request->query('key', '');
        if ($key === '') {
            return redirect()->route('ujianessay.list');
        }

        try {
            $id = (int) Crypt::decryptString(rawurldecode($key));
        } catch (DecryptException) {
            return redirect()->route('ujianessay.list');
        }

        $user = $request->user();
        $mhs = $this->getMahasiswa($user->username);
        $ujian = UjianEssay::find($id);

        if (! $mhs || ! $ujian) {
            return redirect()->route('ujianessay.list');
        }
        $this->wajibUjianKelas($mhs, $id);

        $kolomSoal = ['id_soal_essay', 'bab', 'essay_soal', 'file_essay', 'tipe_file_essay'];
        $sesi = $this->pengawasan->sidikSesi($request);

        $hUjian = HasilUjianEssay::where('ujian_id_essay', $id)
            ->where('mahasiswa_id', $mhs->id_mahasiswa)
            ->first();

        if (! $hUjian) {
            // Memulai ujian baru wajib sudah lolos token
            if (! $request->session()->has("essay_token_verified_{$id}")) {
                return redirect()->route('ujianessay.token', ['id' => $id]);
            }
            $request->session()->forget("essay_token_verified_{$id}");
            if (time() < strtotime($ujian->tgl_mulai_essay) || time() > strtotime($ujian->tgl_akhir_essay)) {
                return redirect()->route('ujianessay.list')->with('error', 'Di luar jadwal ujian.');
            }

            $soalQuery = SoalEssay::query()
                ->select('id_soal_essay', 'bab')
                ->where('dosen_id', $ujian->dosen_id)
                ->where('matkul_id', $ujian->matkul_id);

            $soal = $ujian->jenis_essay === 'acak'
                ? $this->ujianService->pilihProporsionalPerBab($soalQuery->get(), (int) $ujian->jumlah_soal_essay)
                : $soalQuery->orderBy('id_soal_essay')->limit($ujian->jumlah_soal_essay)->get();

            $listIdSoal = $soal->pluck('id_soal_essay')->implode(',');
            $hUjian = DB::transaction(function () use ($id, $mhs, $listIdSoal, $ujian, $sesi): HasilUjianEssay {
                Mahasiswa::lockForUpdate()->findOrFail($mhs->id_mahasiswa);

                return HasilUjianEssay::firstOrCreate([
                    'ujian_id_essay' => $id,
                    'mahasiswa_id' => $mhs->id_mahasiswa,
                ], [
                    'list_soal_essay' => $listIdSoal,
                    'tgl_mulai' => date('Y-m-d H:i:s'),
                    'tgl_selesai' => date('Y-m-d H:i:s', strtotime("+{$ujian->waktu_essay} minute")),
                    'status' => 'Y',
                    'sesi_ujian' => $sesi,
                    'aktivitas_terakhir' => now(),
                ]);
            });
        }

        // Waktu habis: lembar soal tidak dibuka lagi
        if ($hUjian->status !== 'Y' || time() > strtotime($hUjian->tgl_selesai) + UjianService::TOLERANSI_DETIK) {
            return redirect()->route('ujianessay.list');
        }

        if (! $this->pengawasan->ikatSaatMembuka($hUjian, $sesi)) {
            return redirect()->route('sesi_ujian.pulihkan', ['jenis' => 'esai', 'id' => $hUjian->id]);
        }

        // Melanjutkan: tampilkan soal yang sudah dipilih untuk siswa ini, dengan urutan yang sama
        $idSoal = array_values(array_filter(explode(',', (string) $hUjian->list_soal_essay), fn ($v) => $v !== ''));
        $urutan = array_flip($idSoal);
        $soal = SoalEssay::query()
            ->select($kolomSoal)
            ->whereIn('id_soal_essay', $idSoal)
            ->get()
            ->sortBy(fn ($s) => $urutan[(string) $s->id_soal_essay] ?? PHP_INT_MAX)
            ->values();

        return response()->view('ujianessay.sheet', [
            'user' => $user,
            'mhs' => $mhs,
            'judul' => 'Ujian',
            'subjudul' => 'Lembar Ujian',
            'soal' => $soal,
            'ujian' => $ujian,
            'id_tes' => Crypt::encryptString((string) $hUjian->id),
            'tandaLembar' => $this->pengawasan->tandaLembar('esai', $hUjian),
            'sisa_detik' => max(0, strtotime($hUjian->tgl_selesai) - time()),
        ])->header('Cache-Control', 'no-store');
    }

    private function getMatkulDosen(string $nip): ?object
    {
        return DB::table('dosen')
            ->select('dosen.matkul_id', 'matkul.nama_matkul', 'dosen.id_dosen', 'dosen.nama_dosen')
            ->join('matkul', 'dosen.matkul_id', '=', 'matkul.id_matkul')
            ->where('dosen.nip', $nip)
            ->first();
    }

    private function getUjianById(int $id): ?object
    {
        return DB::table('m_ujian_essay as a')
            ->join('dosen as b', 'a.dosen_id', '=', 'b.id_dosen')
            ->join('matkul as c', 'a.matkul_id', '=', 'c.id_matkul')
            ->where('a.id_ujian_essay', $id)
            ->select('a.*', 'b.nama_dosen', 'c.nama_matkul')
            ->first();
    }

    private function getMahasiswa(string $nim): ?object
    {
        return DB::table('mahasiswa as a')
            ->join('kelas as b', 'a.kelas_id', '=', 'b.id_kelas')
            ->join('jurusan as c', 'b.jurusan_id', '=', 'c.id_jurusan')
            ->where('a.nim', $nim)
            ->select('a.*', 'b.nama_kelas', 'c.nama_jurusan')
            ->first();
    }
}
