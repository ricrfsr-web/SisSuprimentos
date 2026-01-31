<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use App\Models\Dod;
use App\Policies\DodPolicy;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register custom policies
        Gate::policy(Dod::class, DodPolicy::class);
        View::composer('*', function ($view) {
            $view->with('current_profile', auth()->check() ? (auth()->user()->selectedProfile() ?? auth()->user()->role) : null);
        });

        // Compose the sandbox credentials for the login view dynamically
        View::composer('auth.login', function ($view) {
            $roles = ['gestor','suprido','demandante','ordenador','conformidade'];
            $users = \App\Models\User::whereIn('role', $roles)->orderBy('role')->get();
            $list = $users->map(function ($u) {
                // Profile system deprecated - use role directly
                $perfil = $u->role;
                $senha = \Illuminate\Support\Facades\Hash::check('teste123', $u->password) ? 'teste123' : 'desconhecida';
                return [
                    'perfil' => ucfirst($perfil),
                    'login' => $u->email,
                    'senha' => $senha,
                ];
            })->toArray();
            $view->with('sandbox_credentials', $list);
        });
    }
}
