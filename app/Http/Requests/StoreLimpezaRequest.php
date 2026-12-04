<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLimpezaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'setor_id' => ['required', 'exists:setores,id'],

            'tipo_limpeza_id' => ['required', 'exists:tipo_limpeza,id'],

            'detetizacao' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'setor_id.required' => 'Selecione um setor.',
            'setor_id.exists' => 'O setor selecionado não existe.',

            'tipo_limpeza_id.required' => 'Selecione um tipo de limpeza.',
            'tipo_limpeza_id.exists' => 'O tipo de limpeza selecionado não existe.',

            'detetizacao.required' => 'Informe se haverá dedetização.',
            'detetizacao.boolean' => 'O campo dedetização deve ser verdadeiro ou falso.',
        ];
    }
}