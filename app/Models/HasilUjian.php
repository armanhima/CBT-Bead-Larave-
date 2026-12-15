<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilUjian extends Model
{
    protected $table = 'h_ujian';

    public $timestamps = false;

    protected $fillable = [
        'ujian_id',
        'mahasiswa_id',
        'list_soal',
        'list_jawaban',
        'jml_benar',
        'nilai',
        'nilai_bobot',
        'nilai_essay',
        'tgl_mulai',
        'tgl_selesai',
        'status',
        'jml_buka_ulang',
    ];

    protected function casts(): array
    {
        return [
            'jml_benar' => 'integer',
            'nilai' => 'float',
            'nilai_bobot' => 'float',
            'nilai_essay' => 'float',
            'kunci_penilaian' => 'array',
        ];
    }

    public function ujian(): BelongsTo
    {
        return $this->belongsTo(Ujian::class, 'ujian_id', 'id_ujian');
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id', 'id_mahasiswa');
    }
}
