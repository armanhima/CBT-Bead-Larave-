@php
    $sections = ['Ikhtisar' => [
        ['dashboard', 'dashboard', 'house', 'Dashboard'],
        ['panduan', 'panduan', 'book-open', 'Panduan'],
    ]];

    if ($user->isAdmin()) {
        $sections['Data sekolah'] = [
            ['jurusan.*', 'jurusan.index', 'graduation-cap', 'Program keahlian'],
            ['kelas.*', 'kelas.index', 'school', 'Kelas'],
            ['matkul.*', 'matkul.index', 'book-open', 'Mata pelajaran'],
            ['dosen.*', 'dosen.index', 'contact-round', 'Guru'],
            ['mahasiswa.*', 'mahasiswa.index', 'users', 'Siswa'],
            ['kelasdosen.*', 'kelasdosen.index', 'link', 'Kelas dan guru'],
            ['jurusanmatkul.*', 'jurusanmatkul.index', 'link', 'Jurusan dan mapel'],
        ];
    }

    if ($user->isAdmin() || $user->isDosen()) {
        $sections['Ujian'] = [
            ['soal.*', 'soal.index', 'list-checks', 'Bank soal pilihan ganda'],
            ['soalessay.*', 'soalessay.index', 'file-text', 'Bank soal esai'],
        ];
        if ($user->isDosen()) {
            $sections['Ujian'][] = ['ujian.*', 'ujian.master', 'clipboard-list', 'Ujian pilihan ganda'];
            $sections['Ujian'][] = ['ujianessay.*', 'ujianessay.master', 'file-pen-line', 'Ujian esai'];
        }
        $sections['Ujian'][] = ['pengawasan.*', 'pengawasan.index', 'clipboard-check', 'Panel pengawas'];
        $sections['Ujian'][] = ['hasilujian.*', 'hasilujian.index', 'chart-no-axes-column', 'Hasil ujian'];
    }

    if ($user->isAdmin()) {
        $sections['Administrasi'] = [
            ['users.index', 'users.index', 'shield-check', 'Pengguna'],
            ['settings.*', 'settings.index', 'settings', 'Pengaturan'],
        ];
    }

    if ($user->isSpp()) {
        $sections['Administrasi siswa'] = [
            ['users.listsiswa', 'users.listsiswa', 'user-round-check', 'Status akun siswa'],
            ['mahasiswa.*', 'mahasiswa.index', 'users', 'Data siswa'],
        ];
    }

    if ($user->isMahasiswa()) {
        $sections['Ujian'] = [
            ['ujian.*', 'ujian.list', 'clipboard-list', 'Ujian pilihan ganda'],
            ['ujianessay.*', 'ujianessay.list', 'file-pen-line', 'Ujian esai'],
        ];
    }
    $currentRoute = request()->route()?->getName();
@endphp
<aside class="workspace-sidebar" id="workspace-sidebar">
    <div class="sidebar-brand">
        @include('layouts.partials.brand', ['href' => route('dashboard')])
        <button type="button" class="icon-button sidebar-close" data-nav-close aria-label="Tutup navigasi">
            <i data-lucide="x" aria-hidden="true"></i>
        </button>
    </div>
    <nav class="primary-nav" aria-label="Navigasi utama">
        @foreach ($sections as $section => $links)
            <div class="nav-section">
                <p>{{ $section }}</p>
                @foreach ($links as [$pattern, $routeName, $icon, $label])
                    <a href="{{ route($routeName) }}" @class(['nav-link', 'is-active' => request()->routeIs($pattern)]) @if ($currentRoute === $routeName) aria-current="page" @endif>
                        <i data-lucide="{{ $icon }}" aria-hidden="true"></i><span>{{ $label }}</span>
                    </a>
                @endforeach
            </div>
        @endforeach
    </nav>
    <div class="sidebar-bottom">
        <a href="{{ route('users.edit', $user->id) }}" @class(['nav-link', 'is-active' => request()->routeIs('users.edit')]) @if (request()->routeIs('users.edit')) aria-current="page" @endif>
            <i data-lucide="circle-user-round" aria-hidden="true"></i> Profil saya
        </a>
    </div>
</aside>
