<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

abstract class AjaxFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Format validation errors into single-string key/value pairs expected by frontend AJAX handlers.
     */
    protected function failedValidation(Validator $validator): void
    {
        $errors = [];
        foreach ($validator->errors()->toArray() as $field => $messages) {
            $errors[$field] = $messages[0] ?? '';
        }

        throw new HttpResponseException(response()->json([
            'status' => false,
            'errors' => $errors,
        ]));
    }
}
