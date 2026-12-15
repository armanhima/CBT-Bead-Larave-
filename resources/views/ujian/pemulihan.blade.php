@extends('layouts.topnav')

@section('content')
<header class="exam-heading">
    <div>
        <a href="{{ route($listRoute) }}" class="auth-back"><i data-lucide="arrow-left" aria-hidden="true"></i> Daftar ujian</a>
        <h1>Pulihkan sesi ujian</h1>
    </div>
</header>
<section class="card">
    <div class="card-body">
        <p>Jika perangkat bermasalah atau Anda baru masuk ulang, minta kode pemulihan kepada pengawas. Setelah kode diterima, Anda bisa melanjutkan dari jawaban yang tersimpan di server. Waktu ujian tetap berjalan.</p>
        <form class="exam-recovery-form" method="post" action="{{ route('sesi_ujian.pakai_kode', [$jenis, $id]) }}">
            @csrf
            <label for="kode-pemulihan">Kode pemulihan</label>
            <input class="form-control" type="text" id="kode-pemulihan" name="kode" required maxlength="8" minlength="8" autocapitalize="characters" autocomplete="off" spellcheck="false" @error('kode') aria-invalid="true" aria-describedby="kode-error" @enderror>
            @error('kode')
                <p id="kode-error" class="callout callout-danger" role="alert">{{ $message }}</p>
            @enderror
            <button type="submit" class="btn btn-primary">Lanjutkan ujian</button>
        </form>
    </div>
</section>
@endsection
