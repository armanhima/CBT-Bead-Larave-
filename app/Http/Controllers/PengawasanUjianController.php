<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Mahasiswa;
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
use Illuminate\View\View;

class PengawasanUjianController extends Controller
{
    public function __construct(
        protected PengawasanUjian $pengawasan,
        protected UjianService $ujianService,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $dosenId = $user->isDosen() ? Dosen::where('nip', $user->username)->value('id_dosen') : null;
        $pilihan = function (string $jenis) use ($user, $dosenId): Builder {
            [$ujian, $id, $nama, $mulai] = $this->kolomUjian($jenis);

            return DB::table($ujian.' as u')
                ->join('matkul as m', 'm.id_matkul', '=', 'u.matkul_id')
                ->join('dosen as d', 'd.id_dosen', '=', 'u.dosen_id')
                ->select("u.$id as id", "u.$nama as nama", "u.$mulai as mulai", 'm.nama_matkul', 'd.nama_dosen')
                ->selectRaw('? as jenis', [$jenis])
                ->when($user->isDosen(), fn (Builder $query) => $query->where('u.dosen_id', $dosenId));
        };
        $search = trim($request->string('q')->substr(0, 100)->toString());
        $ujian = DB::query()->fromSub($pilihan('pg')->unionAll($pilihan('esai')), 'ujian')
            ->when($search !== '', fn (Builder $query) => $query->where('nama', 'like', '%'.$search.'%'))
            ->orderByDesc('mulai')->orderBy('jenis')->orderByDesc('id')->paginate(20)->withQueryString();

        return view('ujian.pengawasan', compact('user', 'ujian', 'search') + [
            'judul' => 'Ujian',
            'subjudul' => 'Panel Pengawas',
        ]);
    }

