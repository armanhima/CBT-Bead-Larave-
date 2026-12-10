<?php

namespace App\Http\Requests\Users;

use App\Http\Requests\AjaxFormRequest;
use Illuminate\Validation\Rule;

class EditUserInfoRequest extends AjaxFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->input('id');

        return [
            'id' => ['required', 'integer', 'exists:users,id'],
            'username' => ['required', 'string', 'max:100', Rule::unique('users', 'username')->ignore($id)],
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:254', Rule::unique('users', 'email')->ignore($id)],
        ];
    }
}
