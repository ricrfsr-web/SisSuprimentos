@extends('layouts.app')

@section('content')
@php
    $statusColors = [
        'rascunho' => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
        'novo' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300',
        'em_analise' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
        'aprovado_setor' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-300',
        'rejeitado_setor' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300',
        'aguardando_suprido' => 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-300',
        'aprovado_ordenador' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
        'rejeitado_ordenador' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300',
        'comprado' => 'bg-teal-100 text-teal-800 dark:bg-teal-900 dark:text-teal-300',
        'finalizado' => 'bg-gray-800 text-white dark:bg-gray-600',
    ];
@endphp

<div class="mb-6 flex flex-wrap gap-2 items-center justify-between">
    <div class="flex gap-2">
        <a href="{{ route('dods.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500 focus:bg-gray-500 active:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Voltar
        </a>
        
        @if($dod->items->first() && $dod->items->first()->pesquisaPrecos->count() > 0)
            <a href="{{ route('dods.analisePrecos', $dod) }}" class="inline-flex items-center px-4 py-2 bg-cyan-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-cyan-500 focus:bg-cyan-500 active:bg-cyan-700 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
                Ver Análise de Preços
            </a>
        {{-- @endif removido para corrigir erro de sintaxe --}}
    </div>
</div>

<div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700">
    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center bg-gray-50 dark:bg-gray-700">
        <h5 class="text-lg font-medium text-gray-900 dark:text-gray-100">DOD #{{ $dod->identificacao }}</h5>
        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $statusColors[str_replace(' ', '_', strtolower($dod->status))] ?? 'bg-gray-100 text-gray-800' }}">
            {{ ucfirst(str_replace('_', ' ', $dod->status)) }}
        </span>
    </div>
    <div class="p-6">
        {{-- Informações Gerais --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-6">
            <div>
                <h6 class="text-sm font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider mb-3">Informações do Pedido</h6>
                <table class="w-full text-sm text-left">
                    <tr class="border-b border-gray-100 dark:border-gray-700">
                        <td class="py-2 text-gray-500 dark:text-gray-400 font-medium w-36">Data/Hora:</td>
                        <td class="py-2 text-gray-900 dark:text-gray-100">{{ $dod->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr class="border-b border-gray-100 dark:border-gray-700">
                        <td class="py-2 text-gray-500 dark:text-gray-400 font-medium">Solicitante:</td>
                        <td class="py-2 text-gray-900 dark:text-gray-100">{{ optional($dod->user)->name ?? 'Usuário Desconhecido' }}</td>
                    </tr>
                    <tr class="border-b border-gray-100 dark:border-gray-700">
                        <td class="py-2 text-gray-500 dark:text-gray-400 font-medium">Setor:</td>
                        <td class="py-2 text-gray-900 dark:text-gray-100">{{ optional($dod->user)->lotacao ?? '—' }}</td>
                    </tr>
                </table>
            </div>
            <div>
                <h6 class="text-sm font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider mb-3">Suprimento Vinculado</h6>
                <table class="w-full text-sm text-left">
                    <tr class="border-b border-gray-100 dark:border-gray-700">
                        <td class="py-2 text-gray-500 dark:text-gray-400 font-medium w-36">ID:</td>
                        <td class="py-2 text-gray-900 dark:text-gray-100">
                            @if($dod->suprimento)
                                <a href="{{ route('suprimentos.show', $dod->suprimento) }}" class="text-blue-600 dark:text-blue-400 hover:underline">#{{ $dod->suprimento->id }}</a>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                    <tr class="border-b border-gray-100 dark:border-gray-700">
                        <td class="py-2 text-gray-500 dark:text-gray-400 font-medium">Suprido:</td>
                        <td class="py-2 text-gray-900 dark:text-gray-100">{{ $dod->suprimento->user->name ?? '—' }}</td>
                    </tr>
                    <tr class="border-b border-gray-100 dark:border-gray-700">
                        <td class="py-2 text-gray-500 dark:text-gray-400 font-medium">Processo:</td>
                        <td class="py-2 text-gray-900 dark:text-gray-100">{{ $dod->suprimento->processo_mae ?? '—' }}</td>
                    </tr>
                    <tr class="border-b border-gray-100 dark:border-gray-700">
                        <td class="py-2 text-gray-500 dark:text-gray-400 font-medium">Período:</td>
                        <td class="py-2 text-gray-900 dark:text-gray-100">
                            @if($dod->suprimento && $dod->suprimento->data_inicio)
                                {{ \Carbon\Carbon::parse($dod->suprimento->data_inicio)->format('d/m/Y') }} 
                                até 
                                {{ $dod->suprimento->data_fim ? \Carbon\Carbon::parse($dod->suprimento->data_fim)->format('d/m/Y') : '—' }}
                            @else
                                — até —
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Objeto --}}
        @if($dod->objeto)
        <div class="mb-4">
            <h6 class="text-sm font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider mb-2">Objeto:</h6>
            <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm">
                {{ $dod->objeto }}
            </div>
        </div>
        @endif

        {{-- Justificativa --}}
        <div class="mb-6">
            <h6 class="text-sm font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider mb-2">Justificativa:</h6>
            <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm">
                {{ $dod->justificativa }}
            </div>
        </div>

        {{-- Seção de Orçamentos --}}
        <div x-data="{ 
            openOrcamentoModal: false, 
            openOrcamentoCModal: false 
        }">
            <h6 class="text-sm font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider mb-3">Orçamentos:</h6>
            <div class="p-4 rounded-lg bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 mb-6">
                @php
                    $podeEditarOrcamento = Auth::id() === $dod->user_id && !in_array($dod->status, ['aprovado_ordenador', 'comprado']);
                    $podeRemoverOrcamento = Auth::id() === $dod->user_id && !in_array($dod->status, ['aguardando_suprido', 'aprovado_ordenador', 'comprado']);
                    $podeAdicionarCorrigido = Auth::id() === $dod->user_id && in_array($dod->status, ['aguardando_suprido', 'aprovado_ordenador']);
                @endphp

                <div class="mb-4">
                    <strong class="text-gray-900 dark:text-gray-100 text-sm">Orçamento Inicial:</strong>
                    @if($dod->orcamento_pdf)
                        <div class="flex flex-wrap items-center gap-2 mt-2">
                            <a href="{{ asset('storage/' . $dod->orcamento_pdf) }}" target="_blank" class="inline-flex items-center px-3 py-1.5 bg-white dark:bg-gray-800 border border-blue-500 rounded text-blue-600 dark:text-blue-400 text-sm hover:bg-blue-50 dark:hover:bg-gray-900 transition">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                Visualizar PDF
                            </a>
                            @if($podeEditarOrcamento)
                                <button type="button" @click="openOrcamentoModal = true" class="inline-flex items-center px-3 py-1.5 bg-yellow-500 border border-transparent rounded text-white text-sm hover:bg-yellow-600 focus:outline-none transition">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    Alterar
                                </button>
                            @endif
                            @if($podeRemoverOrcamento)
                                <form action="{{ route('dods.removeOrcamento', $dod) }}" method="POST" class="inline-block" onsubmit="return confirm('Tem certeza que deseja remover o orçamento?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-600 border border-transparent rounded text-white text-sm hover:bg-red-700 focus:outline-none transition">
                                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        Remover
                                    </button>
                                </form>
                            @endif
                        </div>
                    @else
                        <p class="text-gray-500 dark:text-gray-400 mb-2 text-sm">Nenhum orçamento enviado</p>
                        @if($podeEditarOrcamento)
                            <button type="button" @click="openOrcamentoModal = true" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 focus:outline-none transition">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                Enviar Orçamento
                            </button>
                        @endif
                    @endif
                </div>

                @if($podeAdicionarCorrigido || $dod->orcamento_corrigido_pdf)
                    <div class="mb-2">
                        <strong class="text-gray-900 dark:text-gray-100 text-sm">Orçamento Corrigido:</strong>
                        @if($dod->orcamento_corrigido_pdf)
                            <div class="flex flex-wrap items-center gap-2 mt-2">
                                <a href="{{ asset('storage/' . $dod->orcamento_corrigido_pdf) }}" target="_blank" class="inline-flex items-center px-3 py-1.5 bg-white dark:bg-gray-800 border border-green-500 rounded text-green-600 dark:text-green-400 text-sm hover:bg-green-50 dark:hover:bg-gray-900 transition">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                    Visualizar PDF Corrigido
                                </a>
                                @if($podeAdicionarCorrigido)
                                    <button type="button" @click="openOrcamentoCModal = true" class="inline-flex items-center px-3 py-1.5 bg-yellow-500 border border-transparent rounded text-white text-sm hover:bg-yellow-600 focus:outline-none transition">
                                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                        Alterar
                                    </button>
                                @endif
                            </div>
                        @else
                            @if($podeAdicionarCorrigido)
                                <p class="text-gray-500 dark:text-gray-400 mb-2 text-sm">Nenhum orçamento corrigido enviado</p>
                                <button type="button" @click="openOrcamentoCModal = true" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 focus:outline-none transition">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                    Enviar Orçamento Corrigido
                                </button>
                            @endif
                        @endif
                    </div>
                @endif
            </div>

            {{-- Modals for Orçamento --}}
            {{-- Modal for Upload/Edit Orçamento --}}
            <div x-show="openOrcamentoModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <div x-show="openOrcamentoModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="openOrcamentoModal = false"></div>
                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                    <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                        <form action="{{ route('dods.uploadOrcamento', $dod) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                <div class="sm:flex sm:items-start">
                                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                        <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100" id="modal-title">
                                            {{ $dod->orcamento_pdf ? 'Alterar' : 'Enviar' }} Orçamento
                                        </h3>
                                        <div class="mt-4">
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Arquivo PDF do Orçamento</label>
                                            <input type="file" name="orcamento_pdf" class="mt-1 block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" accept=".pdf" required>
                                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Tamanho máximo: 10MB</p>
                                        </div>
                                        @if($dod->orcamento_pdf)
                                            <div class="mt-4 p-3 bg-blue-50 dark:bg-blue-900 rounded text-blue-800 dark:text-blue-200 text-sm">
                                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                O arquivo atual será substituído.
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                                    {{ $dod->orcamento_pdf ? 'Alterar' : 'Enviar' }}
                                </button>
                                <button type="button" @click="openOrcamentoModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-gray-800 text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                    Cancelar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Modal for Upload/Edit Orçamento Corrigido --}}
            <div x-show="openOrcamentoCModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <div x-show="openOrcamentoCModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="openOrcamentoCModal = false"></div>
                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                    <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                        <form action="{{ route('dods.uploadOrcamentoCorrigido', $dod) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                <div class="sm:flex sm:items-start">
                                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                        <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100" id="modal-title">
                                            {{ $dod->orcamento_corrigido_pdf ? 'Alterar' : 'Enviar' }} Orçamento Corrigido
                                        </h3>
                                        <div class="mt-4 bg-yellow-50 dark:bg-yellow-900 border-l-4 border-yellow-400 p-4 mb-4">
                                            <div class="flex">
                                                <div class="flex-shrink-0">
                                                    <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                                                </div>
                                                <div class="ml-3">
                                                    <p class="text-sm text-yellow-700 dark:text-yellow-200">
                                                        Este orçamento corrigido será enviado após o aceite do suprido.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-4">
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Arquivo PDF do Orçamento Corrigido</label>
                                            <input type="file" name="orcamento_corrigido_pdf" class="mt-1 block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100" accept=".pdf" required>
                                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Tamanho máximo: 10MB</p>
                                        </div>
                                        @if($dod->orcamento_corrigido_pdf)
                                            <div class="mt-4 p-3 bg-blue-50 dark:bg-blue-900 rounded text-blue-800 dark:text-blue-200 text-sm">
                                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                O arquivo atual será substituído.
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                                    {{ $dod->orcamento_corrigido_pdf ? 'Alterar' : 'Enviar' }}
                                </button>
                                <button type="button" @click="openOrcamentoCModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-gray-800 text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                    Cancelar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        @php
            $custoMinimo = 0;
            $custoMaximo = 0;
            foreach($dod->items as $item) {
                $validPrecos = $item->pesquisaPrecos->filter(fn($p) => $p->preco_unitario > 0);
                if($validPrecos->isNotEmpty()) {
                    $min = $validPrecos->min('preco_unitario');
                    $max = $validPrecos->max('preco_unitario');
                    $custoMinimo += ($item->quantidade * $min);
                    $custoMaximo += ($item->quantidade * $max);
                }
            }
            $custoLimite = 50000;
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6 mt-8">
            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 text-center border border-gray-100 dark:border-gray-600 w-full">
                <h6 class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-1">Menor Custo Estimado</h6>
                <h4 class="text-xl font-bold text-green-600 dark:text-green-400">R$ {{ number_format($custoMinimo, 2, ',', '.') }}</h4>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 text-center border border-gray-100 dark:border-gray-600 w-full">
                <h6 class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-1">Maior Custo Estimado</h6>
                <h4 class="text-xl font-bold text-red-600 dark:text-red-400">R$ {{ number_format($custoMaximo, 2, ',', '.') }}</h4>
            </div>
            @php
                $valorTotalPagoGeral = $dod->items->sum(function($item) {
                    return $item->compras->sum(function($c) {
                        return ($c->valor_real ?? 0) * ($c->quantidade_comprada ?? 1);
                    });
                });
            @endphp
            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 text-center border border-gray-100 dark:border-gray-600 w-full">
                <h6 class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-1">Valor Total Pago</h6>
                <h4 class="text-xl font-bold text-cyan-700 dark:text-cyan-400">R$ {{ number_format($valorTotalPagoGeral, 2, ',', '.') }}</h4>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 text-center border border-gray-100 dark:border-gray-600 w-full">
                <h6 class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-1">Custo Estimado Limite</h6>
                <h4 class="text-xl font-bold {{ $custoMinimo > $custoLimite ? 'text-red-600' : 'text-blue-600 dark:text-blue-400' }}">R$ {{ number_format($custoLimite, 2, ',', '.') }}</h4>
            </div>
        </div>

        <h6 class="text-sm font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider mb-3 mt-8">Itens Solicitados:</h6>
        <div class="overflow-x-auto relative shadow-md sm:rounded-lg mb-6 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">Item</th>
                        <th scope="col" class="px-6 py-3">Descrição</th>
                        <th scope="col" class="px-6 py-3">Classificação</th>
                        <th scope="col" class="px-6 py-3">Qtd</th>
                        <th scope="col" class="px-6 py-3">Vl. Min. Estimado</th>
                        <th scope="col" class="px-6 py-3">Vl. Máx. Estimado</th>
                        <th scope="col" class="px-6 py-3">Vl. Total Pago</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dod->items as $item)
                    @php
                        $validPrecos = $item->pesquisaPrecos->filter(fn($p) => $p->preco_unitario > 0);
                        $minUnit = $validPrecos->min('preco_unitario') ?? 0;
                        $maxUnit = $validPrecos->max('preco_unitario') ?? 0;
                        $minTotal = $minUnit * $item->quantidade;
                        $maxTotal = $maxUnit * $item->quantidade;
                        $valorTotalPago = $item->compras->sum(function($c) { return ($c->valor_real ?? 0) * ($c->quantidade_comprada ?? 1); });
                        $todasAtestadas = $item->compras->count() > 0 && $item->compras->every(fn($c) => $c->atestado);
                    @endphp
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600" x-data="{ openPrecos: false }">
                        <td class="px-6 py-4 font-bold text-gray-900 dark:text-gray-100">
                            {{ $item->numero_item ?? $loop->iteration }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-medium text-gray-900 dark:text-white">{{ $item->descricao }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @if($item->codigo_contabil)
                                <span class="bg-gray-100 text-gray-800 text-xs font-semibold px-2.5 py-0.5 rounded dark:bg-gray-700 dark:text-gray-300">
                                    {{ $item->codigo_contabil }}@if($item->subelemento).{{ $item->subelemento }}@endif
                                </span>
                            @else
                                <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-red-900 dark:text-red-300">Não classificado</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">{{ $item->quantidade }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-green-600 dark:text-green-400 font-medium">R$ {{ number_format($minTotal, 2, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-red-600 dark:text-red-400 font-medium">R$ {{ number_format($maxTotal, 2, ',', '.') }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    R$ {{ number_format($valorTotalPago, 2, ',', '.') }}
                                                </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($item->compras->count() > 0)
                                R$ {{ number_format($valorTotalPago, 2, ',', '.') }}
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($item->compras->count() == 0)
                                <span class="bg-orange-100 text-orange-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-orange-900 dark:text-orange-300">Não Comprado</span>
                            @elseif($item->quantidade_comprada < $item->quantidade)
                                <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-yellow-900 dark:text-yellow-300">Parcial ({{ $item->quantidade_comprada }}/{{ $item->quantidade }})</span>
                            @elseif($todasAtestadas)
                                <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-green-900 dark:text-green-300">Atestado</span>
                            @else
                                <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-blue-900 dark:text-blue-300">Aguardando Ateste</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        </div>

        {{-- Card Valor Total Pago --}}
        @php
            $valorTotalPagoGeral = $dod->items->sum(function($item) {
                return $item->compras->sum(function($c) {
                    return ($c->valor_real ?? 0) * ($c->quantidade_comprada ?? 1);
                });
            });
        @endphp
        {{-- Removido bloco fora de contexto --}}
        <div class="mt-8 mb-8">
            <div class="flex items-center justify-between mb-3">
                <h6 class="text-sm font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider flex items-center">
                    <svg class="h-5 w-5 mr-1 text-cyan-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    Dossiê de Compra (Cotações Homologadas)
                </h6>
                <a href="{{ route('dods.pdfAnalisePrecos', $dod) }}" target="_blank" class="inline-flex items-center px-3 py-1.5 bg-cyan-600 border border-transparent rounded-md font-medium text-xs text-white uppercase tracking-widest hover:bg-cyan-700 focus:outline-none focus:border-cyan-700 focus:ring focus:ring-cyan-200 active:bg-cyan-600 transition">
                   <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                   Imprimir Dossiê
                </a>
            </div>
            
            <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg border border-gray-200 dark:border-gray-700">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Item</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Descrição</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Qtd</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Fornecedor Escolhido</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Preço Escolhido</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Total</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($dod->items as $item)
                        @if($item->precoSelecionado)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">#{{ $item->numero_item }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">{{ $item->descricao }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">{{ $item->quantidade }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">
                                <strong>{{ $item->precoSelecionado->nome_fornecedor }}</strong>
                                <br><span class="text-xs text-gray-500">{{ $item->precoSelecionado->cnpj_fornecedor }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100 text-right">
                                R$ {{ number_format($item->precoSelecionado->preco_unitario, 2, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-sm font-bold text-gray-900 dark:text-gray-100 text-right">
                                R$ {{ number_format($item->precoSelecionado->preco_unitario * $item->quantidade, 2, ',', '.') }}
                            </td>
                        </tr>
                        @endif
                        @endforeach
                        {{-- Total geral do dossiê --}}
                        <tr class="bg-gray-50 dark:bg-gray-700">
                            <td colspan="5" class="px-6 py-4 text-right font-bold text-gray-900 dark:text-gray-100">Total do Dossiê:</td>
                            <td class="px-6 py-4 text-right font-bold text-green-600 dark:text-green-400 text-lg">
                                R$ {{ number_format($dod->items->sum(fn($i) => ($i->precoSelecionado->preco_unitario ?? 0) * $i->quantidade), 2, ',', '.') }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <h6 class="text-sm font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider mb-3 mt-8">Compras Registradas</h6>
        @php
            $bloqueadoPorPrestacao = false;
            if (isset($dod->suprimento) && $dod->suprimento) {
                $bloqueadoPorPrestacao = \App\Models\PrestacaoContas::where('suprimento_id', $dod->suprimento->id)
                    ->where('status', '!=', 'rascunho')
                    ->exists();
            }
            $compras = collect();
            foreach($dod->items as $it) {
                $compras = $compras->concat($it->compras);
            }
        @endphp

        @if($compras->isEmpty())
            <div class="p-4 mb-4 text-sm text-gray-700 bg-gray-100 rounded-lg dark:bg-gray-700 dark:text-gray-300" role="alert">
                Nenhuma nota registrada para este DOD.
            </div>
        @else
            <div class="overflow-x-auto relative shadow-md sm:rounded-lg mb-6 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800">
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="px-6 py-3">Item</th>
                            <th scope="col" class="px-6 py-3">Descrição</th>
                            <th scope="col" class="px-6 py-3">NF</th>
                            <th scope="col" class="px-6 py-3">Fornecedor</th>
                            <th scope="col" class="px-6 py-3">Data</th>
                            <th scope="col" class="px-6 py-3">Valor</th>
                            <th scope="col" class="px-6 py-3">Atestado</th>
                            <th scope="col" class="px-6 py-3">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($compras as $c)
                            {{-- Each row has its own reactive state for the edit modal --}}
                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600" x-data="{ openEditCompra: false, openAtestar: false }">
                                <td class="px-6 py-4">{{ $c->dodItem->numero_item ?? '—' }}</td>
                                <td class="px-6 py-4">{{ $c->dodItem->descricao ?? '—' }}</td>
                                <td class="px-6 py-4">{{ $c->nf_numero }}</td>
                                <td class="px-6 py-4">
                                    {{ $c->fornecedor_nome }}<br>
                                    <span class="text-xs text-gray-400">{{ $c->fornecedor_cnpj }}</span>
                                </td>
                                <td class="px-6 py-4">{{ optional($c->data_compra)->format('d/m/Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">R$ {{ number_format($c->valor_real,2,',','.') }}</td>
                                <td class="px-6 py-4">
                                    @if($c->atestado)
                                        <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-green-900 dark:text-green-300">Atestado</span>
                                    @else
                                        <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-yellow-900 dark:text-yellow-300">Pendente</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @auth
                                        {{-- Suprido pode editar antes do envio da prestação --}}
                                        @if(($current_profile === 'suprido') && $dod->suprimento && $dod->suprimento->user_id == Auth::id() && !$bloqueadoPorPrestacao)
                                            <button type="button" @click="openEditCompra = true" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300 font-medium text-sm">Editar</button>
                                        @endif

                                        {{-- Demandante pode atestar por nota --}}
                                        @if(Auth::id() === $dod->user_id && !$c->atestado)
                                            <button @click="openAtestar = true" class="text-green-600 hover:text-green-900 dark:text-green-400 dark:hover:text-green-300 font-medium text-sm ml-2">Atestar</button>
                                            <!-- Modal de Ateste -->
                                            <div x-show="openAtestar" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40" style="display: none;">
                                                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 w-full max-w-sm relative">
                                                    <button @click="openAtestar = false" class="absolute top-2 right-2 text-gray-400 hover:text-gray-600">
                                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                                    </button>
                                                    <h3 class="text-lg font-semibold mb-2 text-gray-900 dark:text-gray-100">Atestar Recebimento</h3>
                                                    <form action="{{ route('compras.atestar', $c) }}" method="POST">
                                                        @csrf
                                                        <label class="block text-xs mb-1 text-gray-700 dark:text-gray-300">Observação (opcional):</label>
                                                        <input type="text" name="observacao_ateste" class="w-full text-xs rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50 mb-3" placeholder="Observação (opcional)">
                                                        <div class="flex justify-end gap-2">
                                                            <button type="button" @click="openAtestar = false" class="px-3 py-1 bg-gray-300 text-gray-800 rounded hover:bg-gray-400">Cancelar</button>
                                                            <button type="submit" class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700">Atestar</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        @endif
                                    @endauth

                                    {{-- Modal de Edição (Nested inside row's x-data for simplicity, rendered via Portal ideally, but simplified here) --}}
                                    <div x-show="openEditCompra" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto w-full h-full" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                                        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                                            <div x-show="openEditCompra" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="openEditCompra = false"></div>
                                            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                                            
                                            <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full">
                                                <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 border-b dark:border-gray-600 flex justify-between items-center">
                                                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Editar Compra — NF {{ $c->nf_numero }}</h3>
                                                    <button @click="openEditCompra = false" class="text-gray-400 hover:text-gray-500">
                                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                                    </button>
                                                </div>
                                                <form action="{{ route('compras.update', $c) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="p-6">
                                                        <div class="mb-3">
                                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Fornecedor</label>
                                                            <input name="fornecedor_nome" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" value="{{ $c->fornecedor_nome }}">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">CNPJ</label>
                                                            <input name="fornecedor_cnpj" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" value="{{ $c->fornecedor_cnpj }}">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Data da Compra</label>
                                                            <input type="date" name="data_compra" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" value="{{ optional($c->data_compra)->format('Y-m-d') }}">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Valor Real</label>
                                                            <input type="number" step="0.01" name="valor_real" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" value="{{ $c->valor_real }}">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Número NF</label>
                                                            <input name="nf_numero" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" value="{{ $c->nf_numero }}">
                                                        </div>
                                                    </div>
                                                    <div class="px-4 py-3 bg-gray-50 dark:bg-gray-700 flex flex-row-reverse gap-2">
                                                        <button class="inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none sm:text-sm">Salvar</button>
                                                        <button type="button" @click="openEditCompra = false" class="inline-flex justify-center rounded-md border border-gray-300 dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-gray-800 text-base font-medium text-gray-700 dark:text-gray-300 hover:text-gray-500 focus:outline-none sm:text-sm">Cancelar</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <h6 class="text-sm font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider mb-3 mt-8">Histórico de Atividades</h6>
        @include('partials.activity_logs', ['logs' => $logs])
    </div>
</div>
@endsection
