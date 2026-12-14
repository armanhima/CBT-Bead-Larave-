<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Soal extends Model
{
    protected $table = 'tb_soal';

    protected $primaryKey = 'id_soal';

    public $timestamps = false;

    protected $fillable = [
        'dosen_id',
        'matkul_id',
        'bab',
        'bobot',
        'file',
        'tipe_file',
        'soal',
        'opsi_a',
        'opsi_b',
        'opsi_c',
        'opsi_d',
        'opsi_e',
        'file_a',
        'file_b',
        'file_c',
        'file_d',
        'file_e',
        'jawaban',
        'created_on',
        'updated_on',
    ];

    protected function casts(): array
    {
        return [
            'bobot' => 'integer',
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
