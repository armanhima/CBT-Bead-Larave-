<?php

namespace App\Http\Controllers;

use App\Models\HasilUjian;
use App\Services\AnalisisButirUjian;
use App\Services\DataTableService;
use App\Services\UjianService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;
use TCPDF;

class HasilUjianController extends Controller
{
    public function __construct(
        protected DataTableService $dataTables,
        protected UjianService $ujianService,
        protected AnalisisButirUjian $analisisButir,
    ) {}

    public function index(Request $request): View
    {
        return view('ujian.hasil', [
            'user' => $request->user(),
            'judul' => 'Ujian',
            'subjudul' => 'Hasil Ujian',
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $user = $request->user();
        $nipDosen = $user->isDosen() ? $user->username : null;

        $query = DB::table('h_ujian as a')
            ->select(
                'b.id_ujian',
                'b.nama_ujian',
                'b.jumlah_soal',
                DB::raw('CONCAT(b.waktu, " Menit") as waktu'),
                'b.tgl_mulai',
                'c.nama_matkul',
                'd.nama_dosen'
            )
            ->join('m_ujian as b', 'a.ujian_id', '=', 'b.id_ujian')
            ->join('matkul as c', 'b.matkul_id', '=', 'c.id_matkul')
            ->join('dosen as d', 'b.dosen_id', '=', 'd.id_dosen')
            ->groupBy('b.id_ujian', 'b.nama_ujian', 'b.jumlah_soal', 'b.waktu', 'b.tgl_mulai', 'c.nama_matkul', 'd.nama_dosen');

        if ($nipDosen !== null) {
            $query->where('d.nip', $nipDosen);
        }

        return $this->dataTables->make($request, $query, [
            'id_ujian' => 'b.id_ujian',
            'nama_ujian' => 'b.nama_ujian',
            'jumlah_soal' => 'b.jumlah_soal',
            'waktu' => 'b.waktu',
            'tgl_mulai' => 'b.tgl_mulai',
            'nama_matkul' => 'c.nama_matkul',
            'nama_dosen' => 'd.nama_dosen',
        ], [], [
            'b.nama_ujian',
            'c.nama_matkul',
            'd.nama_dosen',
        ], true);
    }

    public function nilaiMhs(Request $request, int $id): JsonResponse
    {
        $this->wajibAksesUjian($request, $id);
        $this->ujianService->finalisasiKedaluwarsa(['ujian_id' => $id]);

        $query = DB::table('mahasiswa as a')
            ->select(
                'd.id',
                'a.nim',
                'a.nama',
                'b.nama_kelas',
                'c.nama_jurusan',
                'd.jml_benar',
                'd.nilai',
                'd.nilai_essay',
                'd.tgl_mulai',
                'd.tgl_selesai',
                'd.status',
                'd.jml_buka_ulang',
                'd.mahasiswa_id as idmahasiswa',
                'd.ujian_id as idujian',
                'd.list_jawaban'
            )
            ->join('kelas as b', 'a.kelas_id', '=', 'b.id_kelas')
            ->join('jurusan as c', 'b.jurusan_id', '=', 'c.id_jurusan')
            ->join('h_ujian as d', 'a.id_mahasiswa', '=', 'd.mahasiswa_id')
            ->where('d.ujian_id', $id);

        return $this->dataTables->make($request, $query, [
            'id' => 'd.id',
            'nim' => 'a.nim',
            'nama' => 'a.nama',
            'nama_kelas' => 'b.nama_kelas',
            'nama_jurusan' => 'c.nama_jurusan',
            'jml_benar' => 'd.jml_benar',
            'nilai' => 'd.nilai',
            'nilai_essay' => 'd.nilai_essay',
            'tgl_mulai' => 'd.tgl_mulai',
            'tgl_selesai' => 'd.tgl_selesai',
            'status' => 'd.status',
        ]);
    }

    public function detail(Request $request, int $id): View
    {
        $this->wajibAksesUjian($request, $id);
        $this->ujianService->finalisasiKedaluwarsa(['ujian_id' => $id]);

        return view('ujian.detail_hasil', [
            'user' => $request->user(),
            'judul' => 'Ujian',
            'subjudul' => 'Detail Hasil Ujian',
            'ujian' => $this->getUjianById($id),
            'nilai' => $this->ujianService->getHasilUjianSummary($id),
            'tidakikut' => $this->ujianService->getSiswaTidakIkut($id)->count(),
        ]);
    }

    public function cetak(int $id): RedirectResponse
    {
        return redirect()->route('ujian.list');
    }

    public function cetakDetail(Request $request, int $id): Response
    {
        $this->wajibAksesUjian($request, $id);
        $this->ujianService->finalisasiKedaluwarsa(['ujian_id' => $id]);
        $ujian = $this->getUjianById($id);
        $nilai = $this->ujianService->getHasilUjianSummary($id);
        $hasil = $this->barisRingkasan($id);

        $pdf = new class(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false) extends TCPDF
        {
            public function Header(): void
            {
                $this->SetFont('helvetica', 'B', 18);
                $this->SetY(13);
                $this->Cell(0, 15, config('app.name').' · Hasil Ujian', 0, false, 'C', 0, '', 0, false, 'M', 'M');
            }

            public function Footer(): void
            {
                $this->SetY(-15);
                $this->SetFont('helvetica', 'I', 8);
                $this->Cell(0, 10, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'R', 0, '', 0, false, 'T', 'M');
            }
        };

        $pdf->SetCreator(config('app.name'));
        $pdf->SetAuthor('BeAD IT Consultant');
        $pdf->SetTitle('Hasil Ujian');
        $pdf->setHeaderFont([PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN]);
        $pdf->setFooterFont([PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA]);
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        $pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
        $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
        $pdf->SetAutoPageBreak(true, PDF_MARGIN_BOTTOM);
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
        $pdf->SetFont('helvetica', '', 10);
        $pdf->AddPage();

        $mulai = format_tanggal_id($ujian->tgl_mulai);
        $selesai = format_tanggal_id($ujian->terlambat);
        $namaUjian = e($ujian->nama_ujian);
        $namaMatkul = e($ujian->nama_matkul);
        $namaDosen = e($ujian->nama_dosen);

        $html = <<<EOD
        <table>
            <tr>
                <th>Nama Ujian</th>
                <td>{$namaUjian}</td>
                <th>Matpel</th>
                <td>{$namaMatkul}</td>
            </tr>
            <tr>
                <th>Jumlah Soal</th>
                <td>{$ujian->jumlah_soal}</td>
                <th>Guru</th>
                <td>{$namaDosen}</td>
            </tr>
            <tr>
                <th>Waktu</th>
                <td>{$ujian->waktu} Menit</td>
                <th>Nilai Terendah</th>
                <td>{$nilai->min_nilai}</td>
            </tr>
            <tr>
                <th>Tanggal Mulai</th>
                <td>{$mulai}</td>
                <th>Nilai Tertinggi</th>
                <td>{$nilai->max_nilai}</td>
            </tr>
            <tr>
                <th>Tanggal Selesai</th>
                <td>{$selesai}</td>
                <th>Rata-rata Nilai</th>
                <td>{$nilai->avg_nilai}</td>
            </tr>
        </table>
        <br><br><br>
        <table border="1" style="border-collapse:collapse">
            <thead>
                <tr align="center">
                    <th width="5%">No.</th>
                    <th width="15%">NIS</th>
                    <th width="35%">Nama</th>
                    <th width="10%">Kelas</th>
                    <th width="15%">Jurusan</th>
                    <th width="10%">Benar</th>
                    <th width="10%">Nilai</th>
                </tr>
            </thead>
            <tbody>
        EOD;

        $no = 1;
        foreach ($hasil as $row) {
            $nim = e($row->nim);
            $nama = e($row->nama);
            $kelas = e($row->nama_kelas);
            $jurusan = e($row->nama_jurusan);
            $html .= <<<EOD
                <tr>
                    <td align="center" width="5%">{$no}</td>
                    <td align="center" width="15%">{$nim}</td>
                    <td width="35%">{$nama}</td>
                    <td align="center" width="10%">{$kelas}</td>
                    <td align="center" width="15%">{$jurusan}</td>
                    <td align="center" width="10%">{$row->jml_benar}</td>
                    <td align="center" width="10%">{$row->nilai}</td>
                </tr>
            EOD;
            $no++;
        }

        $html .= '</tbody></table>';

        $pdf->writeHTML($html, true, 0, true, 0);
        $pdf->lastPage();

        $fileName = 'Hasil Ujian '.$ujian->nama_ujian.'.pdf';

        return response($pdf->Output($fileName, 'S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$fileName.'"',
        ]);
    }

    public function cetakExcel(Request $request, int $id): StreamedResponse
    {
        $this->wajibAksesUjian($request, $id);
        $this->ujianService->finalisasiKedaluwarsa(['ujian_id' => $id]);
        $ujian = $this->getUjianById($id);
        $hasil = $this->barisRingkasan($id);

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();

        $namaUjian = $ujian->nama_ujian ?? 'Ujian';
        $sheet->mergeCells('B2:H3');
        $sheet->setCellValue('B2', 'Hasil Ujian '.$namaUjian);
        $sheet->getStyle('B2')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('B5:H5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('E:H')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('B')->getAlignment()->setHorizontal('center');

        $sheet->setCellValue('B5', 'NO');
        $sheet->setCellValue('C5', 'NIS');
        $sheet->setCellValue('D5', 'NAMA');
        $sheet->setCellValue('E5', 'KELAS');
        $sheet->setCellValue('F5', 'JURUSAN');
        $sheet->setCellValue('G5', 'BENAR');
        $sheet->setCellValue('H5', 'NILAI');

        $no = 1;
        $numrow = 6;
        foreach ($hasil as $data) {
            $sheet->setCellValue('B'.$numrow, $no);
            $sheet->setCellValueExplicit('C'.$numrow, $data->nim, DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('D'.$numrow, $data->nama, DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('E'.$numrow, $data->nama_kelas, DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('F'.$numrow, $data->nama_jurusan, DataType::TYPE_STRING);
            $sheet->setCellValue('G'.$numrow, $data->jml_benar);
            $sheet->setCellValue('H'.$numrow, $data->nilai);
            $numrow++;
            $no++;
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = str_replace(['/', '\\'], '-', $namaUjian).'.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    public function analisis(Request $request, int $id): View
    {
        $this->wajibAksesUjian($request, $id);
        $this->ujianService->finalisasiKedaluwarsa(['ujian_id' => $id]);

        return view('ujian.analisis', $this->analisisButir->ringkasan($id) + [
            'judul' => 'Ujian',
            'subjudul' => 'Analisis Butir Soal',
            'ujian' => $this->getUjianById($id),
            'opsi' => AnalisisButirUjian::OPSI,
        ]);
    }

    public function export(Request $request, int $id): StreamedResponse
    {
        $mode = $request->validate(['mode' => ['sometimes', 'in:summary,detail']])['mode'] ?? 'summary';
        if ($mode === 'summary') {
            return $this->cetakExcel($request, $id);
        }

        $this->wajibAksesUjian($request, $id);
        $this->ujianService->finalisasiKedaluwarsa(['ujian_id' => $id]);

        return response()->streamDownload(
            fn () => $this->analisisButir->tulisCsv($id),
            "ujian-{$id}-jawaban-detail.csv",
            ['Content-Type' => 'text/csv; charset=UTF-8', 'Cache-Control' => 'no-store'],
        );
    }

    public function resetUjian(Request $request): JsonResponse
    {
        $siswaId = $request->input('siswa');
        $ujianId = (int) $request->input('ujian');
        $this->wajibAksesUjian($request, $ujianId);

        if (! $siswaId) {
            return response()->json(['status' => false]);
        }

        $deleted = HasilUjian::where('mahasiswa_id', $siswaId)
            ->where('ujian_id', $ujianId)
            ->delete();

        return response()->json([
            'status' => $deleted > 0,
            'msg' => 'Sudah Update',
        ]);
    }

    public function cekTidakIkut(Request $request): View
    {
        $id = (int) $request->query('idujian');
        $this->wajibAksesUjian($request, $id);

        return view('ujian.tidak_ikut', [
            'user' => $request->user(),
            'judul' => 'Ujian',
            'subjudul' => 'List Siswa Tidak Ikut Ujian',
            'ujian' => $this->getUjianById($id),
            'data' => $this->ujianService->getSiswaTidakIkut($id),
        ]);
    }

    /**
     * Admin boleh mengakses semua ujian; dosen hanya ujian miliknya sendiri.
     */
    private function wajibAksesUjian(Request $request, int $id): void
    {
        if (! $this->ujianService->bolehAksesUjian($request->user(), $this->getUjianById($id))) {
            abort(403, 'Anda tidak memiliki hak untuk mengakses ujian ini.');
        }
    }

    private function getUjianById(int $id): ?object
    {
        return DB::table('m_ujian as a')
            ->join('dosen as b', 'a.dosen_id', '=', 'b.id_dosen')
            ->join('matkul as c', 'a.matkul_id', '=', 'c.id_matkul')
            ->where('a.id_ujian', $id)
            ->select('a.*', 'b.nama_dosen', 'c.nama_matkul')
            ->first();
    }

    private function barisRingkasan(int $id): Collection
    {
        return DB::table('mahasiswa as a')
            ->select(
                'a.nim',
                'a.nama',
                'b.nama_kelas',
                'c.nama_jurusan',
                'd.jml_benar',
                'd.nilai'
            )
            ->join('kelas as b', 'a.kelas_id', '=', 'b.id_kelas')
            ->join('jurusan as c', 'b.jurusan_id', '=', 'c.id_jurusan')
            ->join('h_ujian as d', 'a.id_mahasiswa', '=', 'd.mahasiswa_id')
            ->where('d.ujian_id', $id)
            ->orderBy('a.kelas_id')
            ->orderBy('a.nama', 'asc')
            ->get();
    }
}
