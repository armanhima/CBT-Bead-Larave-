@extends('layouts.topnav')

@section('content')
    @include('layouts.partials.exam-token', [
        'examName' => $ujian->nama_ujian_essay,
        'examId' => $ujian->id_ujian_essay,
        'examType' => 'Esai',
        'questionCount' => $ujian->jumlah_soal_essay,
        'duration' => $ujian->waktu_essay,
        'startsAt' => $ujian->tgl_mulai_essay,
        'closesAt' => $ujian->tgl_akhir_essay,
        'idField' => 'id_ujian',
        'listRoute' => 'ujianessay.list',
        'tokenRoute' => 'ujianessay.cektoken',
        'sheetRoute' => 'ujianessay.sheet',
    ])
@endsection

@push('scripts')
<script src="{{ asset('assets/dist/js/app/ujian/token.js') }}?v={{ filemtime(public_path('assets/dist/js/app/ujian/token.js')) }}"></script>
@endpush
