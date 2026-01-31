<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->validateCsrfTokens(except: []);
        
        // Aplicar middleware de sessão segura apenas para rotas de admin
        $middleware->appendToGroup('web', \App\Http\Middleware\SecureSession::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Redireciona para o dashboard com mensagem de erro em caso de acesso negado (403)
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException $e, $request) {
            if ($request->is('admin/*') || $request->wantsJson()) {
                return null; // Deixa o handler padrão para API ou rotas admin
            }
            return redirect()->route('welcome')
                ->with('error', 'Acesso negado. Você não tem permissão para acessar aquela página.');
        });
        
        $exceptions->render(function (\Illuminate\Auth\Access\AuthorizationException $e, $request) {
             if ($request->is('admin/*') || $request->wantsJson()) {
                return null;
            }
            return redirect()->route('welcome')
                ->with('error', 'Acesso não autorizado.'); 
        });
    })->create();
