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
                <button type="button" onclick="reload_ajax()" class="btn bg-purple btn-sm"><i class="fa fa-refresh"></i> Muat ulang</button>
            </div>
        </div>
    </div>
    <div class="table-responsive px-4 pb-3" style="border: 0">
        <table id="hasil" class="w-100 table table-striped table-bordered table-hover">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Ujian</th>
                    <th>Mata Pelajaran</th>
                    <th>Guru</th>
                    <th>Jumlah Soal</th>
                    <th>Waktu</th>
                    <th>Tanggal</th>
                    <th class="text-center">
                        <i class="fa fa-search"></i>
                    </th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>No.</th>
                    <th>Nama Ujian</th>
                    <th>Mata Pelajaran</th>
                    <th>Guru</th>
                    <th>Jumlah Soal</th>
                    <th>Waktu</th>
                    <th>Tanggal</th>
                    <th class="text-center">
                        <i class="fa fa-search"></i>
                    </th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/dist/js/app/ujian/hasil.js') }}"></script>
@endpush
