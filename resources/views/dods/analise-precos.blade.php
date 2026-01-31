@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div class="mb-4 md:mb-0">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 flex items-center">
                <svg class="h-6 w-6 mr-2 text-cyan-600 dark:text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                Análise de Preços - DOD #{{ $dod->id }}
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Comparativo de preços e identificação de menor custo</p>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('dods.show', $dod) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500 focus:outline-none focus:border-gray-700 focus:ring focus:ring-gray-200 active:bg-gray-600 disabled:opacity-25 transition">
                <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Voltar
            </a>
            <a href="{{ route('dods.pdfAnalisePrecos', $dod) }}" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 focus:outline-none focus:border-red-700 focus:ring focus:ring-red-200 active:bg-red-600 disabled:opacity-25 transition" target="_blank">
                <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                Gerar PDF
            </a>
        </div>
    </div>

    {{-- Resumo Geral --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="px-5 py-5 text-center">
                <h5 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Custo Estimado Mínimo</h5>
                <h2 class="mt-2 text-3xl font-bold text-green-600 dark:text-green-400">R$ {{ number_format($analise['custo_minimo'] ?? 0, 2, ',', '.') }}</h2>
                <p class="mt-1 text-xs text-green-500 font-semibold">Cenário Ideal</p>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="px-5 py-5 text-center">
                <h5 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Custo Estimado Máximo</h5>
                <h2 class="mt-2 text-3xl font-bold text-red-600 dark:text-red-400">R$ {{ number_format($analise['custo_maximo'] ?? 0, 2, ',', '.') }}</h2>
                <p class="mt-1 text-xs text-red-500 font-semibold">Cenário Pior Caso</p>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="px-5 py-5 text-center">
                <h5 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Limite de Dispensa</h5>
                <h2 class="mt-2 text-3xl font-bold text-gray-600 dark:text-gray-300">R$ {{ number_format($analise['custo_limite'] ?? 50000, 2, ',', '.') }}</h2>
                @if(($analise['custo_minimo'] ?? 0) > ($analise['custo_limite'] ?? 50000))
                   <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 mt-2">Ultrapassa Limite</span>
                @else
                   <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mt-2">Dentro do Limite</span>
                @endif
            </div>
        </div>
    </div>

    {{-- Comparativo por Item --}}
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg border border-gray-200 dark:border-gray-700 mb-8 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700 flex items-center">
            <svg class="h-5 w-5 text-gray-500 dark:text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100">Comparativo de Preços por Item</h3>
        </div>
        <div class="divide-y divide-gray-200 dark:divide-gray-700">
            @foreach($dod->items as $item)
            <div class="p-6">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h4 class="text-lg font-bold text-gray-900 dark:text-gray-100">
                            <span class="text-gray-500 mr-2">#{{ $item->numero_item ?? $loop->iteration }}</span> 
                            {{ $item->descricao }}
                        </h4>
                        <div class="mt-1 flex flex-wrap gap-4 text-sm text-gray-500 dark:text-gray-400">
                            <span>Quantidade: <strong class="text-gray-900 dark:text-gray-200">{{ $item->quantidade }}</strong></span>
                            <span>Classificação: <strong class="text-gray-900 dark:text-gray-200">{{ $item->codigo_contabil }}</strong></span>
                        </div>
                    </div>
                </div>
                
                @if($item->pesquisaPrecos->count() > 0)
                    <div class="overflow-x-auto border border-gray-200 dark:border-gray-600 rounded-lg">
                        <table class="min-w-full text-sm text-left">
                            <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium">
                                <tr>
                                    <th class="px-4 py-2">Fornecedor</th>
                                    <th class="px-4 py-2">CNPJ</th>
                                    <th class="px-4 py-2 text-right">Preço Unitário</th>
                                    <th class="px-4 py-2 text-right">Total</th>
                                    <th class="px-4 py-2 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-600">
                                @foreach($item->pesquisaPrecos->sortBy('preco_unitario') as $preco)
                                    <tr class="{{ $preco->preco_unitario == $item->menor_preco ? 'bg-green-50 dark:bg-green-900/20' : 'bg-white dark:bg-gray-800' }}">
                                        <td class="px-4 py-2 text-gray-900 dark:text-gray-200">{{ $preco->nome_fornecedor }}</td>
                                        <td class="px-4 py-2 text-gray-500 dark:text-gray-400">{{ $preco->cnpj_formatado }}</td>
                                        <td class="px-4 py-2 text-right text-gray-900 dark:text-gray-200 font-medium">R$ {{ number_format($preco->preco_unitario, 2, ',', '.') }}</td>
                                        <td class="px-4 py-2 text-right text-gray-900 dark:text-gray-200">R$ {{ number_format($preco->preco_unitario * $item->quantidade, 2, ',', '.') }}</td>
                                        <td class="px-4 py-2 text-center">
                                            @if($preco->preco_unitario == $item->menor_preco)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100">
                                                    <svg class="mr-1.5 h-3 w-3 text-green-600 dark:text-green-300" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                                    Menor Preço
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    @if($item->justificativa_precos)
                        <div class="mt-3 bg-blue-50 dark:bg-blue-900/30 border-l-4 border-blue-400 p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-blue-700 dark:text-blue-200">
                                        <span class="font-bold">Justificativa:</span> {{ $item->justificativa_precos }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif
                @else
                    <div class="bg-yellow-50 dark:bg-yellow-900/30 border-l-4 border-yellow-400 p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-yellow-700 dark:text-yellow-200">
                                    Nenhum preço cadastrado para este item
                                </p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
            @endforeach
        </div>
    </div>

    {{-- Análise por Fornecedor --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700 flex items-center">
                <svg class="h-5 w-5 text-gray-500 dark:text-gray-400 mr-2" fill="none" class="w-6 h-6" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100">Cotação por Fornecedor</h3>
            </div>
            <div class="p-0 overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Fornecedor</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Total Cotado</th>
                        </tr>
                    </thead>
                    @php
                        $fornecedoresOrdenados = collect($analise['fornecedores'])->sortBy('total');
                    @endphp
                    @foreach($fornecedoresOrdenados as $cnpj => $dados)
                    <tbody x-data="{ open: false }" class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 last:border-0">
                        <tr class="{{ $cnpj == $analise['fornecedor_menor_global'] ? 'bg-green-50 dark:bg-green-900/20' : '' }} hover:bg-gray-50 dark:hover:bg-gray-700 transition cursor-pointer" @click="open = !open">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-gray-400 transition-transform duration-200" :class="{'rotate-90': open}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $dados['nome'] }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ $cnpj }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-900 dark:text-gray-100 font-bold">
                                R$ {{ number_format($dados['total'], 2, ',', '.') }}
                            </td>
                        </tr>
                        <tr x-show="open" style="display: none;" class="bg-gray-50 dark:bg-gray-700/30">
                            <td colspan="2" class="px-4 py-4">
                                <div class="text-xs uppercase font-bold text-gray-500 mb-2 pl-2">Itens Cotados:</div>
                                <div class="overflow-x-auto bg-white dark:bg-gray-800 rounded-md border border-gray-200 dark:border-gray-600">
                                    <table class="min-w-full text-xs text-left">
                                        <thead class="bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300">
                                            <tr>
                                                <th class="px-3 py-2">Item</th>
                                                <th class="px-3 py-2 text-center">Data</th>
                                                <th class="px-3 py-2 text-right">Qtd</th>
                                                <th class="px-3 py-2 text-right">Unitário</th>
                                                <th class="px-3 py-2 text-right">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                            @foreach($dados['itens_cotados'] as $itemCotado)
                                            <tr class="{{ $itemCotado['vencedor'] ? 'bg-green-50 dark:bg-green-900/30' : '' }}">
                                                <td class="px-3 py-2 text-gray-800 dark:text-gray-200">
                                                    {{ $itemCotado['descricao'] }}
                                                    @if($itemCotado['vencedor'])
                                                        <span class="ml-2 inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100">Vencedor</span>
                                                    @endif
                                                </td>
                                                <td class="px-3 py-2 text-center text-gray-500 dark:text-gray-400">
                                                    {{ $itemCotado['data'] ? \Carbon\Carbon::parse($itemCotado['data'])->format('d/m/Y') : '-' }}
                                                </td>
                                                <td class="px-3 py-2 text-right text-gray-600 dark:text-gray-300">{{ $itemCotado['quantidade'] }}</td>
                                                <td class="px-3 py-2 text-right text-gray-600 dark:text-gray-300">R$ {{ number_format($itemCotado['preco_unitario'], 2, ',', '.') }}</td>
                                                <td class="px-3 py-2 text-right font-medium text-gray-900 dark:text-gray-100">R$ {{ number_format($itemCotado['total_item'], 2, ',', '.') }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                    @endforeach
                </table>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700 flex items-center">
                <svg class="h-5 w-5 text-gray-500 dark:text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100">Itens vencidos por fornecedor</h3>
            </div>
            <div class="p-6">
                @forelse($analise['itens_por_fornecedor'] as $cnpj => $itens)
                    <div class="mb-4 last:mb-0">
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="text-sm font-bold text-cyan-700 dark:text-cyan-400 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                {{ $analise['fornecedores'][$cnpj]['nome'] }}
                            </h4>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                {{ count($itens) }} {{ count($itens) == 1 ? 'item' : 'itens' }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-2 pl-1">{{ $cnpj }}</p>
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600">
                            <ul class="divide-y divide-gray-200 dark:divide-gray-600">
                                @foreach($itens as $item)
                                    <li class="px-3 py-2 text-sm text-gray-700 dark:text-gray-300">
                                        {{ $item->descricao }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-gray-500 dark:text-gray-400 italic">Nenhuma análise disponível</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
