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
        <div class="alert alert-info">
            Unggah gambar/audio/video yang akan dipakai di kolom <b>File</b> / <b>File A&ndash;E</b> saat import soal dari Excel.
            Tulis nama file <b>persis seperti di kolom "Nama di server"</b> pada hasil di bawah.<br>
            <i class="fa fa-lightbulb-o"></i> Lebih praktis: masukkan file Excel dan gambar ke satu <b>.zip</b>, lalu import ZIP tersebut di menu <a href="{{ route('soal.import') }}">Import Soal</a> &mdash; tidak perlu unggah gambar di sini.
        </div>

        @if (! empty($hasil))
            <table class="table table-bordered table-condensed">
                <thead>
                    <tr>
                        <th>File yang diunggah</th>
                        <th>Nama di server (tulis ini di Excel)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($hasil as $h)
                        <tr class="{{ $h['error'] ? 'danger' : 'success' }}">
                            <td>{{ $h['asal'] }}</td>
                            <td>
                                @if ($h['error'])
                                    <i class="fa fa-times"></i> Gagal: {{ $h['error'] }}
                                @else
                                    <code>{{ $h['nama'] }}</code>
                                    @if ($h['nama'] !== $h['asal'])
                                        <small class="text-muted">(nama sudah dipakai / disesuaikan sistem)</small>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <form action="{{ route('soal.upload_image') }}" method="post" enctype="multipart/form-data">
            @csrf
            @for ($i = 1; $i <= 10; $i++)
                <div class="form-group">
                    <input type="file" name="filefoto{{ $i }}" accept=".jpg,.jpeg,.png,.gif,.bmp,.mp3,.wav,.mp4,.mpeg,.mpg">
                </div>
            @endfor
            <button type="submit" class="btn btn-primary"><i class="fa fa-upload"></i> Upload</button>
            <a href="{{ route('soal.index') }}" class="btn btn-default">Kembali</a>
        </form>
    </div>
</div>
@endsection
