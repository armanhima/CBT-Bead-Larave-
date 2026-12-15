@extends('layouts.dashboard')

@section('content')
<section class="card" aria-labelledby="monitor-exams-title">
    <header class="card-header">
        <h2 id="monitor-exams-title" class="card-title">Pilih ujian</h2>
    </header>
    <div class="card-body">
        <form class="mb-4 flex flex-wrap items-end gap-3" method="get" role="search">
            <div class="w-full sm:max-w-sm">
                <label for="monitor-exam-search">Nama ujian</label>
                <input class="form-control" id="monitor-exam-search" type="search" name="q" value="{{ $search }}" maxlength="100">
            </div>
            <button class="btn btn-primary">Cari ujian</button>
        </form>
        @forelse ($ujian as $item)
            <article class="exam-list-item">
                <div>
                    <h3>{{ $item->nama }}</h3>
                    <p>{{ $item->jenis === 'pg' ? 'Pilihan ganda' : 'Esai' }} · {{ $item->nama_matkul }} · {{ $item->nama_dosen }}</p>
                    <p>{{ format_tanggal_id($item->mulai, 'd M Y, H:i') }} WIB</p>
                </div>
                <a class="btn btn-default btn-sm" href="{{ route('pengawasan.detail', [$item->jenis, $item->id]) }}">Pantau <span class="sr-only">{{ $item->nama }}</span></a>
            </article>
        @empty
            <p class="callout callout-info">Belum ada ujian yang cocok.</p>
        @endforelse
        <div class="mt-4">{{ $ujian->links() }}</div>
    </div>
</section>
@endsection
