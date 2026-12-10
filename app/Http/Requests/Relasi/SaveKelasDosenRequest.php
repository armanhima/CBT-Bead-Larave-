<?php

namespace App\Http\Requests\Relasi;

use App\Http\Requests\AjaxFormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class SaveKelasDosenRequest extends AjaxFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'method' => ['required', 'in:add,edit'],
            'dosen_id' => ['required', 'integer', 'exists:dosen,id_dosen'],
            'kelas_id' => ['required', 'array', 'min:1'],
            'kelas_id.*' => ['integer', 'exists:kelas,id_kelas'],
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'status' => false,
            'errors' => [
                'dosen_id' => $validator->errors()->first('dosen_id'),
                'kelas_id[]' => $validator->errors()->first('kelas_id'),
            ],
        ]));
    }
}
