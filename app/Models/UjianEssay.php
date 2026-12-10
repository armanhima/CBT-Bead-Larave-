<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UjianEssay extends Model
{
    protected $table = 'm_ujian_essay';

    protected $primaryKey = 'id_ujian_essay';

    public $timestamps = false;

    protected $fillable = [
        'dosen_id',
        'matkul_id',
        'nama_ujian_essay',
        'jumlah_soal_essay',
        'waktu_essay',
        'jenis_essay',
        'tgl_mulai_essay',
        'tgl_akhir_essay',
        'token_essay',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_soal_essay' => 'integer',
            'waktu_essay' => 'integer',
        ];
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'dosen_id', 'id_dosen');
    }

    public function matkul(): BelongsTo
    {
        return $this->belongsTo(Matkul::class, 'matkul_id', 'id_matkul');
    }

    public function hasilUjianEssays(): HasMany
    {
        return $this->hasMany(HasilUjianEssay::class, 'ujian_id_essay', 'id_ujian_essay');
    }
}
