@php
    $layoutUser = auth()->user();
    $isDashboard = request()->routeIs('dashboard');
    $role = match (true) {
        $layoutUser->isAdmin() => 'Administrator',
        $layoutUser->isDosen() => 'Guru',
        $layoutUser->isSpp() => 'Petugas SPP',
        default => 'Siswa',
    };
    $management = $role !== 'Siswa';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <title>{{ $judul ?? 'Dashboard' }} | {{ config('app.name') }}</title>
    @include('layouts.partials.head', ['management' => $management])
    @stack('head')
</head>
<body @class(['workspace-page', 'student-exam-list' => request()->routeIs('ujian.list', 'ujianessay.list')])>
<a class="skip-link" href="#main-content">Langsung ke konten</a>
<div class="workspace-shell">
    <button type="button" class="nav-scrim" data-nav-close tabindex="-1" aria-label="Tutup navigasi" hidden></button>
    @include('layouts.partials.sidebar', ['user' => $layoutUser])
    <div class="workspace-frame">
        @include('layouts.partials.topmenu', ['user' => $layoutUser, 'role' => $role])
        <main class="workspace-main" id="main-content" tabindex="-1">
            @unless ($isDashboard)
                <header class="page-heading">
                    <h1>@yield('page-title', $subjudul ?? $judul ?? 'Dashboard')</h1>
                </header>
            @endunless
            @if (session('error'))
                <div class="callout callout-danger" role="alert">{{ session('error') }}</div>
            @endif
            @if (session('success'))
                <div class="callout callout-success" role="status">{{ session('success') }}</div>
            @endif
            @yield('content')
        </main>
        <footer class="workspace-footer">
            <span>BeAD IT Consultant</span>
        </footer>
    </div>
</div>

@if ($management && !request()->routeIs('pengawasan.*', 'hasilujian.analisis', 'panduan'))
    @include('layouts.partials.management-scripts')
@endif
@stack('scripts')
</body>
</html>
