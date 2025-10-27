<?php

declare(strict_types = 1);

namespace App\Http\Requests\V1\Collaborator;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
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
            'name'  => 'string|max:255',
            'email' => 'string|email|max:255|unique:users,email',
            'cpf'   => 'string|max:14|unique:collaborators,cpf',
            'city'  => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
        ];
    }
}
