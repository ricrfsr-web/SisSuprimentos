<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dod\DodController;
use App\Http\Controllers\Dod\DodAnaliseController;
use App\Http\Controllers\Dod\DodReturnController;
use App\Http\Controllers\Dod\DodAceiteController;
use App\Http\Controllers\Dod\DodOrdenadorController;
use App\Http\Controllers\Dod\DodEditController;
use App\Http\Controllers\Dod\DodCompraController;
use App\Http\Controllers\Dod\DodOrcamentoController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\GoogleAuthController;

// Rota Pública de Transparência
Route::get('/transparencia', [\App\Http\Controllers\Public\PublicController::class, 'index'])->name('public.timeline');

// Dashboard Público (Embed)
Route::get('/dashboard/public', [\App\Http\Controllers\Dashboard\DashboardController::class, 'publicView'])->name('dashboard.public');

// Rotas de Autenticação (Públicas)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Google OAuth Routes
Route::get('/auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

// Registration request and confirm routes
Route::post('/register/request', [\App\Http\Controllers\Auth\RegistrationController::class, 'requestToken'])->name('register.request');
Route::get('/register/confirm/{token}', [\App\Http\Controllers\Auth\RegistrationController::class, 'confirmToken'])->name('register.confirm');
Route::post('/register/confirm/{token}', [\App\Http\Controllers\Auth\RegistrationController::class, 'register'])->name('register.perform');

// Redirecionamento Raiz
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('welcome');
    }
    return redirect()->route('login');
});






// Redirecionamento de rotas obsoletas de prestação
Route::get('/prestacao/{any?}', function() {
    return redirect()->route('suprimentos.index')
        ->with('info', 'A prestação de contas agora é feita diretamente na página do suprimento.');
})->where('any', '.*');

