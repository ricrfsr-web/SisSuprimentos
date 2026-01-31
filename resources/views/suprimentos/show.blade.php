@extends('layouts.app')

@section('content')
<div class="w-full mx-auto px-4 sm:px-6 lg:px-8" x-data="{ openDropdown: false }">
    {{-- Cabeçalho com botões de ação --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div class="mb-4 md:mb-0">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 flex items-center">
                <svg class="h-6 w-6 mr-2 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                Execução do Suprimento #{{ $suprimento->identificacao }}
            </h2>
            <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Processo: <strong class="text-gray-900 dark:text-gray-200">{{ $suprimento->processo_mae ?? '—' }}</strong>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('suprimentos.index') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-200 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Voltar
            </a>
            
            <a href="{{ route('suprimentos.pdfExecucao', $suprimento) }}" class="inline-flex items-center px-4 py-2 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-md font-semibold text-xs text-red-700 dark:text-red-300 uppercase tracking-widest hover:bg-red-100 dark:hover:bg-red-900/40 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150" target="_blank">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                Gerar PDF
            </a>

            @php
                $statusColors = [
                    'novo' => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                    'analise' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                    'aprovado' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                    'rejeitado' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                    'em_execucao' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
                    'finalizado' => 'bg-gray-800 text-white dark:bg-gray-600 dark:text-gray-100',
                    'prestacao_contas' => 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200',
                ];
                $statusClass = $statusColors[$suprimento->status] ?? $statusColors['novo'];
            @endphp
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $statusClass }}">
                {{ ucfirst(str_replace('_', ' ', $suprimento->status ?? 'novo')) }}
            </span>

            @if(in_array(Auth::user()->role, ['conformidade', 'ordenador', 'admin']))
                @if($suprimento->status != 'finalizado')
                <div class="relative inline-block text-left">
                    <div>
                        <button @click="openDropdown = !openDropdown" @click.away="openDropdown = false" type="button" class="inline-flex justify-center w-full rounded-md border border-gray-300 dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-gray-800 text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-100 focus:ring-indigo-500 uppercase tracking-widest" id="options-menu" aria-haspopup="true" aria-expanded="true">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            Alterar Status
                            <svg class="-mr-1 ml-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                    <div x-cloak x-show="openDropdown" class="origin-top-right absolute right-0 mt-2 w-56 rounded-md shadow-lg bg-white dark:bg-gray-800 ring-1 ring-black ring-opacity-5 z-10">
                        <div class="py-1" role="menu" aria-orientation="vertical" aria-labelledby="options-menu">
                            <form method="POST" action="{{ route('suprimentos.alterarStatusWorkflow', $suprimento) }}">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="em_execucao">
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white" role="menuitem">Em Execução</button>
                            </form>
                            <form method="POST" action="{{ route('suprimentos.alterarStatusWorkflow', $suprimento) }}">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="prestacao_contas">
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white" role="menuitem">Prestação de Contas</button>
                            </form>
                        </div>
                    </div>
                </div>
                @endif
            @endif
        </div>
    </div>

    {{-- Informações do Suprimento --}}
    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow sm:rounded-lg mb-6 border border-gray-200 dark:border-gray-700">
        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600 flex items-center">
            <svg class="h-5 w-5 text-gray-500 dark:text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100">Informações do Suprimento</h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <div class="grid grid-cols-3 gap-4 mb-4">
                        <div class="col-span-1 text-sm font-medium text-gray-500 dark:text-gray-400">Suprido:</div>
                        <div class="col-span-2 text-sm text-gray-900 dark:text-gray-100">{{ $suprimento->user?->name ?? 'Não Atribuído' }}</div>
                    </div>
                    <div class="grid grid-cols-3 gap-4">
                        <div class="col-span-1 text-sm font-medium text-gray-500 dark:text-gray-400">Valor Total:</div>
                        <div class="col-span-2 text-xl font-bold text-green-600 dark:text-green-400">R$ {{ number_format($suprimento->valor_total, 2, ',', '.') }}</div>
                    </div>
                </div>
                <div>
                    <div class="grid grid-cols-3 gap-4 mb-4">
                        <div class="col-span-1 text-sm font-medium text-gray-500 dark:text-gray-400">Período de Execução:</div>
                        <div class="col-span-2 text-sm text-gray-900 dark:text-gray-100">
                            @if($suprimento->data_inicio && $suprimento->data_fim)
                                {{ \Carbon\Carbon::parse($suprimento->data_inicio)->format('d/m/Y') }} a 
                                {{ \Carbon\Carbon::parse($suprimento->data_fim)->format('d/m/Y') }}
                            @else
                                —
                            @endif
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-4">
                        <div class="col-span-1 text-sm font-medium text-gray-500 dark:text-gray-400">Prazo Prestação:</div>
                        <div class="col-span-2 text-sm text-gray-900 dark:text-gray-100">
                            @if($suprimento->prazo_prestacao)
                                {{ \Carbon\Carbon::parse($suprimento->prazo_prestacao)->format('d/m/Y') }}
                            @else
                                —
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Resumo dos Saldos --}}
    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow sm:rounded-lg mb-6 border border-gray-200 dark:border-gray-700">
        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600 flex items-center">
            <svg class="h-5 w-5 text-gray-500 dark:text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100">Saldos por Classificação Orçamentária</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Classificação</th>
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
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-green-600 dark:text-green-400 font-bold text-right">R$ {{ number_format($saldo->disponivel, 2, ',', '.') }}</td>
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
    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow sm:rounded-lg mb-6 border border-gray-200 dark:border-gray-700">
        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600 flex items-center">
            <svg class="h-5 w-5 text-gray-500 dark:text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100">Resumo de DODs</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider w-24">DOD #</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider w-1/3">Objeto</th>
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
                        
                        $statusClass = $statusColors[$dod->status] ?? $statusColors['novo'];
                    @endphp
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <a href="{{ route('dods.show', $dod) }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 font-bold hover:underline">#{{ $dod->id }}</a>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusClass }}">
                                {{ ucfirst(str_replace('_', ' ', $dod->status)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400 truncate max-w-xs" title="{{ $dod->objeto }}">
                            {{ Str::limit($dod->objeto, 50) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500 dark:text-gray-400">{{ $dod->items->count() }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-900 dark:text-gray-100">R$ {{ number_format($valorEstimado, 2, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-900 dark:text-gray-100">R$ {{ number_format($valorExecutado, 2, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                            <span class="px-2 py-1 rounded-md text-xs font-bold {{ $diferenca > 0 ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' : ($diferenca < 0 ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300') }}">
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
                            <span class="px-2 py-1 rounded-md text-sm font-bold {{ $diferencaTotal > 0 ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' : ($diferencaTotal < 0 ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300') }}">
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
    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow sm:rounded-lg mb-6 border border-gray-200 dark:border-gray-700">
        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600 flex justify-between items-center">
            <div class="flex items-center">
                <svg class="h-5 w-5 text-gray-500 dark:text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100 mr-3">DOD #{{ $dod->id }}</h3>
                @php
                    $statusClass = $statusColors[$dod->status] ?? $statusColors['novo'];
                @endphp
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusClass }}">
                    {{ ucfirst(str_replace('_', ' ', $dod->status ?? 'novo')) }}
                </span>
            </div>
            <div class="text-sm text-gray-500 dark:text-gray-400">
                Solicitante: <span class="font-medium text-gray-900 dark:text-gray-200">{{ $dod->user?->name ?? 'Não Identificado' }}</span>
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
                        <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100 whitespace-normal break-words">
                            <strong>{{ $item->descricao }}</strong>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($item->codigo_contabil)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                    {{ \App\Models\NaturezaDespesa::formatarCodigo($item->codigo_contabil) }}@if($item->subelemento).{{ $item->subelemento }}@endif
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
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
                            @if($item->totalmente_comprado)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    Comprado
                                </span>
                            @elseif($item->compras->count() > 0)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">Parcial</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">Pendente</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endforeach

</div>

{{-- Painel de Conformidade e Julgamento --}}
@php
    $perfil = Auth::user()->selectedProfile() ?? Auth::user()->role;
    $isSuprido = $perfil === 'suprido' && isset($suprimento->user_id) && $suprimento->user_id == Auth::id();
    $isGestor = $perfil === 'gestor';
    $podeVerConformidade = in_array($perfil, ['conformidade', 'ordenador', 'admin']) || $isSuprido || $isGestor || ($suprimento->observacoesConformidade ?? collect())->count() > 0;
@endphp

@if($podeVerConformidade)
<div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700 mb-8">
    <div class="px-6 py-4 border-b border-cyan-500 bg-cyan-700 text-white font-bold text-lg flex items-center">
        <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
        Conformidade e Julgamento
    </div>
    <div class="p-6">
        <div class="flex flex-col md:flex-row gap-8">
            {{-- Checklist de Conformidade --}}
            @if(in_array($perfil, ['conformidade', 'admin']))
            <div class="md:w-1/2">
                <h5 class="font-bold mb-3 text-cyan-700 dark:text-cyan-300 flex items-center"><svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Checklist de Verificação</h5>
                <form method="POST" action="{{ route('suprimentos.atualizarChecklist', $suprimento->id) }}">
                    @csrf
                    @method('PUT')
                    @php $checklist = $suprimento->checklist ?? null; @endphp
                    <div class="mb-2 flex items-center"><input class="mr-2" type="checkbox" name="dods_conferidos" id="check_dods" value="1" {{ $checklist && $checklist->dods_conferidos ? 'checked' : '' }}><label for="check_dods">DODs conferidos</label></div>
                    <div class="mb-2 flex items-center"><input class="mr-2" type="checkbox" name="notas_fiscais_conferidas" id="check_notas" value="1" {{ $checklist && $checklist->notas_fiscais_conferidas ? 'checked' : '' }}><label for="check_notas">Notas fiscais conferidas</label></div>
                    <div class="mb-2 flex items-center"><input class="mr-2" type="checkbox" name="valores_conferidos" id="check_valores" value="1" {{ $checklist && $checklist->valores_conferidos ? 'checked' : '' }}><label for="check_valores">Valores conferidos</label></div>
                    <div class="mb-2 flex items-center"><input class="mr-2" type="checkbox" name="prazos_conferidos" id="check_prazos" value="1" {{ $checklist && $checklist->prazos_conferidos ? 'checked' : '' }}><label for="check_prazos">Prazos conferidos</label></div>
                    <div class="mb-2 flex items-center"><input class="mr-2" type="checkbox" name="documentacao_completa" id="check_docs" value="1" {{ $checklist && $checklist->documentacao_completa ? 'checked' : '' }}><label for="check_docs">Documentação completa</label></div>
                    <div class="mb-2 flex items-center"><input class="mr-2" type="checkbox" name="classificacao_correta" id="check_class" value="1" {{ $checklist && $checklist->classificacao_correta ? 'checked' : '' }}><label for="check_class">Classificação contábil correta</label></div>
                    <div class="mb-3"><label class="block text-xs mb-1">Observações Internas (não visíveis ao suprido)</label><textarea class="w-full rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" name="observacoes_internas" rows="2">{{ $checklist ? $checklist->observacoes_internas : '' }}</textarea></div>
                    <button type="submit" class="px-4 py-2 bg-cyan-700 text-white rounded hover:bg-cyan-800">Salvar Checklist</button>
                    @if($checklist && $checklist->isCompleto() && $suprimento->status === 'prestacao_contas')
                    <button type="button" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 ml-2" onclick="document.getElementById('formAprovarConformidade').submit();">Marcar em Conformidade</button>
                    @endif
                </form>
                <form id="formAprovarConformidade" method="POST" action="{{ route('suprimentos.aprovarConformidade', $suprimento->id) }}" style="display:none;">@csrf</form>
            </div>
            @elseif($suprimento->checklist && ($isSuprido || $isGestor))
            <div class="md:w-1/2">
                <h5 class="font-bold mb-3 text-cyan-700 dark:text-cyan-300 flex items-center"><svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Checklist de Verificação</h5>
                @php $checklist = $suprimento->checklist; @endphp
                <ul class="list-disc ml-6 text-sm text-gray-800 dark:text-gray-200">
                    <li>DODs conferidos: <strong>{{ $checklist->dods_conferidos ? 'Sim' : 'Não' }}</strong></li>
                    <li>Notas fiscais conferidas: <strong>{{ $checklist->notas_fiscais_conferidas ? 'Sim' : 'Não' }}</strong></li>
                    <li>Valores conferidos: <strong>{{ $checklist->valores_conferidos ? 'Sim' : 'Não' }}</strong></li>
                    <li>Prazos conferidos: <strong>{{ $checklist->prazos_conferidos ? 'Sim' : 'Não' }}</strong></li>
                    <li>Documentação completa: <strong>{{ $checklist->documentacao_completa ? 'Sim' : 'Não' }}</strong></li>
                    <li>Classificação contábil correta: <strong>{{ $checklist->classificacao_correta ? 'Sim' : 'Não' }}</strong></li>
                </ul>
            </div>

            {{-- Suprido e Gestor veem checklist em modo leitura --}}
            @elseif($suprimento->checklist && ($isSuprido || $isGestor))
            <div class="md:w-1/2">
                <h5 class="font-bold mb-3 text-cyan-700 dark:text-cyan-300 flex items-center"><svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Checklist de Verificação</h5>
                @php $checklist = $suprimento->checklist; @endphp
                <ul class="list-disc ml-6 text-sm text-gray-800 dark:text-gray-200">
                    <li>DODs conferidos: <strong>{{ $checklist->dods_conferidos ? 'Sim' : 'Não' }}</strong></li>
                    <li>Notas fiscais conferidas: <strong>{{ $checklist->notas_fiscais_conferidas ? 'Sim' : 'Não' }}</strong></li>
                    <li>Valores conferidos: <strong>{{ $checklist->valores_conferidos ? 'Sim' : 'Não' }}</strong></li>
                    <li>Prazos conferidos: <strong>{{ $checklist->prazos_conferidos ? 'Sim' : 'Não' }}</strong></li>
                    <li>Documentação completa: <strong>{{ $checklist->documentacao_completa ? 'Sim' : 'Não' }}</strong></li>
                    <li>Classificação contábil correta: <strong>{{ $checklist->classificacao_correta ? 'Sim' : 'Não' }}</strong></li>
                </ul>
                <div class="mt-2">
                    <label class="block text-xs mb-1">Observações Internas (não visíveis ao suprido)</label>
                    <div class="p-2 bg-gray-100 dark:bg-gray-700 rounded text-xs text-gray-700 dark:text-gray-200 min-h-[40px]">{{ $checklist->observacoes_internas }}</div>
                </div>
            </div>
            @endif
            @endif

            {{-- Chat/Observações --}}
            <div class="md:w-1/2">
                <h5 class="font-bold mb-3 text-cyan-700 dark:text-cyan-300 flex items-center"><svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2v-8a2 2 0 012-2h2" /></svg> Observações e Comunicação</h5>
                <div id="chat-container" class="border rounded p-3 mb-3 bg-gray-50 dark:bg-gray-700 max-h-64 overflow-y-auto">
                    @forelse(($suprimento->observacoesConformidade ?? collect()) as $obs)
                    <div class="mb-3 pb-2 border-b border-gray-200 dark:border-gray-600">
                        <div class="flex justify-between">
                            <strong class="text-{{ $obs->tipo === 'conformidade' ? 'cyan-700' : ($obs->tipo === 'sistema' ? 'red-600' : 'green-700') }}">{{ $obs->user->name }}</strong>
                            <small class="text-gray-400">{{ $obs->created_at->format('d/m/Y H:i') }}</small>
                        </div>
                        <p class="mb-0 mt-1">{{ $obs->observacao }}</p>
                    </div>
                    @empty
                    <p class="text-gray-400 text-center">Nenhuma observação registrada</p>
                    @endforelse
                </div>
                @if((method_exists($suprimento, 'podeEditar') && $suprimento->podeEditar()) || $isSuprido)
                <form method="POST" action="{{ route('suprimentos.adicionarObservacao', $suprimento->id) }}" id="form-chat">
                    @csrf
                    <div class="flex gap-2">
                        <textarea class="w-full rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" name="observacao" id="textarea-observacao" rows="2" placeholder="Digite sua observação..." required></textarea>
                        <button type="submit" class="px-4 py-2 bg-cyan-700 text-white rounded hover:bg-cyan-800 flex items-center"><svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Enviar</button>
                    </div>
                </form>
                @endif
            </div>
        </div>
        {{-- Resultado do Julgamento --}}
        @if(isset($suprimento->julgamento))
        <hr class="my-6">
        <div class="bg-green-50 dark:bg-green-900 border-l-4 border-green-400 p-4 mb-4">
            <h5 class="font-bold text-green-700 dark:text-green-200 mb-2 flex items-center"><svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg> Julgamento Realizado</h5>
            <p><strong>Decisão:</strong> {{ $suprimento->julgamento->decisao === 'aprovado' ? 'Aprovado' : 'Não Aprovado' }}</p>
            <p><strong>Julgador:</strong> {{ $suprimento->julgamento->julgador->name }}</p>
            <p><strong>Data:</strong> {{ $suprimento->julgamento->created_at->format('d/m/Y H:i') }}</p>
            <p><strong>Observação:</strong> {{ $suprimento->julgamento->observacao }}</p>
        </div>
        @endif
    </div>
</div>

</div>
@endsection
