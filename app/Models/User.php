<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'ip_address',
        'username',
        'email',
        'password',
        'activation_selector',
        'activation_code',
        'forgotten_password_selector',
        'forgotten_password_code',
        'forgotten_password_time',
        'remember_selector',
        'remember_code',
        'created_on',
        'last_login',
        'active',
        'first_name',
        'last_name',
        'company',
        'phone',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'active' => 'integer',
            'created_on' => 'integer',
            'last_login' => 'integer',
        ];
    }

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class, 'users_groups', 'user_id', 'group_id');
    }

    public function dosen(): HasOne
    {
        return $this->hasOne(Dosen::class, 'nip', 'username');
    }

    public function mahasiswa(): HasOne
    {
        return $this->hasOne(Mahasiswa::class, 'nim', 'username');
    }

    public function inGroup(string|array $groupNames): bool
    {
        $names = is_array($groupNames) ? $groupNames : [$groupNames];

        return $this->groups->contains(fn (Group $group) => in_array($group->name, $names, true));
    }

    public function isAdmin(): bool
    {
        return $this->inGroup('admin');
    }

    public function isDosen(): bool
    {
        return $this->inGroup('dosen');
    }

    public function isMahasiswa(): bool
    {
        return $this->inGroup('mahasiswa');
    }

    public function isSpp(): bool
    {
        return $this->inGroup('spp');
    }

    public function primaryGroup(): ?Group
    {
        return $this->groups->first();
    }
}
