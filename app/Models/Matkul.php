<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Matkul extends Model
{
    protected $table = 'matkul';

    protected $primaryKey = 'id_matkul';

    public $timestamps = false;

    protected $fillable = [
        'nama_matkul',
    ];

    public function jurusans(): BelongsToMany
    {
        return $this->belongsToMany(Jurusan::class, 'jurusan_matkul', 'matkul_id', 'jurusan_id');
    }

    public function dosens(): HasMany
    {
        return $this->hasMany(Dosen::class, 'matkul_id', 'id_matkul');
    }

    public function soals(): HasMany
    {
        return $this->hasMany(Soal::class, 'matkul_id', 'id_matkul');
    }

    public function soalEssays(): HasMany
    {
        return $this->hasMany(SoalEssay::class, 'matkul_id', 'id_matkul');
    }

    public function ujians(): HasMany
    {
        return $this->hasMany(Ujian::class, 'matkul_id', 'id_matkul');
    }

    public function ujianEssays(): HasMany
    {
        return $this->hasMany(UjianEssay::class, 'matkul_id', 'id_matkul');
    }
}
