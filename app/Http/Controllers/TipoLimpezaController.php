<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTipoLimpezaRequest;
use App\Services\TipoLimpezaService;

class TipoLimpezaController extends Controller
{
    protected TipoLimpezaService $tipoLimpezaService;

    public function __construct(TipoLimpezaService $tipoLimpezaService)
    {
        $this->tipoLimpezaService = $tipoLimpezaService;
    }

    // Lista os tipos de limpeza
    public function index()
    {
        $tiposLimpeza = $this->tipoLimpezaService->listarTodos();

        return view('tipo_limpeza.index', compact('tiposLimpeza'));
    }

    public function create()
    {
        return view('tipo_limpeza.create');
    }

    // Valida e cadastra um tipo de limpeza
    public function store(StoreTipoLimpezaRequest $request)
    {
        $dados = $request->validated();

        $this->tipoLimpezaService->cadastrar($dados);

        return redirect()
            ->route('tipo_limpeza')
            ->with('success', 'Tipo de limpeza cadastrado com sucesso!');
    }

    public function edit(int $id)
    {
        $tipo = $this->tipoLimpezaService->buscarPorId($id);

        return view('tipo_limpeza.edit', compact('tipo'));
    }

    public function update(StoreTipoLimpezaRequest $request, int $id)
    {
        $dados = $request->validated();

        $this->tipoLimpezaService->atualizar($id, $dados);

        return redirect()
            ->route('tipo_limpeza')
            ->with('success', 'Tipo de limpeza atualizado com sucesso!');
    }

    public function destroy(int $id)
    {
        $this->tipoLimpezaService->excluir($id);

        return redirect()
            ->route('tipo_limpeza')
            ->with('success', 'Tipo de limpeza excluído com sucesso!');
    }
}