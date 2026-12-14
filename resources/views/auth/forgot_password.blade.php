@extends('layouts.auth')

@section('title', 'Lupa kata sandi')

@section('content')
<a href="{{ route('login') }}" class="auth-back"><i data-lucide="arrow-left" aria-hidden="true"></i> Kembali ke halaman masuk</a>
<div class="auth-heading">
    <h1>Lupa kata sandi?</h1>
    <p>Masukkan email akun CBT untuk menerima tautan pengaturan ulang kata sandi.</p>
</div>
@if (session('success'))
    <div class="callout callout-success" role="status">{{ session('success') }}</div>
@endif
<div id="infoMessage" class="auth-message" aria-live="polite">{!! $message ?? session('message') !!}</div>
<form action="{{ route('auth.forgot_password.submit') }}" method="post" class="auth-form">
    @csrf
    <div class="form-group">
        <label for="identity">Alamat email</label>
        <div class="auth-input">
            <i data-lucide="mail" aria-hidden="true"></i>
            <input type="email" name="identity" id="identity" class="form-control" autocomplete="email" placeholder="nama@contoh.id" value="{{ old('identity') }}" @error('identity') aria-invalid="true" aria-describedby="identity-error" @enderror required>
        </div>
        @error('identity') <span class="help-block" id="identity-error">{{ $message }}</span> @enderror
    </div>
    <button type="submit" class="btn btn-primary auth-submit">Kirim tautan <i data-lucide="arrow-right" aria-hidden="true"></i></button>
</form>
@endsection
