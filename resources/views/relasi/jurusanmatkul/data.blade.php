@extends('layouts.dashboard')

@section('content')
<div class="box">
    <div class="box-header with-border">
        <h3 class="box-title">Relasi {{ $subjudul }}</h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
        </div>
    </div>
    <div class="box-body">
        <div class="mt-2 mb-3">
            <a href="{{ route('jurusanmatkul.add') }}" class="btn btn-sm btn-flat bg-purple"><i class="fa fa-plus"></i> Tambah Data</a>
            <button type="button" onclick="reload_ajax()" class="btn btn-sm btn-flat btn-default"><i class="fa fa-refresh"></i> Reload</button>
            <div class="pull-right">
                <button onclick="bulk_delete()" class="btn btn-sm btn-flat btn-danger" type="button"><i class="fa fa-trash"></i> Delete</button>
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
