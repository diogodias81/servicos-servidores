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
            Serviços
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
                    Cadastro de Limpeza
                </a>

            </div>
        </div>
    </div>
</nav>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>Solicitação de limpeza</h2>

        <a href="{{ route('limpeza.create') }}" class="btn btn-primary">
            Nova Limpeza
        </a>

    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">

        <table class="table table-bordered table-striped align-middle">

            <thead>
            <tr>
                <th>ID</th>
                <th>Setor</th>
                <th>Responsável</th>
                <th>tipo de serviço</th>
                <th>Dedetização</th>
                <th>Data de cadastro</th>
                <th class="text-center">Ações</th>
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

                    <td class="text-center text-nowrap">
                        <a href="{{ route('limpeza.edit', $limpeza->id) }}"
                           class="btn btn-sm btn-warning">
                            Editar
                        </a>

                        <form action="{{ route('limpeza.destroy', $limpeza->id) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Deseja excluir esta solicitação de limpeza?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                Excluir
                            </button>
                        </form>
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="7" class="text-center">
                        Nenhuma solicitação de limpeza cadastrada!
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