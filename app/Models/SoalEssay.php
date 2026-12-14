<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SoalEssay extends Model
{
    protected $table = 'soal_essay';

    protected $primaryKey = 'id_soal_essay';

    public $timestamps = false;

    protected $fillable = [
        'dosen_id',
        'matkul_id',
        'bab',
        'essay_soal',
        'file_essay',
        'tipe_file_essay',
        'created_on',
        'updated_on',
    ];

    protected function casts(): array
    {
        return [
            'created_on' => 'integer',
            'updated_on' => 'integer',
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
}
