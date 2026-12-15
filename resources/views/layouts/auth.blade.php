<!DOCTYPE html>
<html lang="id">
<head>
    <title>@yield('title', 'Masuk') | {{ config('app.name') }}</title>
    @include('layouts.partials.head')
</head>
<body class="auth-page">
    <main class="auth-layout">
        <div class="auth-cover">
            <picture>
                <source media="(min-width: 761px)" srcset="{{ asset('assets/back/ruang-komputer.webp') }}">
                <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="" width="1122" height="1402" fetchpriority="high">
            </picture>
            <div class="auth-cover-copy" aria-hidden="true">
                <span class="auth-cover-line"></span>
                <p>BeAD CBT</p>
                <span>Computer Based Test</span>
            </div>
        </div>
        <section class="auth-main" aria-label="Akses akun CBT">
            <div class="auth-brand">@include('layouts.partials.brand', ['href' => route('login')])</div>
            <div class="auth-content">
                @yield('content')
            </div>
            <footer class="auth-footer">BeAD IT Consultant</footer>
        </section>
    </main>
    @stack('scripts')
</body>
</html>
