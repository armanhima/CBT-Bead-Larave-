<?php

namespace App\Http\Requests\Relasi;

use App\Http\Requests\AjaxFormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class SaveJurusanMatkulRequest extends AjaxFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'method' => ['required', 'in:add,edit'],
            'matkul_id' => ['required', 'integer', 'exists:matkul,id_matkul'],
            'jurusan_id' => ['required', 'array', 'min:1'],
            'jurusan_id.*' => ['integer', 'exists:jurusan,id_jurusan'],
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'status' => false,
            'errors' => [
                'matkul_id' => $validator->errors()->first('matkul_id'),
                'jurusan_id[]' => $validator->errors()->first('jurusan_id'),
            ],
        ]));
    }
}
