<?php

namespace App\Http\Requests\Ujian;

use App\Http\Requests\AjaxFormRequest;
use App\Models\Dosen;
use App\Models\SoalEssay;

class SaveUjianEssayRequest extends AjaxFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $user = $this->user();
        $dosen = $user ? Dosen::where('nip', $user->username)->first() : null;
        $jmlSoal = $dosen ? SoalEssay::where('dosen_id', $dosen->id_dosen)->count() : 0;

        return [
            'method' => ['required', 'in:add,edit'],
            'nama_ujian' => ['required', 'regex:/^[a-zA-Z0-9\s]+$/', 'max:50'],
            'jumlah_soal' => ['required', 'integer', 'min:1', 'max:' . $jmlSoal],
            'tgl_mulai' => ['required', 'string'],
            'tgl_selesai' => ['required', 'string'],
            'waktu' => ['required', 'integer', 'min:1', 'max:9999'],
            'jenis' => ['required', 'in:acak,urut'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $user = $this->user();
        $dosen = $user ? Dosen::where('nip', $user->username)->first() : null;
        $jmlSoal = $dosen ? SoalEssay::where('dosen_id', $dosen->id_dosen)->count() : 0;

        return [
            'jumlah_soal.max' => "Soal tidak cukup, anda hanya punya {$jmlSoal} soal",
        ];
    }
}
