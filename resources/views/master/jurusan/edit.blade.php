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
            <div class="col-sm-offset-3 col-sm-6 col-lg-offset-4 col-lg-4">
                <div class="my-2">
                    <div class="form-horizontal form-inline">
                        <a href="{{ route('jurusan.index') }}" class="btn btn-default btn-xs">
                            <i class="fa fa-arrow-left"></i> Batal
                        </a>
                        <div class="pull-right">
                            <span>Jumlah : </span><label>{{ count($jurusan) }}</label>
                        </div>
                    </div>
                </div>
                <form action="{{ route('jurusan.save') }}" method="post" id="jurusan">
                    @csrf
                    <input type="hidden" name="mode" value="edit">
                    <table id="form-table" class="table text-center table-condensed">
                        <thead>
                            <tr>
                                <th># No</th>
                                <th>Program Keahlian</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $no = 1; @endphp
                            @foreach ($jurusan as $j)
                            <tr>
                                <td>{{ $no }}</td>
                                <td>
                                    <div class="form-group">
                                        <input type="hidden" name="id_jurusan[{{ $no }}]" value="{{ $j->id_jurusan }}">
                                        <input autofocus="autofocus" onfocus="this.select()" autocomplete="off" value="{{ $j->nama_jurusan }}" type="text" name="nama_jurusan[{{ $no }}]" class="input-sm form-control">
                                        <small class="help-block text-right"></small>
                                    </div>
                                </td>
                            </tr>
                            @php $no++; @endphp
                            @endforeach
                        </tbody>
                    </table>
                    <button type="submit" class="mb-4 btn btn-block bg-purple">
                        <i class="fa fa-save"></i> Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/dist/js/app/master/jurusan/edit.js') }}"></script>
@endpush
