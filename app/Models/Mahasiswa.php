<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';

    protected $primaryKey = 'id_mahasiswa';

    public $timestamps = false;

    protected $fillable = [
        'nama',
        'nim',
        'email',
        'jenis_kelamin',
        'kelas_id',
    ];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id', 'id_kelas');
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'username', 'nim');
    }

    public function hasilUjians(): HasMany
    {
        return $this->hasMany(HasilUjian::class, 'mahasiswa_id', 'id_mahasiswa');
    }

    public function hasilUjianEssays(): HasMany
    {
        return $this->hasMany(HasilUjianEssay::class, 'mahasiswa_id', 'id_mahasiswa');
    }
}
