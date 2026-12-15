@extends('layouts.dashboard')

@push('head')
<link rel="stylesheet" href="{{ asset('assets/panduan/panduan.css') }}">
@endpush

@section('content')
<nav class="guide-navigation" aria-label="Bagian panduan">
    @foreach ($panduan as $slug => $nama)
        <a @class(['btn', 'btn-primary' => $bagian === $slug, 'btn-default' => $bagian !== $slug]) href="{{ route('panduan', $slug) }}" @if ($bagian === $slug) aria-current="page" @endif>{{ $nama }}</a>
    @endforeach
</nav>
<article class="card guide-card">
    <div class="card-body guide-content">{!! $isi !!}</div>
</article>
@endsection
