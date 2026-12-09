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
        LimpezaService $limpezaService,
        SetorService $setorService,
        TipoLimpezaService $tipoLimpezaService
    ) {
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
            ->route('limpeza.index')
            ->with('success', 'Limpeza cadastrada com sucesso!');
    }
}