@extends('layouts.dashboard')

@section('page-title', 'Ujian esai')

@section('content')
    @include('layouts.partials.student-exams', [
        'examType' => 'ujianessay', 'idColumn' => 'id_ujian_essay',
        'nameColumn' => 'nama_ujian_essay', 'questionColumn' => 'jumlah_soal_essay',
    ])
@endsection
