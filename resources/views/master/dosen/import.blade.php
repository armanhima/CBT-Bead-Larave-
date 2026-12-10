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
            <li>Untuk data Mata Kuliah, hanya bisa diisi menggunakan ID Mata Kuliah. <a data-toggle="modal" href="#matkulId" style="text-decoration:none" class="btn btn-xs btn-primary">Lihat ID</a>.</li>
        </ul>
        <div class="text-center">
            <a href="{{ asset('uploads/import/format/dosen.xlsx') }}" class="btn-default btn">Download Format</a>
        </div>
        <br>
        <div class="row">
            <form action="{{ route('dosen.preview') }}" method="post" enctype="multipart/form-data">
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
            <div class="col-sm-6 col-sm-offset-3">
                @if (isset($import) || request()->has('preview'))
                    <br>
                    <h4>Preview Data</h4>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <td>No</td>
                                <td>NIP</td>
                                <td>Nama</td>
                                <td>Email</td>
                                <td>ID Mata Pelajaran</td>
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
                                        <td class="{{ $data['nip'] == null ? 'bg-danger' : '' }}">
                                            {{ $data['nip'] == null ? 'BELUM DIISI' : $data['nip'] }}
                                        </td>
                                        <td class="{{ $data['nama_dosen'] == null ? 'bg-danger' : '' }}">
                                            {{ $data['nama_dosen'] == null ? 'BELUM DIISI' : $data['nama_dosen'] }}
                                        </td>
                                        <td class="{{ $data['email'] == null ? 'bg-danger' : '' }}">
                                            {{ $data['email'] == null ? 'BELUM DIISI' : $data['email'] }}
                                        </td>
                                        <td class="{{ $data['matkul_id'] == null ? 'bg-danger' : '' }}">
                                            {{ $data['matkul_id'] == null ? 'BELUM DIISI' : $data['matkul_id'] }}
                                        </td>
                                    </tr>
                                    @php
                                        if ($data['nip'] == null || $data['nama_dosen'] == null || $data['email'] == null || $data['matkul_id'] == null) {
                                            $status = false;
                                        }
                                    @endphp
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                    @if ($status)
                        <form action="{{ route('dosen.do_import') }}" method="post">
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

<div class="modal fade" id="matkulId">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">Data Mata Pelajaran</h4>
            </div>
            <div class="modal-body">
                <table id="matkul" class="table table-condensed table-striped">
                    <thead>
                        <th>ID</th>
                        <th>Mata Pelajaran</th>
                    </thead>
                    <tbody>
                        @foreach ($matkul as $m)
                            <tr>
                                <td>{{ $m->id_matkul }}</td>
                                <td>{{ $m->nama_matkul }}</td>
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
        $("#matkul").DataTable({
            "lengthMenu": [
                [5, 10, 25, 50, 100, -1],
                [5, 10, 25, 50, 100, "All"]
            ],
        });
    });
</script>
@endpush
