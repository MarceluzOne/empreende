<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SearchTalentsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q'    => ['nullable', 'string', 'max:100'],
            'area' => ['nullable', Rule::in(config('sites.empreendevitoria.interest_areas', []))],
        ];
    }

    public function messages(): array
    {
        return [
            'q.max'   => 'A busca aceita no máximo 100 caracteres.',
            'area.in' => 'Selecione uma área da lista.',
        ];
    }

    public function term(): ?string
    {
        $term = trim((string) $this->validated('q', ''));

        return $term !== '' ? $term : null;
    }

    public function area(): ?string
    {
        return $this->validated('area') ?: null;
    }
}
