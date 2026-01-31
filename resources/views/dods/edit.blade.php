@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto" x-data="dodForm()">
    @if ($errors->any())
        <div class="mb-5 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
            <strong class="font-bold">Ops! Algo deu errado.</strong>
            <ul class="mt-2 list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700 flex justify-between items-center font-bold text-gray-700 dark:text-gray-200 text-lg">
            <span>Editar DOD #{{ $dod->id }} - {{ $dod->status == 'rascunho' ? 'Rascunho' : 'Correção de Demanda' }}</span>
            <span class="text-xs font-normal text-gray-400 italic" x-text="saveStatus"></span>
        </div>
        
        <div class="p-6">
            <form action="{{ route('dods.update', $dod) }}" method="POST" enctype="multipart/form-data" id="formDod" @submit.prevent="submitForm">
                @csrf
                @method('PUT')
                <input type="hidden" name="dod_id" x-model="dodId">

                <div class="mb-5">
                    <label for="objeto" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Objeto (Descrição do Objeto)</label>
                    <input type="text" @input.debounce.1000ms="autosave()" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" id="objeto" name="objeto" required placeholder="Ex: Aquisição de ferramentas para manutenção de máquinas" x-model="objeto">
                </div>

                <div class="mb-6">
                    <label for="justificativa" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Justificativa da Necessidade</label>
                    <textarea @input.debounce.1000ms="autosave()" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" id="justificativa" name="justificativa" rows="3" required placeholder="Ex: Aquisição de coletes para identificação dos tutores..." x-model="justificativa"></textarea>
                </div>

                <hr class="border-gray-200 dark:border-gray-700 mb-6">

                <div class="flex justify-between items-center mb-4">
                    <h5 class="text-lg font-medium text-gray-900 dark:text-gray-100 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        Itens da Compra e Pesquisa de Preços
                    </h5>
                    <button type="button" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150" @click="addItem()">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        Adicionar Item
                    </button>
                </div>

                <div class="space-y-6 mb-8">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm">
                            <div class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700 flex justify-between items-center">
                                <h6 class="font-medium text-gray-900 dark:text-gray-100 flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                    Item <span x-text="index + 1"></span>
                                </h6>
                                <button type="button" class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 text-sm font-medium focus:outline-none" @click="removeItem(index)" :disabled="items.length === 1" :class="{'opacity-50 cursor-not-allowed': items.length === 1}">
                                    Remover
                                </button>
                            </div>
                            
                            <div class="p-4">
                                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 mb-4">
                                    <div class="md:col-span-6">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Descrição do Item</label>
                                        <input type="text" :name="'items['+index+'][descricao]'" x-model="item.descricao" required class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" placeholder="Ex: Notebook Dell Inspiron">
                                    </div>
                                    <div class="md:col-span-3">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Quantidade</label>
                                        <input type="number" :name="'items['+index+'][quantidade]'" x-model="item.quantidade" required min="1" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                                    </div>
                                    <div class="md:col-span-3">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Valor Unit. Estimado</label>
                                        <input type="text" :name="'items['+index+'][valor_estimado]'" :value="formatCurrency(item.menorPreco)" readonly class="w-full rounded-md border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-600 text-gray-600 dark:text-gray-200 shadow-sm">
                                        <input type="hidden" :name="'items['+index+'][valor_estimado]'" :value="item.menorPreco">
                                    </div>
                                </div>

                                <hr class="border-gray-200 dark:border-gray-700 my-4">
                                
                                <h6 class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-3">Pesquisa de Preços (Mínimo 1, Recomendado 3)</h6>
                                
                                <div class="space-y-3 mb-3">
                                    <template x-for="(preco, pIndex) in item.precos" :key="pIndex">
                                        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                                            <div class="md:col-span-3">
                                                <input type="text" :name="'items['+index+'][precos]['+pIndex+'][cnpj]'" x-model="preco.cnpj" @input="mascaraCNPJ($event, index, pIndex)" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" placeholder="CNPJ">
                                            </div>
                                            <div class="md:col-span-5 relative">
                                                <div class="relative rounded-md shadow-sm">
                                                    <input type="text" :name="'items['+index+'][precos]['+pIndex+'][nome_fornecedor]'" x-model="preco.nome" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" placeholder="Nome do Fornecedor">
                                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none" x-show="preco.loading">
                                                        <svg class="animate-spin h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                        </svg>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="md:col-span-3">
                                                <input type="number" :name="'items['+index+'][precos]['+pIndex+'][preco]'" x-model.number="preco.preco" step="0.01" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" placeholder="0.00">
                                            </div>
                                            <div class="md:col-span-1">
                                                <button type="button" @click="removePreco(index, pIndex)" class="w-full inline-flex justify-center items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500" :disabled="pIndex === 0" :class="{'opacity-50 cursor-not-allowed': pIndex === 0}">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </div>
                                        </div>
                                    </template>
                                </div>

                                <button type="button" class="inline-flex items-center text-sm font-medium text-green-600 hover:text-green-800 dark:text-green-400 dark:hover:text-green-300" @click="addPreco(index)">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    Adicionar Outro Fornecedor
                                </button>

                                <div x-show="countValidPrecos(index) < 3" class="mt-4 p-4 border border-yellow-200 bg-yellow-50 dark:bg-yellow-900/30 dark:border-yellow-700 rounded-md">
                                    <label class="block text-sm font-medium text-yellow-800 dark:text-yellow-200 mb-2 flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                        Justificativa para pesquisa com menos de 3 preços
                                    </label>
                                    <textarea :name="'items['+index+'][justificativa_precos]'" x-model="item.justificativa_precos" rows="2" class="w-full rounded-md border-yellow-300 dark:border-yellow-600 dark:bg-gray-800 focus:border-yellow-500 focus:ring-yellow-500 text-sm" placeholder="Justifique por que não foi possível obter 3 orçamentos"></textarea>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- Preview da Análise de Preços --}}
                <div class="bg-white dark:bg-gray-800 shadow-lg rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700 mb-8" x-show="analysis.totalItems > 0" x-transition>
                    <div class="px-6 py-4 border-b border-cyan-500 bg-cyan-50 dark:bg-cyan-900 flex justify-between items-center text-cyan-800 dark:text-cyan-200 font-bold">
                        <span class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                            Preview da Análise de Preços
                        </span>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 text-center border border-gray-100 dark:border-gray-600">
                                <h6 class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-1">Menor Preço Global</h6>
                                <h4 class="text-2xl font-bold text-green-600 dark:text-green-400" x-text="formatCurrency(analysis.totalGlobal)"></h4>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 text-center border border-gray-100 dark:border-gray-600">
                                <h6 class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-1">Total de Itens</h6>
                                <h4 class="text-2xl font-bold text-blue-600 dark:text-blue-400" x-text="analysis.totalItems"></h4>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 text-center border border-gray-100 dark:border-gray-600">
                                <h6 class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-1">Fornecedores</h6>
                                <h4 class="text-2xl font-bold text-cyan-600 dark:text-cyan-400" x-text="analysis.totalSuppliers"></h4>
                            </div>
                        </div>

                        <h6 class="text-sm font-bold text-gray-700 dark:text-gray-300 mb-3 flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                            Comparativo de Preços por Item
                        </h6>
                        <div class="overflow-x-auto border border-gray-200 dark:border-gray-700 rounded-lg mb-6">
                            <table class="min-w-full text-sm text-left">
                                <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium">
                                    <tr>
                                        <th class="px-4 py-2">Item</th>
                                        <th class="px-4 py-2">Qtd</th>
                                        <th class="px-4 py-2">Fornecedor</th>
                                        <th class="px-4 py-2">Preço Unit.</th>
                                        <th class="px-4 py-2">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    <template x-for="(item, itemIdx) in items" :key="itemIdx">
                                        <template x-for="(preco, idx) in item.precosValid" :key="idx">
                                            <tr :class="{'bg-green-50 dark:bg-green-900/20': preco.preco == item.menorPreco, 'bg-white dark:bg-gray-800': preco.preco != item.menorPreco}">
                                                <td class="px-4 py-2 border-r border-gray-100 dark:border-gray-700" x-show="idx === 0" :rowspan="item.precosValid.length">
                                                    <strong class="text-gray-900 dark:text-gray-100" x-text="item.descricao || 'Item sem nome'"></strong>
                                                </td>
                                                <td class="px-4 py-2 border-r border-gray-100 dark:border-gray-700" x-show="idx === 0" :rowspan="item.precosValid.length" x-text="item.quantidade"></td>
                                                <td class="px-4 py-2 flex items-center">
                                                    <span x-text="preco.nome"></span>
                                                    <span x-show="preco.preco == item.menorPreco" class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100">
                                                        Menor Preço
                                                    </span>
                                                </td>
                                                <td class="px-4 py-2" x-text="formatCurrency(preco.preco)"></td>
                                                <td class="px-4 py-2" x-text="formatCurrency(item.quantidade * preco.preco)"></td>
                                            </tr>
                                        </template>
                                    </template>
                                </tbody>
                            </table>
                        </div>

                        <h6 class="text-sm font-bold text-gray-700 dark:text-gray-300 mt-6 mb-3 flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                            Análise por Fornecedor
                        </h6>
                        <div class="overflow-x-auto border border-gray-200 dark:border-gray-700 rounded-lg">
                            <table class="min-w-full text-sm text-left">
                                <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium">
                                    <tr>
                                        <th class="px-4 py-2">Fornecedor</th>
                                        <th class="px-4 py-2">Total</th>
                                        <th class="px-4 py-2">Itens Vencedores</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                    <template x-for="supplier in analysis.suppliersRanking" :key="supplier.name">
                                        <tr>
                                            <td class="px-4 py-2 font-medium text-gray-900 dark:text-gray-100" x-text="supplier.name"></td>
                                            <td class="px-4 py-2" x-text="formatCurrency(supplier.total)"></td>
                                            <td class="px-4 py-2">
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200" x-text="supplier.winningItems"></span>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Upload de Orçamentos em PDF --}}
                <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700 mb-8">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700 flex items-center font-bold text-gray-700 dark:text-gray-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        Orçamentos em PDF
                    </div>
                    <div class="p-6">
                        @if ($dod->items->first() && $dod->items->first()->orcamentos_paths)
                            <div class="mb-4">
                                <h6 class="text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Arquivos Enviados Anteriormente:</h6>
                                <div class="space-y-1">
                                    @foreach ($dod->items->first()->orcamentos_paths as $path)
                                        <div class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                            <a href="{{ Storage::url($path) }}" target="_blank" class="hover:underline hover:text-blue-600">{{ basename($path) }}</a>
                                        </div>
                                    @endforeach
                                </div>
                                <p class="text-xs text-gray-400 mt-1 italic">Novos arquivos serão adicionados aos existentes.</p>
                            </div>
                        @endif

                        <div class="flex gap-2 mb-4">
                            <label class="block">
                                <span class="sr-only">Escolher arquivo</span>
                                <input type="file" x-ref="pdfInput" accept=".pdf" class="block w-full text-sm text-gray-500 bg-white border border-gray-300 rounded-md file:mr-4 file:py-2 file:px-4 file:rounded-l-md file:border-0 file:text-sm file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700">
                            </label>
                            <button type="button" @click="addPdf()" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none ring-2 ring-blue-500 ring-offset-2">
                                Adicionar
                            </button>
                        </div>
                        
                        <div class="space-y-2">
                            <template x-for="(file, index) in pdfFiles" :key="index">
                                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600">
                                    <div class="flex items-center">
                                        <svg class="w-6 h-6 text-red-500 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/></svg>
                                        <div>
                                            <p class="text-sm font-medium text-gray-700 dark:text-gray-200" x-text="file.name"></p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400" x-text="formatSize(file.size)"></p>
                                        </div>
                                    </div>
                                    <button type="button" @click="removePdf(index)" class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300">
                                        Remove
                                    </button>
                                </div>
                            </template>
                        </div>
                         <input type="file" name="orcamentos[]" multiple x-ref="hiddenValues" class="hidden">
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-8">
                    <div class="mr-auto self-center">
                        <span class="text-gray-700 dark:text-gray-300 font-bold">Total estimado: <span class="text-lg text-green-600 dark:text-green-400" x-text="formatCurrency(analysis.totalGlobal)"></span></span>
                    </div>
                    <a href="{{ route('dods.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 text-sm font-medium">Cancelar</a>
                    <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 text-sm font-bold shadow-sm uppercase tracking-wider flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Salvar Alterações e Enviar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('dodForm', () => ({
        dodId: {{ $dod->id }},
        objeto: '{{ $dod->objeto }}',
        justificativa: `{{ $dod->justificativa }}`,
        saveStatus: '',
        items: [],
        pdfFiles: [],
        
        init() {
            @if($dod->items->count() > 0)
                // Carregar itens existentes
                this.items = [
                    @foreach($dod->items as $item)
                    {
                        descricao: '{{ $item->descricao }}',
                        quantidade: {{ $item->quantidade }},
                        justificativa_precos: '{{ $item->justificativa_precos }}',
                        precos: [
                            @php 
                                $precos = $item->pesquisaPrecos; 
                                $slots = max(3, $precos->count());
                            @endphp
                            @for($i = 0; $i < $slots; $i++)
                                { 
                                    cnpj: '{{ $precos[$i]->cnpj ?? "" }}', 
                                    nome: '{{ $precos[$i]->nome_fornecedor ?? "" }}', 
                                    preco: '{{ $precos[$i]->preco_unitario ?? "" }}', 
                                    loading: false 
                                },
                            @endfor
                        ]
                    },
                    @endforeach
                ];
            @else
                this.addItem();
            @endif
        },

        addItem() {
            this.items.push({
                descricao: '',
                quantidade: 1,
                justificativa_precos: '',
                precos: [
                    { cnpj: '', nome: '', preco: '', loading: false },
                    { cnpj: '', nome: '', preco: '', loading: false },
                    { cnpj: '', nome: '', preco: '', loading: false }
                ]
            });
        },

        removeItem(index) {
            if (this.items.length > 1) {
                this.items.splice(index, 1);
                this.autosave();
            }
        },
        
        addPreco(itemIndex) {
            this.items[itemIndex].precos.push({ cnpj: '', nome: '', preco: '', loading: false });
        },

        removePreco(itemIndex, precoIndex) {
            if (this.items[itemIndex].precos.length > 1) {
                this.items[itemIndex].precos.splice(precoIndex, 1);
            }
        },

        countValidPrecos(index) {
            return this.items[index].precos.filter(p => p.preco && p.preco > 0).length;
        },

        get analysis() {
             let totalGlobal = 0;
             let totalItems = 0;
             let suppliers = {};

             this.items.forEach(item => {
                 let validPrices = item.precos.filter(p => p.preco && p.preco > 0);
                 if (validPrices.length > 0) {
                     let prices = validPrices.map(p => parseFloat(p.preco));
                     let min = Math.min(...prices);
                     item.menorPreco = min;
                     item.precosValid = validPrices;
                     totalGlobal += (min * item.quantidade);
                     totalItems++;
                     
                     validPrices.forEach(p => {
                         if (!suppliers[p.nome]) suppliers[p.nome] = { name: p.nome, total: 0, winningItems: 0 };
                         if (parseFloat(p.preco) == min) suppliers[p.nome].winningItems++;
                         suppliers[p.nome].total += (parseFloat(p.preco) * item.quantidade);
                     });
                 } else {
                     item.menorPreco = 0;
                     item.precosValid = [];
                 }
             });
             
             // Convert suppliers obj to array
             let suppliersRanking = Object.values(suppliers).sort((a,b) => b.winningItems - a.winningItems);

             return {
                 totalGlobal,
                 totalItems,
                 totalSuppliers: Object.keys(suppliers).length,
                 suppliersRanking
             };
        },

        formatCurrency(value) {
            return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(value);
        },
        
        formatSize(bytes) {
             if (bytes === 0) return '0 B';
             const k = 1024;
             const sizes = ['B', 'KB', 'MB', 'GB'];
             const i = Math.floor(Math.log(bytes) / Math.log(k));
             return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        },

        async autosave() {
            this.saveStatus = 'Salvando...';
            try {
                const response = await fetch('{{ route('dods.autosave') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        dod_id: this.dodId,
                        objeto: this.objeto,
                        justificativa: this.justificativa,
                        items: this.items
                    })
                });
                
                if (response.ok) {
                    const data = await response.json();
                    this.saveStatus = 'Salvo ' + new Date().toLocaleTimeString();
                    if (!this.dodId && data.dod_id) this.dodId = data.dod_id;
                } else {
                    this.saveStatus = 'Erro ao salvar';
                }
            } catch (error) {
                this.saveStatus = 'Erro de conexão';
            }
        },

        mascaraCNPJ(event, itemIndex, precoIndex) {
            let x = event.target.value.replace(/\D/g, '').match(/(\d{0,2})(\d{0,3})(\d{0,3})(\d{0,4})(\d{0,2})/);
            event.target.value = !x[2] ? x[1] : x[1] + '.' + x[2] + '.' + x[3] + '/' + x[4] + (x[5] ? '-' + x[5] : '');
            this.items[itemIndex].precos[precoIndex].cnpj = event.target.value;
            
            if (event.target.value.length === 18) {
               this.buscarDadosCNPJ(itemIndex, precoIndex);
            }
        },

        async buscarDadosCNPJ(itemIndex, precoIndex) {
            let cnpj = this.items[itemIndex].precos[precoIndex].cnpj.replace(/\D/g, '');
            if (cnpj.length !== 14) return;

            this.items[itemIndex].precos[precoIndex].loading = true;

            try {
                // Using a public API for demo purposes, or internal if available
                const response = await fetch(`https://publica.cnpj.ws/cnpj/${cnpj}`);
                if (response.ok) {
                    const data = await response.json();
                    this.items[itemIndex].precos[precoIndex].nome = data.razao_social;
                }
            } catch (e) {
                console.error("Erro CNPJ", e);
            } finally {
                this.items[itemIndex].precos[precoIndex].loading = false;
            }
        },
        
        addPdf() {
             const input = this.$refs.pdfInput;
             if (input.files && input.files[0]) {
                 this.pdfFiles.push(input.files[0]);
                 this.updateFileInput();
                 input.value = ''; // Reset
             }
        },

        removePdf(index) {
            this.pdfFiles.splice(index, 1);
            this.updateFileInput();
        },

        updateFileInput() {
             // We need to simulate a FileList for the hidden input
             // Standard FileList is read-only, so we use DataTransfer
             const dataTransfer = new DataTransfer();
             this.pdfFiles.forEach(file => {
                 dataTransfer.items.add(file);
             });
             this.$refs.hiddenValues.files = dataTransfer.files;
        },

        submitForm() {
             // Logic to force form submit
             document.getElementById('formDod').submit();
        }
    }));
});
</script>
@endsection
