<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar Tipo de Limpeza</title>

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
                    Tipos de Serviço
                </a>

            </div>

        </div>

    </div>

</nav>

<div class="container mt-5">

    <h2 class="mb-4">Editar tipo de serviço</h2>

    <form action="{{ route('tipo_limpeza.update', $tipo->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">

            <label for="nome_limpeza" class="form-label">
                Nome do tipo de serviço
            </label>

            <input
                    type="text"
                    name="nome_limpeza"
                    id="nome_limpeza"
                    class="form-control"
                    value="{{ old('nome_limpeza', $tipo->nome_limpeza) }}"
                    required
            >

            @error('nome_limpeza')
            <div class="text-danger">
                {{ $message }}
            </div>
            @enderror

        </div>

        <button type="submit" class="btn btn-primary">
            Salvar alterações
        </button>

        <a href="{{ route('tipo_limpeza') }}" class="btn btn-secondary">
            Voltar
        </a>

    </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>