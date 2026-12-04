<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreManutencaoRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'setor_id' => ['required', 'exists:setores,id'],

            'tipo_manutencao' => ['required', 'string', 'max:255'],

            'observacao' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'setor_id.required' => 'Selecione um setor.',
            'setor_id.exists' => 'O setor selecionado não existe.',

            'tipo_manutencao.required' => 'Informe o tipo de manutenção.',
            'tipo_manutencao.max' => 'O tipo de manutenção deve ter no máximo 255 caracteres.',
        ];
    }
}