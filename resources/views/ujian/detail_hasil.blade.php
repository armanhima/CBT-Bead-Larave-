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
        <div class="row">
            <div class="col-sm-12 mb-4">
                <a href="{{ route('hasilujian.index') }}" class="btn btn-sm btn-default"><i class="fa fa-arrow-left"></i> Kembali</a>
                <button type="button" onclick="reload_ajax()" class="btn btn-sm bg-purple"><i class="fa fa-refresh"></i> Muat ulang</button>
                <div class="mt-3 flex flex-wrap gap-2">
                    <a href="{{ route('pengawasan.detail', ['pg', $ujian->id_ujian]) }}" class="btn btn-default btn-sm">Panel pengawas</a>
                    <a href="{{ route('hasilujian.analisis', $ujian->id_ujian) }}" class="btn btn-default btn-sm">Analisis butir soal</a>
                    <a target="_blank" rel="noopener" href="{{ route('hasilujian.cetak_detail', $ujian->id_ujian) }}" class="btn btn-default btn-sm">Ringkasan (PDF)</a>
                    <a href="{{ route('hasilujian.export', [$ujian->id_ujian, 'mode' => 'summary']) }}" class="btn btn-default btn-sm">Ringkasan (XLSX)</a>
                    <a href="{{ route('hasilujian.export', [$ujian->id_ujian, 'mode' => 'detail']) }}" class="btn btn-primary btn-sm">Detail jawaban (CSV)</a>
                    <a href="{{ route('panduan', 'guru') }}#unduh-dan-buka-nilai" class="btn btn-default btn-sm">Panduan ekspor</a>
                </div>
                <p class="m-0 mt-2 text-sm text-muted">Detail jawaban berisi pilihan per soal dari peserta yang sudah selesai.</p>
            </div>
            <div class="col-sm-6">
                <table class="table w-100">
                    <tr>
                        <th>Nama Ujian</th>
                        <td>{{ $ujian->nama_ujian }}</td>
                    </tr>
                    <tr>
                        <th>Jumlah Soal</th>
                        <td>{{ $ujian->jumlah_soal }}</td>
                    </tr>
                    <tr>
                        <th>Waktu</th>
                        <td>{{ $ujian->waktu }} Menit</td>
                    </tr>
                    <tr>
                        <th>Tanggal Mulai</th>
                        <td>{{ format_tanggal_id($ujian->tgl_mulai) }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Selesai</th>
                        <td>{{ format_tanggal_id($ujian->terlambat) }}</td>
                    </tr>
                    <tr>
                        <th>Siswa Tidak Ikut</th>
                        <td><a href="{{ route('hasilujian.tidak_ikut', ['idujian' => $ujian->id_ujian]) }}">{{ $tidakikut }}</a></td>
                    </tr>
                </table>
            </div>
            <div class="col-sm-6">
                <table class="table w-100">
                    <tr>
                        <th>Mata Pelajaran</th>
                        <td>{{ $ujian->nama_matkul }}</td>
                    </tr>
                    <tr>
                        <th>Guru</th>
                        <td>{{ $ujian->nama_dosen }}</td>
                    </tr>
                    <tr>
                        <th>Nilai Terendah</th>
                        <td>{{ $nilai->min_nilai }}</td>
                    </tr>
                    <tr>
                        <th>Nilai Tertinggi</th>
                        <td>{{ $nilai->max_nilai }}</td>
                    </tr>
                    <tr>
                        <th>Rata-rata Nilai</th>
                        <td>{{ $nilai->avg_nilai }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="table-responsive px-4 pb-3" style="border: 0">
        <table id="detail_hasil" class="w-100 table table-striped table-bordered table-hover">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Program Keahlian</th>
                    <th>Jumlah Benar</th>
                    <th>Nilai</th>
                    <th>Tgl Mulai</th>
                    <th>Status</th>
                    <th>Aksi</th>
                    <th>Jawaban</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>No.</th>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Program Keahlian</th>
                    <th>Jumlah Benar</th>
                    <th>Nilai</th>
                    <th>Tgl Mulai</th>
                    <th>Status</th>
                    <th>Aksi</th>
                    <th>Jawaban</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script type="text/javascript">
    var id = '{{ $ujian->id_ujian }}';
    var anti_curang = '{{ $ujian->status_curang }}';
</script>
<script src="{{ asset('assets/dist/js/app/ujian/detail_hasil.js') }}"></script>
@endpush
