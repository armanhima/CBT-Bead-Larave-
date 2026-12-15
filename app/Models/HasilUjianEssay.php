<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilUjianEssay extends Model
{
    protected $table = 'h_ujian_essay';

    public $timestamps = false;

    protected $fillable = [
        'ujian_id_essay',
        'mahasiswa_id',
        'list_soal_essay',
        'tgl_mulai',
        'tgl_selesai',
        'status',
        'sesi_ujian',
        'aktivitas_terakhir',
    ];

    public function ujianEssay(): BelongsTo
    {
        return $this->belongsTo(UjianEssay::class, 'ujian_id_essay', 'id_ujian_essay');
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id', 'id_mahasiswa');
    }
}
