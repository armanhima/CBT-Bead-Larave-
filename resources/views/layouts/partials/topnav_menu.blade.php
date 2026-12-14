<header class="exam-topbar">
    <div class="exam-topbar-inner">
        @include('layouts.partials.brand', ['href' => route('dashboard')])
        <div class="exam-topbar-controls">
            @include('layouts.partials.account', ['user' => auth()->user(), 'role' => $mhs->nama_kelas ?? 'Siswa'])
        </div>
    </div>
</header>
