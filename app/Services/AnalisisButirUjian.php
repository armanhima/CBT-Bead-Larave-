<?php

namespace App\Services;

use App\Models\Soal;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AnalisisButirUjian
{
    public const OPSI = ['A', 'B', 'C', 'D', 'E'];

    /** @return array{peserta: int, butir: Collection} */
    public function ringkasan(int $ujianId): array
    {
        $butir = [];
        $peserta = 0;
        $soal = $this->bankSoal($ujianId);
        foreach ($this->percobaanSelesai($ujianId)->lazyById(250, 'h.id', 'id') as $hasil) {
            $peserta++;
            foreach ($this->jawabanPeserta($hasil, $soal) as $item) {
                $id = $item['id'];
                $butir[$id] ??= [
                    'id' => $id, 'soal' => $item['soal'], 'peserta' => 0, 'benar' => 0, 'dinilai' => 0,
                    'kosong' => 0, 'distribusi' => array_fill_keys(self::OPSI, 0), 'kunci' => [],
                ];
                $butir[$id]['peserta']++;
                if ($item['jawaban'] === '') {
                    $butir[$id]['kosong']++;
                } else {
                    $butir[$id]['distribusi'][$item['jawaban']]++;
                }
                if ($item['kunci'] !== '') {
                    $butir[$id]['kunci'][$item['kunci']] = true;
                    $butir[$id]['dinilai']++;
                    $butir[$id]['benar'] += (int) ($item['jawaban'] === $item['kunci']);
                }
            }
        }

        return ['peserta' => $peserta, 'butir' => collect($butir)->sortKeys()];
    }

    public function tulisCsv(int $ujianId): void
    {
        $soal = $this->bankSoal($ujianId);

        $hasil = $this->percobaanSelesai($ujianId)
            ->join('mahasiswa as s', 's.id_mahasiswa', '=', 'h.mahasiswa_id')
            ->join('kelas as k', 'k.id_kelas', '=', 's.kelas_id')
            ->addSelect('s.nim', 's.nama', 'k.nama_kelas', 'h.nilai');
        $file = fopen('php://output', 'wb');
        fwrite($file, "\xEF\xBB\xBF");
        fputcsv($file, [
            'NIS', 'Nama', 'Kelas', 'Nilai', 'Posisi soal', 'ID soal', 'Soal',
            'Jawaban siswa', 'Kunci', 'Status jawaban', 'Sumber kunci',
        ], ',', '"', '');

        foreach ($hasil->lazyById(200, 'h.id', 'id') as $peserta) {
            foreach ($this->jawabanPeserta($peserta, $soal) as $item) {
                $status = match (true) {
                    $item['jawaban'] === '' => 'Kosong',
                    $item['kunci'] === '' => 'Kunci tidak tersedia',
                    $item['jawaban'] === $item['kunci'] => 'Benar',
                    default => 'Salah',
                };

                fputcsv($file, [
                    $this->teksCsv($peserta->nim), $this->teksCsv($peserta->nama), $this->teksCsv($peserta->nama_kelas),
                    $peserta->nilai, $item['posisi'], $item['id'], $this->teksCsv($item['soal']),
                    $item['jawaban'], $item['kunci'], $status, $item['sumber'],
                ], ',', '"', '');
            }
        }

        fclose($file);
    }

    /**
     * @return iterable<array{id: int, posisi: int, soal: string, jawaban: string, kunci: string, sumber: string}>
     */
    private function jawabanPeserta(object $hasil, Collection $bank): iterable
    {
        $jawaban = $this->uraiJawaban($hasil->list_jawaban);
        $tersimpan = $hasil->kunci_penilaian !== null ? json_decode($hasil->kunci_penilaian, true) : null;
        $nomor = 0;
        foreach ($this->idSoal($hasil) as $id) {
            $soal = $bank->get($id);
            $kunci = $tersimpan === null ? $soal?->jawaban : ($tersimpan[$id] ?? null);
            $adaKunci = in_array($kunci, self::OPSI, true);

            yield [
                'id' => $id,
                'posisi' => ++$nomor,
                'soal' => $soal ? ($soal->teks_laporan ?: 'Soal media') : 'Soal tidak tersedia',
                'jawaban' => $jawaban[$id] ?? '',
                'kunci' => $adaKunci ? $kunci : '',
                'sumber' => $adaKunci ? ($tersimpan === null ? 'Bank soal saat ini' : 'Saat dinilai') : '',
            ];
        }
    }

    private function bankSoal(int $ujianId): Collection
    {
        $ids = [];
        foreach ($this->percobaanSelesai($ujianId)->lazyById(250, 'h.id', 'id') as $hasil) {
            $ids += array_fill_keys($this->idSoal($hasil), true);
        }

        return Soal::whereIntegerInRaw('id_soal', array_keys($ids))->get(['id_soal', 'soal', 'jawaban'])
            ->each(function (Soal $soal): void {
                $teks = html_entity_decode(strip_tags(str_replace(['</p>', '<br>', '<br/>', '<br />'], ' ', $soal->soal)), ENT_QUOTES | ENT_HTML5);
                $soal->teks_laporan = Str::squish($teks);
            })->keyBy('id_soal');
    }

    private function percobaanSelesai(int $ujianId): Builder
    {
        return DB::table('h_ujian as h')->where('h.ujian_id', $ujianId)->where('h.status', 'N')
            ->select('h.id', 'h.list_soal', 'h.list_jawaban', 'h.kunci_penilaian');
    }

    /** @return list<int> */
    private function idSoal(object $hasil): array
    {
        $ids = array_filter(array_map('intval', explode(',', (string) $hasil->list_soal)), fn (int $id) => $id > 0);

        return array_values(array_unique($ids ?: array_keys($this->uraiJawaban($hasil->list_jawaban))));
    }

    /** @return array<int, string> */
    private function uraiJawaban(string $jawaban): array
    {
        $pilihan = [];
        foreach (explode(',', $jawaban) as $item) {
            [$id, $opsi] = array_pad(explode(':', $item, 3), 2, '');
            if ((int) $id > 0) {
                $pilihan[(int) $id] = in_array($opsi, self::OPSI, true) ? $opsi : '';
            }
        }

        return $pilihan;
    }

    private function teksCsv(string $teks): string
    {
        return preg_match('/\A(?:[\t\r\n]|\s*[=+@\-])/u', $teks) ? "'".$teks : $teks;
    }
}
