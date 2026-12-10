<?php

namespace App\Http\Requests\Soal;

use Illuminate\Foundation\Http\FormRequest;

class SaveSoalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = [
            'method' => ['required', 'in:add,edit'],
            'jawaban' => ['required', 'in:A,B,C,D,E'],
            'bobot' => ['required', 'numeric', 'max:9999999999'],
            'file_soal' => ['nullable', 'file', 'mimes:jpeg,jpg,png,gif,bmp,mpeg,mpg,mp3,wav,mp4'],
        ];

        if ($this->user()?->isAdmin()) {
            $rules['dosen_id'] = ['required', 'string'];
        } else {
            $rules['dosen_id'] = ['required', 'integer'];
            $rules['matkul_id'] = ['required', 'integer'];
        }

        foreach (['a', 'b', 'c', 'd', 'e'] as $abj) {
            $rules['file_' . $abj] = ['nullable', 'file', 'mimes:jpeg,jpg,png,gif,bmp,mpeg,mpg,mp3,wav,mp4'];
        }

        return $rules;
    }
}
