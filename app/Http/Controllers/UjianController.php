<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\MilikDosen;
use App\Http\Requests\Ujian\SaveUjianRequest;
use App\Models\Dosen;
use App\Models\HasilUjian;
use App\Models\Soal;
use App\Models\Ujian;
use App\Services\DataTableService;
use App\Services\PengawasanUjian;
use App\Services\UjianService;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UjianController extends Controller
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

        return view('ujian.data', [
            'user' => $user,
            'judul' => 'Ujian',
            'subjudul' => 'Data Ujian',
            'dosen' => Dosen::where('nip', $user->username)->first(),
        ]);
    }

    public function json(Request $request, ?int $id = null): JsonResponse
    {
        $query = DB::table('m_ujian as a')
            ->select(
                'a.id_ujian',
                'a.status_ujian',
                'a.token',
                'a.nama_ujian',
                'b.nama_matkul',
                'a.status_curang',
                'a.status_essay',
                'a.jumlah_soal',
                DB::raw('CONCAT(a.tgl_mulai, " <br/> (", a.waktu, " Menit)") as waktu'),
                'a.jenis'
            )
            ->join('matkul as b', 'a.matkul_id', '=', 'b.id_matkul');

        if ($id !== null) {
            $query->where('a.dosen_id', $id);
        }
        $this->batasiMilikDosen($request, $query, 'a.dosen_id');

        return $this->dataTables->make($request, $query, [
            'id_ujian' => 'a.id_ujian',
            'status_ujian' => 'a.status_ujian',
            'token' => 'a.token',
            'nama_ujian' => 'a.nama_ujian',
            'nama_matkul' => 'b.nama_matkul',
            'status_curang' => 'a.status_curang',
            'status_essay' => 'a.status_essay',
            'jumlah_soal' => 'a.jumlah_soal',
            'waktu' => 'a.tgl_mulai',
            'jenis' => 'a.jenis',
        ]);
    }

    public function add(Request $request): View
    {
        $user = $request->user();

        return view('ujian.add', [
            'user' => $user,
            'judul' => 'Ujian',
            'subjudul' => 'Tambah Ujian',
            'matkul' => $this->getMatkulDosen($user->username),
            'dosen' => Dosen::where('nip', $user->username)->first(),
            'komposisi_bab' => $this->komposisiBab($request),
        ]);
    }

    public function edit(Request $request, int $id): View
    {
        $this->wajibMilikDosen($request, Ujian::find($id));
        $user = $request->user();

        return view('ujian.edit', [
            'user' => $user,
            'judul' => 'Ujian',
            'subjudul' => 'Edit Ujian',
            'matkul' => $this->getMatkulDosen($user->username),
            'dosen' => Dosen::where('nip', $user->username)->first(),
            'ujian' => $this->getUjianById($id),
            'komposisi_bab' => $this->komposisiBab($request),
        ]);
    }

    public function save(SaveUjianRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $method = $validated['method'];

        $input = [
            'nama_ujian' => $validated['nama_ujian'],
            'jumlah_soal' => (int) $validated['jumlah_soal'],
            'tgl_mulai' => date('Y-m-d H:i:s', strtotime($validated['tgl_mulai'])),
            'terlambat' => date('Y-m-d H:i:s', strtotime($validated['tgl_selesai'])),
            'waktu' => (int) $validated['waktu'],
            'jenis' => $validated['jenis'],
            'status_essay' => $request->input('status_essay', '0'),
            'status_curang' => $request->input('status_curang', '0'),
            'status_ujian' => $request->input('status_ujian', '1'),
        ];

        if ($method === 'add') {
            // Ujian selalu dibuat atas nama dosen yang login
            $dosen = $this->wajibDosenLogin($request);
            $input['dosen_id'] = $dosen->id_dosen;
            $input['matkul_id'] = $dosen->matkul_id;
            $input['token'] = strtoupper(Str::random(5));
            $action = (bool) Ujian::create($input);
        } else {
            $ujian = Ujian::findOrFail((int) $request->input('id_ujian'));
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

        $deleted = $this->batasiMilikDosen($request, Ujian::whereIn('id_ujian', $checked))->delete();

        return response()->json([
            'status' => $deleted > 0,
            'total' => $deleted,
        ]);
    }

    public function refreshToken(Request $request, int $id): JsonResponse
    {
        $ujian = Ujian::find($id);
        $dosen = Dosen::where('nip', $request->user()->username)->first();
        if (! $ujian || ! $dosen || (int) $ujian->dosen_id !== (int) $dosen->id_dosen) {
            return response()->json(['status' => false, 'msg' => 'Ujian ini bukan milik Anda']);
        }

        $token = strtoupper(Str::random(5));
        $updated = Ujian::where('id_ujian', $id)->update(['token' => $token]);

        return response()->json([
            'token' => $token,
            'status' => (bool) $updated,
        ]);
    }

    public function list(Request $request): View
    {
        $user = $request->user();
        $mhs = $this->getMahasiswa($user->username);
        if ($mhs) {
            $this->ujianService->finalisasiKedaluwarsa(['mahasiswa_id' => $mhs->id_mahasiswa]);
        }

        $search = $request->query('q');
        $search = is_string($search) ? mb_substr(trim($search), 0, 100) : '';
        $sortColumns = [
            'nama' => 'a.nama_ujian',
            'jadwal' => 'a.tgl_mulai',
            'pelajaran' => 'b.nama_matkul',
            'guru' => 'e.nama_dosen',
            'jumlah' => 'a.jumlah_soal',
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
                    $query->whereLike('a.nama_ujian', '%'.$search.'%')
                        ->orWhereLike('b.nama_matkul', '%'.$search.'%')
                        ->orWhereLike('e.nama_dosen', '%'.$search.'%');
                });
            }
            $ujian = $query->orderBy($sortColumns[$sort], $direction)
                ->orderBy('a.id_ujian')
                ->simplePaginate($perPage)
                ->appends(['q' => $search, 'sort' => $sort, 'arah' => $direction, 'per_halaman' => $perPage]);
        }

        return view('ujian.list', [
            'user' => $user,
            'judul' => 'Ujian',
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

        $this->ujianService->finalisasiKedaluwarsa(['mahasiswa_id' => $mhs->id_mahasiswa]);

        $query = $this->studentListQuery($mhs);

        return $this->dataTables->make($request, $query, [
            'id_ujian' => 'a.id_ujian',
            'nama_dosen' => 'e.nama_dosen',
            'nama_kelas' => 'd.nama_kelas',
            'nama_ujian' => 'a.nama_ujian',
            'nama_matkul' => 'b.nama_matkul',
            'jumlah_soal' => 'a.jumlah_soal',
            'waktu' => 'a.tgl_mulai',
        ]);
    }

    private function studentListQuery(object $mhs): Builder
    {
        $mhsId = (int) $mhs->id_mahasiswa;
        $sekarang = date('Y-m-d H:i:s');

        return DB::table('m_ujian as a')
            ->select(
                'a.id_ujian',
                'a.status_ujian',
                'e.nama_dosen',
                'd.nama_kelas',
                'a.nama_ujian',
                'a.tgl_mulai as mulai',
                'a.waktu as durasi',
                'b.nama_matkul',
                'a.status_curang',
                'a.jumlah_soal',
                DB::raw("CONCAT(a.tgl_mulai, ' <br/> (', a.waktu, ' Menit)') as waktu"),
                DB::raw('CASE WHEN h.id IS NULL THEN 0 ELSE 1 END AS ada'),
                'h.status as statusujian',
                'h.tgl_selesai as cektanggal',
            )
            ->selectRaw("CASE WHEN h.status = 'Y' AND h.tgl_selesai > ? THEN 1 ELSE 0 END AS bisa_lanjut", [$sekarang])
            ->leftJoin('h_ujian as h', function ($join) use ($mhsId): void {
                $join->on('h.ujian_id', '=', 'a.id_ujian')->where('h.mahasiswa_id', $mhsId);
            })
            ->join('matkul as b', 'a.matkul_id', '=', 'b.id_matkul')
            ->join('kelas_dosen as c', 'a.dosen_id', '=', 'c.dosen_id')
            ->join('kelas as d', 'c.kelas_id', '=', 'd.id_kelas')
            ->join('dosen as e', 'e.id_dosen', '=', 'c.dosen_id')
            ->where('d.id_kelas', $mhs->kelas_id)
            ->where('a.status_ujian', '1');
    }

    public function token(Request $request, int $id): View
    {
        $user = $request->user();
        $mhs = $this->getMahasiswa($user->username);
        $this->wajibUjianKelas($mhs, $id);

        // Kunci lembar soal tidak ditulis di halaman ini; baru diberikan oleh cekToken bila token benar.
        return view('ujian.token', [
            'user' => $user,
            'judul' => 'Ujian',
            'subjudul' => 'Token Ujian',
            'mhs' => $mhs,
            'ujian' => $this->getUjianById($id),
        ]);
    }

    /**
     * Memeriksa token. Bila benar, izin mulai dicatat di session dan kunci lembar soal
     * baru diberikan di sini.
     */
    public function cekToken(Request $request): JsonResponse
    {
        $id = (int) $request->input('id_ujian');
        $token = (string) $request->input('token');
        $this->wajibUjianKelas($this->getMahasiswa($request->user()->username), $id);
        $ujian = Ujian::findOrFail($id);

        $alasan = $this->ujianService->alasanTidakBisaMulai($ujian);
        if ($alasan !== null) {
            return response()->json(['status' => false, 'msg' => $alasan]);
        }
        if (! hash_equals((string) $ujian->token, $token)) {
            return response()->json(['status' => false, 'msg' => 'Token Salah']);
        }

        $request->session()->put("exam_token_verified_{$id}", time());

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
        if (! $mhs || ! $this->ujianService->ujianUntukKelas($id, (int) $mhs->kelas_id)) {
            abort(403, 'Ujian ini tidak tersedia untuk kelas Anda.');
        }
    }

    public function lanjutkanUjian(Request $request): RedirectResponse
    {
        $id = (string) (int) $request->query('key');
        $key = urlencode(Crypt::encryptString($id));

        return redirect()->route('ujian.sheet', ['key' => $key]);
    }

    public function index(Request $request): View|RedirectResponse
    {
        /** @var Ujian $ujian */
        $ujian = $request->attributes->get('current_ujian');
        /** @var object $mhs */
        $mhs = $request->attributes->get('current_mahasiswa');
        /** @var HasilUjian|null $hasil */
        $hasil = $request->attributes->get('current_hasil_ujian');
        $mulaiBaru = $hasil === null;
        $sesi = $this->pengawasan->sidikSesi($request);
        if (! $hasil) {
            $soal = $this->ujianService->getSoalForExam($ujian);
            $listIdSoal = $soal->pluck('id_soal')->implode(',');
            $listJwSoal = $soal->map(fn ($d) => $d->id_soal.'::N')->implode(',');

            $this->ujianService->buatHasilUjian([
                'ujian_id' => $ujian->id_ujian,
                'mahasiswa_id' => $mhs->id_mahasiswa,
                'list_soal' => $listIdSoal,
                'list_jawaban' => $listJwSoal,
                'jml_benar' => 0,
                'nilai' => 0,
                'nilai_bobot' => 0,
                'tgl_mulai' => date('Y-m-d H:i:s'),
                'tgl_selesai' => date('Y-m-d H:i:s', strtotime("+{$ujian->waktu} minute")),
                'status' => 'Y',
                'sesi_ujian' => $sesi,
                'aktivitas_terakhir' => now(),
            ]);

            $hasil = HasilUjian::where('ujian_id', $ujian->id_ujian)
                ->where('mahasiswa_id', $mhs->id_mahasiswa)
                ->first();
            if (! $hasil) {
                return redirect()->route('ujian.token', $ujian->id_ujian);
            }

            $request->session()->forget("exam_token_verified_{$ujian->id_ujian}");
            if ($hasil->status !== 'Y') {
                return redirect()->route('ujian.list');
            }
        }

        if (! $this->pengawasan->ikatSaatMembuka($hasil, $sesi)) {
            return redirect()->route('sesi_ujian.pulihkan', ['jenis' => 'pg', 'id' => $hasil->id]);
        }

        if (! $mulaiBaru && (string) $ujian->status_curang === '1') {
            $hasil->increment('jml_buka_ulang');
        }

        $urutSoal = array_filter(explode(',', (string) $hasil->list_jawaban), fn ($v) => $v !== '');
        $soalIds = [];
        $arrJawab = [];

        foreach ($urutSoal as $item) {
            $pc = explode(':', $item);
            $idx = $pc[0];
            $val = $pc[1] ?? '';
            $rg = $pc[2] ?? 'N';
            $soalIds[] = (int) $idx;
            $arrJawab[$idx] = ['j' => $val, 'r' => $rg];
        }

        $soalMap = Soal::whereIn('id_soal', $soalIds)->get()->keyBy('id_soal');
        $pertanyaan = collect($soalIds)->map(fn (int $id) => $soalMap->get($id))->filter();
        $esai = (string) $ujian->status_essay === '1'
            ? $this->ujianService->getSoalEssayForExam($ujian)
            : collect();

        return view('ujian.sheet', [
            'user' => $request->user(),
            'mhs' => $mhs,
            'judul' => 'Ujian',
            'subjudul' => 'Lembar Ujian',
            'soal' => $hasil,
            'nama_ujian' => $ujian->nama_ujian,
            'pertanyaan' => $pertanyaan,
            'arrJawab' => $arrJawab,
            'esai' => $esai,
            'opsi' => array_slice(['a', 'b', 'c', 'd', 'e'], 0, (int) config('cbt.jml_opsi', 5)),
            'draftKey' => hash_hmac('sha256', $hasil->id.':'.$hasil->tgl_mulai.($hasil->versi_sesi ? ':'.$hasil->versi_sesi : ''), (string) config('app.key')),
            'tandaLembar' => $this->pengawasan->tandaLembar('pg', $hasil),
            'telemetri' => (string) $ujian->status_curang === '1',
            'id_tes' => Crypt::encryptString((string) $hasil->id),
            'sisa_detik' => max(0, strtotime($hasil->tgl_selesai) - time()),
        ]);
    }

    public function simpanSatu(Request $request): JsonResponse
    {
        return $this->rekamJawaban($request, false);
    }

    public function simpanAkhir(Request $request): JsonResponse
    {
        return $this->rekamJawaban($request, true);
    }

    private function rekamJawaban(Request $request, bool $kumpulkan): JsonResponse
    {
        $validated = $request->validate([
            'tanda' => ['sometimes', 'string', 'size:64'],
            'perubahan' => ['sometimes', 'array'],
            'perubahan.*' => ['required', 'array:jawaban,ragu'],
            'perubahan.*.jawaban' => ['present', 'nullable', 'in:A,B,C,D,E'],
            'perubahan.*.ragu' => ['required', 'in:Y,N'],
        ]);

        $perubahan = $validated['perubahan'] ?? ($kumpulkan ? [] : $this->jawabanDariFormLama($request));
        $perubahan = array_filter($perubahan, fn ($id) => is_int($id) && $id > 0, ARRAY_FILTER_USE_KEY);

        $hasil = $this->ujianService->rekamJawaban(
            $request->attributes->getInt('current_tes_id'),
            $request->attributes->getInt('current_mahasiswa_id'),
            $perubahan,
            $kumpulkan,
            $this->pengawasan->sidikSesi($request),
            $validated['tanda'] ?? '',
        );

        return response()->json($hasil, isset($hasil['sesi_ditolak']) ? 409 : 200);
    }

    /** @return array<int, array{jawaban: string, ragu: string}> */
    private function jawabanDariFormLama(Request $request): array
    {
        $jawaban = [];
        $jumlahSoal = (int) $request->input('jml_soal', 0);
        foreach ($request->all() as $field => $id) {
            if (! preg_match('/^id_soal_([1-9]\\d*)$/D', (string) $field, $match) || (int) $match[1] >= $jumlahSoal) {
                continue;
            }
            if (filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
                continue;
            }

            $opsi = $request->input('opsi_'.$match[1]);
            $opsi = is_string($opsi) ? strtoupper($opsi) : '';
            $jawaban[(int) $id] = [
                'jawaban' => in_array($opsi, ['A', 'B', 'C', 'D', 'E'], true) ? $opsi : '',
                'ragu' => $request->input('rg_'.$match[1]) === 'Y' ? 'Y' : 'N',
            ];
        }

        return $jawaban;
    }

    public function akumulasikan(Request $request): JsonResponse
    {
        $tes = HasilUjian::find((int) $request->input('ujianid'));
        if (! $tes) {
            return response()->json(['status' => false, 'msg' => 'Data ujian tidak ditemukan']);
        }

        $user = $request->user();
        if (! $user->isAdmin()) {
            $dosen = Dosen::where('nip', $user->username)->first();
            $ujian = Ujian::find($tes->ujian_id);
            if (! $dosen || ! $ujian || (int) $ujian->dosen_id !== (int) $dosen->id_dosen) {
                return response()->json(['status' => false, 'msg' => 'Ujian ini bukan milik Anda']);
            }
        }

        if ($tes->status === 'Y' && ! $this->ujianService->waktuHabis($tes)) {
            return response()->json(['status' => false, 'msg' => 'Ujian peserta masih berlangsung']);
        }

        $dUpdate = $this->ujianService->selesaikanUjian((int) $tes->id);

        return response()->json([
            'status' => true,
            'data' => $dUpdate,
            'id' => $tes->id,
        ]);
    }

    /**
     * Banyak soal per bab di bank soal dosen login (untuk info di form ujian).
     *
     * @return array<string, int>
     */
    private function komposisiBab(Request $request): array
    {
        $dosen = $this->dosenLogin($request);
        if (! $dosen) {
            return [];
        }

        $hasil = [];
        Soal::where('dosen_id', $dosen->id_dosen)
            ->where('matkul_id', $dosen->matkul_id)
            ->pluck('bab')
            ->each(function ($bab) use (&$hasil) {
                $nama = normalisasi_bab($bab) ?? 'Tanpa bab';
                $kunci = mb_strtolower($nama);
                $hasil[$kunci] ??= ['nama' => $nama, 'jumlah' => 0];
                $hasil[$kunci]['jumlah']++;
            });

        ksort($hasil);

        return array_column($hasil, 'jumlah', 'nama');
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
        return DB::table('m_ujian as a')
            ->join('dosen as b', 'a.dosen_id', '=', 'b.id_dosen')
            ->join('matkul as c', 'a.matkul_id', '=', 'c.id_matkul')
            ->where('a.id_ujian', $id)
            ->select('a.*', 'b.nama_dosen', 'b.nip', 'c.nama_matkul')
            ->first();
    }

    private function getMahasiswa(string $nim): ?object
    {
        return DB::table('mahasiswa as a')
            ->join('kelas as b', 'a.kelas_id', '=', 'b.id_kelas')
            ->join('jurusan as c', 'b.jurusan_id', '=', 'c.id_jurusan')
            ->where('a.nim', $nim)
            ->select('a.*', 'b.nama_kelas', 'b.code_kelas', 'c.nama_jurusan')
            ->first();
    }
}
