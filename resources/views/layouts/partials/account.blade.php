<details class="account-menu" data-popover>
    <summary>
        <span class="account-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->first_name ?: $user->username ?: 'A', 0, 1)) }}</span>
        <span class="account-summary">
            <strong>{{ $user->first_name ?: $user->username }}</strong>
            <small>{{ $role }}</small>
        </span>
        <i data-lucide="chevron-down" aria-hidden="true"></i>
        <span class="sr-only">Menu akun</span>
    </summary>
    <div class="account-popover">
        <div class="account-identity">
            <strong>{{ trim($user->first_name.' '.$user->last_name) ?: $user->username }}</strong>
            <small>{{ $user->email }}</small>
        </div>
        <a href="{{ route('users.edit', $user->id) }}"><i data-lucide="user-round" aria-hidden="true"></i> Profil saya</a>
        <form method="post" action="{{ route('logout') }}">
            @csrf
            <button type="submit"><i data-lucide="log-out" aria-hidden="true"></i> Keluar</button>
        </form>
    </div>
</details>
