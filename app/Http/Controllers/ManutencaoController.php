<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreManutencaoRequest;
use App\Services\ManutencaoService;
use App\Services\SetorService;

class ManutencaoController extends Controller
{
    protected ManutencaoService $manutencaoService;
    protected SetorService $setorService;

    public function __construct(
        ManutencaoService $manutencaoService,
        SetorService $setorService
    ) {
        $this->manutencaoService = $manutencaoService;
        $this->setorService = $setorService;
    }

    public function index()
    {
        $manutencoes = $this->manutencaoService->listarTodos();

        return view('manutencao.index', compact('manutencoes'));
    }

    public function create()
    {
        $setores = $this->setorService->listarTodos();

        return view('manutencao.create', compact('setores'));
    }

    public function store(StoreManutencaoRequest $request)
    {
        $dados = $request->validated();

        $this->manutencaoService->cadastrar($dados);

        return redirect()
            ->route('manutencao')
            ->with('success', 'Manutenção cadastrada com sucesso!');
    }
    public function edit(int $id)
    {
        $manutencao = $this->manutencaoService->buscarPorId($id);

        return view('manutencao.edit', compact('manutencao'));
    }

    public function update(StoreManutencaoRequest $request, int $id)
    {
        $dados = $request->validated();

        $this->manutencaoService->atualizar($id, $dados);

        return redirect()
            ->route('manutencao')
            ->with('success', 'Serviço de manutenção atualizado com sucesso!');
    }

    public function destroy(int $id)
    {
        $this->manutencaoService->excluir($id);

        return redirect()
            ->route('manutencao')
            ->with('success', 'Serviço de manutenção excluído com sucesso!');
    }



}