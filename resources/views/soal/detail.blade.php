@extends('layouts.dashboard')

@section('content')
<div class="card">
    <div class="card-header with-header">
        <h2 class="card-title">Detail Soal</h2>
        <div class="pull-right">
            <a href="{{ route('soal.index') }}" class="btn btn-xs btn-default">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
            <a href="{{ route('soal.edit', $soal->id_soal) }}" class="btn btn-xs btn-warning">
                <i class="fa fa-edit"></i> Edit
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-sm-8 col-sm-offset-2">
                <h3 class="text-center">Soal</h3>
                @if (! empty($soal->bab))
                    <p class="text-center"><span class="label label-primary">Bab: {{ $soal->bab }}</span></p>
                @endif
                @if (! empty($soal->file))
                    <div class="w-50">
                        {!! tampil_media('uploads/bank_soal/' . $soal->file) !!}
                    </div>
                @endif
                {!! $soal->soal !!}
                <hr class="my-4">
                <h3 class="text-center">Jawaban</h3>

                @foreach (['a', 'b', 'c', 'd', 'e'] as $abj)
                    @php
                        $ABJ = strtoupper($abj);
                        $opsi = 'opsi_' . $abj;
                        $file = 'file_' . $abj;
                    @endphp
                    <h4>Pilihan {{ $ABJ }} {!! $soal->jawaban === $ABJ ? "<i class='fa fa-check-circle text-purple'></i>" : '' !!}</h4>
                    {!! $soal->{$opsi} !!}

                    @if (! empty($soal->{$file}))
                        <div class="w-50 mx-auto">
                            {!! tampil_media('uploads/bank_soal/' . $soal->{$file}) !!}
                        </div>
                    @endif
                @endforeach

                <hr class="my-4">
                <strong>Dibuat pada :</strong> {{ format_tanggal_id($soal->created_on) }}
                <br>
                <strong>Terakhir diupdate :</strong> {{ format_tanggal_id($soal->updated_on) }}
            </div>
        </div>
    </div>
</div>
@endsection
