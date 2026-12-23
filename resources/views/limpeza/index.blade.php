<!DOCTYPE html>

<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Limpezas cadastradas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom py-3">
    <div class="container-fluid">

        <a class="navbar-brand fw-semibold text-dark" href="{{ route('manutencao') }}">
            Serviços de Servidores
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarPrincipal">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarPrincipal">

            <div class="navbar-nav ms-4">

                <a class="nav-link text-dark {{ request()->routeIs('manutencao*') ? 'active fw-semibold' : '' }}"
                   href="{{ route('manutencao') }}">
                    Manutenção
                </a>

                <a class="nav-link text-dark {{ request()->routeIs('limpeza*') ? 'active fw-semibold' : '' }}"
                   href="{{ route('limpeza') }}">
                    Limpeza
                </a>

                <a class="nav-link text-dark {{ request()->routeIs('setores*') ? 'active fw-semibold' : '' }}"
                   href="{{ route('setores') }}">
                    Setores
                </a>

                <a class="nav-link text-dark {{ request()->routeIs('responsaveis*') ? 'active fw-semibold' : '' }}"
                   href="{{ route('responsaveis') }}">
                    Responsáveis
                </a>

                <a class="nav-link text-dark {{ request()->routeIs('tipo_limpeza*') ? 'active fw-semibold' : '' }}"
                   href="{{ route('tipo_limpeza') }}">
                    Tipo de serviço
                </a>

            </div>
        </div>
    </div>
</nav>

<div class="container mt-4">


    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>tipo de serviço cadastrados</h2>

        <a href="{{ route('limpeza.create') }}" class="btn btn-primary">
            Nova Serviço
        </a>

    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">

        <table class="table table-bordered table-striped">

            <thead>
            <tr>
                <th>ID</th>
                <th>Setor</th>
                <th>Responsável</th>
                <th>tipo de serviço</th>
                <th>Dedetização</th>
                <th>Data de cadastro</th>
            </tr>
            </thead>

            <tbody>

            @forelse($limpezas as $limpeza)

                <tr>

                    <td>{{ $limpeza->id }}</td>

                    <td>
                        {{ $limpeza->setor?->nome ?? 'Não informado' }}
                    </td>

                    <td>
                        {{ $limpeza->setor?->responsavel?->nome ?? 'Não informado' }}
                    </td>

                    <td>
                        {{ $limpeza->tipoLimpeza?->nome_limpeza ?? 'Não informado' }}
                    </td>

                    <td>
                        {{ $limpeza->detetizacao ? 'Sim' : 'Não' }}
                    </td>

                    <td>
                        {{ $limpeza->created_at?->format('d/m/Y') }}
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="6" class="text-center">
                        Nenhum tipo de serviço cadastrado!.
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>