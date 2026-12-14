@extends('layouts.dashboard')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Master {{ $subjudul }}</h2>
        <div class="card-tools pull-right">
            <button type="button" class="btn card-toggle" data-card-toggle aria-expanded="true" aria-label="Ciutkan panel"><i data-lucide="minus" aria-hidden="true"></i><i data-lucide="plus" aria-hidden="true"></i></button>
        </div>
    </div>
    <div class="card-body">
        <div class="mt-2 mb-3">
            <button type="button" data-bs-toggle="modal" data-bs-target="#myModal" class="btn btn-sm bg-purple"><i class="fa fa-plus"></i> Tambah Data</button>
            <a href="{{ route('matkul.import') }}" class="btn btn-sm btn-success"><i class="fa fa-upload"></i> Impor</a>
            <button type="button" onclick="reload_ajax()" class="btn btn-sm btn-default"><i class="fa fa-refresh"></i> Muat ulang</button>
            <div class="pull-right">
                <button onclick="bulk_edit()" class="btn btn-sm btn-warning" type="button"><i class="fa fa-edit"></i> Edit</button>
                <button onclick="bulk_delete()" class="btn btn-sm btn-danger" type="button"><i class="fa fa-trash"></i> Hapus</button>
            </div>
        </div>
        <form id="bulk" method="post">
            @csrf
            <table id="matkul" class="w-100 table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Mata Pelajaran</th>
                        <th class="text-center">
                            <input type="checkbox" class="select_all">
                        </th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>No.</th>
                        <th>Mata Pelajaran</th>
                        <th class="text-center">
                            <input type="checkbox" class="select_all">
                        </th>
                    </tr>
                </tfoot>
            </table>
        </form>
    </div>
</div>

<div class="modal fade" id="myModal">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">Tambah Data</h4>
            </div>
            <form action="{{ route('matkul.add') }}" method="post" id="tambah">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="banyak">Banyaknya data</label>
                        <input value="1" minlength="1" maxlength="50" min="1" max="50" id="banyakinput" type="number" autocomplete="off" required="required" name="banyak" class="form-control">
                        <small class="help-block">Max. 50</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" name="input">Generate</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/dist/js/app/master/matkul/data.js') }}"></script>
@endpush
