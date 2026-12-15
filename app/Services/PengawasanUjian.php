<?php

namespace App\Services;

use App\Models\HasilUjian;
use App\Models\HasilUjianEssay;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengawasanUjian
{
    public const MASA_KODE_MENIT = 5;

    public function sidikSesi(Request $request): string
    {
        return $this->hash($request->session()->getId());
    }

    public function bolehMengakses(HasilUjian|HasilUjianEssay $hasil, string $sesi): bool
    {
        return $hasil->kode_pemulihan === null
            && ($hasil->sesi_ujian === null || hash_equals($hasil->sesi_ujian, $sesi));
    }

    public function ikatSaatMembuka(HasilUjian|HasilUjianEssay $hasil, string $sesi): bool
    {
        if ($hasil->sesi_ujian !== null || $hasil->kode_pemulihan !== null) {
            return $this->bolehMengakses($hasil, $sesi);
        }

        $terikat = $hasil->newQuery()->whereKey($hasil->id)->where('status', 'Y')
            ->whereNull('sesi_ujian')->whereNull('kode_pemulihan')
            ->update(['sesi_ujian' => $sesi, 'aktivitas_terakhir' => now()]);

        return $terikat === 1 || ($hasil->refresh()->status === 'Y' && $this->bolehMengakses($hasil, $sesi));
    }

    public function sedangBerlangsung(HasilUjian|HasilUjianEssay $hasil): bool
    {
        return $hasil->status === 'Y' && now()->lt($hasil->tgl_selesai);
    }

    public function tandaLembar(string $jenis, HasilUjian|HasilUjianEssay $hasil): string
    {
        return $this->hash('lembar:'.$jenis.':'.$hasil->id.':'.$hasil->versi_sesi);
    }

    public function lembarMasihAktif(string $jenis, HasilUjian|HasilUjianEssay $hasil, string $tanda): bool
    {
        return (int) $hasil->versi_sesi === 0 || hash_equals($this->tandaLembar($jenis, $hasil), $tanda);
    }

    public function percobaan(string $jenis): Builder
    {
        return $jenis === 'esai' ? HasilUjianEssay::query() : HasilUjian::query();
    }

    public function terbitkan(string $jenis, int $id, int $ujianId, int $pengawasId, string $alasan): ?string
    {
        return DB::transaction(function () use ($jenis, $id, $ujianId, $pengawasId, $alasan): ?string {
            $kolomUjian = $jenis === 'esai' ? 'ujian_id_essay' : 'ujian_id';
            $hasil = $this->percobaan($jenis)->where($kolomUjian, $ujianId)->lockForUpdate()->findOrFail($id);
            if (! $this->sedangBerlangsung($hasil)) {
                return null;
            }

            $kode = strtoupper(bin2hex(random_bytes(4)));
            $hasil->forceFill([
                'kode_pemulihan' => $this->hash($jenis.':'.$id.':'.$kode),
                'pemulihan_kedaluwarsa' => now()->addMinutes(self::MASA_KODE_MENIT),
            ])->save();

            DB::table('pemulihan_ujian')->insert([
                $this->kolomRiwayat($jenis) => $id,
                'pengawas_id' => $pengawasId,
                'alasan' => $alasan,
                'diterbitkan_pada' => now(),
            ]);

            return $kode;
        });
    }

    public function pakai(string $jenis, int $id, int $siswaId, string $kode, string $sesi): ?int
    {
        return DB::transaction(function () use ($jenis, $id, $siswaId, $kode, $sesi): ?int {
            $hasil = $this->percobaan($jenis)->where('mahasiswa_id', $siswaId)->lockForUpdate()->findOrFail($id);
            if (
                ! $this->sedangBerlangsung($hasil) || $hasil->kode_pemulihan === null
                || now()->gte($hasil->pemulihan_kedaluwarsa)
                || ! hash_equals($hasil->kode_pemulihan, $this->hash($jenis.':'.$id.':'.$kode))
            ) {
                return null;
            }

            $hasil->forceFill([
                'sesi_ujian' => $sesi,
                'versi_sesi' => $hasil->versi_sesi + 1,
                'kode_pemulihan' => null,
                'pemulihan_kedaluwarsa' => null,
                'aktivitas_terakhir' => now(),
            ])->save();

            $riwayat = DB::table('pemulihan_ujian')->where($this->kolomRiwayat($jenis), $id)->max('id');
            DB::table('pemulihan_ujian')->where('id', $riwayat)->update(['dipakai_pada' => now()]);

            return $jenis === 'esai' ? $hasil->ujian_id_essay : $hasil->ujian_id;
        });
    }

    public function kolomRiwayat(string $jenis): string
    {
        return $jenis === 'esai' ? 'hasil_ujian_essay_id' : 'hasil_ujian_id';
    }

    private function hash(string $nilai): string
    {
        return hash_hmac('sha256', $nilai, (string) config('app.key'));
    }
}
