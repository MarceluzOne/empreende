<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateResumeVisibilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'visible' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'visible.required' => 'Informe se o currículo deve ficar visível.',
            'visible.boolean'  => 'Valor inválido para a visibilidade do currículo.',
        ];
    }
}
