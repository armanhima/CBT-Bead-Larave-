@extends('layouts.topnav')

@section('content')
<header class="exam-heading exam-heading--timed">
    <div>
        <p class="exam-kind"><i data-lucide="clipboard-list" aria-hidden="true"></i> Pilihan ganda</p>
        <h1>{{ $nama_ujian }}</h1>
    </div>
    <div class="exam-clock">
        <i data-lucide="clock-3" aria-hidden="true"></i>
        <div><span>Sisa waktu</span><strong class="sisawaktu" role="timer" data-time="{{ $soal->tgl_selesai }}" data-sisa="{{ $sisa_detik }}">{{ gmdate('H:i:s', $sisa_detik) }}</strong></div>
    </div>
</header>

<div class="exam-workspace">
    <form id="ujian" method="post" class="exam-question card">
        @csrf
        <input type="hidden" name="id" value="{{ $id_tes }}">
        <input type="hidden" name="jml_soal" id="jml_soal" value="{{ $no }}">
        <div class="exam-question-header">
            <h2 id="question-title" tabindex="-1"><span id="question-label">Soal</span> <span id="soalke">1</span></h2>
            <span id="status_simpan" class="badge" role="status" aria-live="polite">Jawaban tersimpan otomatis</span>
        </div>
        <div class="exam-question-body">
            {!! $html !!}
            {!! $html2 !!}
        </div>
        <div class="exam-actions">
            <button type="button" class="btn btn-default back" data-exam-step="previous"><i data-lucide="arrow-left" aria-hidden="true"></i> Sebelumnya</button>
            <button type="button" class="btn btn-default ragu_ragu" aria-pressed="false"><i data-lucide="flag" aria-hidden="true"></i> Ragu-ragu</button>
            <button type="button" class="btn btn-primary next" data-exam-step="next">Berikutnya <i data-lucide="arrow-right" aria-hidden="true"></i></button>
        </div>
    </form>

    <aside class="exam-navigator card" aria-labelledby="navigator-title">
        <div class="exam-navigator-heading">
            <h2 id="navigator-title">Daftar soal</h2>
            <span id="exam-progress" class="text-muted"></span>
            <progress id="exam-progress-bar" aria-label="Jumlah soal terjawab" value="0" max="{{ max(1, $no - 1) }}"></progress>
        </div>
        <div class="exam-numbers" id="tampil_jawaban"></div>
        <div class="exam-legend"><span><i></i> Belum dijawab</span><span><i></i> Terjawab</span><span><i></i> Ragu-ragu</span></div>
        <button type="button" class="btn btn-primary exam-finish" onclick="return simpan_akhir();"><i data-lucide="send" aria-hidden="true"></i> Kumpulkan ujian</button>
    </aside>
</div>
@endsection

@push('scripts')
<script>var id_tes = @js($id_tes);</script>
<script src="{{ asset('assets/dist/js/app/ujian/sheet.js') }}?v={{ filemtime(public_path('assets/dist/js/app/ujian/sheet.js')) }}"></script>
@endpush
