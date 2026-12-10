<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JurusanMatkul extends Model
{
    protected $table = 'jurusan_matkul';

    public $timestamps = false;

    protected $fillable = [
        'matkul_id',
        'jurusan_id',
    ];

    public function matkul(): BelongsTo
    {
        return $this->belongsTo(Matkul::class, 'matkul_id', 'id_matkul');
    }

    public function jurusan(): BelongsTo
    {
        return $this->belongsTo(Jurusan::class, 'jurusan_id', 'id_jurusan');
    }
}
