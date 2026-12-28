<?php

namespace App\Services;

use App\Models\Responsavel;
use DomainException;

class ResponsavelService
{
    public function listarTodos()
    {
        return Responsavel::with('setores')
            ->orderBy('nome')
            ->get();
    }

    public function buscarPorId(int $id)
    {
        return Responsavel::with('setores')
            ->findOrFail($id);
    }

    public function cadastrar(array $dados)
    {
        return Responsavel::create($dados);
    }

    public function atualizar(int $id, array $dados)
    {
        $responsavel = Responsavel::findOrFail($id);

        $responsavel->update($dados);

        return $responsavel;
    }

    public function excluir(int $id)
    {
        $responsavel = Responsavel::findOrFail($id);

        if ($responsavel->setores()->exists()) {
          throw new DomainException('Não é possível excluir um responsável vinculado a setores.');
        }


        return $responsavel->delete();
    }
}