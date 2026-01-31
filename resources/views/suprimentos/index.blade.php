@extends('layouts.app')

@section('content')
<div class="w-full" x-data="suprimentosIndex()">
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6">
        <h3 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-4 md:mb-0">
            @if(in_array(Auth::user()->role, ['conformidade', 'ordenador', 'admin', 'gestor']))
                Gestão de Suprimentos - Todos os Usuários
            @else
                Gestão de Carteira - Meus Suprimentos
            @endif
        </h3>
        @if(Auth::user()->role === 'suprido' || Auth::user()->role === 'admin')
        <a href="{{ route('suprimentos.createSuprimento') }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 focus:outline-none focus:border-green-700 focus:ring focus:ring-green-200 active:bg-green-600 disabled:opacity-25 transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Solicitar Novo Suprimento
        </a>
        @endif
    </div>

    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <h5 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                @if(in_array(Auth::user()->role, ['conformidade', 'ordenador', 'admin', 'gestor']))
                    Todos os Suprimentos ({{ $suprimentos->count() }})
                @else
                    Meus Suprimentos ({{ $suprimentos->count() }})
                @endif
            </h5>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">ID</th>
                            @if(in_array(Auth::user()->role, ['conformidade', 'ordenador', 'admin', 'gestor']))
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Suprido</th>
                            @endif
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Processo</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Período de Aplicação</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Prazo Prestação</th>
                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider w-24">Processo</th>
                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status Workflow</th>
                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Carteira</th>
                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($suprimentos as $s)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('suprimentos.show', $s) }}" class="inline-flex items-center px-3 py-1 bg-blue-50 text-blue-700 dark:bg-blue-900/50 dark:text-blue-200 rounded-md hover:bg-blue-100 transition-colors" title="Ver detalhes">
                                    <span class="font-bold mr-1">#{{ $s->identificacao }}</span>
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                </a>
                            </td>
                            @if(in_array(Auth::user()->role, ['conformidade', 'ordenador', 'admin', 'gestor']))
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                {{ $s->user->name ?? '—' }}
                            </td>
                            @endif
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                @if($s->processo_mae)
                                    <span class="font-mono bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded">{{ $s->processo_mae }}</span>
                                @else
                                    <span class="text-gray-400 italic">Pendente</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                {{ $s->data_inicio ? \Carbon\Carbon::parse($s->data_inicio)->format('d/m/Y') : '-' }} → 
                                {{ $s->data_fim ? \Carbon\Carbon::parse($s->data_fim)->format('d/m/Y') : '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                @if($s->prazo_prestacao)
                                    <strong>{{ \Carbon\Carbon::parse($s->prazo_prestacao)->format('d/m/Y') }}</strong>
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                @if($s->processo_mae)
                                    <button type="button" @click="openEditProcessoModal({{ json_encode([
                                        'id' => $s->getRouteKey(),
                                        'processo' => $s->processo_mae,
                                        'inicio' => optional($s->data_inicio)->toDateString(),
                                        'fim' => optional($s->data_fim)->toDateString(),
                                        'prestacao' => optional($s->prazo_prestacao)->toDateString()
                                    ]) }})" class="text-gray-600 hover:text-blue-600 dark:text-gray-400 dark:hover:text-blue-400 transition-colors" title="Editar informações do processo">
                                        <svg class="h-5 w-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                @else
                                    <button type="button" @click="openEditProcessoModal({{ json_encode([
                                        'id' => $s->getRouteKey(),
                                        'processo' => '',
                                        'inicio' => optional($s->data_inicio)->toDateString(),
                                        'fim' => optional($s->data_fim)->toDateString(),
                                        'prestacao' => optional($s->prazo_prestacao)->toDateString()
                                    ]) }})" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 transition-colors" title="Informar dados do processo">
                                        <svg class="h-5 w-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </button>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                @php
                                    $statusColors = [
                                        'novo' => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                                        'analise' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                                        'aprovado' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                        'rejeitado' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                                    ];
                                    $statusClass = $statusColors[$s->status] ?? $statusColors['novo'];
                                @endphp
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClass }}">
                                    {{ ucfirst(str_replace('_', ' ', $s->status ?? 'novo')) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <a href="{{ route('suprimentos.saldos', $s) }}" class="text-green-600 hover:text-green-900 dark:text-green-400 dark:hover:text-green-300 transition-colors inline-block" title="Gerenciar saldos e naturezas">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="flex justify-center items-center space-x-3">
                                    <button type="button" @click="openEditSolicitacaoModal({{ json_encode(array_merge($s->toArray(), ['id' => $s->getRouteKey()])) }})" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 transition-colors" title="Editar dados da solicitação">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <a href="{{ route('suprimentos.pdfSolicitacao', $s) }}" target="_blank" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 transition-colors" title="Gerar PDF de solicitação">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal: Editar Processo -->
    <div x-cloak x-show="showProcessModal" class="fixed z-20 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="showProcessModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" @click="showProcessModal = false"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="showProcessModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <form :action="'/suprimentos/' + processData.id + '/processo'" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100" id="modal-title">
                                    Informações do Processo
                                </h3>
                                <div class="mt-4 space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Número do Processo (SIPAC)</label>
                                        <input type="text" name="processo_mae" x-model="processData.processo" class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md" placeholder="23422.XXXXXX/20XX-XX">
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Data Início</label>
                                            <input type="date" name="data_inicio" x-model="processData.inicio" class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Data Fim</label>
                                            <input type="date" name="data_fim" x-model="processData.fim" class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Prazo para Prestação de Contas</label>
                                        <input type="date" name="prazo_prestacao" x-model="processData.prestacao" class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                            Salvar
                        </button>
                        <button type="button" @click="showProcessModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-gray-800 text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal: Editar Solicitação -->
    <div x-cloak x-show="showSolicitacaoModal" class="fixed z-20 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
             <div x-show="showSolicitacaoModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" @click="showSolicitacaoModal = false"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="showSolicitacaoModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                <form :action="'/suprimentos/' + solicitacaoData.id + '/update-solicitacao'" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 px-4 py-3 sm:px-6">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100">
                             Editar Dados da Solicitação - Versão <span x-text="solicitacaoData.versao_solicitacao"></span>
                        </h3>
                    </div>

                    <div class="px-4 py-5 sm:p-6 space-y-6 max-h-[70vh] overflow-y-auto">
                        <!-- Proponente e Suprido lado a lado em telas grandes -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <!-- Proponente -->
                            <div class="bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg border border-gray-200 dark:border-gray-600">
                                <h4 class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-3">Dados do Proponente</h4>
                                <div class="space-y-3">
                                    <div>
                                        <label class="block text-xs font-medium text-gray-500 dark:text-gray-400">Nome</label>
                                        <input type="text" name="proponente_nome" x-model="solicitacaoData.proponente_nome" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md" required>
                                    </div>
                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-xs font-medium text-gray-500 dark:text-gray-400">CPF</label>
                                            <input type="text" name="proponente_cpf" x-model="solicitacaoData.proponente_cpf" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-500 dark:text-gray-400">SIAPE</label>
                                            <input type="text" name="proponente_siape" x-model="solicitacaoData.proponente_siape" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-500 dark:text-gray-400">Cargo</label>
                                        <input type="text" name="proponente_cargo" x-model="solicitacaoData.proponente_cargo" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md" required>
                                    </div>
                                    <div class="grid grid-cols-3 gap-2">
                                        <div class="col-span-2">
                                            <label class="block text-xs font-medium text-gray-500 dark:text-gray-400">Setor</label>
                                            <input type="text" name="proponente_setor" x-model="solicitacaoData.proponente_setor" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-500 dark:text-gray-400">Ramal</label>
                                            <input type="text" name="proponente_ramal" x-model="solicitacaoData.proponente_ramal" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Suprido -->
                            <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg border border-blue-200 dark:border-blue-800">
                                <h4 class="text-xs font-bold text-blue-500 dark:text-blue-400 uppercase tracking-wide mb-3">Dados do Suprido</h4>
                                <div class="space-y-3">
                                    <div>
                                        <label class="block text-xs font-medium text-gray-500 dark:text-gray-400">Nome</label>
                                        <input type="text" name="suprido_nome" x-model="solicitacaoData.suprido_nome" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md" required>
                                    </div>
                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-xs font-medium text-gray-500 dark:text-gray-400">CPF</label>
                                            <input type="text" name="suprido_cpf" x-model="solicitacaoData.suprido_cpf" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-500 dark:text-gray-400">SIAPE</label>
                                            <input type="text" name="suprido_siape" x-model="solicitacaoData.suprido_siape" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-500 dark:text-gray-400">Cargo</label>
                                        <input type="text" name="suprido_cargo" x-model="solicitacaoData.suprido_cargo" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md" required>
                                    </div>
                                     <div class="grid grid-cols-3 gap-2">
                                        <div class="col-span-2">
                                            <label class="block text-xs font-medium text-gray-500 dark:text-gray-400">Setor</label>
                                            <input type="text" name="suprido_setor" x-model="solicitacaoData.suprido_setor" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-500 dark:text-gray-400">Ramal</label>
                                            <input type="text" name="suprido_ramal" x-model="solicitacaoData.suprido_ramal" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Prazos -->
                        <div class="bg-yellow-50 dark:bg-yellow-900/20 p-4 rounded-lg border border-yellow-200 dark:border-yellow-800">
                            <h4 class="text-xs font-bold text-yellow-600 dark:text-yellow-400 uppercase tracking-wide mb-3">Prazo e Justificativa</h4>
                            <div class="space-y-4">
                                <div class="flex gap-6">
                                    <div class="flex items-center">
                                         <input id="edit_prazo_60" name="prazo_dias" value="60" type="radio" x-model="solicitacaoData.prazo_dias" class="focus:ring-yellow-500 h-4 w-4 text-yellow-600 border-gray-300 dark:border-gray-600 dark:bg-gray-700">
                                         <label for="edit_prazo_60" class="ml-2 block text-sm font-medium text-gray-700 dark:text-gray-300">60 dias</label>
                                    </div>
                                    <div class="flex items-center">
                                         <input id="edit_prazo_90" name="prazo_dias" value="90" type="radio" x-model="solicitacaoData.prazo_dias" class="focus:ring-yellow-500 h-4 w-4 text-yellow-600 border-gray-300 dark:border-gray-600 dark:bg-gray-700">
                                         <label for="edit_prazo_90" class="ml-2 block text-sm font-medium text-gray-700 dark:text-gray-300">90 dias</label>
                                    </div>
                                </div>
                                <div x-show="solicitacaoData.prazo_dias == 90">
                                    <label class="block text-xs font-medium text-gray-500 dark:text-gray-400">Justificativa para 90 dias</label>
                                    <textarea name="justificativa_prazo" x-model="solicitacaoData.justificativa_prazo" rows="2" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Info extra -->
                        <div class="text-sm text-gray-500 dark:text-gray-400 italic">
                            <i class="bi bi-info-circle mr-1"></i>
                            Observação: A edição desses dados não altera os valores nem as naturezas da despesa. Para isso, utilize outras funções do sistema.
                        </div>
                    </div>

                    <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                         <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                            Atualizar Solicitação
                        </button>
                        <button type="button" @click="showSolicitacaoModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-gray-800 text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('suprimentosIndex', () => ({
            showProcessModal: false,
            showSolicitacaoModal: false,
            
            processData: {
                id: null,
                processo: '',
                inicio: '',
                fim: '',
                prestacao: ''
            },
            
            solicitacaoData: {
                id: null,
                versao_solicitacao: 1,
                proponente_nome: '',
                proponente_cpf: '',
                proponente_siape: '',
                proponente_cargo: '',
                proponente_setor: '',
                proponente_ramal: '',
                suprido_nome: '',
                suprido_cpf: '',
                suprido_siape: '',
                suprido_cargo: '',
                suprido_setor: '',
                suprido_ramal: '',
                prazo_dias: 60,
                justificativa_prazo: ''
            },

            openEditProcessoModal(data) {
                this.processData = data;
                this.showProcessModal = true;
            },

            openEditSolicitacaoModal(data) {
                // Populate the object properly from the passed data
                this.solicitacaoData = {
                    id: data.id,
                    versao_solicitacao: data.versao_solicitacao || 1,
                    proponente_nome: data.proponente_nome || '',
                    proponente_cpf: data.proponente_cpf || '',
                    proponente_siape: data.proponente_siape || '',
                    proponente_cargo: data.proponente_cargo || '',
                    proponente_setor: data.proponente_setor || '',
                    proponente_ramal: data.proponente_ramal || '',
                    suprido_nome: data.suprido_nome || '',
                    suprido_cpf: data.suprido_cpf || '',
                    suprido_siape: data.suprido_siape || '',
                    suprido_cargo: data.suprido_cargo || '',
                    suprido_setor: data.suprido_setor || '',
                    suprido_ramal: data.suprido_ramal || '',
                    prazo_dias: data.prazo_dias || 60,
                    justificativa_prazo: data.justificativa_prazo || ''
                };
                
                this.showSolicitacaoModal = true;
            }
        }));
    });
</script>
@endsection
