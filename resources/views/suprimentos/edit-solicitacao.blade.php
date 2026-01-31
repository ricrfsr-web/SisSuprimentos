@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" 
     x-data="{ prazoDias: '{{ old('prazo_dias', $suprimento->prazo_dias) }}' }">
    
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 flex items-center">
            <svg class="h-6 w-6 mr-2 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
            Editar Solicitação de Suprimento
        </h2>
        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 mt-2 md:mt-0">
            Versão Atual: {{ $suprimento->versao_solicitacao ?? 1 }}
        </span>
    </div>

    @if($errors->any())
        <div class="mb-6 bg-red-50 dark:bg-red-900/50 border-l-4 border-red-500 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800 dark:text-red-200">
                        Foram encontrados erros no formulário:
                    </h3>
                    <div class="mt-2 text-sm text-red-700 dark:text-red-300">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-yellow-50 dark:bg-yellow-900/30 border-l-4 border-yellow-400 p-4 mb-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-yellow-700 dark:text-yellow-200">
                    <strong>Atenção:</strong> Ao salvar esta edição, será criada uma nova versão da solicitação (Versão {{ ($suprimento->versao_solicitacao ?? 1) + 1 }}).
                </p>
            </div>
        </div>
    </div>

    <form action="{{ route('suprimentos.updateSolicitacao', $suprimento) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg overflow-hidden mb-6">
            
            <div class="p-6 space-y-8">
                
                <!-- Seção Proponente -->
                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6 border border-gray-200 dark:border-gray-600">
                    <h4 class="text-md font-bold text-gray-900 dark:text-gray-100 uppercase mb-4 border-b border-gray-300 dark:border-gray-500 pb-2">Proponente (Pró-reitor ou Equivalente)</h4>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-6">
                        <div class="lg:col-span-6">
                            <label for="proponente_nome" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nome <span class="text-red-500">*</span></label>
                            <input type="text" name="proponente_nome" id="proponente_nome" value="{{ old('proponente_nome', $suprimento->proponente_nome) }}" required
                                class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 rounded-md">
                        </div>
                        <div class="lg:col-span-3">
                            <label for="proponente_cpf" class="block text-sm font-medium text-gray-700 dark:text-gray-300">CPF <span class="text-red-500">*</span></label>
                            <input type="text" name="proponente_cpf" id="proponente_cpf" value="{{ old('proponente_cpf', $suprimento->proponente_cpf) }}" required
                                class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 rounded-md">
                        </div>
                        <div class="lg:col-span-3">
                            <label for="proponente_siape" class="block text-sm font-medium text-gray-700 dark:text-gray-300">SIAPE</label>
                            <input type="text" name="proponente_siape" id="proponente_siape" value="{{ old('proponente_siape', $suprimento->proponente_siape) }}"
                                class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 rounded-md">
                        </div>
                        
                        <div class="lg:col-span-5">
                            <label for="proponente_cargo" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Cargo <span class="text-red-500">*</span></label>
                            <input type="text" name="proponente_cargo" id="proponente_cargo" value="{{ old('proponente_cargo', $suprimento->proponente_cargo) }}" required placeholder="Ex: Pró-Reitor de Planejamento"
                                class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 rounded-md">
                        </div>
                        <div class="lg:col-span-4">
                            <label for="proponente_setor" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Setor <span class="text-red-500">*</span></label>
                            <input type="text" name="proponente_setor" id="proponente_setor" value="{{ old('proponente_setor', $suprimento->proponente_setor) }}" required
                                class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 rounded-md">
                        </div>
                        <div class="lg:col-span-3">
                            <label for="proponente_ramal" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Ramal</label>
                            <input type="text" name="proponente_ramal" id="proponente_ramal" value="{{ old('proponente_ramal', $suprimento->proponente_ramal) }}"
                                class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 rounded-md">
                        </div>
                    </div>
                </div>

                <!-- Seção Suprido -->
                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6 border border-gray-200 dark:border-gray-600">
                    <h4 class="text-md font-bold text-gray-900 dark:text-gray-100 uppercase mb-4 border-b border-gray-300 dark:border-gray-500 pb-2">Suprido</h4>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-6">
                        <div class="lg:col-span-6">
                            <label for="suprido_nome" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nome <span class="text-red-500">*</span></label>
                            <input type="text" name="suprido_nome" id="suprido_nome" value="{{ old('suprido_nome', $suprimento->suprido_nome) }}" required
                                class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 rounded-md">
                        </div>
                        <div class="lg:col-span-3">
                            <label for="suprido_cpf" class="block text-sm font-medium text-gray-700 dark:text-gray-300">CPF <span class="text-red-500">*</span></label>
                            <input type="text" name="suprido_cpf" id="suprido_cpf" value="{{ old('suprido_cpf', $suprimento->suprido_cpf) }}" required
                                class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 rounded-md">
                        </div>
                        <div class="lg:col-span-3">
                            <label for="suprido_siape" class="block text-sm font-medium text-gray-700 dark:text-gray-300">SIAPE</label>
                            <input type="text" name="suprido_siape" id="suprido_siape" value="{{ old('suprido_siape', $suprimento->suprido_siape) }}"
                                class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 rounded-md">
                        </div>
                        
                        <div class="lg:col-span-5">
                            <label for="suprido_cargo" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Cargo <span class="text-red-500">*</span></label>
                            <input type="text" name="suprido_cargo" id="suprido_cargo" value="{{ old('suprido_cargo', $suprimento->suprido_cargo) }}" required placeholder="Ex: Coordenador Administrativo"
                                class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 rounded-md">
                        </div>
                        <div class="lg:col-span-4">
                            <label for="suprido_setor" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Setor <span class="text-red-500">*</span></label>
                            <input type="text" name="suprido_setor" id="suprido_setor" value="{{ old('suprido_setor', $suprimento->suprido_setor) }}" required
                                class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 rounded-md">
                        </div>
                        <div class="lg:col-span-3">
                            <label for="suprido_ramal" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Ramal</label>
                            <input type="text" name="suprido_ramal" id="suprido_ramal" value="{{ old('suprido_ramal', $suprimento->suprido_ramal) }}"
                                class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 rounded-md">
                        </div>
                    </div>
                </div>

                <!-- Valores (somente leitura) -->
                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6 border border-gray-200 dark:border-gray-600">
                    <div class="flex justify-between items-center mb-4 border-b border-gray-300 dark:border-gray-500 pb-2">
                        <h4 class="text-md font-bold text-gray-900 dark:text-gray-100 uppercase">Valores por Classificação Orçamentária</h4>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-200 text-gray-800 dark:bg-gray-600 dark:text-gray-300">
                            Não editável
                        </span>
                    </div>
                    
                    <div class="space-y-4">
                        @foreach($suprimento->saldos as $saldo)
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                {{ \App\Models\ClassificacaoOrcamentaria::formatarCodigo($saldo->natureza_despesa ?? $saldo->natureza_codigo) }} @if(isset($saldo->natureza_nome)) - {{ $saldo->natureza_nome }} @endif
                            </label>
                            <div class="relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">R$</span>
                                </div>
                                <input type="text" disabled value="{{ number_format($saldo->valor_total ?? $saldo->valor_concedido, 2, ',', '.') }}" 
                                    class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-400 rounded-md bg-gray-100 cursor-not-allowed">
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="mt-6 p-4 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-600 flex justify-between items-center">
                        <label class="text-lg font-bold text-gray-900 dark:text-gray-100">Total Solicitado</label>
                        <div class="text-2xl font-bold text-green-600 dark:text-green-400">
                            R$ {{ number_format($suprimento->saldos->sum(fn($s) => $s->valor_total ?? $s->valor_concedido), 2, ',', '.') }}
                        </div>
                    </div>
                </div>

                <!-- Prazos -->
                 <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6 border border-gray-200 dark:border-gray-600">
                    <h4 class="text-md font-bold text-gray-900 dark:text-gray-100 uppercase mb-4 border-b border-gray-300 dark:border-gray-500 pb-2">
                        Prazos (art. 9º, parágrafo único, Resolução nº 4/2024/Consun)
                    </h4>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Prazo de Aplicação <span class="text-red-500">*</span></label>
                            <div class="flex items-center space-x-6">
                                <div class="flex items-center">
                                    <input id="prazo_60" name="prazo_dias" type="radio" value="60" x-model="prazoDias" required
                                           class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300">
                                    <label for="prazo_60" class="ml-3 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                        60 dias
                                    </label>
                                </div>
                                <div class="flex items-center">
                                    <input id="prazo_90" name="prazo_dias" type="radio" value="90" x-model="prazoDias" required
                                           class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300">
                                    <label for="prazo_90" class="ml-3 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                        90 dias (requer justificativa)
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div x-show="prazoDias == '90'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="mt-4">
                            <label for="justificativa_prazo" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Justificativa para prazo de 90 dias <span class="text-red-500">*</span>
                            </label>
                            <div class="mt-1">
                                <textarea id="justificativa_prazo" name="justificativa_prazo" rows="3" :required="prazoDias == '90'"
                                          class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 rounded-md" 
                                          placeholder="Informe o motivo para solicitar prazo de 90 dias">{{ old('justificativa_prazo', $suprimento->justificativa_prazo) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Declaração -->
                <div class="rounded-md bg-blue-50 dark:bg-blue-900/30 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3 flex-1 md:flex md:justify-between">
                            <p class="text-sm text-blue-700 dark:text-blue-300">
                                <span class="font-bold block mb-1">DECLARAÇÃO</span>
                                O Suprido declara estar ciente da legislação aplicável à concessão de suprimento de fundos, em especial aos dispositivos que regulam sua finalidade, prazos de utilização e de prestação de contas.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end space-x-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('suprimentos.index') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-200 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                        Cancelar
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 dark:bg-blue-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 dark:hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition ease-in-out duration-150">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Salvar Alterações
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
