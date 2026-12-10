<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ujian extends Model
{
    protected $table = 'm_ujian';

    protected $primaryKey = 'id_ujian';

    public $timestamps = false;

    protected $fillable = [
        'dosen_id',
        'matkul_id',
        'nama_ujian',
        'jumlah_soal',
        'waktu',
        'jenis',
        'tgl_mulai',
        'terlambat',
        'token',
        'status_essay',
        'status_curang',
        'status_ujian',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_soal' => 'integer',
            'waktu' => 'integer',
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

    public function hasilUjians(): HasMany
    {
        return $this->hasMany(HasilUjian::class, 'ujian_id', 'id_ujian');
    }
}
