<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\RegistrationToken;
use App\Models\User;
// use App\Models\Profile;  // Removed - Profile system deprecated

class RegistrationController extends Controller
{
    public function requestToken(Request $request)
    {
        $data = $request->validate(['email' => 'required|email']);

        $token = Str::random(40);
        $expires = now()->addHours(24);

        RegistrationToken::create([
            'email' => $data['email'],
            'token' => $token,
            'expires_at' => $expires,
        ]);

        // For now, we won't send email; instead, store token in DB and show to developer
        return back()->with('info', 'Token criado. Use o token/link enviado por email (dev mode). Token: ' . $token);
    }

    public function confirmToken($token)
    {
        $rt = RegistrationToken::where('token', $token)->where('expires_at', '>=', now())->firstOrFail();

        // Simulate external DB call to fetch the user's data
        $external = app(\App\Http\Controllers\ExternalDbController::class)->getUserByEmail(request()->merge(['email' => $rt->email]));
        $data = $external instanceof \Illuminate\Http\JsonResponse ? $external->getData(true) : $external;

        // pre-fill data
        $userData = [
            'email' => $rt->email,
            'full_name' => $data['full_name'] ?? null,
            'alias' => $data['alias'] ?? null,
            'cpf' => $data['cpf'] ?? null,
            'siape' => $data['siape'] ?? null,
            'lotacao_local' => $data['lotacao_local'] ?? null,
            'lotacao_macro' => $data['lotacao_macro'] ?? null,
            'profiles' => $data['profiles'] ?? [],
        ];

        return view('auth.register', compact('token', 'userData'));
    }

    public function register(Request $request, $token)
    {
        $rt = RegistrationToken::where('token', $token)->where('expires_at', '>=', now())->firstOrFail();

        $data = $request->validate([
            'password' => 'required|string|min:6|confirmed',
            'full_name' => 'required|string',
            'alias' => 'nullable|string',
            'cpf' => 'nullable|string',
            'siape' => 'nullable|string',
            'lotacao_local' => 'nullable|string',
            'lotacao_macro' => 'nullable|string',
        ]);

        $user = User::create([
            'name' => $data['full_name'],
            'email' => $rt->email,
            'password' => Hash::make($data['password']),
            'full_name' => $data['full_name'],
            'alias' => $data['alias'] ?? $this->computeAlias($data['full_name']),
            'cpf' => $data['cpf'] ?? null,
            'siape' => $data['siape'] ?? null,
            'lotacao_local' => $data['lotacao_local'] ?? null,
            'lotacao_macro' => $data['lotacao_macro'] ?? null,
            'role' => 'demandante',
        ]);

        // Profile system removed - role is assigned directly
        $rt->delete();
        auth()->login($user);
        return redirect()->route('dods.index')->with('success', 'Usuário cadastrado com perfil demandante.');
    }

    protected function computeAlias($fullName)
    {
        $parts = preg_split('/\s+/', trim($fullName));
        if (count($parts) <= 1) return $fullName;
        return $parts[0] . ' ' . end($parts);
    }
}
