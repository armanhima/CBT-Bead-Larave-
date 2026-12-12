<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Reader\Csv;
use PhpOffice\PhpSpreadsheet\Reader\Xls;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use PhpOffice\PhpSpreadsheet\RichText\Run;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use RuntimeException;
use Throwable;
use ZipArchive;

class ImportService
{
    public const EKS_MEDIA = [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'bmp' => 'image/bmp',
        'mp3' => 'audio/mpeg',
        'wav' => 'audio/wav',
        'mp4' => 'video/mp4',
    ];

    public const EKS_EXCEL = ['xlsx', 'xls', 'csv'];

    public const MAKS_FILE_ZIP = 20 * 1024 * 1024;

    public const MAKS_TOTAL_ZIP = 200 * 1024 * 1024;

    public function selKeHtml(?Cell $cell): ?string
    {
        if ($cell === null || $cell->getValue() === null || $cell->getValue() === '') {
            return null;
        }

        $nilai = $cell->getValue();
        $html = '';

        if ($nilai instanceof RichText) {
            foreach ($nilai->getRichTextElements() as $el) {
                $font = $el instanceof Run ? $el->getFont() : $cell->getStyle()->getFont();
                $html .= $this->teksBerformatHtml($el->getText(), $font);
            }
        } else {
            $html = $this->teksBerformatHtml($this->selKeTeks($cell), $cell->getStyle()->getFont());
        }

        return trim(strip_tags($html)) === '' ? null : trim($html);
    }

    public function selKeTeks(?Cell $cell): string
    {
        if ($cell === null || $cell->getValue() === null) {
            return '';
        }

        try {
            return trim((string) $cell->getFormattedValue());
        } catch (Throwable) {
            return trim((string) $cell->getValue());
        }
    }

    public function teksBerformatHtml(string $teks, mixed $font = null): string
    {
        $html = nl2br(htmlspecialchars(str_replace("\r\n", "\n", $teks), ENT_QUOTES, 'UTF-8'), false);
        if ($font === null || trim($teks) === '') {
            return $html;
        }

        if ($font->getSuperscript()) {
            $html = "<sup>{$html}</sup>";
        }
        if ($font->getSubscript()) {
            $html = "<sub>{$html}</sub>";
        }
        if ($font->getBold()) {
            $html = "<b>{$html}</b>";
        }
        if ($font->getItalic()) {
            $html = "<i>{$html}</i>";
        }
        if ($font->getUnderline() && $font->getUnderline() !== 'none') {
            $html = "<u>{$html}</u>";
        }
        if ($font->getStrikethrough()) {
            $html = "<s>{$html}</s>";
        }

        return $html;
    }

    /**
     * Tambahkan kolom yang dicari dari judulnya di baris 1 (tidak bergantung posisi kolom),
     * misal kolom "Bab". File lama tanpa kolom itu tetap bisa diimpor.
     *
     * @param  array<string, array{0: int, 1: string}>  $kolom
     * @param  array<int, string>  $judul  nama judul yang diterima (huruf besar/kecil diabaikan)
     * @return array<string, array{0: int, 1: string}>
     */
    public function tambahKolomBerjudul(Worksheet $sheet, array $kolom, string $field, array $judul): array
    {
        $dicari = array_map(fn ($j) => mb_strtolower(trim($j)), $judul);
        $maksKolom = Coordinate::columnIndexFromString($sheet->getHighestDataColumn(1));

        for ($c = 1; $c <= $maksKolom; $c++) {
            $nilai = mb_strtolower(trim($this->selKeTeks($sheet->cellExists([$c, 1]) ? $sheet->getCell([$c, 1]) : null)));
            if ($nilai !== '' && in_array($nilai, $dicari, true)) {
                $kolom[$field] = [$c - 1, 'teks'];
                break;
            }
        }

        return $kolom;
    }

    /**
     * Baca baris data (mulai baris 2) dari sheet pertama.
     *
     * @param  array<string, array{0: int, 1: string}>  $kolom
     * @return array<int, array<string, mixed>>
     */
    public function bacaBarisExcel(Worksheet $sheet, array $kolom): array
    {
        $baris = [];
        $maks = $sheet->getHighestDataRow();

        for ($r = 2; $r <= $maks; $r++) {
            $row = [];
            $kosong = true;

            foreach ($kolom as $field => [$indeks, $jenis]) {
                $coordinate = [$indeks + 1, $r];
                $cell = $sheet->cellExists($coordinate) ? $sheet->getCell($coordinate) : null;
                $row[$field] = $jenis === 'html' ? $this->selKeHtml($cell) : $this->selKeTeks($cell);

                if ($row[$field] !== null && $row[$field] !== '') {
                    $kosong = false;
                }
            }

            if (! $kosong) {
                $row['_baris'] = $r;
                $baris[] = $row;
            }
        }

        return $baris;
    }