// Rotas Protegidas (Requer Login)
Route::middleware(['auth'])->group(function () {
        // Ateste de DOD (confirmação de recebimento)
        Route::post('/dods/{dod}/ateste', [DodController::class, 'ateste'])->name('dods.ateste');
    // Página de Boas-vindas (Padrão após login)
    Route::get('welcome', [\App\Http\Controllers\WelcomeController::class, 'index'])->name('welcome');
    
    Route::get('dods/nova-demanda', [DodController::class, 'createDod'])->name('dods.createDod');
    Route::post('dods/autosave', [DodController::class, 'autosave'])->name('dods.autosave'); // Rota do Autosave
    // UNIFICATION: Replaced Livewire ListDods with standard Controller
    Route::get('dods', [DodController::class, 'index'])->name('dods.index');
    // Route::get('dods', ListDods::class)->name('dods.index'); // Legacy Livewire route
    Route::resource('dods', DodController::class)->except(['index', 'create']);
    // Análise (Gestor)
    Route::get('/dods/{dod}/analise', [DodAnaliseController::class, 'edit'])->name('dods.analise');
    Route::put('/dods/{dod}/analise', [DodAnaliseController::class, 'update'])->name('dods.updateAnalise');
    // Devoluções
    Route::post('/dods/{dod}/retornar-demandante', [DodReturnController::class, 'toDemandante'])->name('dods.returnToDemandante');
    // Aceite (Suprido)
    Route::get('/dods/{dod}/aceite', [DodAceiteController::class, 'show'])->name('dods.aceite');
    Route::post('/dods/{dod}/aceite', [DodAceiteController::class, 'store'])->name('dods.storeAceite');
    Route::post('/dods/{dod}/retornar-dicom', [DodController::class, 'returnToDicom'])->name('dods.returnToDicom');
    Route::post('/dods/{dod}/devolver-gestor', [DodReturnController::class, 'toGestor'])->name('dods.returnToGestor');
    // Ordenamento (Ordenador)
    Route::get('/dods/{dod}/ordenador', [DodOrdenadorController::class, 'show'])->name('dods.ordenador');
    Route::post('/dods/{dod}/ordenador', [DodOrdenadorController::class, 'store'])->name('dods.storeOrdenador');
    // Edição/Correção
    Route::get('/dods/{dod}/correcao', [DodEditController::class, 'editCorrecao'])->name('dods.correcao');
    Route::put('/dods/{dod}/correcao', [DodEditController::class, 'updateCorrecao'])->name('dods.updateCorrecao');
    
    // Workflow de prestação de contas (integrado ao suprimento)
    Route::put('/suprimentos/{suprimento}/status-workflow', [\App\Http\Controllers\Suprimento\SuprimentoStatusController::class, 'alterarStatusWorkflow'])->name('suprimentos.alterarStatusWorkflow');
    Route::post('/suprimentos/{suprimento}/observacao', [\App\Http\Controllers\Suprimento\SuprimentoConformidadeController::class, 'adicionarObservacao'])->name('suprimentos.adicionarObservacao');
    Route::put('/suprimentos/{suprimento}/checklist', [\App\Http\Controllers\Suprimento\SuprimentoConformidadeController::class, 'atualizarChecklist'])->name('suprimentos.atualizarChecklist');
    Route::post('/suprimentos/{suprimento}/aprovar-conformidade', [\App\Http\Controllers\Suprimento\SuprimentoConformidadeController::class, 'aprovarConformidade'])->name('suprimentos.aprovarConformidade');
    Route::post('/suprimentos/{suprimento}/julgar', [\App\Http\Controllers\Suprimento\SuprimentoConformidadeController::class, 'julgar'])->name('suprimentos.julgar');
    
    // Compras (Suprido)
    Route::get('/dods/{dod}/compra', [DodCompraController::class, 'edit'])->name('dods.compra');
    
    // Rotas de Pesquisa de Preços
    Route::get('/dods/{dod}/analise-precos', [\App\Http\Controllers\PesquisaPreco\PesquisaPrecoController::class, 'analisarPrecos'])->name('dods.analisePrecos');
    Route::post('/dods/items/{dodItem}/upload-orcamento', [\App\Http\Controllers\PesquisaPreco\PesquisaPrecoController::class, 'uploadOrcamento'])->name('dods.uploadOrcamento');
    Route::delete('/dods/items/{dodItem}/remover-orcamento', [\App\Http\Controllers\PesquisaPreco\PesquisaPrecoController::class, 'removerOrcamento'])->name('dods.removerOrcamento');
    Route::get('/dods/{dod}/pdf-analise-precos', [\App\Http\Controllers\PesquisaPreco\PesquisaPrecoController::class, 'gerarPdfAnalise'])->name('dods.pdfAnalisePrecos');
    
    Route::post('/dods/{dod}/compra', [DodCompraController::class, 'store'])->name('dods.storeCompra');
    Route::put('/compras/{id}', [DodCompraController::class, 'update'])->name('compras.update');
    Route::delete('/compras/{id}', [DodCompraController::class, 'destroy'])->name('compras.destroy');
    Route::post('/compras/{id}/atestar', [DodCompraController::class, 'atestar'])->name('compras.atestar');
    Route::post('/dods/{dod}/finalizar-compras', [DodCompraController::class, 'finalizar'])->name('dods.finalizarCompras');
    
    // Orçamentos
    Route::post('/dods/{dod}/orcamento', [DodOrcamentoController::class, 'upload'])->name('dods.uploadOrcamento');
    Route::delete('/dods/{dod}/orcamento', [DodOrcamentoController::class, 'remove'])->name('dods.removeOrcamento');
    Route::post('/dods/{dod}/orcamento-corrigido', [DodOrcamentoController::class, 'uploadCorrigido'])->name('dods.uploadOrcamentoCorrigido');
    
    // Rotas para gerenciar saldos do Suprimento (apenas suprido ou admin)
    Route::get('/suprimentos/{suprimento}/saldos', [\App\Http\Controllers\Suprimento\SuprimentoSaldoController::class, 'index'])->name('suprimentos.saldos');
    Route::post('/suprimentos/{suprimento}/saldos', [\App\Http\Controllers\Suprimento\SuprimentoSaldoController::class, 'store'])->name('suprimentos.saldos.store');
    Route::put('/suprimentos/{suprimento}/saldos/{saldoId}', [\App\Http\Controllers\Suprimento\SuprimentoSaldoController::class, 'update'])->name('suprimentos.saldos.update');
    Route::delete('/suprimentos/{suprimento}/saldos/{saldoId}', [\App\Http\Controllers\Suprimento\SuprimentoSaldoController::class, 'destroy'])->name('suprimentos.saldos.destroy');
    // Gestão de Carteira: lista e solicitação de novos suprimentos
    Route::get('/suprimentos', [\App\Http\Controllers\Suprimento\SuprimentoController::class, 'index'])->name('suprimentos.index');
    Route::get('/suprimentos/novo-suprimento', [\App\Http\Controllers\Suprimento\SuprimentoController::class, 'createSuprimento'])->name('suprimentos.createSuprimento');
    Route::post('/suprimentos', [\App\Http\Controllers\Suprimento\SuprimentoController::class, 'store'])->name('suprimentos.store');
    Route::get('/suprimentos/{suprimento}', [\App\Http\Controllers\Suprimento\SuprimentoController::class, 'show'])->name('suprimentos.show');
    // Rota /planilha removida - conteúdo fusionado em /show
    Route::get('/suprimentos/{suprimento}/pdf-execucao', [\App\Http\Controllers\Suprimento\SuprimentoDocumentController::class, 'gerarPdfExecucao'])->name('suprimentos.pdfExecucao');
    Route::post('/suprimentos/{suprimento}/atualizar-status', [\App\Http\Controllers\Suprimento\SuprimentoStatusController::class, 'atualizarStatus'])->name('suprimentos.atualizarStatus');
    Route::get('/suprimentos/{suprimento}/processo', [\App\Http\Controllers\Suprimento\SuprimentoEditController::class, 'editProcesso'])->name('suprimentos.editProcesso');
    Route::put('/suprimentos/{suprimento}/processo', [\App\Http\Controllers\Suprimento\SuprimentoEditController::class, 'updateProcesso'])->name('suprimentos.updateProcesso');
    // Editar Solicitação (incrementa versão)
    Route::get('/suprimentos/{suprimento}/editar-solicitacao', [\App\Http\Controllers\Suprimento\SuprimentoEditController::class, 'editSolicitacao'])->name('suprimentos.editSolicitacao');
    Route::put('/suprimentos/{suprimento}/editar-solicitacao', [\App\Http\Controllers\Suprimento\SuprimentoEditController::class, 'updateSolicitacao'])->name('suprimentos.updateSolicitacao');
    // PDF e Assinatura da Solicitação
    Route::get('/suprimentos/{suprimento}/pdf-solicitacao', [\App\Http\Controllers\Suprimento\SuprimentoDocumentController::class, 'gerarPdfSolicitacao'])->name('suprimentos.pdfSolicitacao');
    Route::post('/suprimentos/{suprimento}/assinar', [\App\Http\Controllers\Suprimento\SuprimentoController::class, 'assinarSolicitacao'])->name('suprimentos.assinar');
    
    // --- DASHBOARD GERENCIAL ---
    Route::get('/dashboard', [\App\Http\Controllers\Dashboard\DashboardController::class, 'index'])->name('dashboard.gestor');
    
    // --- GESTÃO DE CLASSIFICAÇÕES ORÇAMENTÁRIAS ---
    Route::get('/classificacoes', [\App\Http\Controllers\ClassificacaoOrcamentaria\ClassificacaoOrcamentariaController::class, 'index'])->name('classificacoes.index');
    Route::get('/classificacoes/nova-classificacao', [\App\Http\Controllers\ClassificacaoOrcamentaria\ClassificacaoOrcamentariaController::class, 'createClassificacao'])->name('classificacoes.createClassificacao');
    Route::post('/classificacoes', [\App\Http\Controllers\ClassificacaoOrcamentaria\ClassificacaoOrcamentariaController::class, 'store'])->name('classificacoes.store');
    Route::get('/classificacoes/{id}/edit', [\App\Http\Controllers\ClassificacaoOrcamentaria\ClassificacaoOrcamentariaController::class, 'edit'])->name('classificacoes.edit');
    Route::put('/classificacoes/{id}', [\App\Http\Controllers\ClassificacaoOrcamentaria\ClassificacaoOrcamentariaController::class, 'update'])->name('classificacoes.update');
    Route::delete('/classificacoes/{id}', [\App\Http\Controllers\ClassificacaoOrcamentaria\ClassificacaoOrcamentariaController::class, 'destroy'])->name('classificacoes.destroy');
    
    // Gestão de Subelementos
    Route::post('/subelementos', [\App\Http\Controllers\ClassificacaoOrcamentaria\ClassificacaoOrcamentariaController::class, 'storeSubelemento'])->name('subelementos.store');
    Route::put('/subelementos/{id}', [\App\Http\Controllers\ClassificacaoOrcamentaria\ClassificacaoOrcamentariaController::class, 'updateSubelemento'])->name('subelementos.update');
    Route::delete('/subelementos/{id}', [\App\Http\Controllers\ClassificacaoOrcamentaria\ClassificacaoOrcamentariaController::class, 'destroySubelemento'])->name('subelementos.destroy');
    
    // API para buscar descrições de subelementos
    Route::get('/api/subelemento-descricao', function(\Illuminate\Http\Request $request) {
        $elemento = $request->get('elemento');
        $subelemento = $request->get('subelemento');
        
        if (!$elemento || !$subelemento) {
            return response()->json(['descricao' => null]);
        }
        
        $registro = \App\Models\Subelemento::where('elemento', preg_replace('/\D/', '', substr($elemento, 0, 6)))
            ->where('subelemento', $subelemento)
            ->first();
            
        return response()->json(['descricao' => $registro ? $registro->descricao : null]);
    })->name('api.subelemento');
    
    // Futuras rotas...

    // Profile selection routes deprecated - Profile system removed
    // Route::get('/select-profile', [\App\Http\Controllers\Auth\ProfileController::class, 'select'])->name('auth.selectProfile');
    // Route::post('/set-profile', [\App\Http\Controllers\Auth\ProfileController::class, 'setProfile'])->name('auth.setProfile');
});

// Admin routes - DESABILITADAS (migrando para Filament)
// Route::prefix('admin')->middleware(['auth'])->group(function () {
//     Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('admin.users.index');
//     Route::get('/users/create', [\App\Http\Controllers\Admin\UserController::class, 'create'])->name('admin.users.create');
//     Route::post('/users', [\App\Http\Controllers\Admin\UserController::class, 'store'])->name('admin.users.store');
//     Route::get('/users/{id}/edit', [\App\Http\Controllers\Admin\UserController::class, 'edit'])->name('admin.users.edit');
//     Route::put('/users/{id}', [\App\Http\Controllers\Admin\UserController::class, 'update'])->name('admin.users.update');
//     Route::delete('/users/{id}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('admin.users.destroy');
// });

Route::middleware(['auth'])->group(function () { Route::get('/fracionamento', [\App\Http\Controllers\FracionamentoController::class, 'index'])->name('fracionamento.index'); Route::get('/fracionamento/search', [\App\Http\Controllers\FracionamentoController::class, 'search'])->name('fracionamento.search'); Route::post('/fracionamento/dispensa', [\App\Http\Controllers\FracionamentoController::class, 'storeDispensa'])->name('fracionamento.dispensa.store'); });
