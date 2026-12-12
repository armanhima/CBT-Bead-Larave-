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
    public function hitungNilai(HasilUjian|int $tesOrId): array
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

        $kunci = Soal::select('id_soal', 'jawaban', 'bobot')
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
        $update = $this->hitungNilai($idTes);
        $update['status'] = 'N';

        HasilUjian::where('id', $idTes)->update($update);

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
            ->select('id_soal', 'bab', 'soal', 'file', 'tipe_file', 'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'opsi_e', 'file_a', 'file_b', 'file_c', 'file_d', 'file_e', 'jawaban')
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
