<?php

namespace App\Services;

use App\Models\Manutencao;
use Illuminate\Database\Eloquent\Collection;

class ManutencaoService
{
    public function listarTodos(): Collection
    {
        return Manutencao::with('setor.responsavel')
            ->orderByDesc('created_at')
            ->get();
    }

    public function buscarPorId(int $id): Manutencao
    {
        return Manutencao::with('setor.responsavel')
            ->findOrFail($id);
    }

    public function cadastrar(array $dados): Manutencao
    {
        return Manutencao::create($dados);
    }

    public function atualizar(int $id, array $dados): Manutencao
    {
        $manutencao = Manutencao::findOrFail($id);

        $manutencao->update($dados);

        return $manutencao;
    }

    public function excluir(int $id): ?bool
    {
        $manutencao = Manutencao::findOrFail($id);

        return $manutencao->delete();
    }
}