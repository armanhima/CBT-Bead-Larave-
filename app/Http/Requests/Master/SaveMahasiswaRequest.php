<?php

namespace App\Http\Requests\Master;

use App\Http\Requests\AjaxFormRequest;
use Illuminate\Validation\Rule;

class SaveMahasiswaRequest extends AjaxFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $method = $this->input('method');
        $idMahasiswa = $this->input('id_mahasiswa');

        $nimUnique = $method === 'edit' && $idMahasiswa
            ? Rule::unique('mahasiswa', 'nim')->ignore($idMahasiswa, 'id_mahasiswa')
            : Rule::unique('mahasiswa', 'nim');

        $emailUnique = $method === 'edit' && $idMahasiswa
            ? Rule::unique('mahasiswa', 'email')->ignore($idMahasiswa, 'id_mahasiswa')
            : Rule::unique('mahasiswa', 'email');

        return [
            'method' => ['required', 'in:add,edit'],
            'id_mahasiswa' => ['nullable', 'integer'],
            'nim' => ['required', 'numeric', 'digits_between:8,12', $nimUnique],
            'nama' => ['required', 'string', 'min:3', 'max:50'],
            'email' => ['required', 'email', $emailUnique],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'jurusan' => ['required', 'integer'],
            'kelas' => ['required', 'integer', 'exists:kelas,id_kelas'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'Kolom :attribute wajib diisi',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nim' => trim((string) $this->input('nim', '')),
            'nama' => trim((string) $this->input('nama', '')),
            'email' => trim((string) $this->input('email', '')),
        ]);
    }
}
