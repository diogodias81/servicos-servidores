<?php

namespace App\Services;

use App\Models\Limpeza;
use App\Models\TipoLimpeza;
use Illuminate\Support\Collection;

class   LimpezaService
{
    public function listarTodos(): Collection
    {
        return Limpeza::with([
            'setor.responsavel',
            'tipoLimpeza'
        ])
            ->orderByDesc('created_at')
            ->get();
    }

    public function buscarPorId(int $id): Limpeza
    {
        return Limpeza::with(['setor.responsavel', 'tipoLimpeza'])->findOrFail($id);
    }

    public function atualizar(int $id, array $dados): Limpeza
    {
        $limpeza = $this->findOrFail($id);
        $limpeza->update($dados);

        return $limpeza;
    }
    public function cadastrar(array $dados): Limpeza
    {
        return Limpeza::create($dados);
    }

    public function excluir(int $id): bool
    {
        $limpeza = $this->findOrFail($id);

        return (bool)$limpeza->delete();
    }

    private function findOrFail(int $id): Limpeza
    {
        return Limpeza::findOrFail($id);
    }
}