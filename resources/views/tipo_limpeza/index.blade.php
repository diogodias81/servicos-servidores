<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tipos de limpeza cadastradas</title>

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

        <h2>Tipos de limpeza cadastrados</h2>

        <a href="{{ route('tipo_limpeza.create') }}" class="btn btn-primary">
            Novo tipo de limpeza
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
                <th>Tipo de serviço</th>
                <th>Data de cadastro</th>
                <th>Ações</th>
            </tr>
            </thead>

            <tbody>

            @forelse($tiposLimpeza as $tipo)

                <tr>
                    <td>{{ $tipo->id }}</td>
                    <td>{{ $tipo->nome_limpeza }}</td>
                    <td>{{ $tipo->created_at?->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('tipo_limpeza.edit', $tipo->id) }}"
                           class="btn btn-warning btn-sm">
                            Editar
                        </a>

                        <form action="{{ route('tipo_limpeza.destroy', $tipo->id) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Deseja realmente excluir este tipo de limpeza?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                Excluir
                            </button>
                        </form>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="4" class="text-center">
                        Nenhum tipo de limpeza cadastrada.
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