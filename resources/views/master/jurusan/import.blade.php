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
        <div class="row text-center">
            <div class="col-sm-offset-3 col-sm-6">
                <div class="alert bg-purple">
                    <strong>Catatan!</strong> untuk import data dari file excel, silahkan download templatenya terlebih dahulu.
                </div>
            </div>
        </div>
        <div class="text-center">
            <a href="{{ asset('uploads/import/format/jurusan.xlsx') }}" class="btn-default btn">Download Format</a>
        </div>
        <br>
        <div class="row">
            <form action="{{ route('jurusan.preview') }}" method="post" enctype="multipart/form-data">
                @csrf
                <label for="file" class="col-sm-offset-1 col-sm-3 text-right">Pilih File</label>
                <div class="col-sm-4">
                    <div class="form-group">
                        <input type="file" name="upload_file">
                    </div>
                </div>
                <div class="col-sm-3">
                    <button name="preview" type="submit" class="btn btn-sm btn-success">Preview</button>
                </div>
            </form>
            <div class="col-sm-6 col-sm-offset-3">
                @if (isset($import) || request()->has('preview'))
                    <br>
                    <h4>Preview Data</h4>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <td>No</td>
                                <td>Program Keahlian</td>
                            </tr>
                        </thead>
                        <tbody>
                            @if (empty($import))
                                <tr><td colspan="2" class="text-center">Data kosong! pastikan anda menggunakan format yang telah disediakan.</td></tr>
                            @else
                                @foreach ($import as $jurusan)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $jurusan }}</td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                    @if (!empty($import))
                        <form action="{{ route('jurusan.do_import') }}" method="post">
                            @csrf
                            <input type="hidden" name="jurusan" value="{{ json_encode($import) }}">
                            <button type="submit" class="btn btn-block btn-flat bg-purple">Import</button>
                        </form>
                    @endif
                    <br>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
