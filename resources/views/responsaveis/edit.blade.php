<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar Manutenção</title>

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
                    Tipos de limpeza
                </a>

            </div>

        </div>

    </div>

</nav>

<div class="container mt-5">

    <h2 class="mb-4">Editar Manutenção</h2>

    <form action="{{ route('manutencao.update', $manutencao->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="setor_id" class="form-label">Setor</label>

            <select name="setor_id" id="setor_id" class="form-select" required>
                <option value="">Selecione um setor</option>
                @foreach ($setores as $setor)
                    <option value="{{ $setor->id }}"
                            {{ (string) old('setor_id', $manutencao->setor_id) === (string) $setor->id ? 'selected' : '' }}>
                        {{ $setor->nome }}
                    </option>
                @endforeach
            </select>

            @error('setor_id')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="tipo_manutencao" class="form-label">Tipo de manutenção</label>

            <input
                    type="text"
                    name="tipo_manutencao"
                    id="tipo_manutencao"
                    class="form-control"
                    value="{{ old('tipo_manutencao', $manutencao->tipo_manutencao) }}"
                    placeholder="Digite o tipo de manutenção"
                    required
            >

            @error('tipo_manutencao')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="observacao" class="form-label">Observação</label>

            <textarea
                    name="observacao"
                    id="observacao"
                    class="form-control"
                    rows="3"
                    placeholder="Digite uma observação (opcional)"
            >{{ old('observacao', $manutencao->observacao) }}</textarea>

            @error('observacao')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">
            Salvar alterações
        </button>

        <a href="{{ route('manutencao') }}" class="btn btn-secondary">
            Voltar
        </a>

    </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>