@extends('layouts.dashboard')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Form {{ $judul }}</h2>
        <div class="card-tools pull-right">
            <button type="button" class="btn card-toggle" data-card-toggle aria-expanded="true" aria-label="Ciutkan panel"><i data-lucide="minus" aria-hidden="true"></i><i data-lucide="plus" aria-hidden="true"></i></button>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-sm-offset-3 col-sm-6">
                <div class="my-2">
                    <div class="form-horizontal form-inline">
                        <a href="{{ route('kelas.index') }}" class="btn btn-default btn-xs">
                            <i class="fa fa-arrow-left"></i> Batal
                        </a>
                        <div class="pull-right">
                            <span>Jumlah : </span><label>{{ $banyak }}</label>
                        </div>
                    </div>
                </div>
                <form action="{{ route('kelas.save') }}" method="post" id="kelas">
                    @csrf
                    <input type="hidden" name="mode" value="add">
                    <table id="form-table" class="table text-center table-condensed">
                        <thead>
                            <tr>
                                <th># No</th>
                                <th>Kelas</th>
                                <th>Jurusan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @for ($i = 1; $i <= $banyak; $i++)
                                <tr>
                                    <td>{{ $i }}</td>
                                    <td>
                                        <div class="form-group">
                                            <input autofocus="autofocus" onfocus="this.select()" required="required" autocomplete="off" type="text" name="nama_kelas[{{ $i }}]" class="form-control">
                                            <span class="d-none">DON'T DELETE THIS</span>
                                            <small class="help-block text-right"></small>
                                        </div>
                                    </td>
                                    <td width="200">
                                        <div class="form-group">
                                            <select required="required" name="jurusan_id[{{ $i }}]" class="form-control input-sm select2" style="width: 100%!important">
                                                <option value="" disabled selected>-- Pilih --</option>
                                                @foreach ($jurusan as $j)
                                                    <option value="{{ $j->id_jurusan }}">{{ $j->nama_jurusan }}</option>
                                                @endforeach
                                            </select>
                                            <small class="help-block text-right"></small>
                                        </div>
                                    </td>
                                </tr>
                            @endfor
                        </tbody>
                    </table>
                    <button id="submit" type="submit" class="mb-4 btn btn-block bg-purple">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script type="text/javascript">
    var inputs = '';
    var banyak = '{{ $banyak }}';
</script>
<script src="{{ asset('assets/dist/js/app/master/kelas/add.js') }}"></script>
@endpush
