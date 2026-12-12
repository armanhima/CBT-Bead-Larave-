@extends('layouts.dashboard')

@section('content')
<div class="box">
    <div class="box-header with-header">
        <h3 class="box-title">Detail Soal</h3>
        <div class="pull-right">
            <a href="{{ route('soalessay.index') }}" class="btn btn-xs btn-flat btn-default">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
            <a href="{{ route('soalessay.edit', $soal->id_soal_essay) }}" class="btn btn-xs btn-flat btn-warning">
                <i class="fa fa-edit"></i> Edit
            </a>
        </div>
    </div>
    <div class="box-body">
        <div class="row">
            <div class="col-sm-8 col-sm-offset-2">
                <h3 class="text-center">Soal</h3>
                @if (! empty($soal->bab))
                    <p class="text-center"><span class="label label-primary">Bab: {{ $soal->bab }}</span></p>
                @endif
                @if (! empty($soal->file_essay))
                    <div class="w-50">
                        {!! tampil_media('uploads/soalessay/' . $soal->file_essay) !!}
                    </div>
                @endif
                {!! $soal->essay_soal !!}

                <hr class="my-4">
                <strong>Dibuat pada :</strong> {{ format_tanggal_id($soal->created_on) }}
                <br>
                <strong>Terakhir diupdate :</strong> {{ format_tanggal_id($soal->updated_on) }}
            </div>
        </div>
    </div>
</div>
@endsection
