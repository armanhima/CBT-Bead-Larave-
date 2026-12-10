@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('content')
<div class="login-box pt-5">
    <div class="login-logo">
        <a href="{{ route('login') }}"><b>CBT</b>APP</a>
    </div>

    <div class="login-box-body">
        <h3 class="text-center mt-0 mb-4">Forgot Password</h3>
        <p class="login-box-msg">Masukkan alamat email Anda untuk mereset password.</p>

        @if (session('success'))
            <p class="text-green text-center">{{ session('success') }}</p>
        @endif

        <div id="infoMessage" class="text-red text-center">{!! $message ?? session('message') !!}</div>

        <form action="{{ route('auth.forgot_password.submit') }}" method="post">
            @csrf
            <p>
                <label for="identity">Email:</label><br>
                <input type="text" name="identity" id="identity" class="form-control" value="{{ old('identity') }}" required>
            </p>

            <p>
                <button type="submit" class="btn btn-primary btn-flat btn-block">Forgot Password</button>
            </p>
        </form>
    </div>
</div>
@endsection
