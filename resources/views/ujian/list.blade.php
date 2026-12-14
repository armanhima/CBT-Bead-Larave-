@extends('layouts.dashboard')

@section('page-title', 'Ujian pilihan ganda')

@section('content')
    @include('layouts.partials.student-exams', ['examType' => 'ujian'])
@endsection

@push('scripts')
<script src="{{ asset('assets/dist/js/app/ujian/list.js') }}"></script>
@endpush
