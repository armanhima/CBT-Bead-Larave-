@extends('layouts.dashboard')

@section('content')
<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title">Form {{ $judul }}</h3>
        <div class="box-tools pull-right">
            <a href="{{ route('jurusanmatkul.index') }}" class="btn btn-warning btn-flat btn-sm">
                <i class="fa fa-arrow-left"></i> Batal
            </a>
        </div>
    </div>
    <div class="box-body">
        <div class="row">
            <div class="col-sm-4 col-sm-offset-4">
                <form action="{{ route('jurusanmatkul.save') }}" method="post" id="jurusanmatkul">
                    @csrf
                    <input type="hidden" name="method" value="edit">
                    <input type="hidden" name="matkul_id" value="{{ $id_matkul }}">
                    <div class="form-group">
                        <label>Mata Pelajaran</label>
                        <input type="text" readonly="readonly" value="{{ $matkul->nama_matkul }}" class="form-control">
                        <small class="help-block text-right"></small>
                    </div>
                    <div class="form-group">
                        <label>Program Keahlian</label>
                        @php
                            $sj = collect($jurusan)->pluck('id_jurusan')->all();
                        @endphp
                        <select id="jurusan" multiple="multiple" name="jurusan_id[]" class="form-control select2" style="width: 100%!important">
                            @foreach ($all_jurusan as $m)
                                <option {{ in_array($m->id_jurusan, $sj) ? 'selected' : '' }} value="{{ $m->id_jurusan }}">{{ $m->nama_jurusan }}</option>
                            @endforeach
                        </select>
                        <small class="help-block text-right"></small>
                    </div>
                    <div class="form-group pull-right">
                        <button type="reset" class="btn btn-flat btn-default">
                            <i class="fa fa-rotate-left"></i> Reset
                        </button>
                        <button id="submit" type="submit" class="btn btn-flat bg-purple">
                            <i class="fa fa-save"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/dist/js/app/relasi/jurusanmatkul/edit.js') }}"></script>
@endpush
