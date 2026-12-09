<?php

namespace App\Services;

use App\Models\Limpeza;
use App\Models\TipoLimpeza;

class   LimpezaService
{
    public function listarTodos()
    {
        return Limpeza::with([
            'setor.responsavel',
            'tipoLimpeza'
        ])
            ->orderByDesc('created_at')
            ->get();
    }

    public function buscarPorId(int $id)
    {
        return Limpeza::with([
            'setor.responsavel',
            'tipoLimpeza'
        ])->findOrFail($id);
    }


    public function cadastrar(array $dados)
    {
        return Limpeza::create($dados);
    }

    public function atualizar(int $id, array $dados)
    {
        $limpeza = Limpeza::findOrFail($id);

        $limpeza->update($dados);

        return $limpeza;
    }
    public function excluir(int $id)
    {
        $limpeza = TipoLimpeza::findOrFail($id);

        return $limpeza->delete();
    }
}