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
        <div class="mt-2 mb-4">
            <a href="{{ route('dosen.add') }}" class="btn btn-sm bg-purple"><i class="fa fa-plus"></i> Tambah Data</a>
            <a href="{{ route('dosen.import') }}" class="btn btn-sm btn-success"><i class="fa fa-upload"></i> Impor</a>
            <button type="button" onclick="reload_ajax()" class="btn btn-sm btn-default"><i class="fa fa-refresh"></i> Muat ulang</button>
            <div class="pull-right">
                <button onclick="bulk_delete()" class="btn btn-sm btn-danger" type="button"><i class="fa fa-trash"></i> Hapus</button>
            </div>
        </div>
        <form action="{{ route('dosen.delete') }}" method="post" id="bulk">
            @csrf
            <table id="dosen" class="w-100 table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>NIP</th>
                        <th>Nama Guru</th>
                        <th>Email</th>
                        <th>Mata Pelajaran</th>
                        <th class="text-center">Action</th>
                        <th class="text-center">
                            <input type="checkbox" class="select_all">
                        </th>
                    </tr>
                </thead>
                <tbody></tbody>
                <tfoot>
                    <tr>
                        <th>No.</th>
                        <th>NIP</th>
                        <th>Nama Guru</th>
                        <th>Email</th>
                        <th>Mata Pelajaran</th>
                        <th class="text-center">Action</th>
                        <th class="text-center">
                            <input type="checkbox" class="select_all">
                        </th>
                    </tr>
                </tfoot>
            </table>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/dist/js/app/master/dosen/data.js') }}"></script>
@endpush
