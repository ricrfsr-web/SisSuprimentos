@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="md:flex md:items-center md:justify-between mb-6">
        <div class="flex-1 min-w-0">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 dark:text-gray-100 flex items-center">
                <svg class="h-6 w-6 mr-2 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                Execução do Suprimento #{{ $suprimento->id }}
            </h2>
            <div class="mt-1 flex flex-col sm:flex-row sm:flex-wrap sm:mt-0 sm:space-x-4 text-sm text-gray-500 dark:text-gray-400">
                <div class="flex items-center">
                    Processo: <strong class="ml-1 text-gray-900 dark:text-gray-200">{{ $suprimento->processo_mae ?? '—' }}</strong>
                </div>
                <div class="hidden sm:block text-gray-300">|</div>
                <div class="flex items-center">
                    Status: 
                    @php
                        $statusColors = [
                            'finalizado' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                            'em_prestacao' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                            'novo' => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                            'default' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200'
                        ];
                        $colorClass = $statusColors[$suprimento->status] ?? $statusColors['default'];
                    @endphp
                    <span class="ml-1 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $colorClass }}">
                        {{ ucfirst(str_replace('_', ' ', $suprimento->status)) }}
                    </span>
                </div>
            </div>
        </div>
        <div class="mt-4 flex md:mt-0 md:ml-4 space-x-2">
            <a href="{{ route('suprimentos.show', $suprimento->id) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none">
                <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Voltar
            </a>
            <a href="{{ route('suprimentos.pdfExecucao', $suprimento->id) }}" target="_blank" class="inline-flex items-center px-4 py-2 border border-red-300 dark:border-red-800 rounded-md shadow-sm text-sm font-medium text-red-700 dark:text-red-300 bg-red-50 dark:bg-red-900/30 hover:bg-red-100 dark:hover:bg-red-900/50 focus:outline-none">
                <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                Gerar PDF
            </a>
        </div>
    </div>

    {{-- Informações do Suprimento --}}
    <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg overflow-hidden mb-6 border border-gray-200 dark:border-gray-700">
        <div class="px-6 py-4 bg-blue-600 dark:bg-blue-800 border-b border-gray-200 dark:border-gray-600">
            <h3 class="text-lg leading-6 font-medium text-white flex items-center">
                <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Informações do Suprimento
            </h3>
        </div>
        <div class="px-6 py-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-3">
                    <div class="flex justify-between border-b border-gray-100 dark:border-gray-700 pb-2">
                        <span class="text-gray-500 dark:text-gray-400 font-medium w-40">Suprido:</span>
                        <span class="text-gray-900 dark:text-gray-100">{{ $suprimento->user->name }}</span>
                    </div>
                    <div class="flex justify-between border-b border-gray-100 dark:border-gray-700 pb-2">
                        <span class="text-gray-500 dark:text-gray-400 font-medium w-40">Processo:</span>
                        <span class="text-gray-900 dark:text-gray-100">{{ $suprimento->processo_mae ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between border-b border-gray-100 dark:border-gray-700 pb-2">
                        <span class="text-gray-500 dark:text-gray-400 font-medium w-40">Valor Total:</span>
                        <span class="font-bold text-green-600 dark:text-green-400 text-lg">R$ {{ number_format($suprimento->valor_total, 2, ',', '.') }}</span>
                    </div>
                </div>
                <div class="space-y-3">
                    <div class="flex justify-between border-b border-gray-100 dark:border-gray-700 pb-2">
                        <span class="text-gray-500 dark:text-gray-400 font-medium w-40">Período de Execução:</span>
                        <span class="text-gray-900 dark:text-gray-100">
                            @if($suprimento->data_inicio && $suprimento->data_fim)
                                {{ \Carbon\Carbon::parse($suprimento->data_inicio)->format('d/m/Y') }} a 
                                {{ \Carbon\Carbon::parse($suprimento->data_fim)->format('d/m/Y') }}
                            @else
                                —
                            @endif
                        </span>
                    </div>
                    <div class="flex justify-between border-b border-gray-100 dark:border-gray-700 pb-2">
                        <span class="text-gray-500 dark:text-gray-400 font-medium w-40">Prazo Prestação:</span>
                        <span class="text-gray-900 dark:text-gray-100">
                            @if($suprimento->prazo_prestacao)
                                {{ \Carbon\Carbon::parse($suprimento->prazo_prestacao)->format('d/m/Y') }}
                            @else
                                —
                            @endif
                        </span>
                    </div>
                    <div class="flex justify-between border-b border-gray-100 dark:border-gray-700 pb-2">
                        <span class="text-gray-500 dark:text-gray-400 font-medium w-40">Status:</span>
                        <span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $colorClass }}">
                                {{ ucfirst(str_replace('_', ' ', $suprimento->status)) }}
                            </span>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Resumo dos Saldos --}}
    <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg overflow-hidden mb-6 border border-gray-200 dark:border-gray-700">
        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100 flex items-center">
                <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                Saldos por Natureza de Despesa
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Natureza</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Nº Empenho</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Valor Limite</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Valor Bloqueado</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Valor Executado</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Disponível</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($suprimento->saldos as $saldo)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                {{ \App\Models\NaturezaDespesa::formatarCodigo($saldo->natureza_despesa) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $saldo->numero_empenho ?? '—' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100 text-right">R$ {{ number_format($saldo->valor_total, 2, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-yellow-600 dark:text-yellow-400 text-right">R$ {{ number_format($saldo->valor_bloqueado, 2, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-red-600 dark:text-red-400 text-right">R$ {{ number_format($saldo->valor_executado, 2, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-green-600 dark:text-green-400 font-bold text-right">
                            R$ {{ number_format($saldo->disponivel, 2, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50 dark:bg-gray-700 border-t border-gray-200 dark:border-gray-600">
                    @php
                        $totalLimite = $suprimento->saldos->sum('valor_total');
                        $totalBloqueado = $suprimento->saldos->sum('valor_bloqueado');
                        $totalExecutado = $suprimento->saldos->sum('valor_executado');
                        $totalDisponivel = $suprimento->saldos->sum('disponivel');
                    @endphp
                    <tr>
                        <td colspan="2" class="px-6 py-4 text-sm font-bold text-gray-900 dark:text-gray-100 text-right">TOTAIS:</td>
                        <td class="px-6 py-4 text-sm font-bold text-gray-900 dark:text-gray-100 text-right">R$ {{ number_format($totalLimite, 2, ',', '.') }}</td>
                        <td class="px-6 py-4 text-sm font-bold text-gray-900 dark:text-gray-100 text-right">R$ {{ number_format($totalBloqueado, 2, ',', '.') }}</td>
                        <td class="px-6 py-4 text-sm font-bold text-gray-900 dark:text-gray-100 text-right">R$ {{ number_format($totalExecutado, 2, ',', '.') }}</td>
                        <td class="px-6 py-4 text-sm font-bold text-gray-900 dark:text-gray-100 text-right">R$ {{ number_format($totalDisponivel, 2, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- Resumo dos DODs --}}
    <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg overflow-hidden mb-6 border border-gray-200 dark:border-gray-700">
        <div class="px-6 py-4 bg-indigo-600 dark:bg-indigo-800 border-b border-gray-200 dark:border-gray-600">
            <h3 class="text-lg leading-6 font-medium text-white flex items-center">
                <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Resumo de DODs
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider w-20">DOD #</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider w-1/4">Objeto</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Itens</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Valor Estimado</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Valor Executado</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Diferença</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    @php
                        $totalEstimado = 0;
                        $totalExecutado = 0;
                    @endphp
                    @foreach($suprimento->dods as $dod)
                    @php
                        $valorEstimado = $dod->items->sum(function($item) {
                            return $item->quantidade * $item->valor_unitario_estimado;
                        });
                        $valorExecutado = $dod->items->sum(function($item) {
                            return $item->compras->sum('valor_real');
                        });
                        $diferenca = $valorExecutado - $valorEstimado;
                        $totalEstimado += $valorEstimado;
                        $totalExecutado += $valorExecutado;
                    @endphp
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <a href="{{ route('dods.show', $dod->id) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 font-bold hover:underline">#{{ $dod->id }}</a>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $dod->status == 'comprado' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300' }}">
                                {{ ucfirst($dod->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400" title="{{ $dod->objeto }}">
                            {{ Str::limit($dod->objeto, 50) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500 dark:text-gray-400">{{ $dod->items->count() }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-900 dark:text-gray-100">R$ {{ number_format($valorEstimado, 2, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-900 dark:text-gray-100">R$ {{ number_format($valorExecutado, 2, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold {{ $diferenca > 0 ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' : ($diferenca < 0 ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300') }}">
                                {{ $diferenca > 0 ? '+' : '' }}R$ {{ number_format($diferenca, 2, ',', '.') }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50 dark:bg-gray-700 border-t border-gray-200 dark:border-gray-600">
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-sm font-bold text-gray-900 dark:text-gray-100 text-right">TOTAIS:</td>
                        <td class="px-6 py-4 text-sm font-bold text-gray-900 dark:text-gray-100 text-right">R$ {{ number_format($totalEstimado, 2, ',', '.') }}</td>
                        <td class="px-6 py-4 text-sm font-bold text-gray-900 dark:text-gray-100 text-right">R$ {{ number_format($totalExecutado, 2, ',', '.') }}</td>
                        <td class="px-6 py-4 text-right">
                            @php $diferencaTotal = $totalExecutado - $totalEstimado; @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-sm font-bold {{ $diferencaTotal > 0 ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' : ($diferencaTotal < 0 ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300') }}">
                                {{ $diferencaTotal > 0 ? '+' : '' }}R$ {{ number_format($diferencaTotal, 2, ',', '.') }}
                            </span>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- Detalhamento por DOD --}}
    @foreach($suprimento->dods as $dod)
    <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg overflow-hidden mb-6 border border-gray-200 dark:border-gray-700">
        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600 flex justify-between items-center">
            <div class="flex items-center">
                <svg class="h-5 w-5 text-gray-500 dark:text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100 mr-3">DOD #{{ $dod->id }}</h3>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $dod->status == 'comprado' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300' }}">
                    {{ ucfirst($dod->status) }}
                </span>
            </div>
            <div class="text-sm text-gray-500 dark:text-gray-400">
                Solicitante: <span class="font-medium text-gray-900 dark:text-gray-200">{{ $dod->user->name }}</span>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider w-12">#</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider w-1/4">Item</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Classificação</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Qtd</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">V.Unit. Orçado</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">V.Total Orçado</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">V.Total Pago</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($dod->items as $itemIndex => $item)
                    @php
                        $valorOrcado = $item->quantidade * $item->valor_unitario_estimado;
                        $valorPago = $item->compras->sum('valor_real');
                        $todasAtestadas = $item->compras->count() > 0 && $item->compras->every(fn($c) => $c->atestado);
                    @endphp
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $itemIndex + 1 }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">
                            <strong>{{ $item->descricao }}</strong>
                            @if($item->subelemento_descricao)
                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $item->subelemento_descricao }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($item->codigo_contabil)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                    {{ \App\Models\NaturezaDespesa::formatarCodigo($item->codigo_contabil) }}@if($item->subelemento).{{ $item->subelemento }}@endif
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">
                                    Não classificado
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900 dark:text-gray-100">{{ $item->quantidade }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-500 dark:text-gray-400">R$ {{ number_format($item->valor_unitario_estimado, 2, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-500 dark:text-gray-400">R$ {{ number_format($valorOrcado, 2, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                            @if($item->compras->count() > 0)
                                <span class="font-bold text-green-600 dark:text-green-400">R$ {{ number_format($valorPago, 2, ',', '.') }}</span>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                            @if($item->compras->count() == 0)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">Não Comprado</span>
                            @elseif($item->quantidade_comprada < $item->quantidade)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">Parcial</span>
                            @elseif($todasAtestadas)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">Atestado</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">Aguardando</span>
                            @endif
                        </td>
                    </tr>
                    
                    {{-- Detalhamento das NFs do item --}}
                    @if($item->compras->count() > 0)
                    <tr class="bg-gray-50 dark:bg-gray-700/50">
                        <td></td>
                        <td colspan="7" class="px-6 py-3">
                            <div class="ml-4 pl-4 border-l-2 border-gray-300 dark:border-gray-500">
                                <span class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Notas Fiscais:</span>
                                <ul class="mt-2 space-y-2">
                                    @foreach($item->compras as $compra)
                                    <li class="text-sm text-gray-700 dark:text-gray-300 flex items-center bg-white dark:bg-gray-800 p-2 rounded shadow-sm border border-gray-200 dark:border-gray-600">
                                        <span class="font-bold mr-2">NF {{ $compra->nf_numero }}</span>
                                        <span class="text-gray-400 mx-2">|</span>
                                        <span class="truncate max-w-xs mr-2">{{ $compra->fornecedor_nome }}</span>
                                        <span class="text-gray-400 mx-2">|</span>
                                        <span>{{ $compra->data_compra->format('d/m/Y') }}</span>
                                        <span class="text-gray-400 mx-2">|</span>
                                        <span class="font-medium mr-3">R$ {{ number_format($compra->valor_real, 2, ',', '.') }}</span>
                                        
                                        @if($compra->atestado)
                                            <span class="ml-auto inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">Atestado</span>
                                        @else
                                            <span class="ml-auto inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">Pendente</span>
                                        @endif
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endforeach

    {{-- Histórico de Atividades --}}
    <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700">
        <div class="px-6 py-4 bg-gray-800 border-b border-gray-200 dark:border-gray-600">
            <h5 class="text-lg leading-6 font-medium text-white flex items-center">
                <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Histórico de Atividades
            </h5>
        </div>
        <div class="px-6 py-6">
            <h6 class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-4">Histórico do Suprimento</h6>
            @include('partials.activity_logs', ['logs' => $suprimentoLogs])

            @foreach($suprimento->dods as $dod)
            <div class="mt-8">
                <h6 class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-4 border-t border-gray-200 dark:border-gray-700 pt-4">Histórico do DOD #{{ $dod->id }}</h6>
                @php $logsForDod = $dodLogs[$dod->id] ?? collect(); @endphp
                @include('partials.activity_logs', ['logs' => $logsForDod])
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
