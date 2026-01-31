<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            // Verificar se o usuário está ativo
            if (!$user->active) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Sua conta está desativada. Entre em contato com o administrador.',
                ])->onlyInput('email');
            }
            
            $request->session()->regenerate();
            // Profile system removed - use role directly
            session(['selected_profile' => $user->role]);
            
            // Redireciona para o dashboard ou rota inicial, ignorando intended url
            // para evitar que o usuário caia em tela de outro usuário (cache/histórico)
            return redirect()->route('welcome');
        }

        return back()->withErrors([
            'email' => 'As credenciais fornecidas não correspondem aos nossos registros.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}