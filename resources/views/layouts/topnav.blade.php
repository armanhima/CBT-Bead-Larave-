<!DOCTYPE html>
<html lang="id">
<head>
    <title>{{ $judul ?? 'Ujian' }} | {{ config('app.name') }}</title>
    @include('layouts.partials.head')
</head>
<body class="exam-page">
<a class="skip-link" href="#main-content">Langsung ke konten</a>
@include('layouts.partials.topnav_menu')
<main class="exam-main" id="main-content" tabindex="-1">
    @yield('content')
</main>
<footer class="exam-footer">
    <span>BeAD IT Consultant</span>
</footer>
<script src="{{ asset('assets/dist/js/app/student-http.js') }}"></script>
<script src="{{ asset('assets/dist/js/app/ujian/timer.js') }}?v={{ filemtime(public_path('assets/dist/js/app/ujian/timer.js')) }}"></script>
@stack('scripts')
</body>
</html>
