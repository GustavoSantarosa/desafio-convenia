<?php

declare(strict_types = 1);

namespace App\Http\Requests\V1\Collaborator;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name'  => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'cpf'   => 'required|string|max:14|unique:collaborators,cpf',
            'city'  => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
        ];
    }
}
