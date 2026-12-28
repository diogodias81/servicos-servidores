<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreResponsavelRequest;
use App\Services\ResponsavelService;

class ResponsavelController extends Controller
{
    protected ResponsavelService $responsavelService;

    public function __construct(ResponsavelService $responsavelService)
    {
        $this->responsavelService = $responsavelService;
    }

    public function index()
    {
        $responsaveis = $this->responsavelService->listarTodos();

        return view('responsaveis.index', compact('responsaveis'));
    }

    public function create()
    {
        return view('responsaveis.create');
    }

    public function store(StoreResponsavelRequest $request)
    {
        $dados = $request->validated();

        $this->responsavelService->cadastrar($dados);

        return redirect()
            ->route('responsaveis')
            ->with('success', 'Responsável cadastrado com sucesso!');
    }

    public function edit(int $id)
    {
        $responsavel = $this->responsavelService->buscarPorId($id);

        return view('responsaveis.edit', compact('responsavel'));
    }

    public function update(StoreResponsavelRequest $request, int $id)
    {
        $dados = $request->validated();

        $this->responsavelService->atualizar($id, $dados);

        return redirect()
            ->route('responsaveis')
            ->with('success', 'Responsável atualizado com sucesso!');
    }

    public function destroy(int $id)
    {
        try {
            $this->responsavelService->excluir($id);

            return redirect()
                ->route('responsaveis')
                ->with('success', 'Responsável excluído com sucesso!');
        } catch(\DomainException $e){
            return redirect()
                ->route('responsaveis')
                ->with('error',$e->getMessage());
        }
    }
}
