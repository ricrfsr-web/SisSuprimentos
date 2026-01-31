<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecureSession
{
    /**
     * Aplicar validações de segurança de sessão
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Verificar se a sessão expirou por inatividade
        if ($request->user() && session()->has('_last_activity')) {
            $lastActivity = session()->get('_last_activity');
            $currentTime = time();
            $timeout = 10 * 60; // 10 minutos em segundos

            // Se passou 10 minutos sem atividade, fazer logout
            if (($currentTime - $lastActivity) > $timeout) {
                auth()->logout();
                session()->invalidate();
                
                return redirect('admin/login')
                    ->with('message', 'Sua sessão expirou por inatividade. Por favor, faça login novamente.');
            }
        }

        // Atualizar timestamp da última atividade
        if ($request->user()) {
            session()->put('_last_activity', time());
        }

        // Implementar detecção de múltiplas abas
        $currentTabId = session()->get('_tab_id');
        if (! $currentTabId) {
            $currentTabId = bin2hex(random_bytes(8));
            session()->put('_tab_id', $currentTabId);
        }

        // Forçar revalidação em nova aba/janela
        $tabId = $request->query('_tab_id');
        if ($tabId && $tabId !== $currentTabId && $request->user()) {
            // Se veio de uma aba diferente, fazer logout
            auth()->logout();
            session()->invalidate();
            
            return redirect('admin/login')
                ->with('message', 'Você abriu a sessão em outra aba. Por segurança, faça login novamente.');
        }

        return $next($request);
    }
}
