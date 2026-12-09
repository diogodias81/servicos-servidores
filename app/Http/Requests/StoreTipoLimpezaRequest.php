<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTipoLimpezaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome_limpeza' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'nome_limpeza.required' => 'Informe o tipo de limpeza.',
            'nome_limpeza.max' => 'O nome deve ter no máximo 255 caracteres.',
        ];
    }
}