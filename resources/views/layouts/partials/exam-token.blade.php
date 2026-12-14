@php
    $openAt = strtotime($startsAt);
    $closeAt = strtotime($closesAt);
    $now = time();
    $canStart = $openAt <= $now && $closeAt > $now;
@endphp
<header class="exam-heading">
    <div>
        <a href="{{ route($listRoute) }}" class="auth-back"><i data-lucide="arrow-left" aria-hidden="true"></i> Kembali ke daftar ujian</a>
        <h1>{{ $examName }}</h1>
        <p>{{ $examType }} · {{ $ujian->nama_matkul ?? 'CBT' }}</p>
    </div>
</header>

<div class="exam-entry">
    <section class="card">
        <header class="card-header"><h2>Informasi ujian</h2></header>
        <dl class="exam-detail">
            <div><dt>Peserta</dt><dd>{{ $mhs->nama ?? '—' }}</dd></div>
            <div><dt>Kelas</dt><dd>{{ $mhs->nama_kelas ?? '—' }} @if (!empty($mhs->nama_jurusan)) · {{ $mhs->nama_jurusan }} @endif</dd></div>
            <div><dt>Guru</dt><dd>{{ $ujian->nama_dosen ?? '—' }}</dd></div>
            <div><dt>Jumlah soal</dt><dd>{{ $questionCount }} soal</dd></div>
            <div><dt>Durasi</dt><dd>{{ $duration }} menit</dd></div>
            <div><dt>Batas masuk</dt><dd>{{ format_tanggal_id($closesAt, 'd F Y') }}, {{ date('H:i', $closeAt) }}</dd></div>
        </dl>
    </section>
    <section class="card token-card">
        <header class="card-header">
            <span class="shortcut-icon"><i data-lucide="key-round" aria-hidden="true"></i></span>
            <h2>Token ujian</h2>
        </header>
        <div class="token-body">
            @if ($canStart)
                <p>Masukkan token dari pengawas. Waktu pengerjaan mulai dihitung saat lembar ujian dibuka.</p>
                <form id="exam-token-form" action="{{ route($tokenRoute) }}" data-sheet-url="{{ route($sheetRoute) }}" data-id-field="{{ $idField }}" data-exam-id="{{ $examId }}">
                    <div class="form-group">
                        <label for="token">Token</label>
                        <input autocomplete="off" autocapitalize="characters" spellcheck="false" id="token" name="token" placeholder="Masukkan token" type="text" class="form-control" aria-describedby="token-feedback" required>
                        <span id="token-feedback" class="help-block" role="status"></span>
                    </div>
                    <button id="btncek" type="submit" class="btn btn-primary">Mulai ujian <i data-lucide="arrow-right" aria-hidden="true"></i></button>
                </form>
                <div class="token-countdown"><i data-lucide="clock-3" aria-hidden="true"></i> Batas masuk <strong class="countdown" role="timer" data-sisa="{{ $closeAt - $now }}"></strong></div>
            @elseif ($openAt > $now)
                <p>Ujian belum dimulai. Siapkan token dari pengawas.</p>
                <div class="token-countdown"><i data-lucide="clock-3" aria-hidden="true"></i> Mulai dalam <strong class="countdown" role="timer" data-sisa="{{ $openAt - $now }}"></strong></div>
            @else
                <div class="callout callout-warning">
                    <strong>Batas masuk sudah lewat.</strong>
                    <p>Hubungi guru atau pengawas untuk informasi ujian pengganti.</p>
                </div>
            @endif
        </div>
    </section>
</div>
