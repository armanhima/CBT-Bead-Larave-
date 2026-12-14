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
            <div class="col-sm-4">
                <button type="button" onclick="bulk_delete()" class="btn btn-sm bg-red"><i class="fa fa-trash"></i> Bulk Delete</button>
            </div>
            <div class="form-group col-sm-4 text-center">
                @if ($user->isAdmin())
                    <select id="matkul_filter" class="form-control select2" style="width:100% !important">
                        <option value="all">Semua Matpel</option>
                        @foreach ($matkul as $m)
                            <option value="{{ $m->id_matkul }}">{{ $m->nama_matkul }}</option>
                        @endforeach
                    </select>
                @endif
                @if ($user->isDosen())
                    <input id="matkul_id" value="{{ $matkul->nama_matkul ?? '' }}" type="text" readonly="readonly" class="form-control">
                @endif
            </div>
            <div class="col-sm-4">
                <div class="pull-right">
                    <a href="{{ route('soalessay.import') }}" class="btn btn-sm btn-success"><i class="fa fa-upload"></i> Impor</a>
                    <a href="{{ route('soalessay.add') }}" class="btn bg-purple btn-sm"><i class="fa fa-plus"></i> Buat Soal</a>
                    <button type="button" onclick="reload_ajax()" class="btn btn-sm bg-maroon"><i class="fa fa-refresh"></i> Muat ulang</button>
                </div>
            </div>
        </div>
    </div>
    <form action="{{ route('soalessay.delete') }}" method="post" id="bulk">
        @csrf
        <div class="table-responsive px-4 pb-3" style="border: 0">
            <table id="soal" class="w-100 table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th class="text-center">
                            <input type="checkbox" class="select_all">
                        </th>
                        <th width="25">No.</th>
                        <th>Guru</th>
                        <th>Mata Pelajaran</th>
                        <th>Bab</th>
                        <th>Soal</th>
                        <th>Tanggal</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th class="text-center">
                            <input type="checkbox" class="select_all">
                        </th>
                        <th width="25">No.</th>
                        <th>Guru</th>
                        <th>Mata Pelajaran</th>
                        <th>Bab</th>
                        <th>Soal</th>
                        <th>Tanggal</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/dist/js/app/essay/data.js') }}"></script>

@if ($user->isAdmin())
<script type="text/javascript">
    $(document).ready(function() {
        $('#matkul_filter').on('change', function() {
            let id_matkul = $(this).val();
            let src = '{{ url("soalessay/data") }}';
            let url = id_matkul !== 'all' ? src + '/' + id_matkul : src;
            table.ajax.url(url).load();
        });
    });
</script>
@endif

@if ($user->isDosen() && $matkul)
<script type="text/javascript">
    $(document).ready(function() {
        let id_matkul = '{{ $matkul->matkul_id }}';
        let id_dosen = '{{ $matkul->id_dosen }}';
        let src = '{{ url("soalessay/data") }}';
        let url = src + '/' + id_matkul + '/' + id_dosen;
        table.ajax.url(url).load();
    });
</script>
@endif
@endpush
