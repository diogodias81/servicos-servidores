<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
<div class="container">
    <form action="{{ route('login') }}" method="POST" class="p-4 border rounded bg-white mx-auto" style="max-width: 400px;">
        @csrf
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
                    autocomplete="current-password"
                    class="form-control @error('password') is-invalid @enderror"
                    required
            >
            @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-3">
            <input
                    class="form-check-input"
                    type="checkbox"
                    name="remember"
                    id="remember"
                    value="1"
                    @checked(old('remember'))
            >
            <label class="form-check-label" for="remember">Lembrar de mim</label>
        </div>

        <button type="submit" class="btn btn-primary w-100">Entrar</button>

        <div class="text-center mt-3">
            <a href="{{ route('register') }}" class="small text-decoration-none">Criar conta</a>
        </div>
    </form>
</div>
</body>
</html>