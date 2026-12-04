<?php

namespace App\Services;

use App\Models\Setores;

class SetorService
{
    public function listarTodos()
    {
        return Setores::with('responsavel')
            ->orderBy('nome')
            ->get();
    }

    public function buscarPorId(int $id)
    {
        return Setores::with('responsavel')
            ->findOrFail($id);
    }

    public function cadastrar(array $dados)
    {
        return Setores::create($dados);
    }

    public function atualizar(int $id, array $dados)
    {
        $setor = Setores::findOrFail($id);

        $setor->update($dados);

        return $setor;
    }


    public function excluir(int $id)
    {
        $setor = Setores::findOrFail($id);

        return $setor->delete();
    }
}