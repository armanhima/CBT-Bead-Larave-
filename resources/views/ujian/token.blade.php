@extends('layouts.topnav')

@section('content')
    @include('layouts.partials.exam-token', [
        'examName' => $ujian->nama_ujian,
        'examId' => $ujian->id_ujian,
        'examType' => 'Pilihan ganda',
        'questionCount' => $ujian->jumlah_soal,
        'duration' => $ujian->waktu,
        'startsAt' => $ujian->tgl_mulai,
        'closesAt' => $ujian->terlambat,
        'idField' => 'id_ujian',
        'listRoute' => 'ujian.list',
        'tokenRoute' => 'ujian.cektoken',
        'sheetRoute' => 'ujian.sheet',
    ])
@endsection

@push('scripts')
<script src="{{ asset('assets/dist/js/app/ujian/token.js') }}?v={{ filemtime(public_path('assets/dist/js/app/ujian/token.js')) }}"></script>
@endpush