    public function bukaSpreadsheet(string $path, ?string $extension = null): Worksheet
    {
        $eks = strtolower($extension ?: pathinfo($path, PATHINFO_EXTENSION));

        $reader = match ($eks) {
            'xlsx' => new Xlsx(),
            'xls' => new Xls(),
            'csv' => new Csv(),
            default => throw new RuntimeException('Format file tidak dikenal: .' . $eks),
        };

        return $reader->load($path)->getSheet(0);
    }

    /**
     * @return array<int, array<int, mixed>>
     */
    public function bacaArraySpreadsheet(string $path, ?string $extension = null): array
    {
        return $this->bukaSpreadsheet($path, $extension)->toArray();
    }

    /**
     * @return array{excel: ?string, media: array<string, string>, error: array<int, string>}
     */
    public function ekstrakZipImport(string $zipPath, string $folderStaging): array
    {
        $hasil = ['excel' => null, 'media' => [], 'error' => []];
        $zip = new ZipArchive();

        if ($zip->open($zipPath) !== true) {
            $hasil['error'][] = 'File ZIP tidak bisa dibuka / rusak.';

            return $hasil;
        }

        $total = 0;
        $asal = [];

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $stat = $zip->statIndex($i);
            if (! $stat) {
                continue;
            }

            $namaLengkap = str_replace('\\', '/', $stat['name']);
            $nama = basename($namaLengkap);

            if (
                str_ends_with($namaLengkap, '/')
                || $nama === ''
                || $nama[0] === '.'
                || str_contains($namaLengkap, '__MACOSX/')
                || strcasecmp($nama, 'Thumbs.db') === 0
            ) {
                continue;
            }

            $eks = strtolower(pathinfo($nama, PATHINFO_EXTENSION));
            $isExcel = in_array($eks, self::EKS_EXCEL, true);

            if (! $isExcel && ! isset(self::EKS_MEDIA[$eks])) {
                $hasil['error'][] = "File \"{$namaLengkap}\" dilewati: format tidak didukung.";
                continue;
            }

            if ($stat['size'] > self::MAKS_FILE_ZIP) {
                $hasil['error'][] = "File \"{$namaLengkap}\" terlalu besar (maks " . (self::MAKS_FILE_ZIP / 1048576) . ' MB).';
                continue;
            }

            $total += $stat['size'];
            if ($total > self::MAKS_TOTAL_ZIP) {
                $hasil['error'][] = 'Isi ZIP terlalu besar (maks ' . (self::MAKS_TOTAL_ZIP / 1048576) . ' MB).';
                break;
            }

            if ($isExcel) {
                if ($hasil['excel'] !== null) {
                    $hasil['error'][] = 'ZIP berisi lebih dari satu file Excel. Sisakan satu saja.';
                    continue;
                }
                $tujuan = $folderStaging . 'soal.' . $eks;
                file_put_contents($tujuan, $zip->getFromIndex($i));
                $hasil['excel'] = $tujuan;
                continue;
            }

            $kunci = strtolower($nama);
            if (isset($hasil['media'][$kunci])) {
                $hasil['error'][] = "Nama file \"{$nama}\" ganda (\"{$asal[$kunci]}\" dan \"{$namaLengkap}\"). Ganti salah satu namanya.";
                continue;
            }

            $namaBaru = bin2hex(random_bytes(16)) . '.' . $eks;
            file_put_contents($folderStaging . $namaBaru, $zip->getFromIndex($i));
            $hasil['media'][$kunci] = $namaBaru;
            $asal[$kunci] = $namaLengkap;
        }

        $zip->close();

        if ($hasil['excel'] === null) {
            $hasil['error'][] = 'Tidak ada file Excel (.xlsx/.xls/.csv) di dalam ZIP.';
        }

        return $hasil;
    }

    public function tipeMedia(string $namaFile): string
    {
        $eks = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

        return self::EKS_MEDIA[$eks] ?? '';
    }

    public function bersihkanStagingImport(string $folderInduk, int $umur = 86400): void
    {
        foreach (glob($folderInduk . '*', GLOB_ONLYDIR) ?: [] as $dir) {
            if (filemtime($dir) < time() - $umur) {
                $this->hapusFolder($dir);
            }
        }
    }

    public function hapusFolder(string $dir): void
    {
        if (! is_dir($dir)) {
            return;
        }

        foreach (glob(rtrim($dir, '/\\') . '/*') ?: [] as $f) {
            is_dir($f) ? $this->hapusFolder($f) : @unlink($f);
        }

        @rmdir($dir);
    }
}
