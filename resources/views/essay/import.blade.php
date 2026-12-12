@extends('layouts.dashboard')

@section('content')
<div class="box">
    <div class="box-header with-border">
        <h3 class="box-title">{{ $subjudul }}</h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
        </div>
    </div>
    <div class="box-body">
        <ul class="alert alert-info" style="padding-left: 40px">
            <li>Silahkan import data dari excel, menggunakan format yang sudah disediakan</li>
            <li>Data tidak boleh ada yang kosong, harus terisi semua.</li>
            <li><b>Bab</b> (kolom paling kanan, opsional): isi nama bab/kategori soal, misal <i>Bab 1</i> atau <i>Pecahan</i>. Saat soal ujian diacak dan tidak semua soal dipakai, setiap siswa mendapat jumlah soal per bab yang sama. File format lama tanpa kolom Bab tetap bisa diimpor.</li>
            <li>Untuk data matpel dan guru, hanya bisa diisi menggunakan ID Matpel dan Guru yang sesuai. <a data-toggle="modal" href="#jurusanId" style="text-decoration:none" class="btn btn-xs btn-primary">Lihat ID</a>.</li>
        </ul>
        <div class="text-center">
            <a href="{{ asset('uploads/import/format/formatessay.xls') }}" class="btn-default btn">Download Format</a>
        </div>
        <br>
        <div class="row">
            <form action="{{ route('soalessay.preview') }}" method="post" enctype="multipart/form-data">
                @csrf
                <label for="file" class="col-sm-offset-1 col-sm-3 text-right">Pilih File</label>
                <div class="col-sm-4">
                    <div class="form-group">
                        <input type="file" name="upload_file">
                    </div>
                </div>
                <div class="col-sm-3">
                    <button name="preview" type="submit" class="btn btn-sm btn-success">Preview</button>
                </div>
            </form>
            <div class="col-sm-12">
                @if (isset($import) || request()->has('preview'))
                    <br>
                    <h4>Preview Data</h4>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <td>No</td>
                                <td>Guru</td>
                                <td>Mata Pelajaran</td>
                                <td>Bab</td>
                                <td>Soal</td>
                            </tr>
                        </thead>
                        <tbody>
                            @php $status = true; @endphp
                            @if (empty($import))
                                @php $status = false; @endphp
                                <tr><td colspan="5" class="text-center">Data kosong! pastikan anda menggunakan format yang telah disediakan.</td></tr>
                            @else
                                @foreach ($import as $data)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="{{ $data['dosen_id'] == null ? 'bg-danger' : '' }}">
                                            {{ $data['dosen_id'] == null ? 'BELUM DIISI' : $data['dosen_id'] }}
                                        </td>
                                        <td class="{{ $data['matkul_id'] == null ? 'bg-danger' : '' }}">
                                            {{ $data['matkul_id'] == null ? 'BELUM DIISI' : $data['matkul_id'] }}
                                        </td>
                                        <td>{{ ($data['bab'] ?? '') !== '' ? $data['bab'] : '-' }}</td>
                                        <td class="{{ $data['essay_soal'] == null ? 'bg-danger' : '' }}">
                                            {!! $data['essay_soal'] == null ? 'BELUM DIISI' : $data['essay_soal'] !!}
                                        </td>
                                    </tr>
                                    @php
                                        if ($data['dosen_id'] == null || $data['matkul_id'] == null) {
                                            $status = false;
                                        }
                                    @endphp
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                    @if ($status)
                        <form action="{{ route('soalessay.do_import') }}" method="post">
                            @csrf
                            <input type="hidden" name="data" value="{{ json_encode($import) }}">
                            <button type="submit" class="btn btn-block btn-flat bg-purple">Import</button>
                        </form>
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
