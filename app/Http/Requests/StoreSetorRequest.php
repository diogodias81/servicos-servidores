<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSetorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:255'],

            'responsavel_id' => ['nullable', 'exists:responsaveis,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'Informe o nome do setor.',
            'responsavel_id.required' => 'Selecione um responsável.',
            'responsavel_id.exists' => 'O responsável selecionado não existe.',
        ];
    }
}