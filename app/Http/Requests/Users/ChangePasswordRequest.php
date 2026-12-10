<?php

namespace App\Http\Requests\Users;

use App\Http\Requests\AjaxFormRequest;

class ChangePasswordRequest extends AjaxFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $minLength = (int) config('cbt.min_password_length', 8);

        return [
            'old' => ['required', 'string'],
            'new' => ['required', 'string', "min:{$minLength}", 'same:new_confirm'],
            'new_confirm' => ['required', 'string'],
        ];
    }
}
