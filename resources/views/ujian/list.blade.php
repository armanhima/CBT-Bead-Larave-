@extends('layouts.dashboard')

@section('page-title', 'Ujian pilihan ganda')

@section('content')
    @include('layouts.partials.student-exams', [
        'examType' => 'ujian', 'idColumn' => 'id_ujian',
        'nameColumn' => 'nama_ujian', 'questionColumn' => 'jumlah_soal',
    ])
@endsection
