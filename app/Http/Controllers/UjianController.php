<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\MilikDosen;
use App\Http\Requests\Ujian\SaveUjianRequest;
use App\Models\Dosen;
use App\Models\HasilUjian;
use App\Models\Mahasiswa;
use App\Models\Soal;
use App\Models\Ujian;
use App\Services\DataTableService;
use App\Services\UjianService;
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
    ) {
    }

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

        return view('ujian.list', [
            'user' => $user,
            'judul' => 'Ujian',
            'subjudul' => 'List Ujian',
            'mhs' => $this->getMahasiswa($user->username),
        ]);
    }

    public function listJson(Request $request): JsonResponse
    {
        $mhs = $this->getMahasiswa($request->user()->username);
        if (! $mhs) {
            return response()->json(['data' => [], 'recordsTotal' => 0, 'recordsFiltered' => 0, 'draw' => (int) $request->input('draw', 0)]);
        }

        $this->ujianService->finalisasiKedaluwarsa(['mahasiswa_id' => $mhs->id_mahasiswa]);

        $mhsId = (int) $mhs->id_mahasiswa;
        $sekarang = date('Y-m-d H:i:s');
        $query = DB::table('m_ujian as a')
            ->select(
                'a.id_ujian',
                'a.status_ujian',
                'e.nama_dosen',
                'd.nama_kelas',
                'a.nama_ujian',
                'b.nama_matkul',
                'a.status_curang',
                'a.jumlah_soal',
                DB::raw("CONCAT(a.tgl_mulai, ' <br/> (', a.waktu, ' Menit)') as waktu"),
                DB::raw("(SELECT COUNT(id) FROM h_ujian h WHERE h.mahasiswa_id = {$mhsId} AND h.ujian_id = a.id_ujian) AS ada"),
                DB::raw("(SELECT status FROM h_ujian h WHERE h.mahasiswa_id = {$mhsId} AND h.ujian_id = a.id_ujian LIMIT 1) AS statusujian"),
                DB::raw("(SELECT tgl_selesai FROM h_ujian h WHERE h.mahasiswa_id = {$mhsId} AND h.ujian_id = a.id_ujian LIMIT 1) AS cektanggal"),
                // Dihitung di server: tidak bergantung jam perangkat siswa / format tanggal browser
                DB::raw("(SELECT COUNT(id) FROM h_ujian h WHERE h.mahasiswa_id = {$mhsId} AND h.ujian_id = a.id_ujian AND h.status = 'Y' AND h.tgl_selesai > '{$sekarang}') AS bisa_lanjut")
            )
            ->join('matkul as b', 'a.matkul_id', '=', 'b.id_matkul')
            ->join('kelas_dosen as c', 'a.dosen_id', '=', 'c.dosen_id')
            ->join('kelas as d', 'c.kelas_id', '=', 'd.id_kelas')
            ->join('dosen as e', 'e.id_dosen', '=', 'c.dosen_id')
            ->where('d.id_kelas', $mhs->kelas_id)
            ->where('a.status_ujian', '1');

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
        $key = (string) $request->query('key', '');

        if (! $hasil) {
            $soal = $this->ujianService->getSoalForExam($ujian);
            $listIdSoal = $soal->pluck('id_soal')->implode(',');
            $listJwSoal = $soal->map(fn ($d) => $d->id_soal . '::N')->implode(',');

            $request->session()->forget("exam_token_verified_{$ujian->id_ujian}");
            // Pemuatan berikutnya adalah pembukaan pertama, bukan buka ulang
            $request->session()->flash("exam_baru_mulai_{$ujian->id_ujian}", true);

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
            ]);

            return redirect()->route('ujian.sheet', ['key' => $key]);
        }

        // Anti curang: siswa tetap boleh melanjutkan, tetapi setiap buka ulang lembar soal dicatat
        if ((string) $ujian->status_curang === '1' && ! $request->session()->has("exam_baru_mulai_{$ujian->id_ujian}")) {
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
        $arrOpsi = ['a', 'b', 'c', 'd', 'e'];
        $jmlOpsi = (int) config('cbt.jml_opsi', 5);

        $html = '';
        $html2 = '';
        $no = 1;

        foreach ($soalIds as $sId) {
            $s = $soalMap->get($sId);
            if (! $s) {
                continue;
            }
            $path = 'uploads/bank_soal/';
            $vrg = ($arrJawab[$s->id_soal]['r'] ?? '') === '' ? 'N' : $arrJawab[$s->id_soal]['r'];
            $html .= '<input type="hidden" name="id_soal_' . $no . '" value="' . $s->id_soal . '">';
            $html .= '<input type="hidden" name="rg_' . $no . '" id="rg_' . $no . '" value="' . e($vrg) . '">';
            $html .= '<div class="step oegh" id="widget_' . $no . '">';
            $html .= '<div class="text-center"><div class="w-25">' . tampil_media($path . $s->file) . '</div></div>' . $s->soal . '<div class="funkyradio">';

            for ($j = 0; $j < $jmlOpsi; $j++) {
                $opsi = 'opsi_' . $arrOpsi[$j];
                $file = 'file_' . $arrOpsi[$j];
                $checked = ($arrJawab[$s->id_soal]['j'] ?? '') === strtoupper($arrOpsi[$j]) ? 'checked' : '';
                $pilihanOpsi = ! empty($s->{$opsi}) ? $s->{$opsi} : '';
                $tampilMediaOpsi = ! empty($s->{$file}) ? tampil_media($path . $s->{$file}) : '';

                $html .= '<div class="funkyradio-success" onclick="return simpan_sementara();">
                    <input type="radio" id="opsi_' . strtolower($arrOpsi[$j]) . '_' . $s->id_soal . '" name="opsi_' . $no . '" value="' . strtoupper($arrOpsi[$j]) . '" ' . $checked . '>
                    <label for="opsi_' . strtolower($arrOpsi[$j]) . '_' . $s->id_soal . '">
                        <div class="huruf_opsi">' . $arrOpsi[$j] . '</div>
                        <p>' . $pilihanOpsi . '</p>
                        <div class="w-25">' . $tampilMediaOpsi . '</div>
                    </label>
                </div>';
            }

            $html .= '</div></div>';
            $no++;
        }

        if ((string) $ujian->status_essay === '1') {
            $soalEssay = $this->ujianService->getSoalEssayForExam($ujian);
            if ($soalEssay->isNotEmpty()) {
                $path = 'uploads/soalessay/';
                $html2 .= '<div class="step hallo" id="widget_' . $no . '">';
                $numb = 1;
                foreach ($soalEssay as $se) {
                    $html2 .= '<div class="text-center"><div class="w-25">' . tampil_media($path . $se->file_essay) . '</div></div>' . $numb . '. ' . $se->essay_soal . '<br><br>';
                    $numb++;
                }
                $html2 .= '</div></div>';
            }
        }

        return view('ujian.sheet', [
            'user' => $request->user(),
            'mhs' => $mhs,
            'judul' => 'Ujian',
            'subjudul' => 'Lembar Ujian',
            'soal' => $hasil,
            'no' => $no,
            'html' => $html,
            'html2' => $html2,
            'id_tes' => Crypt::encryptString((string) $hasil->id),
            'sisa_detik' => max(0, strtotime($hasil->tgl_selesai) - time()),
            'status_essay' => $ujian->status_essay,
        ]);
    }

    public function simpanSatu(Request $request): JsonResponse
    {
        /** @var HasilUjian $tes */
        $tes = $request->attributes->get('current_tes');

        if ($tes->status !== 'Y' || $this->ujianService->waktuHabis($tes)) {
            if ($tes->status === 'Y') {
                $this->ujianService->selesaikanUjian((int) $tes->id);
            }

            return response()->json([
                'status' => false,
                'selesai' => true,
                'msg' => 'Waktu ujian sudah habis. Jawaban yang sudah tersimpan sebelumnya telah dinilai.',
            ]);
        }

        $input = $request->all();
        $jmlSoal = (int) ($input['jml_soal'] ?? 0);

        $jawabanBaru = [];
        for ($i = 1; $i < $jmlSoal; $i++) {
            if (! isset($input['id_soal_' . $i])) {
                continue;
            }
            $jwb = isset($input['opsi_' . $i]) ? strtoupper((string) $input['opsi_' . $i]) : '';
            $rg = isset($input['rg_' . $i]) && $input['rg_' . $i] === 'Y' ? 'Y' : 'N';
            $jawabanBaru[(string) $input['id_soal_' . $i]] = [
                in_array($jwb, ['A', 'B', 'C', 'D', 'E'], true) ? $jwb : '',
                $rg,
            ];
        }

        $listJawaban = [];
        foreach (explode(',', (string) $tes->list_jawaban) as $item) {
            $pc = explode(':', $item);
            $idSoal = $pc[0];
            $jawabanLama = $pc[1] ?? '';
            [$jwb, $rg] = $jawabanBaru[$idSoal] ?? [$jawabanLama, $pc[2] ?? 'N'];

            if ($jwb === '') {
                $jwb = $jawabanLama;
            }
            $listJawaban[] = $idSoal . ':' . $jwb . ':' . $rg;
        }

        $tes->update(['list_jawaban' => implode(',', $listJawaban)]);

        return response()->json(['status' => true]);
    }

    public function simpanAkhir(Request $request): JsonResponse
    {
        /** @var HasilUjian $tes */
        $tes = $request->attributes->get('current_tes');

        if ($tes->status !== 'Y') {
            return response()->json(['status' => true, 'id' => $tes->id]);
        }

        $dUpdate = $this->ujianService->selesaikanUjian((int) $tes->id);

        return response()->json([
            'status' => true,
            'data' => $dUpdate,
            'id' => $tes->id,
        ]);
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
