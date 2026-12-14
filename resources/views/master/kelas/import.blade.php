@extends('layouts.dashboard')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">{{ $subjudul }}</h2>
        <div class="card-tools pull-right">
            <button type="button" class="btn card-toggle" data-card-toggle aria-expanded="true" aria-label="Ciutkan panel"><i data-lucide="minus" aria-hidden="true"></i><i data-lucide="plus" aria-hidden="true"></i></button>
        </div>
    </div>
    <div class="card-body">
        <ul class="alert alert-info" style="padding-left: 40px">
            <li>Silahkan import data dari excel, menggunakan format yang sudah disediakan</li>
            <li>Data tidak boleh ada yang kosong, harus terisi semua.</li>
            <li>Untuk data jurusan, hanya bisa diisi menggunakan ID Jurusan. <a data-bs-toggle="modal" href="#jurusanId" style="text-decoration:none" class="btn btn-xs btn-primary">Lihat ID</a>.</li>
        </ul>
        <div class="text-center">
            <a href="{{ asset('uploads/import/format/kelas.xlsx') }}" class="btn-default btn">Unduh template</a>
        </div>
        <br>
        <div class="row">
            @include('layouts.partials.import-form', ['action' => route('kelas.preview')])
            <div class="col-sm-6 col-sm-offset-3">
                @if (isset($import) || request()->has('preview'))
                    <br>
                    <h4>Pratinjau data</h4>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <td>No</td>
                                <td>Kelas</td>
                                <td>Program Keahlian</td>
                            </tr>
                        </thead>
                        <tbody>
                            @php $status = true; @endphp
                            @if (empty($import))
                                @php $status = false; @endphp
                                <tr><td colspan="3" class="text-center">Data kosong! pastikan anda menggunakan format yang telah disediakan.</td></tr>
                            @else
                                @foreach ($import as $data)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="{{ $data['kelas'] == null ? 'bg-danger' : '' }}">
                                            {{ $data['kelas'] == null ? 'BELUM DIISI' : $data['kelas'] }}
                                        </td>
                                        <td class="{{ $data['jurusan'] == null ? 'bg-danger' : '' }}">
                                            {{ $data['jurusan'] == null ? 'BELUM DIISI' : $data['jurusan'] }}
                                        </td>
                                    </tr>
                                    @php
                                        if ($data['kelas'] == null || $data['jurusan'] == null) {
                                            $status = false;
                                        }
                                    @endphp
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                    @if ($status)
                        <form action="{{ route('kelas.do_import') }}" method="post">
                            @csrf
                            <input type="hidden" name="data" value="{{ json_encode($import) }}">
                            <button type="submit" class="btn btn-block bg-purple">Impor</button>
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
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">Data Program Keahlian</h4>
            </div>
            <div class="modal-body">
                <table id="jurusan" class="table table-condensed table-striped">
                    <thead>
                        <th>ID</th>
                        <th>Program Keahlian</th>
                    </thead>
                    <tbody>
                        @foreach ($jurusan as $j)
                            <tr>
                                <td>{{ $j->id_jurusan }}</td>
                                <td>{{ $j->nama_jurusan }}</td>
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
