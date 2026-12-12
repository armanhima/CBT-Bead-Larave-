@extends('layouts.dashboard')

@section('content')
@php
    $pesan = $pesan ?? [];
    $staging = $pesan['staging'] ?? '';
    $stagingFiles = $pesan['staging_files'] ?? [];

    $mediaPreview = function ($nama) use ($staging, $stagingFiles) {
        if ($nama === '' || $nama === null) {
            return '';
        }
        $path = isset($stagingFiles[$nama]) ? $staging . $nama : 'uploads/bank_soal/' . $nama;
        return '<div style="max-width:120px">' . tampil_media($path, '100%') . '</div>';
    };
@endphp
<div class="box">
    <div class="box-header with-border">
        <h3 class="box-title">{{ $subjudul }}</h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
        </div>
    </div>
    <div class="box-body">
        <ul class="alert alert-info" style="padding-left: 40px">
            <li>Import soal dari Excel (<b>.xlsx</b>/.xls/.csv) menggunakan format yang sudah disediakan.</li>
            <li>Soal boleh lebih dari satu baris (tekan <b>Alt+Enter</b> di dalam sel). Format <b>tebal</b>, <i>miring</i>, <u>garis bawah</u>, subscript (H<sub>2</sub>O) dan superscript (x<sup>2</sup>) dari Excel ikut terbawa.</li>
            <li><b>Soal bergambar/audio/video:</b> tulis nama file di kolom <b>File</b> (gambar soal) atau <b>File A&ndash;E</b> (gambar opsi), lalu masukkan file Excel dan semua file tersebut ke dalam satu <b>.zip</b> dan import ZIP-nya. Nama file akan diganti otomatis oleh sistem agar tidak bentrok. Format: jpg, png, gif, bmp, mp3, wav, mp4.</li>
            <li>Kolom <b>Tipe File</b> boleh dikosongkan (terisi otomatis). Jawaban diisi A, B, C, D, atau E.</li>
            <li><b>Bab</b> (kolom paling kanan, opsional): isi nama bab/kategori soal, misal <i>Bab 1</i> atau <i>Pecahan</i>. Saat soal ujian diacak dan tidak semua soal dipakai, setiap siswa mendapat jumlah soal per bab yang sama. File format lama tanpa kolom Bab tetap bisa diimpor.</li>
            <li>Untuk data guru, hanya bisa diisi menggunakan ID Guru dan ID Matpel yang sesuai. <a data-toggle="modal" href="#jurusanId" style="text-decoration:none" class="btn btn-xs btn-primary">Lihat ID</a>.</li>
        </ul>
        <div class="text-center">
            <a href="{{ asset('uploads/import/format/soal.xlsx') }}" class="btn-default btn"><i class="fa fa-file-excel-o"></i> Download Format</a>
            <a href="{{ asset('uploads/import/format/contoh_import_soal.zip') }}" class="btn-default btn"><i class="fa fa-file-archive-o"></i> Contoh ZIP (soal bergambar)</a>
        </div>
        <br>
        @if (! empty($pesan['error']))
            <div class="alert alert-danger">{!! implode('<br>', array_map('e', $pesan['error'])) !!}</div>
        @endif
        @if (! empty($pesan['peringatan']))
            <div class="alert alert-warning"><b>Perhatian:</b><br>{!! implode('<br>', array_map('e', $pesan['peringatan'])) !!}</div>
        @endif
        <div class="row">
            <form action="{{ route('soal.preview') }}" method="post" enctype="multipart/form-data">
                @csrf
                <label for="file" class="col-sm-offset-1 col-sm-3 text-right">Pilih File</label>
                <div class="col-sm-4">
                    <div class="form-group">
                        <input type="file" name="upload_file" accept=".xlsx,.xls,.csv,.zip">
                        <p class="help-block">.xlsx / .xls / .csv, atau .zip (Excel + gambar). Maks 50 MB.</p>
                    </div>
                </div>
                <div class="col-sm-3">
                    <button name="preview" type="submit" class="btn btn-sm btn-success">Preview</button>
                </div>
            </form>
            <div class="col-sm-12">
                @if (isset($import))
                    <br>
                    <h4>Preview Data</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <td>No</td>
                                    <td>Guru</td>
                                    <td>Mata Pelajaran</td>
                                    <td>Bobot</td>
                                    <td>Bab</td>
                                    <td>Soal</td>
                                    <td>Opsi A</td>
                                    <td>Opsi B</td>
                                    <td>Opsi C</td>
                                    <td>Opsi D</td>
                                    <td>Opsi E</td>
                                    <td>Jawaban</td>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $status = true;
                                    $jmlError = 0;
                                @endphp
                                @if (empty($import))
                                    @php $status = false; @endphp
                                    <tr><td colspan="12" class="text-center">Data kosong! pastikan anda menggunakan format yang telah disediakan.</td></tr>
                                @else
                                    @foreach ($import as $data)
                                        <tr class="{{ empty($data['error']) ? '' : 'danger' }}">
                                            <td>{{ $loop->iteration }}<br><small class="text-muted">baris {{ $data['_baris'] }}</small></td>
                                            <td class="{{ $data['dosen_id'] == null ? 'bg-danger' : '' }}">
                                                {{ $data['dosen_id'] == null ? 'BELUM DIISI' : $data['dosen_id'] }}
                                            </td>
                                            <td class="{{ $data['matkul_id'] == null ? 'bg-danger' : '' }}">
                                                {{ $data['matkul_id'] == null ? 'BELUM DIISI' : $data['matkul_id'] }}
                                            </td>
                                            <td class="{{ $data['bobot'] == null ? 'bg-danger' : '' }}">
                                                {{ $data['bobot'] == null ? 'BELUM DIISI' : $data['bobot'] }}
                                            </td>
                                            <td>{{ ($data['bab'] ?? '') !== '' ? $data['bab'] : '-' }}</td>
                                            <td class="{{ $data['soal'] == null && $data['file'] == '' ? 'bg-danger' : '' }}">
                                                {!! $mediaPreview($data['file']) !!}
                                                {!! $data['soal'] !!}
                                                @foreach ($data['error'] as $err)
                                                    <div class="text-danger"><i class="fa fa-exclamation-circle"></i> {{ $err }}</div>
                                                @endforeach
                                            </td>
                                            @foreach (['a', 'b', 'c', 'd', 'e'] as $o)
                                                <td class="{{ $data['opsi_' . $o] == null && $data['file_' . $o] == '' ? 'bg-danger' : '' }}">
                                                    {!! $mediaPreview($data['file_' . $o]) !!}
                                                    {!! $data['opsi_' . $o] == null && $data['file_' . $o] == '' ? 'BELUM DIISI' : $data['opsi_' . $o] !!}
                                                </td>
                                            @endforeach
                                            <td class="{{ in_array($data['jawaban'], ['A', 'B', 'C', 'D', 'E'], true) ? '' : 'bg-danger' }}">
                                                {{ $data['jawaban'] == null ? 'BELUM DIISI' : $data['jawaban'] }}
                                            </td>
                                        </tr>
                                        @php
                                            if ($data['dosen_id'] == null || $data['matkul_id'] == null || ! empty($data['error'])) {
                                                $status = false;
                                                $jmlError++;
                                            }
                                        @endphp
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                    @if ($status)
                        @php
                            $kirim = array_map(function ($d) {
                                unset($d['error'], $d['_baris']);
                                return $d;
                            }, $import);
                        @endphp
                        <form action="{{ route('soal.do_import') }}" method="post">
                            @csrf
                            <input type="hidden" name="data" value="{{ json_encode($kirim) }}">
                            <button type="submit" class="btn btn-block btn-flat bg-purple">Import {{ count($import) }} Soal</button>
                        </form>
                    @elseif (! empty($import))
                        <div class="alert alert-danger">{{ $jmlError }} baris masih bermasalah (ditandai merah). Perbaiki file lalu preview ulang.</div>
                    @endif
                    <br>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="jurusanId">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">Data Guru</h4>
            </div>
            <div class="modal-body">
                <table id="jurusan" class="table table-condensed table-striped">
                    <thead>
                        <th>Nama Guru</th>
                        <th>ID Guru</th>
                        <th>ID Matpel</th>
                    </thead>
                    <tbody>
                        @foreach ($dosen as $j)
                            <tr>
                                <td>{{ $j->nama_dosen }}</td>
                                <td>{{ $j->id_dosen }}</td>
                                <td>{{ $j->matkul_id }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $("#jurusan").DataTable({
            "lengthMenu": [
                [5, 10, 25, 50, 100, -1],
                [5, 10, 25, 50, 100, "All"]
            ],
        });
    });
</script>
@endpush
