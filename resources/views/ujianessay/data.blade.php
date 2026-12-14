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
        <button type="button" onclick="bulk_delete()" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i> Bulk Delete</button>
        <div class="pull-right">
            <a href="{{ route('ujianessay.add') }}" class="btn bg-purple btn-sm"><i class="fa fa-file-text-o"></i> Ujian Essay Baru</a>
            <button type="button" onclick="reload_ajax()" class="btn btn-sm bg-maroon"><i class="fa fa-refresh"></i> Muat ulang</button>
        </div>
    </div>
    <form action="{{ route('ujianessay.delete') }}" method="post" id="bulk">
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
<script src="{{ asset('assets/dist/js/app/ujianessay/data.js') }}"></script>
@endpush
