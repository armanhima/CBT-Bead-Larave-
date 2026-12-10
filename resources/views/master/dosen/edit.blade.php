@extends('layouts.dashboard')

@section('content')
<form action="{{ route('dosen.save') }}" method="post" id="formdosen">
    @csrf
    <input type="hidden" name="method" value="edit">
    <input type="hidden" name="id_dosen" value="{{ $data->id_dosen }}">
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">Form {{ $subjudul }}</h3>
            <div class="box-tools pull-right">
                <a href="{{ route('dosen.index') }}" class="btn btn-sm btn-flat btn-warning">
                    <i class="fa fa-arrow-left"></i> Batal
                </a>
            </div>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-sm-4 col-sm-offset-4">
                    <div class="form-group">
                        <label for="nip">NIP</label>
                        <input value="{{ $data->nip }}" autofocus="autofocus" onfocus="this.select()" type="number" id="nip" class="form-control" name="nip" placeholder="NIP">
                        <small class="help-block"></small>
                    </div>
                    <div class="form-group">
                        <label for="nama_dosen">Nama Guru</label>
                        <input value="{{ $data->nama_dosen }}" type="text" class="form-control" name="nama_dosen" placeholder="Nama Guru">
                        <small class="help-block"></small>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Guru</label>
                        <input value="{{ $data->email }}" type="text" class="form-control" name="email" placeholder="Email Guru">
                        <small class="help-block"></small>
                    </div>
                    <div class="form-group">
                        <label for="matkul">Mata Pelajaran</label>
                        <select name="matkul" id="matkul" class="form-control select2" style="width: 100%!important">
                            <option value="" disabled selected>Pilih Mata Pelajaran</option>
                            @foreach ($matkul as $row)
                                <option {{ $data->matkul_id == $row->id_matkul ? 'selected' : '' }} value="{{ $row->id_matkul }}">{{ $row->nama_matkul }}</option>
                            @endforeach
                        </select>
                        <small class="help-block"></small>
                    </div>
                    <div class="form-group pull-right">
                        <button type="reset" class="btn btn-flat btn-default">
                            <i class="fa fa-rotate-left"></i> Reset
                        </button>
                        <button type="submit" id="submit" class="btn btn-flat bg-purple">
                            <i class="fa fa-pencil"></i> Update
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script src="{{ asset('assets/dist/js/app/master/dosen/edit.js') }}"></script>
@endpush
