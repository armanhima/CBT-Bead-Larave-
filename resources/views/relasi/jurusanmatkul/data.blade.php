@extends('layouts.dashboard')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Relasi {{ $subjudul }}</h2>
        <div class="card-tools pull-right">
            <button type="button" class="btn card-toggle" data-card-toggle aria-expanded="true" aria-label="Ciutkan panel"><i data-lucide="minus" aria-hidden="true"></i><i data-lucide="plus" aria-hidden="true"></i></button>
        </div>
    </div>
    <div class="card-body">
        <div class="mt-2 mb-3">
            <a href="{{ route('jurusanmatkul.add') }}" class="btn btn-sm bg-purple"><i class="fa fa-plus"></i> Tambah Data</a>
            <button type="button" onclick="reload_ajax()" class="btn btn-sm btn-default"><i class="fa fa-refresh"></i> Muat ulang</button>
            <div class="pull-right">
                <button onclick="bulk_delete()" class="btn btn-sm btn-danger" type="button"><i class="fa fa-trash"></i> Hapus</button>
            </div>
        </div>
    </div>
    <form id="bulk" method="post">
        @csrf
        <div class="table-responsive px-4 pb-3" style="border:0">
            <table id="jurusanmatkul" class="w-100 table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Mata Pelajaran</th>
                        <th>Program Keahlian</th>
                        <th class="text-center">Edit</th>
                        <th class="text-center">
                            <input type="checkbox" class="select_all">
                        </th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>No.</th>
                        <th>Mata Pelajaran</th>
                        <th>Program Keahlian</th>
                        <th class="text-center">Edit</th>
                        <th class="text-center">
                            <input type="checkbox" class="select_all">
                        </th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/dist/js/app/relasi/jurusanmatkul/data.js') }}"></script>
@endpush
