@extends('layouts.topnav')

@section('content')
<header class="exam-heading exam-heading--timed">
    <div>
        <p class="exam-kind"><i data-lucide="clipboard-list" aria-hidden="true"></i> Pilihan ganda</p>
        <h1>{{ $nama_ujian }}</h1>
    </div>
    <div class="exam-clock">
        <i data-lucide="clock-3" aria-hidden="true"></i>
        <div><span>Sisa waktu</span><strong class="sisawaktu" role="timer" data-sisa="{{ $sisa_detik }}">{{ gmdate('H:i:s', $sisa_detik) }}</strong></div>
    </div>
</header>
@if ($telemetri)
    <p class="callout callout-info" id="exam-visibility-notice" role="status">Tetap di lembar ujian. Perpindahan tab, aplikasi, atau layar terkunci dapat terlihat di panel pengawas.</p>
@endif

<div class="exam-workspace" id="exam-workspace"
    data-attempt="{{ $id_tes }}" data-draft-key="{{ $draftKey }}" data-proof="{{ $tandaLembar }}"
    data-presence-url="{{ route('sesi_ujian.aktivitas', 'pg') }}"
    data-save-url="{{ route('ujian.simpan_satu') }}" data-submit-url="{{ route('ujian.simpan_akhir') }}"
    data-list-url="{{ route('ujian.list') }}">
    <section class="exam-question card">
        <div class="exam-question-header">
            <h2 id="question-title" tabindex="-1"><span id="question-label">Soal</span> <span id="soalke">1</span></h2>
            <span id="status_simpan" class="badge" role="status" aria-live="polite">Simpan otomatis aktif</span>
            <button type="button" class="btn btn-default btn-sm" id="exam-reload" hidden>Muat ulang ujian</button>
        </div>
        <div class="exam-question-body" id="exam-active-question">
            <noscript>Aktifkan JavaScript untuk mengerjakan ujian.</noscript>
        </div>
        <div class="exam-actions">
            <button type="button" class="btn btn-default back" data-exam-step="previous"><i data-lucide="arrow-left" aria-hidden="true"></i> Sebelumnya</button>
            <button type="button" class="btn btn-default ragu_ragu" aria-pressed="false"><i data-lucide="flag" aria-hidden="true"></i> Ragu-ragu</button>
            <button type="button" class="btn btn-primary next" data-exam-step="next">Berikutnya <i data-lucide="arrow-right" aria-hidden="true"></i></button>
        </div>
    </section>

    <aside class="exam-navigator card" aria-labelledby="navigator-title">
        <div class="exam-navigator-heading">
            <h2 id="navigator-title">Daftar soal</h2>
            <span id="exam-progress" class="text-muted"></span>
            <progress id="exam-progress-bar" aria-label="Jumlah soal terjawab" value="0" max="{{ max(1, $pertanyaan->count()) }}"></progress>
        </div>
        <div class="exam-numbers" id="tampil_jawaban"></div>
        <div class="exam-legend"><span><i></i> Belum dijawab</span><span><i></i> Terjawab</span><span><i></i> Ragu-ragu</span></div>
        <button type="button" class="btn btn-primary exam-finish"><i data-lucide="send" aria-hidden="true"></i> Kumpulkan ujian</button>
    </aside>

    @foreach ($pertanyaan as $item)
        <template data-exam-question="{{ $item->id_soal }}" data-answer="{{ $arrJawab[$item->id_soal]['j'] ?? '' }}" data-flag="{{ $arrJawab[$item->id_soal]['r'] ?? 'N' }}">
            <div class="step" id="widget_{{ $loop->iteration }}">
                @if ($item->file)
                    <div class="w-25">{!! tampil_media('uploads/bank_soal/'.$item->file, lazy: true) !!}</div>
                @endif
                <div class="exam-rich-text">{!! $item->soal !!}</div>
                <div class="funkyradio">
                    @foreach ($opsi as $letter)
                        <div class="funkyradio-success">
                            <input type="radio" id="opsi_{{ $letter }}_{{ $item->id_soal }}" name="jawaban" value="{{ strtoupper($letter) }}">
                            <label for="opsi_{{ $letter }}_{{ $item->id_soal }}">
                                <span class="huruf_opsi">{{ $letter }}</span>
                                <span class="exam-rich-text exam-option-content">
                                    {!! $item->{'opsi_'.$letter} ?? '' !!}
                                    @if ($file = $item->{'file_'.$letter})
                                        <span class="w-25">{!! tampil_media('uploads/bank_soal/'.$file, lazy: true) !!}</span>
                                    @endif
                                </span>
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>
        </template>
    @endforeach

    @if ($esai->isNotEmpty())
        <template data-exam-question="">
            <div class="step">
                @foreach ($esai as $item)
                    @if ($item->file_essay)
                        <div class="w-25">{!! tampil_media('uploads/soalessay/'.$item->file_essay, lazy: true) !!}</div>
                    @endif
                    <p><strong>{{ $loop->iteration }}.</strong></p>
                    <div class="exam-rich-text">{!! $item->essay_soal !!}</div>
                @endforeach
            </div>
        </template>
    @endif
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/dist/js/app/ujian/aktivitas.js') }}"></script>
<script src="{{ asset('assets/dist/js/app/ujian/sheet.js') }}?v={{ filemtime(public_path('assets/dist/js/app/ujian/sheet.js')) }}"></script>
@endpush
