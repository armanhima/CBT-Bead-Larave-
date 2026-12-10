@extends('layouts.dashboard')

@section('content')
<div class="box">
    <div class="box-header with-border">
        <h3 class="box-title">{{ $subjudul }}</h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
        </div>
    </div>
    <div class="box-body">
        <button type="button" onclick="bulk_delete()" class="btn btn-sm btn-flat btn-danger"><i class="fa fa-trash"></i> Bulk Delete</button>
        <div class="pull-right">
            <a href="{{ route('ujian.add') }}" class="btn bg-purple btn-sm btn-flat"><i class="fa fa-file-text-o"></i> Ujian Baru</a>
            <button type="button" onclick="reload_ajax()" class="btn btn-sm btn-flat bg-maroon"><i class="fa fa-refresh"></i> Reload</button>
        </div>
    </div>
    <form action="{{ route('ujian.delete') }}" method="post" id="bulk">
        @csrf
        <div class="table-responsive px-4 pb-3" style="border: 0">
            <table id="ujian" class="w-100 table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th class="text-center">
                            <input type="checkbox" class="select_all">
                        </th>
                        <th>No.</th>
                        <th>Nama Ujian</th>
                        <th>Mata Pelajaran</th>
                        <th>Jumlah Soal</th>
                        <th>Waktu</th>
                        <th>Acak Soal</th>
                        <th>Essay</th>
                        <th>Anti Curang</th>
                        <th>Status</th>
                        <th class="text-center">Token</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th class="text-center">
                            <input type="checkbox" class="select_all">
                        </th>
                        <th>No.</th>
                        <th>Nama Ujian</th>
                        <th>Mata Pelajaran</th>
                        <th>Jumlah Soal</th>
                        <th>Waktu</th>
                        <th>Acak Soal</th>
                        <th>Essay</th>
                        <th>Anti Curang</th>
                        <th>Status</th>
                        <th class="text-center">Token</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script type="text/javascript">
    var id_dosen = '{{ $dosen->id_dosen ?? '' }}';
</script>
<script src="{{ asset('assets/dist/js/app/ujian/data.js') }}"></script>
@endpush
