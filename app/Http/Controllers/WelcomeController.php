<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class WelcomeController extends Controller
{
    /**
     * Mostrar página de boas-vindas
     */
    public function index(): View
    {
        $user = auth()->user();
        
        $roleDisplay = match($user->role) {
            'admin' => 'Administrador',
            'gestor' => 'Gestor',
            'suprido' => 'Suprido',
            'demandante' => 'Demandante',
            'ordenador' => 'Ordenador',
            'conformidade' => 'Conformidade',
            default => 'Usuário'
        };

        return view('welcome', [
            'user' => $user,
            'roleDisplay' => $roleDisplay,
        ]);
    }
}
