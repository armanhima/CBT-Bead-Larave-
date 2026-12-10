<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Dosen extends Model
{
    protected $table = 'dosen';

    protected $primaryKey = 'id_dosen';

    public $timestamps = false;

    protected $fillable = [
        'nip',
        'nama_dosen',
        'email',
        'matkul_id',
    ];

    /**
     * Sinkronisasi akun User saat data Dosen diperbarui atau dihapus
     * (menggantikan trigger edit_user_dosen dan hapus_user_dosen di SQL CI3).
     */
    protected static function booted(): void
    {
        static::updating(function (Dosen $dosen) {
            $oldNip = $dosen->getOriginal('nip');
            if ($oldNip) {
                User::where('username', $oldNip)->update([
                    'email' => $dosen->email,
                    'username' => $dosen->nip,
                ]);
            }
        });

        static::deleting(function (Dosen $dosen) {
            User::where('username', $dosen->nip)->delete();
        });
    }

    public function matkul(): BelongsTo
    {
        return $this->belongsTo(Matkul::class, 'matkul_id', 'id_matkul');
    }

    public function kelas(): BelongsToMany
    {
        return $this->belongsToMany(Kelas::class, 'kelas_dosen', 'dosen_id', 'kelas_id');
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'username', 'nip');
    }

    public function soals(): HasMany
    {
        return $this->hasMany(Soal::class, 'dosen_id', 'id_dosen');
    }

    public function soalEssays(): HasMany
    {
        return $this->hasMany(SoalEssay::class, 'dosen_id', 'id_dosen');
    }

    public function ujians(): HasMany
    {
        return $this->hasMany(Ujian::class, 'dosen_id', 'id_dosen');
    }

    public function ujianEssays(): HasMany
    {
        return $this->hasMany(UjianEssay::class, 'dosen_id', 'id_dosen');
    }
}
