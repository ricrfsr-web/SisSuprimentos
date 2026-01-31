@extends('layouts.app')

@section('content')
<style>
    /* CSS Específico para a Timeline - Adaptado do original */
    .timeline { border-left: 3px solid #e5e7eb; margin-left: 15px; padding-left: 30px; position: relative; }
    .dark .timeline { border-left-color: #374151; }
    
    .timeline-item { position: relative; margin-bottom: 40px; }
    
    .timeline-marker {
        position: absolute; left: -39px; top: 0; width: 20px; height: 20px;
        border-radius: 50%; border: 3px solid #fff; box-shadow: 0 0 0 3px #3b82f6; background: #3b82f6;
    }
    .dark .timeline-marker { border-color: #1f2937; }
    
    .timeline-marker.success { background: #10b981; box-shadow: 0 0 0 3px #10b981; }
    .timeline-marker.warning { background: #f59e0b; box-shadow: 0 0 0 3px #f59e0b; }
    .timeline-marker.danger { background: #ef4444; box-shadow: 0 0 0 3px #ef4444; }
    
    /* Card do Workflow */
    .step-card { transition: transform 0.2s; cursor: help; }
    .step-card:hover { transform: translateY(-5px); }
</style>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <div class="text-center mb-10">
        <h1 class="text-3xl font-bold text-blue-600 dark:text-blue-400">Fluxo de Suprimentos - UNILA</h1>
        <p class="text-lg text-gray-500 dark:text-gray-400 mt-2">Entenda como funciona o ciclo de vida de uma compra direta.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-10 text-center">
        <div>
            <div class="h-full bg-gray-50 dark:bg-gray-800 rounded-lg shadow-sm p-4 step-card border border-gray-100 dark:border-gray-700">
                <div class="text-3xl text-blue-600 dark:text-blue-400 mb-3 block">
                    <svg class="w-10 h-10 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <h6 class="font-bold text-gray-800 dark:text-gray-200 mb-1">1. Demanda</h6>
                <p class="text-xs text-gray-500 dark:text-gray-400">O setor solicita o material e anexa orçamentos (DOD).</p>
            </div>
        </div>
        <div>
            <div class="h-full bg-gray-50 dark:bg-gray-800 rounded-lg shadow-sm p-4 step-card border border-gray-100 dark:border-gray-700">
                <div class="text-3xl text-blue-600 dark:text-blue-400 mb-3 block">
                    <svg class="w-10 h-10 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <h6 class="font-bold text-gray-800 dark:text-gray-200 mb-1">2. Análise</h6>
                <p class="text-xs text-gray-500 dark:text-gray-400">DICOM verifica estoques, contratos e classifica a despesa.</p>
            </div>
        </div>
        <div>
            <div class="h-full bg-gray-50 dark:bg-gray-800 rounded-lg shadow-sm p-4 step-card border border-gray-100 dark:border-gray-700">
                <div class="text-3xl text-blue-600 dark:text-blue-400 mb-3 block">
                    <svg class="w-10 h-10 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h6 class="font-bold text-gray-800 dark:text-gray-200 mb-1">3. Bloqueio</h6>
                <p class="text-xs text-gray-500 dark:text-gray-400">Suprido aceita e o Ordenador aprova. O saldo é reservado.</p>
            </div>
        </div>
        <div>
            <div class="h-full bg-gray-50 dark:bg-gray-800 rounded-lg shadow-sm p-4 step-card border border-gray-100 dark:border-gray-700">
                <div class="text-3xl text-blue-600 dark:text-blue-400 mb-3 block">
                    <svg class="w-10 h-10 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                </div>
                <h6 class="font-bold text-gray-800 dark:text-gray-200 mb-1">4. Compra</h6>
                <p class="text-xs text-gray-500 dark:text-gray-400">Suprido vai à loja, compra e registra a Nota Fiscal.</p>
            </div>
        </div>
        <div>
            <div class="h-full bg-gray-50 dark:bg-gray-800 rounded-lg shadow-sm p-4 step-card border border-gray-100 dark:border-gray-700">
                <div class="text-3xl text-blue-600 dark:text-blue-400 mb-3 block">
                    <svg class="w-10 h-10 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h6 class="font-bold text-gray-800 dark:text-gray-200 mb-1">5. Ateste</h6>
                <p class="text-xs text-gray-500 dark:text-gray-400">Solicitante confirma recebimento e o processo finaliza.</p>
            </div>
        </div>
    </div>

    <hr class="border-gray-200 dark:border-gray-700 my-8">

    <h3 class="text-xl font-bold mb-8 flex items-center text-gray-800 dark:text-gray-100">
        <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
        Acompanhamento em Tempo Real
    </h3>

    <div class="timeline">
        @forelse($dods as $dod)
            <div class="timeline-item">
                @php
                    $marcador = 'primary';
                    $marcadorColor = 'bg-blue-600';
                    $badgeClass = 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200';
                    
                    if($dod->status == 'finalizado' || $dod->status == 'comprado') {
                        $marcador = 'success';
                        $marcadorColor = 'bg-green-600';
                        $badgeClass = 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200';
                    }
                    if($dod->status == 'cancelado' || $dod->status == 'rejeitado_ordenador') {
                        $marcador = 'danger';
                        $marcadorColor = 'bg-red-600';
                        $badgeClass = 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200';
                    }
                    if($dod->status == 'aguardando_ordenador' || $dod->status == 'aguardando_suprido') {
                        $marcador = 'warning';
                        $marcadorColor = 'bg-yellow-500';
                        $badgeClass = 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200';
                    }
                @endphp
                <div class="timeline-marker {{ $marcador }}"></div>

                <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700">
                    <div class="bg-gray-50 dark:bg-gray-700 px-6 py-4 flex justify-between items-center border-b border-gray-200 dark:border-gray-600">
                        <strong class="text-gray-900 dark:text-gray-100">DOD #{{ $dod->id }} - {{ $dod->user->lotacao ?? 'UNILA' }}</strong>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badgeClass }}">
                            {{ strtoupper(str_replace('_', ' ', $dod->status)) }}
                        </span>
                    </div>
                    <div class="p-6">
                        <h5 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-2">
                            {{ $dod->items->first() ? $dod->items->first()->descricao : 'Sem itens' }} 
                            @if($dod->items->count() > 1) <small class="text-gray-500 font-normal">(+ {{ $dod->items->count() - 1 }} itens)</small> @endif
                        </h5>
                        <p class="text-gray-600 dark:text-gray-400 mb-4">{{ \Illuminate\Support\Str::limit($dod->justificativa, 150) }}</p>
                        
                        <div class="text-sm text-gray-500 dark:text-gray-400 flex items-center gap-4">
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                {{ $dod->user->name }}
                            </span>
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                {{ $dod->created_at->diffForHumans() }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-10 text-gray-500 dark:text-gray-400">
                <p>Nenhuma movimentação recente registrada.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
