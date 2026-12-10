@extends('layouts.topnav')

@section('content')
<div class="callout callout-info">
    <h4>Peraturan Ujian!</h4>
    <p>Dikerjakan sendiri-sendiri</p>
</div>
<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title">Konfirmasi Data</h3>
    </div>
    <div class="box-body">
        <span id="id_ujian" data-key="{{ $encrypted_id }}"></span>
        <div class="row">
            <div class="col-sm-6">
                <table class="table table-bordered">
                    <tr>
                        <th>Nama</th>
                        <td>{{ $mhs->nama ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Dosen</th>
                        <td>{{ $ujian->nama_dosen ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Kelas/Jurusan</th>
                        <td>{{ $mhs->nama_kelas ?? '-' }} / {{ $mhs->nama_jurusan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Nama Ujian</th>
                        <td>{{ $ujian->nama_ujian_essay }}</td>
                    </tr>
                    <tr>
                        <th>Jumlah Soal</th>
                        <td>{{ $ujian->jumlah_soal_essay }}</td>
                    </tr>
                    <tr>
                        <th>Waktu</th>
                        <td>{{ $ujian->waktu_essay }} Menit</td>
                    </tr>
                    <tr>
                        <th>Terlambat</th>
                        <td>
                            {{ format_tanggal_id($ujian->tgl_akhir_essay, 'd F Y') }}
                            {{ date('H:i:s', strtotime($ujian->tgl_akhir_essay)) }}
                        </td>
                    </tr>
                    <tr>
                        <th style="vertical-align:middle">Token</th>
                        <td>
                            <input autocomplete="off" id="token" placeholder="Token" type="text" class="input-sm form-control">
                        </td>
                    </tr>
                </table>
            </div>
            <div class="col-sm-6">
                <div class="box box-solid">
                    <div class="box-body pb-0">
                        <div class="callout callout-info">
                            <p>Waktu boleh mengerjakan ujian adalah saat tombol "MULAI" berwarna hijau.</p>
                        </div>
                        @php
                            $mulai = strtotime($ujian->tgl_mulai_essay);
                            $terlambat = strtotime($ujian->tgl_akhir_essay);
                            $now = time();
                        @endphp
                        @if ($mulai > $now)
                            <div class="callout callout-success">
                                <strong><i class="fa fa-clock-o"></i> Ujian akan dimulai pada</strong>
                                <br>
                                <span class="countdown" data-time="{{ date('Y-m-d H:i:s', $mulai) }}" data-sisa="{{ $mulai - $now }}">00 Hari, 00 Jam, 00 Menit, 00 Detik</span><br>
                            </div>
                        @elseif ($terlambat > $now)
                            <button id="btncek" data-id="{{ $ujian->id_ujian_essay }}" class="btn btn-success btn-lg mb-4">
                                <i class="fa fa-pencil"></i> Mulai
                            </button>
                            <div class="callout callout-danger">
                                <i class="fa fa-clock-o"></i> <strong class="countdown" data-time="{{ date('Y-m-d H:i:s', $terlambat) }}" data-sisa="{{ $terlambat - $now }}">00 Hari, 00 Jam, 00 Menit, 00 Detik</strong><br>
                                Batas waktu menekan tombol mulai.
                            </div>
                        @else
                            <div class="callout callout-danger">
                                Waktu untuk menekan tombol <strong>"MULAI"</strong> sudah habis.<br>
                                Silahkan hubungi dosen anda untuk bisa mengikuti ujian pengganti.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/dist/js/app/ujianessay/token.js') }}"></script>
@endpush
