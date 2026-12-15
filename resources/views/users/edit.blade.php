@extends('layouts.dashboard')

@section('content')
<div class="row">
    @if ($user->isAdmin())
    <div class="col-sm-12 mb-4">
        <a href="{{ route('users.index') }}" class="btn btn-default">
            <i class="fa fa-arrow-left"></i> Batal
        </a>
    </div>
    <div class="col-sm-4">
        <form action="{{ route('users.edit_info') }}" method="post" id="user_info">
            @csrf
            <input type="hidden" name="id" value="{{ $users->id }}">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Data User</h2>
                    <div class="card-tools pull-right">
                        <button type="button" class="btn card-toggle" data-card-toggle aria-expanded="true" aria-label="Ciutkan panel"><i data-lucide="minus" aria-hidden="true"></i><i data-lucide="plus" aria-hidden="true"></i></button>
                    </div>
                </div>
                <div class="card-body pb-0">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" name="username" class="form-control" value="{{ $users->username }}">
                        <small class="help-block"></small>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label for="first_name">First Name</label>
                            <input type="text" name="first_name" class="form-control" value="{{ $users->first_name }}">
                            <small class="help-block"></small>
                        </div>
                        <div class="form-group col-sm-6">
                            <label for="last_name">Last Name</label>
                            <input type="text" name="last_name" class="form-control" value="{{ $users->last_name }}">
                            <small class="help-block"></small>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ $users->email }}">
                        <small class="help-block"></small>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" id="btn-info" class="btn btn-info">Simpan</button>
                </div>
            </div>
        </form>
    </div>
    @endif

    @if ($user->id !== $users->id)
    <div class="col-sm-4">
        <form action="{{ route('users.edit_level') }}" method="post" id="user_level">
            @csrf
            <input type="hidden" name="id" value="{{ $users->id }}">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Level</h2>
                    <div class="card-tools pull-right">
                        <button type="button" class="btn card-toggle" data-card-toggle aria-expanded="true" aria-label="Ciutkan panel"><i data-lucide="minus" aria-hidden="true"></i><i data-lucide="plus" aria-hidden="true"></i></button>
                    </div>
                </div>
                <div class="card-body pb-0">
                    <div class="form-group">
                        <label for="level">Level User</label>
                        <select id="level" name="level" class="form-control select2" style="width: 100%!important">
                            <option value="">Pilih Level</option>
                            @foreach ($groups as $row)
                                <option {{ $level && $level->id === $row->id ? 'selected' : '' }} value="{{ $row->id }}">{{ $row->name }}</option>
                            @endforeach
                        </select>
                        <small class="help-block"></small>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" id="btn-level" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>

        <form action="{{ route('users.edit_status') }}" method="post" id="user_status">
            @csrf
            <input type="hidden" name="id" value="{{ $users->id }}">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Status</h2>
                    <div class="card-tools pull-right">
                        <button type="button" class="btn card-toggle" data-card-toggle aria-expanded="true" aria-label="Ciutkan panel"><i data-lucide="minus" aria-hidden="true"></i><i data-lucide="plus" aria-hidden="true"></i></button>
                    </div>
                </div>
                <div class="card-body pb-0">
                    <div class="form-group">
                        <label>
                            <input {{ (int) $users->active === 1 ? 'checked' : '' }} type="radio" name="status" value="1"> Aktif
                        </label>
                        <label>
                            <input {{ (int) $users->active === 0 ? 'checked' : '' }} type="radio" name="status" value="0"> Tidak Aktif
                        </label>
                        <small class="help-block"></small>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" id="btn-status" class="btn btn-success">Simpan</button>
                </div>
            </div>
        </form>
    </div>
    @endif

    @if ($user->id === $users->id)
    <div class="col-sm-4">
        <form action="{{ route('users.change_password') }}" method="post" id="change_password">
            @csrf
            <input type="hidden" name="id" value="{{ $users->id }}">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Ubah Password</h2>
                    <div class="card-tools pull-right">
                        <button type="button" class="btn card-toggle" data-card-toggle aria-expanded="true" aria-label="Ciutkan panel"><i data-lucide="minus" aria-hidden="true"></i><i data-lucide="plus" aria-hidden="true"></i></button>
                    </div>
                </div>
                <div class="card-body pb-0">
                    <div class="form-group">
                        <label for="old">Password Lama</label>
                        <input type="password" placeholder="Password Lama" name="old" id="old" autocomplete="current-password" class="form-control">
                        <small class="help-block"></small>
                    </div>
                    <div class="form-group">
                        <label for="new">Password Baru</label>
                        <input type="password" placeholder="Password Baru" name="new" id="new" autocomplete="new-password" class="form-control">
                        <small class="help-block"></small>
                    </div>
                    <div class="form-group">
                        <label for="new_confirm">Konfirmasi Password</label>
                        <input type="password" placeholder="Konfirmasi Password Baru" name="new_confirm" id="new_confirm" autocomplete="new-password" class="form-control">
                        <small class="help-block"></small>
                    </div>
                </div>
                <p class="callout" id="password-feedback" role="status" hidden></p>
                <div class="card-footer">
                    <button type="reset" class="btn btn-default">
                        Reset
                    </button>
                    <button type="submit" id="btn-pass" class="btn btn-warning">Ganti Password</button>
                </div>
            </div>
        </form>
    </div>
    @endif
</div>
@endsection

@push('scripts')
@if (! $user->isAdmin() && ! $user->isDosen() && ! $user->isSpp())
<script src="{{ asset('assets/dist/js/app/student-http.js') }}"></script>
<script src="{{ asset('assets/dist/js/app/users/student-profile.js') }}"></script>
@else
<script src="{{ asset('assets/dist/js/app/users/edit.js') }}"></script>
@if ($user->id === $users->id)
<script type="text/javascript">
$(document).ready(function(){
    $('form#change_password').on('submit', function(e){
        e.preventDefault();
        e.stopImmediatePropagation();

        let btn = $('#btn-pass');
        btn.attr('disabled', 'disabled').text('Process...');

        url = $(this).attr('action');
        data = $(this).serialize();
        msg = "Password anda berhasil diganti";
        submitajax(url, data, msg, btn);
    });
});
</script>
@endif
@endif
@endpush
