<?php

namespace App\Services;

use App\Models\Dosen;
use App\Models\HasilUjian;
use App\Models\Soal;
use App\Models\SoalEssay;
use App\Models\Ujian;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class UjianService
{
    public const TOLERANSI_DETIK = 30;

    public function __construct(protected PengawasanUjian $pengawasan) {}

    public function waktuHabis(HasilUjian $tes): bool
    {
        return time() > strtotime($tes->tgl_selesai) + self::TOLERANSI_DETIK;
    }

    /**
     * Apakah ujian PG ini ditujukan untuk kelas tersebut (guru pembuatnya mengajar kelas itu).
     */
    public function ujianUntukKelas(int $ujianId, int $kelasId): bool
    {
        return DB::table('m_ujian as a')
            ->join('kelas_dosen as c', 'a.dosen_id', '=', 'c.dosen_id')
            ->where('a.id_ujian', $ujianId)
            ->where('c.kelas_id', $kelasId)
            ->exists();
    }

    public function ujianEssayUntukKelas(int $ujianId, int $kelasId): bool
    {
        return DB::table('m_ujian_essay as a')
            ->join('kelas_dosen as c', 'a.dosen_id', '=', 'c.dosen_id')
            ->where('a.id_ujian_essay', $ujianId)
            ->where('c.kelas_id', $kelasId)
            ->exists();
    }

    /**
     * Alasan ujian belum/tidak bisa dimulai saat ini, atau null bila bisa dimulai.
     * $toleransi: kelonggaran detik setelah batas terlambat (jeda antara cek token dan buka soal).
     */
    public function alasanTidakBisaMulai(object $ujian, int $toleransi = 0): ?string
    {
        if ((string) $ujian->status_ujian !== '1') {
            return 'Ujian sedang dinonaktifkan.';
        }
        if (time() < strtotime($ujian->tgl_mulai)) {
            return 'Ujian belum dimulai.';
        }
        if (time() > strtotime($ujian->terlambat) + $toleransi) {
            return 'Batas waktu memulai ujian sudah lewat.';
        }

        return null;
    }

    /**
     * Membuat record hasil ujian. INSERT IGNORE: bila dua request bersamaan (klik ganda),
     * unique key (ujian_id, mahasiswa_id) membuat hanya satu record yang tersimpan.
     *
     * @param  array<string, mixed>  $input
     */
    public function buatHasilUjian(array $input): void
    {
        HasilUjian::query()->insertOrIgnore($input);
    }

    /**
     * Admin boleh mengakses semua ujian; dosen hanya ujian miliknya sendiri.
     */
    public function bolehAksesUjian(User $user, ?object $ujian): bool
    {
        if (! $ujian) {
            return false;
        }
        if ($user->isAdmin()) {
            return true;
        }

        $dosen = Dosen::where('nip', $user->username)->first();

        return $dosen !== null && (int) $ujian->dosen_id === (int) $dosen->id_dosen;
    }

    /**
     * Hitung nilai dari jawaban yang tersimpan di h_ujian.
     *
     * @return array{jml_benar: int, nilai: float, nilai_bobot: float}
     */
    public function hitungNilai(HasilUjian|int $tesOrId, ?Collection $kunci = null): array
    {
        $tes = $tesOrId instanceof HasilUjian ? $tesOrId : HasilUjian::findOrFail($tesOrId);
        $pcJawaban = array_filter(explode(',', (string) $tes->list_jawaban), fn ($v) => $v !== '');
        $jumlahSoal = count($pcJawaban);

        if ($jumlahSoal === 0) {
            return [
                'jml_benar' => 0,
                'nilai' => 0,
                'nilai_bobot' => 0,
            ];
        }

        $jawaban = [];
        foreach ($pcJawaban as $jwb) {
            $pcDt = explode(':', $jwb);
            $jawaban[$pcDt[0]] = $pcDt[1] ?? '';
        }

        $kunci ??= Soal::select('id_soal', 'jawaban', 'bobot')
            ->whereIn('id_soal', array_keys($jawaban))
            ->get();

        $jumlahBenar = 0;
        $totalBobot = 0;

        foreach ($kunci as $k) {
            $totalBobot += (int) $k->bobot;
            $jawabPeserta = $jawaban[(string) $k->id_soal] ?? '';
            if ($jawabPeserta !== '' && $jawabPeserta === $k->jawaban) {
                $jumlahBenar++;
            }
        }

        $nilaiBobot = $totalBobot / $jumlahSoal;

        return [
            'jml_benar' => $jumlahBenar,
            'nilai' => floor($jumlahBenar * $nilaiBobot),
            'nilai_bobot' => floor($nilaiBobot),
        ];
    }

    /**
     * @return array{jml_benar: int, nilai: float, nilai_bobot: float, status: string}
     */
    public function selesaikanUjian(int $idTes): array
    {
        return DB::transaction(fn (): array => $this->tutupPercobaan(HasilUjian::lockForUpdate()->findOrFail($idTes)));
    }

    /**
     * @param  array<int, array{jawaban?: string|null, ragu: string}>  $perubahan
     * @return array{status: bool, id?: int, selesai?: bool, msg?: string, data?: array<string, mixed>}
     */
    public function rekamJawaban(int $tesId, int $mahasiswaId, array $perubahan, bool $kumpulkan, string $sesi, string $tanda): array
    {
        return DB::transaction(function () use ($tesId, $mahasiswaId, $perubahan, $kumpulkan, $sesi, $tanda): array {
            $tes = HasilUjian::where('mahasiswa_id', $mahasiswaId)->lockForUpdate()->find($tesId);
            if (! $tes) {
                return ['status' => false, 'msg' => 'Data ujian tidak ditemukan'];
            }

            if (! $this->pengawasan->bolehMengakses($tes, $sesi) || ! $this->pengawasan->lembarMasihAktif('pg', $tes, $tanda)) {
                return ['status' => false, 'sesi_ditolak' => true];
            }

            if ($tes->status !== 'Y') {
                return ['status' => $kumpulkan, 'id' => $tes->id, 'selesai' => true];
            }

            if ($this->waktuHabis($tes)) {
                $this->tutupPercobaan($tes);

                return [
                    'status' => $kumpulkan,
                    'id' => $tes->id,
                    'selesai' => true,
                    'msg' => 'Waktu ujian sudah habis. Jawaban yang sudah tersimpan telah dinilai.',
                ];
            }

            if ($perubahan !== []) {
                $tes->list_jawaban = $this->gabungJawaban((string) $tes->list_jawaban, $perubahan);
            }

            $tes->sesi_ujian ??= $sesi;
            $tes->aktivitas_terakhir = now();
            if ($tes->isDirty('list_jawaban')) {
                $tes->simpan_terakhir = now();
            }

            if ($kumpulkan) {
                $tes->dikumpulkan_pada = now();

                return ['status' => true, 'id' => $tes->id, 'data' => $this->tutupPercobaan($tes)];
            }

            $tes->save();

            return ['status' => true];
        });
    }

    /**
     * @param  array<int, array{jawaban?: string|null, ragu: string}>  $perubahan
     */
    private function gabungJawaban(string $tersimpan, array $perubahan): string
    {
        $jawaban = explode(',', $tersimpan);
        foreach ($jawaban as &$item) {
            [$id, $opsi] = array_pad(explode(':', $item, 3), 2, '');
            $baru = $perubahan[(int) $id] ?? null;
            if ($baru !== null) {
                $item = $id.':'.(($baru['jawaban'] ?? '') ?: $opsi).':'.$baru['ragu'];
            }
        }

        return implode(',', $jawaban);
    }

    /** @return array{jml_benar: int, nilai: float, nilai_bobot: float, status: string} */
    private function tutupPercobaan(HasilUjian $tes): array
    {
        if ($tes->status !== 'Y') {
            return $tes->only(['jml_benar', 'nilai', 'nilai_bobot', 'status']);
        }

        $ids = array_filter(array_map(fn (string $item): int => (int) $item, explode(',', (string) $tes->list_jawaban)));
        $kunci = Soal::whereIntegerInRaw('id_soal', $ids)->get(['id_soal', 'jawaban', 'bobot']);
        $update = $this->hitungNilai($tes, $kunci);
        $update['status'] = 'N';
        $tes->kunci_penilaian = $kunci->pluck('jawaban', 'id_soal')->all();
        $tes->fill($update)->save();

        return $update;
    }

    /**
     * Menilai & menutup ujian yang waktunya sudah habis tetapi tidak pernah di-submit.
     *
     * @param  array<string, mixed>  $where
     */
    public function finalisasiKedaluwarsa(array $where = []): int
    {
        $batas = date('Y-m-d H:i:s', time() - self::TOLERANSI_DETIK);

        $query = HasilUjian::query()
            ->select('id')
            ->where('status', 'Y')
            ->where('tgl_selesai', '<', $batas);

        foreach ($where as $column => $value) {
            $query->where($column, $value);
        }

        $tes = $query->get();

        foreach ($tes as $t) {
            $this->selesaikanUjian((int) $t->id);
        }

        return $tes->count();
    }

    public function getSoalForExam(Ujian $ujian): Collection
    {
        $query = Soal::query()
            ->select('id_soal', 'bab')
            ->where('dosen_id', $ujian->dosen_id)
            ->where('matkul_id', $ujian->matkul_id);

        if ($ujian->jenis !== 'acak') {
            return $query->orderBy('id_soal')->limit($ujian->jumlah_soal)->get();
        }

        return $this->pilihProporsionalPerBab($query->get(), (int) $ujian->jumlah_soal);
    }

    /**
     * Ambil $jumlah soal secara acak, proporsional dari tiap bab, lalu acak urutannya.
     * Semua siswa mendapat jumlah soal per bab yang sama; hanya soal di dalam bab yang berbeda.
     */
    public function pilihProporsionalPerBab(Collection $pool, int $jumlah): Collection
    {
        if ($jumlah >= $pool->count()) {
            return $pool->shuffle()->values();
        }

        $perBab = $pool->groupBy(fn ($soal) => mb_strtolower(normalisasi_bab($soal->bab) ?? ''));
        $kuota = $this->rencanaKuotaBab($perBab->map->count()->all(), $jumlah);

        return $perBab
            ->flatMap(fn (Collection $soal, string $bab) => $soal->shuffle()->take($kuota[$bab] ?? 0))
            ->shuffle()
            ->values();
    }

    /**
     * Bagi $jumlah soal ke tiap bab sebanding banyaknya soal di bab itu (metode sisa terbesar).
     * Hasilnya tetap (tidak acak) agar komposisi bab sama untuk semua siswa.
     *
     * @param  array<string, int>  $jumlahPerBab  kunci bab => banyak soal di bank
     * @return array<string, int> kunci bab => banyak soal yang diambil
     */
    public function rencanaKuotaBab(array $jumlahPerBab, int $jumlah): array
    {
        $total = array_sum($jumlahPerBab);
        if ($total === 0 || $jumlah <= 0) {
            return array_map(fn () => 0, $jumlahPerBab);
        }
        $jumlah = min($jumlah, $total);

        $kuota = [];
        $sisa = [];
        foreach ($jumlahPerBab as $bab => $banyak) {
            $tepat = $jumlah * $banyak / $total;
            $kuota[$bab] = (int) floor($tepat);
            $sisa[$bab] = $tepat - $kuota[$bab];
        }

        // Sisa kursi untuk bab dengan pecahan terbesar; seri diurutkan menurut nama bab
        $urut = array_keys($sisa);
        usort($urut, fn ($a, $b) => [$sisa[$b], (string) $a] <=> [$sisa[$a], (string) $b]);
        $kurang = $jumlah - array_sum($kuota);
        foreach (array_slice($urut, 0, $kurang) as $bab) {
            $kuota[$bab]++;
        }

        return $kuota;
    }

    public function getSoalEssayForExam(Ujian $ujian): Collection
    {
        return SoalEssay::query()
            ->select('id_soal_essay', 'essay_soal', 'file_essay', 'tipe_file_essay')
            ->where('dosen_id', $ujian->dosen_id)
            ->where('matkul_id', $ujian->matkul_id)
            ->get();
    }

    public function getHasilUjianSummary(int $ujianId): object
    {
        $row = HasilUjian::query()
            ->where('ujian_id', $ujianId)
            ->selectRaw('MIN(nilai) as min_nilai, MAX(nilai) as max_nilai, AVG(nilai) as avg_nilai')
            ->first();

        return (object) [
            'min_nilai' => $row?->min_nilai ?? 0,
            'max_nilai' => $row?->max_nilai ?? 0,
            'avg_nilai' => $row?->avg_nilai !== null ? floor((float) $row->avg_nilai) : 0,
        ];
    }

    public function getSiswaTidakIkut(int $ujianId): Collection
    {
        return DB::table('m_ujian as a')
            ->select('a.id_ujian', 'a.nama_ujian', 'c.id_mahasiswa', 'c.nama', 'c.nim', 'd.nama_kelas', 'e.nama_jurusan', 'f.nilai')
            ->join('kelas_dosen as b', 'a.dosen_id', '=', 'b.dosen_id')
            ->join('mahasiswa as c', 'c.kelas_id', '=', 'b.kelas_id')
            ->join('kelas as d', 'd.id_kelas', '=', 'c.kelas_id')
            ->join('jurusan as e', 'd.jurusan_id', '=', 'e.id_jurusan')
            ->leftJoin('h_ujian as f', function ($join) {
                $join->on('f.ujian_id', '=', 'a.id_ujian')
                    ->on('f.mahasiswa_id', '=', 'c.id_mahasiswa');
            })
            ->where('a.id_ujian', $ujianId)
            ->whereNull('f.nilai')
            ->get();
    }
}
