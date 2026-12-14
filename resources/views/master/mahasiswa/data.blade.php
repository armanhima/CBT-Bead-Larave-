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
        @if ($user->isAdmin())
            <div class="mt-2 mb-3">
                <a href="{{ route('mahasiswa.add') }}" class="btn btn-sm bg-purple"><i class="fa fa-plus"></i> Tambah</a>
                <a href="{{ route('mahasiswa.import') }}" class="btn btn-sm btn-success"><i class="fa fa-upload"></i> Impor</a>
                <button type="button" onclick="reload_ajax()" class="btn btn-sm btn-default"><i class="fa fa-refresh"></i> Muat ulang</button>
                <button type="button" onclick="buat_semua_akun()" class="btn btn-sm btn-primary"><i class="fa fa-users"></i> Buat Akun Semua Siswa</button>
                <div class="pull-right">
                    <button onclick="bulk_delete()" class="btn btn-sm btn-danger" type="button"><i class="fa fa-trash"></i> Hapus</button>
                </div>
            </div>
        @endif
        <form action="{{ route('mahasiswa.delete') }}" method="post" id="bulk">
            @csrf
            <div class="table-responsive">
                <table id="mahasiswa" class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Kelas</th>
                            <th>Program Keahlian</th>
                            <th width="100" class="text-center">Aksi</th>
                            <th width="100" class="text-center">
                                <input class="select_all" type="checkbox">
                            </th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>No.</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Kelas</th>
                            <th>Program Keahlian</th>
                            <th width="100" class="text-center">Aksi</th>
                            <th width="100" class="text-center">
                                <input class="select_all" type="checkbox">
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/dist/js/app/master/mahasiswa/data.js') }}"></script>
@endpush
