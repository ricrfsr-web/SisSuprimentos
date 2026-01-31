<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    /**
     * Redireciona o usuário para autenticação no Google
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')
            ->scopes(['openid', 'profile', 'email'])
            ->redirect();
    }

    /**
     * Callback do Google após autenticação
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'Erro ao se conectar com Google.');
        }

        // Procura ou cria o usuário
        $user = $this->findOrCreateUser($googleUser);

        if (!$user) {
            return redirect('/login')->with('error', 'Não foi possível criar a conta com Google.');
        }

        // Verifica se o usuário está ativo
        if (!$user->active) {
            Auth::logout();
            return redirect('/login')->withErrors([
                'email' => 'Sua conta está desativada. Entre em contato com o administrador.',
            ]);
        }

        // Autentica o usuário
        Auth::login($user, true);

        return redirect()->route('welcome');
    }

    /**
     * Encontra ou cria um usuário baseado no perfil do Google
     */
    protected function findOrCreateUser($googleUser)
    {
        // Tenta encontrar o usuário por google_id
        $user = User::where('google_id', $googleUser->getId())->first();

        if ($user) {
            // Atualiza os tokens
            $user->update([
                'google_token' => $googleUser->token,
                'google_refresh_token' => $googleUser->refreshToken,
            ]);
            return $user;
        }

        // Tenta encontrar por email
        $user = User::where('email', $googleUser->getEmail())->first();

        if ($user) {
            // Vincula a conta Google ao usuário existente
            $user->update([
                'google_id' => $googleUser->getId(),
                'google_token' => $googleUser->token,
                'google_refresh_token' => $googleUser->refreshToken,
                'name' => $user->name ?? $googleUser->getName(),
            ]);
            return $user;
        }

        // Cria novo usuário
        return User::create([
            'name' => $googleUser->getName(),
            'email' => $googleUser->getEmail(),
            'google_id' => $googleUser->getId(),
            'google_token' => $googleUser->token,
            'google_refresh_token' => $googleUser->refreshToken,
            'password' => bcrypt(Str::random(32)),
            'role' => 'demandante', // Role padrão
            'active' => true, // false=Requer aprovação do admin
        ]);
    }
}
