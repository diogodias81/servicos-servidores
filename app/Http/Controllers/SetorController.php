<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSetorRequest;
use App\Services\SetorService;
use App\Services\ResponsavelService;

class SetorController extends Controller
{
    protected SetorService $setorService;
    protected ResponsavelService $responsavelService;

    public function __construct(
        SetorService $setorService,
        ResponsavelService $responsavelService
    ) {
        $this->setorService = $setorService;
        $this->responsavelService = $responsavelService;
    }

    public function index()
    {
        $setores = $this->setorService->listarTodos();

        return view('setores.index', compact('setores'));
    }

    public function create()
    {
        $responsaveis = $this->responsavelService->listarTodos();

        return view('setores.create', compact('responsaveis'));
    }

    public function store(StoreSetorRequest $request)
    {
        $dados = $request->validated();

        $this->setorService->cadastrar($dados);

        return redirect()
            ->route('setores')
            ->with('success', 'Setor cadastrado com sucesso!');
    }
}