@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="login-box pt-5">
    <div class="login-box-body" style="background:#8e9297;color:#fff;border-radius:20px">
        <h3 class="text-center mt-0 mb-4">
            <b>Computer Based Test (CBT)</b>
        </h3>
        <h4 class="login-box-msg">Login Test</h4>

        <div id="infoMessage" class="text-center">{!! $message ?? session('message') !!}</div>

        <form action="{{ route('auth.cek_login') }}" method="post" id="login">
            @csrf
            <div class="form-group has-feedback">
                <input type="text" name="identity" id="identity" class="form-control" placeholder="Email" autofocus value="{{ old('identity') }}">
                <span class="fa fa-envelope form-control-feedback"></span>
                <span class="help-block"></span>
            </div>
            <div class="form-group has-feedback">
                <input type="password" name="password" id="password" class="form-control" placeholder="Password">
                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                <span class="help-block"></span>
            </div>
            <div class="row">
                <div class="col-xs-8"></div>
                <div class="col-xs-4">
                    <button type="submit" id="submit" class="btn btn-primary btn-block btn-flat">Login</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/dist/js/app/auth/login.js') }}"></script>
@endpush
