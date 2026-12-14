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
        <div class="col-md-12">
            <form class="row" action="{{ route('kartu.peserta') }}" method="post">
                @csrf
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="kelas">Kelas</label>
                        <select name="id_kelas" id="kelas" class="form-control select2" style="width: 100%!important">
                            <option value="" disabled selected>Pilih Kelas</option>
                            @foreach ($datakelas as $row)
                                <option value="{{ $row->id_kelas }}">{{ $row->nama_kelas . ' ' . $row->nama_jurusan }}</option>
                            @endforeach
                        </select>
                        <small class="help-block"></small>
                    </div>
                </div>
                <div class="col-sm-4" style="margin-top:25px">
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Cetak Kartu Peserta</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="mt-2 mb-3">
            <button type="button" onclick="reload_ajax()" class="btn btn-sm bg-purple"><i class="fa fa-refresh"></i> Muat ulang</button>
            <div class="pull-right">
                <label for="show_me">
                    <input type="checkbox" id="show_me">
                    Tampilkan saya
                </label>
            </div>
        </div>
    </div>
    <div class="table-responsive px-4 pb-3" style="border: 0">
        <table id="users" class="w-100 table table-striped table-bordered table-hover">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Level</th>
                    <th>Created On</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>No.</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Level</th>
                    <th>Created On</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Action</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script type="text/javascript">
    var user_id = '{{ $user->id }}';
</script>
<script src="{{ asset('assets/dist/js/app/users/data.js') }}"></script>
@endpush
