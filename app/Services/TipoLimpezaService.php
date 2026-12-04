<?php

namespace App\Services;

use App\Models\TipoLimpeza;

class TipoLimpezaService
{
    public function listarTodos()
    {
        return TipoLimpeza::orderBy('nome_limpeza')->get();
    }

    public function buscarPorId(int $id)
    {
        return TipoLimpeza::findOrFail($id);
    }

    public function cadastrar(array $dados)
    {
        return TipoLimpeza::create($dados);
    }

    public function atualizar(int $id, array $dados)
    {
        $tipoLimpeza = TipoLimpeza::findOrFail($id);

        $tipoLimpeza->update($dados);

        return $tipoLimpeza;
    }

    public function excluir(int $id)
    {
        $tipoLimpeza = TipoLimpeza::findOrFail($id);

        return $tipoLimpeza->delete();
    }
}