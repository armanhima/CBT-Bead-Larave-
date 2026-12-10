<?php

namespace App\Http\Requests\Master;

use App\Http\Requests\AjaxFormRequest;
use Illuminate\Validation\Rule;

class SaveDosenRequest extends AjaxFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $method = $this->input('method');
        $idDosen = $this->input('id_dosen');

        $nipUnique = $method === 'edit' && $idDosen
            ? Rule::unique('dosen', 'nip')->ignore($idDosen, 'id_dosen')
            : Rule::unique('dosen', 'nip');

        $emailUnique = $method === 'edit' && $idDosen
            ? Rule::unique('dosen', 'email')->ignore($idDosen, 'id_dosen')
            : Rule::unique('dosen', 'email');

        return [
            'method' => ['required', 'in:add,edit'],
            'id_dosen' => ['nullable', 'integer'],
            'nip' => ['required', 'numeric', 'digits_between:8,12', $nipUnique],
            'nama_dosen' => ['required', 'string', 'min:3', 'max:50'],
            'email' => ['required', 'email', $emailUnique],
            'matkul' => ['required', 'integer', 'exists:matkul,id_matkul'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nip' => trim((string) $this->input('nip', '')),
            'nama_dosen' => trim((string) $this->input('nama_dosen', '')),
            'email' => trim((string) $this->input('email', '')),
        ]);
    }
}
