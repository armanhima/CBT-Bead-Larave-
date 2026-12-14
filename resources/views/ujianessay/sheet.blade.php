@extends('layouts.topnav')

@section('content')
<header class="exam-heading exam-heading--timed">
    <div>
        <a href="{{ route('ujianessay.list') }}" class="auth-back"><i data-lucide="arrow-left" aria-hidden="true"></i> Daftar ujian esai</a>
        <h1>{{ $ujian->nama_ujian_essay ?? 'Lembar soal esai' }}</h1>
    </div>
    <div class="exam-clock">
        <i data-lucide="clock-3" aria-hidden="true"></i>
        <div><span>Sisa waktu</span><strong class="sisawaktu" role="timer" data-sisa="{{ $sisa_detik }}">{{ gmdate('H:i:s', $sisa_detik) }}</strong></div>
    </div>
</header>
<div class="callout callout-info">Ikuti arahan guru mengenai cara mengumpulkan jawaban esai.</div>

<div class="exam-workspace essay-workspace">
    <section class="essay-questions" aria-label="Soal esai">
        @forelse ($soal as $item)
            <article class="exam-question card" id="soal-{{ $loop->iteration }}">
                <header class="exam-question-header"><h2>Soal {{ $loop->iteration }}</h2></header>
                <div class="exam-question-body">
                    {!! tampil_media($item->file_essay ? 'uploads/soalessay/'.$item->file_essay : null) !!}
                    {!! $item->essay_soal !!}
                </div>
            </article>
        @empty
            <div class="callout callout-warning">Belum ada soal untuk ditampilkan. Hubungi pengawas ujian.</div>
        @endforelse
    </section>
    @if ($soal->isNotEmpty())
        <aside class="exam-navigator card" aria-labelledby="essay-navigator">
            <div class="exam-navigator-heading"><h2 id="essay-navigator">Daftar soal</h2></div>
            <nav class="exam-numbers" aria-label="Lompat ke soal">
                @foreach ($soal as $item)
                    <a class="btn btn-default" href="#soal-{{ $loop->iteration }}" aria-label="Soal {{ $loop->iteration }}">{{ $loop->iteration }}</a>
                @endforeach
            </nav>
        </aside>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function waktuHabis() { window.location.assign(@js(route('ujianessay.list'))); }
    $(function () { sisawaktu(); });
</script>
@endpush
