@extends('layouts.dashboard')

@section('content')
@php
    $displayName = $user->first_name ?: $user->username;
    $isStudent = $user->isMahasiswa();
    $action = match (true) {
        $user->isAdmin() => ['hasilujian.index', 'Lihat hasil ujian'],
        $user->isDosen() => ['ujian.master', 'Kelola ujian'],
        $user->isSpp() => ['users.listsiswa', 'Kelola status akun'],
        default => ['ujian.list', 'Lihat ujian saya'],
    };
    $description = match (true) {
        $user->isAdmin() => 'Kelola data sekolah dan pantau hasil ujian di satu tempat.',
        $user->isDosen() => 'Siapkan soal, atur jadwal, dan periksa hasil ujian kelas Anda.',
        $user->isSpp() => 'Periksa data siswa dan status akses akun ujian.',
        default => 'Cek jadwal dan siapkan token dari pengawas sebelum mulai.',
    };
    $links = match (true) {
        $user->isAdmin() => [
            ['users.index', 'shield-check', 'Pengguna', 'Atur akun, peran, dan status akses'],
            ['soal.index', 'list-checks', 'Bank soal pilihan ganda', 'Periksa soal dan media pendukung'],
            ['hasilujian.index', 'chart-no-axes-column', 'Hasil ujian', 'Lihat nilai dan ekspor rekap'],
        ],
        $user->isDosen() => [
            ['soal.index', 'list-checks', 'Bank soal pilihan ganda', 'Tambah soal atau impor dari Excel'],
            ['soalessay.index', 'file-text', 'Bank soal esai', 'Kelola soal esai dan media'],
            ['hasilujian.index', 'chart-no-axes-column', 'Hasil ujian', 'Lihat nilai siswa dan ekspor rekap'],
        ],
        $user->isSpp() => [
            ['users.listsiswa', 'user-round-check', 'Status akun siswa', 'Aktifkan atau nonaktifkan akses'],
            ['mahasiswa.index', 'users', 'Data siswa', 'Periksa data dan kelola akun siswa'],
        ],
        default => [
            ['ujian.list', 'clipboard-list', 'Pilihan ganda', 'Lihat jadwal atau lanjutkan ujian'],
            ['ujianessay.list', 'file-pen-line', 'Esai', 'Lihat jadwal dan lembar soal esai'],
        ],
    };
    $details = match (true) {
        $user->isDosen() => [
            'Nama' => $dosen->nama_dosen ?? $displayName,
            'NIP' => $dosen->nip ?? '—',
            'Email' => $dosen->email ?? $user->email,
            'Mata pelajaran' => $dosen->matkul?->nama_matkul ?? '—',
            'Kelas' => $kelas->map(fn ($item) => $item->nama_kelas.' '.$item->nama_jurusan)->implode(', ') ?: '—',
        ],
        $isStudent => [
            'Nama' => $mahasiswa->nama ?? $displayName,
            'Nomor siswa' => $mahasiswa->nim ?? '—',
            'Email' => $mahasiswa->email ?? $user->email,
            'Program keahlian' => $mahasiswa->nama_jurusan ?? '—',
            'Kelas' => $mahasiswa->nama_kelas ?? '—',
        ],
        default => [
            'Nama' => trim($user->first_name.' '.$user->last_name) ?: $displayName,
            'Username' => $user->username,
            'Email' => $user->email,
        ],
    };
    $metricIcons = ['graduation-cap', 'school', 'contact-round', 'users'];
@endphp

<header class="dashboard-hero">
    <div class="dashboard-hero-content">
        <h1>Halo, {{ $displayName }}.</h1>
        <p>{{ $description }}</p>
        <a href="{{ route($action[0]) }}" class="btn hero-action">{{ $action[1] }} <i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
    </div>
    <div class="dashboard-hero-art" aria-hidden="true">
        <span></span><span></span><span><i data-lucide="clipboard-check"></i></span>
    </div>
</header>

@if ($user->isAdmin())
<section aria-labelledby="school-overview" class="dashboard-section">
    <h2 id="school-overview">Ringkasan sekolah</h2>
    <div class="dashboard-metrics">
        @foreach ($info_box as $index => $info)
            <a class="metric-card" href="{{ $info->url }}">
                <span class="metric-top"><i data-lucide="{{ $metricIcons[$index] }}" aria-hidden="true"></i><i data-lucide="arrow-up-right" aria-hidden="true"></i></span>
                <span class="metric-value">{{ number_format($info->total, 0, ',', '.') }}</span>
                <span class="metric-label">{{ $info->title }}</span>
            </a>
        @endforeach
    </div>
</section>
@endif

<div class="dashboard-columns">
    <section class="dashboard-section" aria-labelledby="quick-links">
        <h2 id="quick-links">{{ $isStudent ? 'Ujian saya' : 'Akses cepat' }}</h2>
        <div class="shortcut-list">
            @foreach ($links as [$routeName, $icon, $label, $caption])
                <a href="{{ route($routeName) }}" class="shortcut-link">
                    <span class="shortcut-icon"><i data-lucide="{{ $icon }}" aria-hidden="true"></i></span>
                    <span><strong>{{ $label }}</strong><small>{{ $caption }}</small></span>
                    <i data-lucide="chevron-right" aria-hidden="true"></i>
                </a>
            @endforeach
        </div>
    </section>

    <section class="dashboard-section" aria-labelledby="profile-heading">
        <h2 id="profile-heading">Informasi akun</h2>
        <div class="profile-overview">
            <dl>
                @foreach ($details as $label => $detail)
                    <div><dt>{{ $label }}</dt><dd>{{ $detail ?: '—' }}</dd></div>
                @endforeach
            </dl>
            <a href="{{ route('users.edit', $user->id) }}">Buka profil <i data-lucide="arrow-right" aria-hidden="true"></i></a>
        </div>
    </section>
</div>

@if ($isStudent)
    <section class="callout callout-info dashboard-rules" aria-labelledby="exam-rules">
        <h2 id="exam-rules">Sebelum mengikuti ujian</h2>
        <ol>
            <li>Siapkan token dari pengawas dan periksa jadwal ujian.</li>
            <li>Tetap di lembar ujian selama mengerjakan.</li>
            <li>Periksa kembali jawaban sebelum mengumpulkan ujian.</li>
        </ol>
    </section>
@endif
@endsection
