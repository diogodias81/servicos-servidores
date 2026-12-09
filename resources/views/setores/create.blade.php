<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cadastrar Setor</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom mb-4 py-3">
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
                    Tipos de limpeza
                </a>

            </div>
        </div>
    </div>
</nav>

<div class="container mt-4">

    <h2 class="mb-4">Cadastrar Setor</h2>

    <form action="{{ route('setores.store') }}" method="POST">

        @csrf

        <div class="mb-3">

            <label for="nome" class="form-label">Nome do setor</label>

            <input
                    type="text"
                    name="nome"
                    id="nome"
                    class="form-control"
                    value="{{ old('nome') }}"
                    required
            >

            @error('nome')
            <div class="text-danger">{{ $message }}</div>
            @enderror

        </div>

        <div class="mb-3">

            <label for="responsavel_id" class="form-label">Responsável</label>

            <select name="responsavel_id" id="responsavel_id" class="form-select" required>

                <option value="">Selecione um responsável</option>

                @foreach($responsaveis as $responsavel)
                    <option value="{{ $responsavel->id }}"
                            {{ old('responsavel_id') == $responsavel->id ? 'selected' : '' }}>
                        {{ $responsavel->nome }}
                    </option>
                @endforeach

            </select>

            @error('responsavel_id')
            <div class="text-danger">{{ $message }}</div>
            @enderror

        </div>

        <button type="submit" class="btn btn-primary">
            Cadastrar
        </button>

        <a href="{{ route('setores') }}" class="btn btn-secondary">
            Voltar
        </a>

    </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>