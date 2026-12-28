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
    <h2 class="mb-4">Editar Manutenção</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            Verifique os campos abaixo antes de salvar.
        </div>
    @endif

    <form action="{{ route('manutencao.update', $manutencao->id) }}" method="POST">
        @csrf
        @method('PUT')
        @php
            $setorSelecionado = (string) old('setor_id', $manutencao->setor_id);
            $listaSetores = $setores ?? collect();
            $setorEstaNaLista = $listaSetores->contains('id', (int) $setorSelecionado);
        @endphp
        <div class="mb-3">
            <label for="setor_id" class="form-label">
                Setor
            </label>
            <select name="setor_id"
                    id="setor_id"
                    class="form-select @error('setor_id') is-invalid @enderror"
                    required>
                <option value="">Selecione um setor</option>
                @if ($setorSelecionado !== '' && ! $setorEstaNaLista)
                    <option value="{{ $setorSelecionado }}" selected>
                        {{ $manutencao->setor?->nome ?? 'Setor atual #' . $setorSelecionado }}
                    </option>
                @endif
                @foreach ($listaSetores as $setor)
                    <option value="{{ $setor->id }}"
                            @selected($setorSelecionado === (string) $setor->id)>
                        {{ $setor->nome }}
                    </option>
                @endforeach
            </select>
            @error('setor_id')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="tipo_manutencao" class="form-label">Tipo de manutenção</label>

            <select name="tipo_manutencao"
                    id="tipo_manutencao"
                    class="form-select @error('tipo_manutencao') is-invalid @enderror"
                    required>
                <option value="">Selecione um tipo de manutenção</option>
               - [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

                </option>
                <option value="Corretiva" @selected(old('tipo_manutencao', $manutencao->tipo_manutencao ?? '') === 'Corretiva')>
                    Corretiva
                </option>
                <option value="Elétrica" @selected(old('tipo_manutencao', $manutencao->tipo_manutencao ?? '') === 'Elétrica')>
                    Elétrica
                </option>
                <option value="Hidráulica" @selected(old('tipo_manutencao', $manutencao->tipo_manutencao ?? '') === 'Climatização (Ar-condicionado)')>
                    Climatização (Ar-condicionado)
                </option>
            </select>

            @error('tipo_manutencao')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="observacao" class="form-label">
                Observação
            </label>
            <textarea
                    name="observacao"
                    id="observacao"
                    class="form-control @error('observacao') is-invalid @enderror"
                    rows="3"
                    placeholder="Digite uma observação"
            >{{ old('observacao', $manutencao->observacao) }}</textarea>
            @error('observacao')
            <div class="invalid-feedback">{{ $message }}</div>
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