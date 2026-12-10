@extends('layouts.dashboard')

@section('content')
<div class="box">
    <div class="box-header with-border">
        <h3 class="box-title">Form {{ $judul }}</h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
        </div>
    </div>
    <div class="box-body">
        <div class="row">
            <div class="col-sm-offset-3 col-sm-6 col-lg-offset-4 col-lg-4">
                <div class="my-4">
                    <div class="form-horizontal form-inline">
                        <a href="{{ route('jurusan.index') }}" class="btn btn-default btn-xs">
                            <i class="fa fa-arrow-left"></i> Batal
                        </a>
                        <div class="pull-right">
                            <span>Jumlah : </span><label>{{ $banyak }}</label>
                        </div>
                    </div>
                </div>
                <form action="{{ route('jurusan.save') }}" method="post" id="jurusan">
                    @csrf
                    <input type="hidden" name="mode" value="add">
                    <table id="form-table" class="table text-center table-condensed">
                        <thead>
                            <tr>
                                <th># No</th>
                                <th>Program Keahlian</th>
                            </tr>
                        </thead>
                        <tbody id="inputs"></tbody>
                    </table>
                    <button type="submit" class="mb-4 btn btn-block bg-purple btn-flat">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script type="text/javascript">
    var inputs = '';
    var banyak = '{{ $banyak }}';
</script>
<script src="{{ asset('assets/dist/js/app/master/jurusan/add.js') }}"></script>
@endpush
