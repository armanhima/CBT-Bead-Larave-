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
        <div class="row text-center">
            <div class="col-sm-offset-3 col-sm-6">
                <div class="alert bg-purple">
                    <strong>Catatan!</strong> untuk import data dari file excel, silahkan download templatenya terlebih dahulu.
                </div>
            </div>
        </div>
        <div class="text-center">
            <a href="{{ asset('uploads/import/format/jurusan.xlsx') }}" class="btn-default btn">Unduh template</a>
        </div>
        <br>
        <div class="row">
            @include('layouts.partials.import-form', ['action' => route('jurusan.preview')])
            <div class="col-sm-6 col-sm-offset-3">
                @if (isset($import) || request()->has('preview'))
                    <br>
                    <h4>Pratinjau data</h4>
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
                            <button type="submit" class="btn btn-block bg-purple">Impor</button>
                        </form>
                    @endif
                    <br>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
