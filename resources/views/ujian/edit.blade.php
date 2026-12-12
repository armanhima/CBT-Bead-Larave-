@extends('layouts.dashboard')

@section('content')
<div class="box">
    <div class="box-header with-border">
        <h3 class="box-title">{{ $subjudul }}</h3>
        <div class="box-tools pull-right">
            <a href="{{ route('ujian.master') }}" class="btn btn-sm btn-flat btn-warning">
                <i class="fa fa-arrow-left"></i> Batal
            </a>
        </div>
    </div>
    <div class="box-body">
        <div class="row">
            <div class="col-sm-4">
                <div class="alert bg-purple">
                    <h4>Mata Kuliah <i class="fa fa-book pull-right"></i></h4>
                    <p>{{ $matkul->nama_matkul ?? '-' }}</p>
                </div>
                <div class="alert bg-purple">
                    <h4>Dosen <i class="fa fa-address-book-o pull-right"></i></h4>
                    <p>{{ $dosen->nama_dosen ?? '-' }}</p>
                </div>
            </div>
            <div class="col-sm-4">
                <form action="{{ route('ujian.save') }}" method="post" id="formujian">
                    @csrf
                    <input type="hidden" name="method" value="edit">
                    <input type="hidden" name="dosen_id" value="{{ $dosen->id_dosen ?? '' }}">
                    <input type="hidden" name="matkul_id" value="{{ $matkul->matkul_id ?? '' }}">
                    <input type="hidden" name="id_ujian" value="{{ $ujian->id_ujian }}">
                    <div class="form-group">
                        <label for="nama_ujian">Nama Ujian</label>
                        <input value="{{ $ujian->nama_ujian }}" autofocus="autofocus" onfocus="this.select()" placeholder="Nama Ujian" type="text" class="form-control" name="nama_ujian">
                        <small class="help-block"></small>
                    </div>
                    <div class="form-group">
                        <label for="jumlah_soal">Jumlah Soal</label>
                        <input value="{{ $ujian->jumlah_soal }}" placeholder="Jumlah Soal" type="number" class="form-control" name="jumlah_soal">
                        <small class="help-block"></small>
                        @if (count($komposisi_bab) > 1)
                            <p class="text-muted" style="margin:4px 0 0"><small>
                                Bank soal Anda: {{ collect($komposisi_bab)->map(fn ($n, $bab) => "$bab ($n)")->implode(', ') }}.
                                Jika jenis soal <b>Acak</b>, soal diambil sebanding dari tiap bab sehingga semua siswa mendapat komposisi bab yang sama.
                            </small></p>
                        @endif
                    </div>
                    <div class="form-group">
                        <label for="tgl_mulai">Tanggal Mulai</label>
                        <input id="tgl_mulai" name="tgl_mulai" type="text" class="datetimepicker form-control" placeholder="Tanggal Mulai">
                        <small class="help-block"></small>
                    </div>
                    <div class="form-group">
                        <label for="tgl_selesai">Tanggal Selesai</label>
                        <input id="tgl_selesai" name="tgl_selesai" type="text" class="datetimepicker form-control" placeholder="Tanggal Selesai">
                        <small class="help-block"></small>
                    </div>
                    <div class="form-group">
                        <label for="waktu">Waktu</label>
                        <input value="{{ $ujian->waktu }}" placeholder="menit" type="number" class="form-control" name="waktu">
                        <small class="help-block"></small>
                    </div>
                    <div class="form-group">
                        <label for="jenis">Acak Soal</label>
                        <select name="jenis" class="form-control">
                            <option value="" disabled selected>--- Pilih ---</option>
                            <option {{ $ujian->jenis === 'acak' ? 'selected' : '' }} value="acak">Acak Soal</option>
                            <option {{ $ujian->jenis === 'urut' ? 'selected' : '' }} value="urut">Urut Soal</option>
                        </select>
                        <small class="help-block"></small>
                    </div>
                    <div class="form-group">
                        <label for="status_essay">Soal Essay</label>
                        <select name="status_essay" class="form-control">
                            <option value="" disabled selected>--- Status Soal Essay ---</option>
                            <option {{ (string) $ujian->status_essay === '0' ? 'selected' : '' }} value="0">NonAktif</option>
                            <option {{ (string) $ujian->status_essay === '1' ? 'selected' : '' }} value="1">Aktif</option>
                        </select>
                        <small class="help-block"></small>
                    </div>
                    <div class="form-group">
                        <label for="status_curang">Fitur Anti Curang</label>
                        <select name="status_curang" class="form-control">
                            <option value="" disabled selected>--- Status Anti Curang ---</option>
                            <option {{ (string) $ujian->status_curang === '0' ? 'selected' : '' }} value="0">NonAktif</option>
                            <option {{ (string) $ujian->status_curang === '1' ? 'selected' : '' }} value="1">Aktif</option>
                        </select>
                        <small class="help-block"></small>
                        <p class="text-muted" style="margin:4px 0 0"><small>Aktif: siswa yang keluar (koneksi putus, browser tertutup) tetap bisa melanjutkan, tetapi setiap buka ulang lembar soal dicatat dan tampil di Hasil Ujian.</small></p>
                    </div>
                    <div class="form-group">
                        <label for="status_ujian">Status Ujian</label>
                        <select name="status_ujian" class="form-control">
                            <option value="" disabled selected>--- Status Ujian ---</option>
                            <option {{ (string) $ujian->status_ujian === '0' ? 'selected' : '' }} value="0">NonAktif</option>
                            <option {{ (string) $ujian->status_ujian === '1' ? 'selected' : '' }} value="1">Aktif</option>
                        </select>
                        <small class="help-block"></small>
                    </div>
                    <div class="form-group pull-right">
                        <button type="reset" class="btn btn-default btn-flat">
                            <i class="fa fa-rotate-left"></i> Reset
                        </button>
                        <button id="submit" type="submit" class="btn btn-flat bg-purple"><i class="fa fa-save"></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script type="text/javascript">
    var tgl_mulai = '{{ $ujian->tgl_mulai }}';
    var terlambat = '{{ $ujian->terlambat }}';
</script>
<script src="{{ asset('assets/dist/js/app/ujian/edit.js') }}"></script>
@endpush
