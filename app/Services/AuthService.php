<?php

namespace App\Services;

use App\Models\Group;
use App\Models\LoginAttempt;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function isMaxLoginAttemptsExceeded(string $identity, string $ipAddress): bool
    {
        $maxAttempts = (int) config('cbt.lockout_max_attempts', 3);
        if ($maxAttempts <= 0) {
            return false;
        }

        $lockoutTime = (int) config('cbt.lockout_time', 600);
        $windowStart = time() - $lockoutTime;

        $attempts = LoginAttempt::query()
            ->where('ip_address', $ipAddress)
            ->where('login', $identity)
            ->where('time', '>', $windowStart)
            ->count();

        return $attempts >= $maxAttempts;
    }

    public function recordLoginAttempt(string $identity, string $ipAddress): void
    {
        LoginAttempt::create([
            'ip_address' => $ipAddress,
            'login' => $identity,
            'time' => time(),
        ]);
    }

    public function clearLoginAttempts(string $identity): void
    {
        LoginAttempt::where('login', $identity)->delete();
    }

    /**
     * @return array{status: bool, msg: string}
     */
    public function createUserForMember(
        string $username,
        string $password,
        string $email,
        string $firstName,
        string $lastName,
        string $groupName,
        string $ipAddress = '127.0.0.1',
    ): array {
        if (User::where('username', $username)->exists()) {
            return [
                'status' => false,
                'msg' => 'Username tidak tersedia (sudah digunakan).',
            ];
        }

        if (User::where('email', $email)->exists()) {
            return [
                'status' => false,
                'msg' => 'Email tidak tersedia (sudah digunakan).',
            ];
        }

        $group = Group::where('name', $groupName)->firstOrFail();

        $user = User::create([
            'name' => trim($firstName . ' ' . $lastName),
            'ip_address' => $ipAddress,
            'username' => $username,
            'password' => Hash::make($password),
            'email' => $email,
            'created_on' => time(),
            'active' => 1,
            'first_name' => $firstName,
            'last_name' => $lastName,
        ]);

        $user->groups()->attach($group->id);

        return [
            'status' => true,
            'msg' => 'User berhasil dibuat.',
        ];
    }
}
