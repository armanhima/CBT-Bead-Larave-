@extends('layouts.dashboard')

@section('content')
<div class="box">
    <div class="box-header with-border">
        <h3 class="box-title">Form {{ $judul }}</h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
        </div>
    </div>
    <div class="box-body">
        <div class="row">
            <div class="col-sm-offset-4 col-sm-4">
                <div class="my-2">
                    <div class="form-horizontal form-inline">
                        <a href="{{ route('matkul.index') }}" class="btn btn-default btn-xs">
                            <i class="fa fa-arrow-left"></i> Batal
                        </a>
                        <div class="pull-right">
                            <span>Jumlah : </span><label>{{ count($matkul) }}</label>
                        </div>
                    </div>
                </div>
                <form action="{{ route('matkul.save') }}" method="post" id="matkul">
                    @csrf
                    <input type="hidden" name="mode" value="edit">
                    <table id="form-table" class="table text-center table-condensed">
                        <thead>
                            <tr>
                                <th># No</th>
                                <th>Mata Pelajaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $no = 1; @endphp
                            @foreach ($matkul as $row)
                                <tr>
                                    <td>{{ $no }}</td>
                                    <td>
                                        <div class="form-group">
                                            <input type="hidden" name="id_matkul[{{ $no }}]" value="{{ $row->id_matkul }}">
                                            <input autofocus="autofocus" onfocus="this.select()" autocomplete="off" value="{{ $row->nama_matkul }}" type="text" name="nama_matkul[{{ $no }}]" class="input-sm form-control">
                                            <small class="help-block text-right"></small>
                                        </div>
                                    </td>
                                </tr>
                                @php $no++; @endphp
                            @endforeach
                        </tbody>
                    </table>
                    <button type="submit" class="mb-4 btn btn-block btn-flat bg-purple">
                        <i class="fa fa-save"></i> Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/dist/js/app/master/matkul/edit.js') }}"></script>
@endpush
