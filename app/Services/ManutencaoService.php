<?php

namespace App\Services;

use App\Models\Manutencao;

class ManutencaoService
{
    public function listarTodos()
    {
        return Manutencao::with('setor.responsavel')
            ->orderByDesc('created_at')
            ->get();
    }

    public function buscarPorId(int $id)
    {
        return Manutencao::with('setor.responsavel')
            ->findOrFail($id);
    }

    public function cadastrar(array $dados)
    {
        return Manutencao::create($dados);
    }

    public function atualizar(int $id, array $dados)
    {
        $manutencao = Manutencao::findOrFail($id);

        $manutencao->update($dados);

        return $manutencao;
    }

    public function excluir(int $id)
    {
        $manutencao = Manutencao::findOrFail($id);

        return $manutencao->delete();
    }
}