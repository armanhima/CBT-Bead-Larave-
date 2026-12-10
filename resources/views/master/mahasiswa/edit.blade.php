@extends('layouts.dashboard')

@section('content')
<div class="box">
    <div class="box-header with-border">
        <h3 class="box-title">Form {{ $judul }}</h3>
        <div class="box-tools pull-right">
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-sm btn-flat btn-warning">
                <i class="fa fa-arrow-left"></i> Batal
            </a>
        </div>
    </div>
    <div class="box-body">
        <div class="row">
            <div class="col-sm-4 col-sm-offset-4">
                <form action="{{ route('mahasiswa.save') }}" method="post" id="mahasiswa">
                    @csrf
                    <input type="hidden" name="method" value="edit">
                    <input type="hidden" name="id_mahasiswa" value="{{ $mahasiswa->id_mahasiswa }}">
                    <div class="form-group">
                        <label for="nim">NIM</label>
                        <input value="{{ $mahasiswa->nim }}" autofocus="autofocus" onfocus="this.select()" placeholder="NIM" type="text" name="nim" class="form-control">
                        <small class="help-block"></small>
                    </div>
                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input value="{{ $mahasiswa->nama }}" placeholder="Nama" type="text" name="nama" class="form-control">
                        <small class="help-block"></small>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input value="{{ $mahasiswa->email }}" placeholder="Email" type="email" name="email" class="form-control">
                        <small class="help-block"></small>
                    </div>
                    <div class="form-group">
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control select2">
                            <option value="">-- Pilih --</option>
                            <option {{ $mahasiswa->jenis_kelamin === 'L' ? 'selected' : '' }} value="L">Laki-laki</option>
                            <option {{ $mahasiswa->jenis_kelamin === 'P' ? 'selected' : '' }} value="P">Perempuan</option>
                        </select>
                        <small class="help-block"></small>
                    </div>
                    <div class="form-group">
                        <label for="jurusan">Program Keahlian</label>
                        <select id="jurusan" name="jurusan" class="form-control select2">
                            <option value="" disabled selected>-- Pilih --</option>
                            @foreach ($jurusan as $j)
                                <option {{ $mahasiswa->id_jurusan == $j->id_jurusan ? 'selected' : '' }} value="{{ $j->id_jurusan }}">
                                    {{ $j->nama_jurusan }}
                                </option>
                            @endforeach
                        </select>
                        <small class="help-block"></small>
                    </div>
                    <div class="form-group">
                        <label for="kelas">Kelas</label>
                        <select id="kelas" name="kelas" class="form-control select2">
                            <option value="" disabled selected>-- Pilih --</option>
                            @foreach ($kelas as $k)
                                <option {{ $mahasiswa->id_kelas == $k->id_kelas ? 'selected' : '' }} value="{{ $k->id_kelas }}">
                                    {{ $k->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                        <small class="help-block"></small>
                    </div>
                    <div class="form-group pull-right">
                        <button type="reset" class="btn btn-flat btn-default"><i class="fa fa-rotate-left"></i> Reset</button>
                        <button type="submit" id="submit" class="btn btn-flat bg-purple"><i class="fa fa-save"></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/dist/js/app/master/mahasiswa/edit.js') }}"></script>
@endpush
