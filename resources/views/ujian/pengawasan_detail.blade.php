@extends('layouts.dashboard')

@section('content')
<div class="mb-4 flex flex-wrap items-center gap-2">
    <a class="btn btn-default" href="{{ route('pengawasan.index') }}"><i data-lucide="arrow-left" aria-hidden="true"></i> Daftar ujian</a>
    <a class="btn btn-default" href="{{ route('panduan', 'guru') }}#pantau-ujian-dan-pulihkan-sesi">Panduan pengawas</a>
    @if ($pg)
        <a class="btn btn-default" href="{{ route('hasilujian.detail', $id) }}">Hasil ujian</a>
    @endif
</div>
<section class="card mb-4" aria-labelledby="monitor-title">
    <header class="card-header">
        <div>
            <h2 class="card-title" id="monitor-title">{{ $ujian->nama }}</h2>
            <p class="m-0 mt-1 text-sm text-muted">{{ $pg ? 'Pilihan ganda' : 'Esai' }} · {{ $ujian->nama_matkul }} · {{ $ujian->nama_dosen }}</p>
        </div>
    </header>
    <div class="card-body">
        @if (session('kode_ujian'))
            <div class="callout callout-warning mb-4" role="status">
                <p class="m-0">Berikan kode <strong class="font-mono tracking-widest">{{ session('kode_ujian') }}</strong> langsung kepada {{ session('siswa_pemulihan', 'siswa yang Anda pilih') }}. Kode berlaku 5 menit dan hanya bisa dipakai sekali.</p>
            </div>
        @endif
        @error('alasan')
            <div class="callout callout-danger mb-4" role="alert">{{ $message }}</div>
        @enderror
        <form class="flex flex-wrap items-end gap-3" method="get" action="{{ route('pengawasan.detail', [$jenis, $id]) }}">
            <div class="w-full sm:max-w-xs">
                <label for="monitor-student">Cari siswa</label>
                <input class="form-control" id="monitor-student" type="search" name="q" placeholder="Nama, NIS, atau kelas" value="{{ $search }}" maxlength="100">
            </div>
            <div class="w-full sm:max-w-48">
                <label for="monitor-status">Status</label>
                <select class="form-control" id="monitor-status" name="status">
                    <option value="">Semua status</option>
                    @foreach ($status as $value => $label)
                        <option value="{{ $value }}" @selected($filter === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn-primary">Terapkan</button>
            <a class="btn btn-default" href="{{ request()->fullUrl() }}">Muat ulang</a>
        </form>
        <p class="m-0 mt-3 text-sm text-muted" id="monitor-refresh" role="status">Pembaruan otomatis setiap 25 detik saat halaman terlihat.</p>
        <p class="m-0 mt-2 text-sm text-muted">Perlu dicek berarti belum ada aktivitas selama 2,5 menit. Sinyal keluar tampilan dapat muncul saat siswa berpindah tab, membuka aplikasi lain, atau mengunci layar.</p>
        @unless ($pg)
            <p class="m-0 mt-2 text-sm text-muted">Jawaban esai dikumpulkan sesuai arahan guru. Panel ini memantau sesi baca lembar soal.</p>
        @endunless
    </div>
</section>

@if ($siswaRiwayat)
    <section class="card mb-4" aria-labelledby="recovery-history-title">
        <header class="card-header">
            <h2 class="card-title" id="recovery-history-title">Riwayat pemulihan · {{ $siswaRiwayat->nama }}</h2>
            <a class="btn btn-default btn-sm" href="{{ request()->fullUrlWithoutQuery('riwayat') }}">Tutup riwayat</a>
        </header>
        <div class="card-body">
            @forelse ($riwayat as $item)
                <div class="exam-list-item">
                    <div>
                        <p><strong>{{ $item->pengawas ?? 'Pengawas' }}</strong> · {{ format_tanggal_id($item->diterbitkan_pada, 'd M Y, H:i:s') }} WIB</p>
                        <p>{{ $item->alasan }}</p>
                    </div>
                    <span class="badge">{{ $item->dipakai_pada ? 'Dipakai '.format_tanggal_id($item->dipakai_pada, 'H:i:s').' WIB' : 'Belum dipakai' }}</span>
                </div>
            @empty
                <p class="m-0 text-muted">Belum ada pemulihan untuk siswa ini.</p>
            @endforelse
        </div>
    </section>
@endif

<div id="monitor-roster">
    @include('ujian.pengawasan_peserta')
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/dist/js/app/ujian/pengawasan.js') }}" defer></script>
@endpush
