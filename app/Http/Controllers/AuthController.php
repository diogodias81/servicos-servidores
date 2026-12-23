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

    //exibe o formulario de login(rotas como GET/Login)
    public function showLogin(): View
    {
        return view('formulario.login');
    }

    /**
     * Processa a tentativa de login (rota POST /login).
     */
    public function login(Request $request): RedirectResponse
    {
        //validacoes
        $validated = $request->validate([
            'email' =>  ['required','string','email'],
            'password' => ['required','string'],
            'remember' => ['nullable', 'boolean']
        ]);

        $credentials = $request->validate([
            'email'    => Str::lower(trim($validated['email'])),
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        //consulta o banco(model user),compara a senha com o hash salvo
        //e se bater, salva o usuario autenticado na sessoao
        if (Auth::attempt($credentials, $remember)) {

            //troca o id da sessao apos autenticar
            $request->session()->regenerate();

            // Redireciona para a rota bloqueada antes do login ou para /painel
            return redirect()->intended('manutencao');
        }
        //se o email nao existir ou senha nao bater,volta um erro no campo email
        return back()->withErrors([
            'email' => 'E-mail ou senha inválidos.',
        ])->onlyInput('email');
    }

    public function showRegister():View
    {
        return view('formulario.cadastro');
    }
    public function register(Request $request):RedirectResponse
    {
        $request->merge([
            'email' => Str::lower(trim((string) $request->input('email'))),
        ]);
        $validate = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
        //criando o usuario
        $user = User::create($validate);

        //autentica o usuario criado no guard
        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->intended('manutencao');

    }
    public function logout(Request $request): RedirectResponse
    {
        //remove o usuario autenticado do guard atual
        Auth::logout();
        //limpa todo os dados da sessao atual
        $request->session()->invalidate();
        //gera um novo token csrf para evitaro reuso apos o logout
        $request->session()->regenerateToken();
        //envia o usuario de volta para a tela de login
        return redirect()->route('login');
    }


}