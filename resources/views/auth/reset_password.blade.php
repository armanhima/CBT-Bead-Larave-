@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
<div class="login-box pt-5">
    <div class="login-logo">
        <a href="{{ route('login') }}"><b>CBT</b>APP</a>
    </div>

    <div class="login-box-body">
        <p class="login-box-msg">Reset Password</p>

        <div id="infoMessage" class="text-red text-center">{!! $message ?? session('message') !!}</div>

        <form action="{{ route('auth.reset_password.submit', $code) }}" method="post">
            @csrf
            <p>
                <label for="new">Password Baru (min {{ $min_password_length ?? 8 }} karakter):</label><br>
                <input type="password" name="new" id="new" class="form-control" required>
            </p>

            <p>
                <label for="new_confirm">Konfirmasi Password Baru:</label><br>
                <input type="password" name="new_confirm" id="new_confirm" class="form-control" required>
            </p>

            <input type="hidden" name="user_id" value="{{ $user_id ?? '' }}">

            <p>
                <button type="submit" class="btn btn-primary btn-flat btn-block">Simpan Password</button>
            </p>
        </form>
    </div>
</div>
@endsection
