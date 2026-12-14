<header class="workspace-topbar">
    <div class="topbar-start">
        <button type="button" class="icon-button mobile-nav-toggle" data-nav-open aria-expanded="false" aria-controls="workspace-sidebar" aria-label="Buka navigasi">
            <i data-lucide="menu" aria-hidden="true"></i>
        </button>
        <nav aria-label="Lokasi halaman" class="workspace-breadcrumb">
            @if (request()->routeIs('dashboard'))
                <span>Ruang CBT</span><i data-lucide="chevron-right" aria-hidden="true"></i><strong>Dashboard</strong>
            @else
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <i data-lucide="chevron-right" aria-hidden="true"></i>
                <strong>{{ $judul ?? 'CBT' }}</strong>
            @endif
        </nav>
    </div>
    <div class="topbar-end">
        <span class="topbar-date"><i data-lucide="calendar-days" aria-hidden="true"></i>{{ format_tanggal_id() }}</span>
        @include('layouts.partials.account', ['user' => $user, 'role' => $role])
    </div>
</header>
