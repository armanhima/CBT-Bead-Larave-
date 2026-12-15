@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
<div class="auth-heading">
    <h1>Masuk ke <span class="whitespace-nowrap">{{ config('app.name') }}</span></h1>
    <p>Gunakan akun yang diberikan oleh sekolah.</p>
</div>

<div id="infoMessage" class="auth-message" aria-live="polite">{!! $message ?? session('message') !!}</div>

<form action="{{ route('auth.cek_login') }}" method="post" id="login" class="auth-form" data-dashboard="{{ route('dashboard') }}">
    @csrf
    <div class="form-group">
        <label for="identity">Email</label>
        <div class="auth-input">
            <i data-lucide="user-round" aria-hidden="true"></i>
            <input type="email" name="identity" id="identity" class="form-control" placeholder="Masukkan alamat email" autocomplete="username" autocapitalize="none" spellcheck="false" aria-describedby="identity-error" value="{{ old('identity') }}" required>
        </div>
        <span class="help-block" id="identity-error"></span>
    </div>
    <div class="form-group">
        <div class="auth-field-heading">
            <label for="password">Kata sandi</label>
            <a href="{{ route('auth.forgot_password') }}">Lupa kata sandi?</a>
        </div>
        <div class="auth-input auth-input-password">
            <i data-lucide="lock-keyhole" aria-hidden="true"></i>
            <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan kata sandi" autocomplete="current-password" aria-describedby="password-error" required>
            <button type="button" class="password-toggle" data-password-toggle="password" aria-label="Tampilkan kata sandi" aria-pressed="false">
                <i data-lucide="eye" aria-hidden="true"></i><i data-lucide="eye-off" aria-hidden="true"></i>
            </button>
        </div>
        <span class="help-block" id="password-error"></span>
    </div>
    <button type="submit" id="submit" class="btn btn-primary auth-submit">
        <span data-submit-text>Masuk</span><i data-lucide="arrow-right" aria-hidden="true"></i>
    </button>
</form>
@endsection

@push('scripts')
<script src="{{ asset('assets/dist/js/app/student-http.js') }}"></script>
<script src="{{ asset('assets/dist/js/app/auth/login.js') }}?v={{ filemtime(public_path('assets/dist/js/app/auth/login.js')) }}"></script>
@endpush
