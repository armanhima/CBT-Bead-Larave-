<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use TCPDF;

class KartuController extends Controller
{
    public function kartuPeserta(Request $request): Response|RedirectResponse
    {
        $idKelas = (int) $request->input('id_kelas');

        $dataku = DB::table('mahasiswa')
            ->join('kelas', 'mahasiswa.kelas_id', '=', 'kelas.id_kelas')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id_jurusan')
            ->where('kelas.id_kelas', $idKelas)
            ->select('mahasiswa.*', 'kelas.nama_kelas', 'jurusan.nama_jurusan')
            ->get();

        if ($dataku->isEmpty()) {
            return redirect()->back()->with('error', 'Data siswa pada kelas yang dipilih tidak ditemukan.');
        }

        $namafile = 'Kartu Peserta Ujian Kelas '.$dataku[0]->nama_kelas.' '.$dataku[0]->nama_jurusan;

        $pdf = new TCPDF('P', 'mm', 'Letter', true);
        $pdf->SetCreator(config('app.name'));
        $pdf->SetAuthor('SMK PGRI 2 Kediri');
        $pdf->SetTitle($namafile);
        $pdf->setPrintHeader(false);
        $pdf->AddPage();
        $pdf->SetFont('helvetica', '', 10);

        $cardWidth = 90;
        $cardHeight = 40;
        $horizontalSpacing = 5;
        $verticalSpacing = 6;
        $rows = 8;
        $columns = 2;

        $margins = $pdf->getMargins();
        $availableHeight = $pdf->getPageHeight() - $margins['top'] - $margins['bottom'] - ($rows - 1) * $verticalSpacing;

        $currentX = $margins['left'];
        $currentY = $margins['top'];

        $brand = e(config('app.name'));

        foreach ($dataku as $i => $row) {
            if ($currentY + $cardHeight > $availableHeight + $margins['top']) {
                $pdf->AddPage();
                $currentX = $margins['left'];
                $currentY = $margins['top'];
            }

            $nama = e($row->nama);
            $email = e($row->email);
            $nim = e($row->nim);
            $grup = e($row->nama_kelas.' '.$row->nama_jurusan);

            $cardHtml = '<div style="width: 90mm; height:30mm; border: 1px solid black;">';
            $cardHtml .= '<h4 style="border-bottom: 1px solid #26477b;text-align:center;color:#173961">'.$brand.' · SMK PGRI 2 Kediri</h4>';
            $cardHtml .= '<table style="border-spacing:3px 3px;">
            <tr>
              <td style="text-align:left">Nama Siswa</td>
              <td> : '.$nama.'</td>
            </tr>
            <tr>
              <td style="text-align:left">Username</td>
              <td> : '.$email.'</td>
            </tr>
            <tr>
              <td style="text-align:left">Password</td>
              <td> : '.$nim.'</td>
            </tr>
            <tr>
              <td style="text-align:left">Grup</td>
              <td> : '.$grup.'</td>
            </tr>
            </table>';
            $cardHtml .= '</div>';

            $pdf->writeHTMLCell($cardWidth, $cardHeight, $currentX, $currentY, $cardHtml, 0, 0, false, true, 'L');

            $currentX += $cardWidth + $horizontalSpacing;
            if ($i % $columns === $columns - 1) {
                $currentX = $margins['left'];
                $currentY += $cardHeight + $verticalSpacing;
            }
        }

        return response($pdf->Output($namafile.'.pdf', 'S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$namafile.'.pdf"',
        ]);
    }
}
