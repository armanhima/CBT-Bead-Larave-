@extends('layouts.dashboard')

@section('page-title', 'Ujian esai')

@section('content')
    @include('layouts.partials.student-exams', ['examType' => 'ujianessay'])
@endsection

@push('scripts')
<script src="{{ asset('assets/dist/js/app/ujian/list.js') }}"></script>
@endpush
