<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Dod;
use App\Models\PrestacaoContas;
use App\Models\Suprimento;
use App\Models\User;
use App\Policies\ConformidadePolicy;
use App\Policies\DodPolicy;
use App\Policies\PrestacaoContasPolicy;
use App\Policies\SuprimentoPolicy;
use App\Policies\UserPolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Dod::class => DodPolicy::class,
        PrestacaoContas::class => PrestacaoContasPolicy::class,
        Suprimento::class => SuprimentoPolicy::class,
        User::class => UserPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}
