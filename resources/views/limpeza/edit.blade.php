<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar Limpeza</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom mb-4 py-3">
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

<div class="container">

    <div class="mb-4">
        <h2>Editar Limpeza</h2>
        <p class="text-muted">Atualize os dados da solicitação de limpeza.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('limpeza.update', $limpeza->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="setor_id" class="form-label">Setor</label>

                    <select name="setor_id" id="setor_id" class="form-select @error('setor_id') is-invalid @enderror" required>
                        <option value="">Selecione um setor</option>

                        @foreach($setores as $setor)
                            <option value="{{ $setor->id }}"
                                    @selected(old('setor_id', $limpeza->setor_id) == $setor->id)>
                                {{ $setor->nome }}
                            </option>
                        @endforeach
                    </select>

                    @error('setor_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="tipo_limpeza_id" class="form-label">Tipo de limpeza</label>

                    <select name="tipo_limpeza_id" id="tipo_limpeza_id" class="form-select @error('tipo_limpeza_id') is-invalid @enderror" required>
                        <option value="">Selecione um tipo de limpeza</option>

                        @foreach($tiposLimpeza as $tipo)
                            <option value="{{ $tipo->id }}"
                                    @selected(old('tipo_limpeza_id', $limpeza->tipo_limpeza_id) == $tipo->id)>
                                {{ $tipo->nome_limpeza }}
                            </option>
                        @endforeach
                    </select>

                    @error('tipo_limpeza_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="detetizacao" class="form-label">Dedetização</label>

                    <select name="detetizacao" id="detetizacao" class="form-select @error('detetizacao') is-invalid @enderror" required>
                        <option value="0" @selected((string) old('detetizacao', (int) $limpeza->detetizacao) === '0')>
                            Não
                        </option>

                        <option value="1" @selected((string) old('detetizacao', (int) $limpeza->detetizacao) === '1')>
                            Sim
                        </option>
                    </select>

                    @error('detetizacao')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        Salvar alterações
                    </button>

                    <a href="{{ route('limpeza') }}" class="btn btn-outline-secondary">
                        Voltar
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>