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
                            <span>Jumlah : </span><label>{{ count($kelas) }}</label>
                        </div>
                    </div>
                </div>
                <form action="{{ route('kelas.save') }}" method="post" id="kelas">
                    @csrf
                    <input type="hidden" name="mode" value="edit">
                    <table id="form-table" class="table text-center table-condensed">
                        <thead>
                            <tr>
                                <th># No</th>
                                <th>Kelas</th>
                                <th>Program Keahlian</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i = 1; @endphp
                            @foreach ($kelas as $row)
                                <tr>
                                    <td>{{ $i }}</td>
                                    <td>
                                        <div class="form-group">
                                            <input type="hidden" name="id_kelas[{{ $i }}]" value="{{ $row->id_kelas }}">
                                            <input required="required" autofocus="autofocus" onfocus="this.select()" value="{{ $row->nama_kelas }}" type="text" name="nama_kelas[{{ $i }}]" class="form-control">
                                            <span class="d-none">DON'T DELETE THIS</span>
                                            <small class="help-block text-right"></small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-group">
                                            <select required="required" name="jurusan_id[{{ $i }}]" class="input-sm form-control select2" style="width: 100%!important">
                                                <option value="" disabled>-- Pilih --</option>
                                                @foreach ($jurusan as $j)
                                                    <option {{ $row->jurusan_id == $j->id_jurusan ? 'selected' : '' }} value="{{ $j->id_jurusan }}">{{ $j->nama_jurusan }}</option>
                                                @endforeach
                                            </select>
                                            <small class="help-block text-right"></small>
                                        </div>
                                    </td>
                                </tr>
                                @php $i++; @endphp
                            @endforeach
                        </tbody>
                    </table>
                    <button id="submit" type="submit" class="mb-4 btn btn-block bg-purple">
                        <i class="fa fa-edit"></i> Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/dist/js/app/master/kelas/edit.js') }}"></script>
@endpush
