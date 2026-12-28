<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    // Exibe o formulário de login (GET /login)
    public function showLogin(): View
    {
        return view('formulario.login');
    }

    /**
     * Processa a tentativa de login (POST /login).
     */
    public function login(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => Str::lower(trim((string)$request->input('email'))),
        ]);

        $validated = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $credentials = [
            'email' => $validated['email'],
            'password' => $validated['password'],
        ];

        $remember = $request->boolean('remember');

        // Consulta o banco (model User), compara a senha com o hash salvo
        // e, se bater, salva o usuário autenticado na sessão
        if (Auth::attempt($credentials, $remember)) {
            // Troca o ID da sessão após autenticar
            $request->session()->regenerate();

            // Redireciona para a rota bloqueada antes do login ou para /manutencao
            return redirect()->intended('manutencao');
        }

        // Se o e-mail não existir ou a senha não bater, volta com erro no campo email
        return back()->withErrors([
            'email' => 'E-mail ou senha inválidos.',
        ])->onlyInput('email');
    }

    public function showRegister(): View
    {
        return view('formulario.cadastro');
    }

    public function register(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => Str::lo- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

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
wer(trim((string)$request->input('email'))),
        ]);

        $validate = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Criando o usuário
        $user = User::create($validate);

        // Autentica o usuário criado no guard
        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->intended('manutencao');
    }

    public function logout(Request $request): RedirectResponse
    {
        // Remove o usuário autenticado do guard atual
        Auth::logout();

        // Limpa todos os dados da sessão atual
        $request->session()->invalidate();

        // Gera um novo token CSRF para evitar o reuso após o logout
        $request->session()->regenerateToken();

        // Envia o usuário de volta para a tela de login
        return redirect()->route('login');
    }
}