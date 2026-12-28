<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cadastrar Tipo de Limpeza</title>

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

<div class="container mt-5">

    <h2 class="mb-4">Cadastrar tipo de Limpeza</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tipo_limpeza.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label for="nome_limpeza" class="form-label">Tipo de limpeza</label>

            <select name="nome_limpeza"
                    id="nome_limpeza"
                    class="form-select @error('tipo_limpeza') is-invalid @enderror"
                    required>
                <option value="">Selecione um tipo de limpeza</option>
                <option value="Rotineira" @selected(old('nome_limpeza') === 'Rotineira')>Rotineira</option>
                <option value="Pesada" @selected(old('nome_limpeza') === 'Pesada')>Pesada</option>
                <option value="Desinfecção" @selected(old('nome_limpeza') === 'Desinfecção')>Desinfecção</option>
                <option value="Vidros" @selected(old('nome_limpeza') === 'Vidros')>Vidros</option>
            </select>

            @error('tipo_limpeza')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">
            Cadastrar
        </button>

        <a href="{{ route('tipo_limpeza') }}" class="btn btn-secondary">
            Voltar
        </a>

    </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>