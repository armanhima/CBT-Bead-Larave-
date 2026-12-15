@extends('layouts.auth')

@section('title', 'Atur ulang kata sandi')

@section('content')
<a href="{{ route('login') }}" class="auth-back"><i data-lucide="arrow-left" aria-hidden="true"></i> Kembali ke halaman masuk</a>
<div class="auth-heading">
    <h1>Atur ulang kata sandi</h1>
    <p>Buat kata sandi baru dengan minimal {{ $min_password_length ?? 8 }} karakter.</p>
</div>
<div id="infoMessage" class="auth-message" aria-live="polite">{!! $message ?? session('message') !!}</div>
<form action="{{ route('auth.reset_password.submit', $code) }}" method="post" class="auth-form">
    @csrf
    @foreach (['new' => 'Kata sandi baru', 'new_confirm' => 'Konfirmasi kata sandi'] as $field => $label)
        <div class="form-group">
            <label for="{{ $field }}">{{ $label }}</label>
            <div class="auth-input auth-input-password">
                <i data-lucide="lock-keyhole" aria-hidden="true"></i>
                <input type="password" name="{{ $field }}" id="{{ $field }}" class="form-control" autocomplete="new-password" minlength="{{ $min_password_length ?? 8 }}" @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror required>
                <button type="button" class="password-toggle" data-password-toggle="{{ $field }}" aria-label="Tampilkan {{ mb_strtolower($label) }}" aria-pressed="false">
                    <i data-lucide="eye" aria-hidden="true"></i><i data-lucide="eye-off" aria-hidden="true"></i>
                </button>
            </div>
            @error($field) <span class="help-block" id="{{ $field }}-error">{{ $message }}</span> @enderror
        </div>
    @endforeach
    <input type="hidden" name="user_id" value="{{ $user_id ?? '' }}">
    <button type="submit" class="btn btn-primary auth-submit">Simpan kata sandi <i data-lucide="arrow-right" aria-hidden="true"></i></button>
</form>
@endsection
