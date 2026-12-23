<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
<div class="container">
    <form action="{{ route('register') }}" method="POST" class="p-4 border rounded bg-white mx-auto" style="max-width: 400px;">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Nome</label>
            <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name') }}"
                    autocomplete="name"
                    class="form-control @error('name') is-invalid @enderror"
                    required
            >
            @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">E-mail</label>
            <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    class="form-control @error('email') is-invalid @enderror"
                    required
            >
            @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Senha</label>
            <input
                    type="password"
                    name="password"
                    id="password"
                    autocomplete="new-password"
                    class="form-control @error('password') is-invalid @enderror"
                    required
            >
            @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Confirmar senha</label>
            <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    autocomplete="new-password"
                    class="form-control"
                    required
            >
        </div>

        <button type="submit" class="btn btn-primary w-100">Cadastrar</button>

        <div class="text-center mt-3">
            <a href="{{ route('login') }}" class="small text-decoration-none">Já tenho uma conta</a>
        </div>
    </form>
</div>
</body>
</html>