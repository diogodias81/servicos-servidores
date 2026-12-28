<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLimpezaRequest;
use App\Services\LimpezaService;
use App\Services\SetorService;
use App\Services\TipoLimpezaService;

class LimpezaController extends Controller
{
    protected LimpezaService $limpezaService;
    protected SetorService $setorService;
    protected TipoLimpezaService $tipoLimpezaService;

    public function __construct(
        LimpezaService     $limpezaService,
        SetorService       $setorService,
        TipoLimpezaService $tipoLimpezaService
    )
    {
        $this->limpezaService = $limpezaService;
        $this->setorService = $setorService;
        $this->tipoLimpezaService = $tipoLimpezaService;
    }

    public function index()
    {
        $limpezas = $this->limpezaService->listarTodos();

        return view('limpeza.index', compact('limpezas'));
    }

    public function create()
    {
        $setores = $this->setorService->listarTodos();
        $tiposLimpeza = $this->tipoLimpezaService->listarTodos();

        return view('limpeza.create', compact(
            'setores',
            'tiposLimpeza'
        ));
    }

    public function store(StoreLimpezaRequest $request)
    {
        $dados = $request->validated();

        $this->limpezaService->cadastrar($dados);

        return redirect()
            ->route('limpeza')
            ->with('success', 'Limpeza cadastrada com sucesso!');
    }

    public function edit(int $id)
    {
        $limpeza = $this->limpezaService->buscarPorId($id);
        $setores = $this->setorService->listarTodos();
        $tiposLimpeza = $this->tipoLimpezaService->listarTodos();

        return view('limpeza.edit', compact(
            'limpeza',
            'setores',
            'tiposLimpeza'
        ));
    }

    public function update(StoreLimpezaRequest $request, int $id)
    {
        $dados = $request->validated();

        $this->limpezaService->atualizar($id, $dados);

        return redirect()
            ->route('limpeza')
            ->with('success', 'Limpeza atualizada com sucesso!');
    }

    public function destroy(int $id)
    {
        $this->limpezaService->excluir($id);

        return redirect()
            ->route('limpeza')
            ->with('success', 'Limpeza excluída com sucesso!');
    }
}