    public function detail(Request $request, string $jenis, int $id): Response
    {
        $ujian = $this->ujianMilikPengawas($request, $jenis, $id);
        $pg = $jenis === 'pg';
        $table = $pg ? 'h_ujian' : 'h_ujian_essay';
        $kolomUjian = $pg ? 'ujian_id' : 'ujian_id_essay';
        $percobaan = DB::table($table)->where($kolomUjian, $id)
            ->select('mahasiswa_id')->selectRaw('MAX(id) as id')->groupBy('mahasiswa_id');

        $sekarang = now();
        $batasAktivitas = $sekarang->copy()->subSeconds(150);
        $kolomSelesai = $pg ? 'h.dikumpulkan_pada, h.simpan_terakhir' : 'NULL as dikumpulkan_pada, NULL as simpan_terakhir';
        $daftar = DB::table('mahasiswa as s')
            ->join('kelas as k', 's.kelas_id', '=', 'k.id_kelas')
            ->leftJoinSub($percobaan, 'p', 'p.mahasiswa_id', '=', 's.id_mahasiswa')
            ->leftJoin($table.' as h', 'h.id', '=', 'p.id')
            ->where(function (Builder $query) use ($ujian): void {
                $query->whereIn('s.kelas_id', DB::table('kelas_dosen')->where('dosen_id', $ujian->dosen_id)->select('kelas_id'))
                    ->orWhereNotNull('p.id');
            })
            ->select('s.id_mahasiswa', 's.nim', 's.nama', 'k.nama_kelas', 'h.id as attempt_id', 'h.tgl_mulai', 'h.tgl_selesai',
                'h.aktivitas_terakhir', 'h.jumlah_keluar_tampilan', 'h.terakhir_keluar_tampilan', 'h.pemulihan_kedaluwarsa')
            ->selectRaw($kolomSelesai)
            ->selectRaw("CASE
                WHEN h.id IS NULL THEN 'belum'
                WHEN h.status <> 'Y' THEN 'selesai'
                WHEN h.tgl_selesai <= ? THEN 'habis'
                WHEN h.pemulihan_kedaluwarsa IS NOT NULL THEN 'pindah'
                WHEN COALESCE(h.aktivitas_terakhir, h.tgl_mulai) < ? THEN 'terputus'
                ELSE 'aktif'
            END as keadaan", [$sekarang, $batasAktivitas]);

        $roster = DB::query()->fromSub($daftar, 'peserta');
        $status = [
            'belum' => 'Belum masuk', 'aktif' => 'Mengerjakan', 'terputus' => 'Perlu dicek',
            'pindah' => 'Menunggu kode', 'selesai' => 'Selesai', 'habis' => 'Waktu habis',
        ];
        $jumlah = (clone $roster)->select('keadaan')->selectRaw('COUNT(*) as total')->groupBy('keadaan')->pluck('total', 'keadaan');
        $search = trim($request->string('q')->substr(0, 100)->toString());
        $filter = $request->string('status')->toString();
        $peserta = $roster
            ->when($search !== '', fn (Builder $query) => $query->whereAny(['nama', 'nim', 'nama_kelas'], 'like', '%'.$search.'%'))
            ->when(isset($status[$filter]), fn (Builder $query) => $query->where('keadaan', $filter))
            ->orderBy('nama_kelas')->orderBy('nama')->orderBy('id_mahasiswa')
            ->paginate(30)->withQueryString();

        $riwayat = collect();
        $siswaRiwayat = null;
        if ($request->integer('riwayat') > 0) {
            $siswaRiwayat = $daftar->where('h.id', $request->integer('riwayat'))->first();
            if ($siswaRiwayat) {
                $riwayat = DB::table('pemulihan_ujian as p')
                    ->leftJoin('users as u', 'u.id', '=', 'p.pengawas_id')
                    ->where('p.'.$this->pengawasan->kolomRiwayat($jenis), $siswaRiwayat->attempt_id)
                    ->orderByDesc('p.id')->limit(20)->get(['p.*', 'u.name as pengawas']);
            }
        }

        return response()->view($request->header('X-Pengawasan') === 'roster' ? 'ujian.pengawasan_peserta' : 'ujian.pengawasan_detail', [
            'user' => $request->user(), 'judul' => 'Ujian', 'subjudul' => 'Panel Pengawas',
            'jenis' => $jenis, 'id' => $id, 'ujian' => $ujian, 'pg' => $pg,
            'jumlah' => $jumlah, 'status' => $status, 'peserta' => $peserta,
            'search' => $search, 'filter' => $filter, 'riwayat' => $riwayat, 'siswaRiwayat' => $siswaRiwayat,
        ])->header('Cache-Control', 'no-store');
    }

    public function terbitkan(Request $request, string $jenis, int $id, int $attempt): RedirectResponse
    {
        $this->ujianMilikPengawas($request, $jenis, $id);
        $alasan = $request->validate(['alasan' => ['required', 'string', 'min:5', 'max:250']])['alasan'];
        $kode = $this->pengawasan->terbitkan($jenis, $attempt, $id, $request->user()->id, $alasan);

        return $kode
            ? back()->with([
                'kode_ujian' => $kode,
                'siswa_pemulihan' => $this->pengawasan->percobaan($jenis)->find($attempt)?->mahasiswa?->nama,
            ])
            : back()->with('error', 'Waktu ujian sudah habis atau ujian sudah selesai.');
    }

    public function formulir(Request $request, string $jenis, int $id): Response|RedirectResponse
    {
        $hasil = $this->pengawasan->percobaan($jenis)->where('mahasiswa_id', $this->siswaId($request))->findOrFail($id);
        $listRoute = $jenis === 'esai' ? 'ujianessay.list' : 'ujian.list';
        if (! $this->pengawasan->sedangBerlangsung($hasil)) {
            return redirect()->route($listRoute)->with('error', 'Waktu ujian sudah habis atau ujian sudah selesai.');
        }

        return response()->view('ujian.pemulihan', [
            'user' => $request->user(),
            'judul' => 'Pulihkan sesi ujian',
            'jenis' => $jenis, 'id' => $id, 'listRoute' => $listRoute,
        ])->header('Cache-Control', 'no-store');
    }

    public function pulihkan(Request $request, string $jenis, int $id): RedirectResponse
    {
        $input = $request->input('kode');
        $kode = is_string($input) ? strtoupper(trim($input)) : '';
        if (! preg_match('/\A[A-F0-9]{8}\z/', $kode)) {
            return back()->withErrors(['kode' => 'Masukkan kode 8 karakter dari pengawas.']);
        }
        $ujian = $this->pengawasan->pakai($jenis, $id, $this->siswaId($request), $kode, $this->pengawasan->sidikSesi($request));
        if ($ujian === null) {
            return back()->withErrors(['kode' => 'Kode tidak valid, kedaluwarsa, atau sudah dipakai. Hubungi pengawas.']);
        }

        return redirect()->route($jenis === 'esai' ? 'ujianessay.lanjutkan' : 'ujian.lanjutkan', ['key' => $ujian]);
    }

    public function aktivitas(Request $request, string $jenis): JsonResponse
    {
        $input = $request->validate([
            'id' => ['required', 'string', 'max:512'], 'keluar_tampilan' => ['sometimes', 'boolean'],
            'tanda' => ['sometimes', 'string', 'size:64'],
        ]);
        try {
            $id = (int) Crypt::decryptString($input['id']);
        } catch (DecryptException) {
            abort(404);
        }

        $pg = $jenis === 'pg';
        $sesi = $this->pengawasan->sidikSesi($request);
        $query = $this->pengawasan->percobaan($jenis)->whereKey($id)->where('mahasiswa_id', $this->siswaId($request));
        $hasil = (clone $query)->firstOrFail([
            'id', 'status', 'tgl_selesai', 'sesi_ujian', 'versi_sesi', 'kode_pemulihan', 'aktivitas_terakhir',
            'terakhir_keluar_tampilan', $pg ? 'ujian_id' : 'ujian_id_essay',
        ]);
        abort_unless(
            $this->pengawasan->bolehMengakses($hasil, $sesi) && $this->pengawasan->lembarMasihAktif($jenis, $hasil, $input['tanda'] ?? ''),
            409,
        );
        if (! $this->pengawasan->sedangBerlangsung($hasil)) {
            return response()->json(['status' => true, 'selesai' => true]);
        }

        $sekarang = now();
        $keluar = ($input['keluar_tampilan'] ?? false)
            && now()->subSeconds(3)->gte($hasil->terakhir_keluar_tampilan ?? '1970-01-01')
            && (! $pg || DB::table('m_ujian')->where('id_ujian', $hasil->ujian_id)->where('status_curang', '1')->exists());

        if ($keluar || now()->subSeconds(50)->gte($hasil->aktivitas_terakhir ?? '1970-01-01')) {
            $aktivitas = ['aktivitas_terakhir' => $sekarang];
            if ($keluar) {
                $query->where(function ($query) use ($sekarang): void {
                    $query->whereNull('terakhir_keluar_tampilan')
                        ->orWhere('terakhir_keluar_tampilan', '<=', $sekarang->copy()->subSeconds(3));
                });
                $aktivitas['terakhir_keluar_tampilan'] = $sekarang;
                $aktivitas['jumlah_keluar_tampilan'] = DB::raw('jumlah_keluar_tampilan + 1');
            }

            $query->where('sesi_ujian', $sesi)->where('versi_sesi', $hasil->versi_sesi)->whereNull('kode_pemulihan')
                ->where('status', 'Y')->where('tgl_selesai', '>', $sekarang)->update($aktivitas);
        }

        return response()->json(['status' => true]);
    }

    private function siswaId(Request $request): int
    {
        return (int) Mahasiswa::where('nim', $request->user()->username)->firstOrFail(['id_mahasiswa'])->id_mahasiswa;
    }

    private function ujianMilikPengawas(Request $request, string $jenis, int $id): object
    {
        [$tabel, $kolomId, $nama, $mulai] = $this->kolomUjian($jenis);
        $kolom = ["u.$nama as nama", "u.$mulai as mulai", 'u.dosen_id', 'm.nama_matkul', 'd.nama_dosen'];
        if ($jenis === 'pg') {
            $kolom[] = 'u.status_curang';
        }
        $ujian = DB::table($tabel.' as u')->join('matkul as m', 'm.id_matkul', '=', 'u.matkul_id')
            ->join('dosen as d', 'd.id_dosen', '=', 'u.dosen_id')->where("u.$kolomId", $id)
            ->first($kolom);
        abort_unless($ujian, 404);
        abort_unless($this->ujianService->bolehAksesUjian($request->user(), $ujian), 403);

        return $ujian;
    }

    /** @return array{string, string, string, string} */
    private function kolomUjian(string $jenis): array
    {
        return $jenis === 'esai'
            ? ['m_ujian_essay', 'id_ujian_essay', 'nama_ujian_essay', 'tgl_mulai_essay']
            : ['m_ujian', 'id_ujian', 'nama_ujian', 'tgl_mulai'];
    }
}
