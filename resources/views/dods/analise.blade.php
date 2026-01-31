@extends('layouts.app')

@section('content')
<div class="w-full mx-auto" x-data="analiseForm()">
    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700">
        <div class="px-6 py-4 border-b border-cyan-500 bg-cyan-700 text-white font-bold text-lg">
            Análise Técnica (DICOM) - DOD #{{ $dod->id }}
        </div>
        <div class="p-6">
            @if($errors->any())
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">Ops! Encontramos alguns problemas:</strong>
                    <ul class="mt-1 list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mb-6 bg-blue-50 dark:bg-blue-900/20 border-l-4 border-blue-500 p-4">
                <p class="font-bold text-blue-700 dark:text-blue-300">Objeto:</p>
                <p class="text-sm text-blue-900 dark:text-blue-100 mt-1">{{ $dod->objeto }}</p>
            </div>

            <form action="{{ route('dods.updateAnalise', $dod) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Inputs ocultos vinculados à seleção real da tabela abaixo --}}
                <input type="hidden" name="suprido_id" :value="selectedSupridoId">
                <input type="hidden" name="suprimento_id" :value="selectedSuprimentoId">

                <h6 class="font-bold text-cyan-600 dark:text-cyan-400 mb-3 text-lg border-b pb-2">Revisão e Classificação dos Itens</h6>
                <div class="overflow-x-auto border border-gray-200 dark:border-gray-700 rounded-lg mb-6">
                    <table class="min-w-full text-sm text-left align-middle">
                        <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium uppercase tracking-wider">
                            <tr>
                                <th class="px-3 py-2 min-w-[200px]">Descrição</th>
                                <th class="px-3 py-2 w-24">Tipo Cat.</th>
                                <th class="px-3 py-2 w-32">Cód. Catálogo</th>
                                <th class="px-3 py-2 w-20">Qtd</th>
                                <th class="px-3 py-2 min-w-[200px]">Classificação</th>
                                <th class="px-3 py-2 w-24">Subelem.</th>
                                <th class="px-3 py-2 min-w-[150px]">Descrição Subelem.</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($dod->items as $index => $item)
                            <tr x-data="itemRow({{ $item->id }}, {{ $item->quantidade }}, {{ $item->valor_unitario_estimado }}, '{{ $item->codigo_contabil }}', '{{ $item->subelemento ?? '' }}', '{{ $item->subelemento_descricao ?? '' }}', '{{ $item->tipo_pdm_pds ?? '' }}', '{{ $item->codigo_pdm_pds ?? '' }}')">
                                <td class="px-3 py-2">
                                    <input type="text" name="itens[{{ $item->id }}][descricao]" class="w-full text-xs rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-cyan-500 focus:ring focus:ring-cyan-500 focus:ring-opacity-50" value="{{ old('itens.'.$item->id.'.descricao', $item->descricao) }}" required>
                                    <input type="hidden" name="itens[{{ $item->id }}][valor_unitario_estimado]" x-model.number="valorUnitario">
                                </td>
                                <td class="px-3 py-2">
                                    <select name="itens[{{ $item->id }}][tipo_pdm_pds]" x-model="tipoPdmPds" class="w-full text-xs rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-cyan-500 focus:ring focus:ring-cyan-500 focus:ring-opacity-50">
                                        <option value="">Sel.</option>
                                        <option value="PDM">PDM</option>
                                        <option value="PDS">PDS</option>
                                    </select>
                                </td>
                                <td class="px-3 py-2">
                                    <input type="text" name="itens[{{ $item->id }}][codigo_pdm_pds]" x-model="codigoPdmPds" class="w-full text-xs rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-cyan-500 focus:ring focus:ring-cyan-500 focus:ring-opacity-50" placeholder="Código">
                                </td>
                                <td class="px-3 py-2">
                                    <input type="number" name="itens[{{ $item->id }}][quantidade]" x-model.number="quantidade" min="1" required class="w-full text-xs rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-cyan-500 focus:ring focus:ring-cyan-500 focus:ring-opacity-50">
                                </td>
                                <td class="px-3 py-2">
                                    <select name="itens[{{ $item->id }}][codigo_contabil]" x-model="codigoContabil" class="w-full text-xs rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-cyan-500 focus:ring focus:ring-cyan-500 focus:ring-opacity-50" required>
                                        <option value="">Selecione...</option>
                                        @foreach($naturezas as $nat)
                                            <option value="{{ $nat->codigo }}" {{ old('itens.'.$item->id.'.codigo_contabil', $item->codigo_contabil) == $nat->codigo ? 'selected' : '' }}>
                                                {{ $nat->codigo }} - {{ Str::limit($nat->descricao, 30) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-3 py-2">
                                    <input type="text" name="itens[{{ $item->id }}][subelemento]" x-model="subelemento" @blur="fetchSubelemento()" class="w-full text-xs rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-cyan-500 focus:ring focus:ring-cyan-500 focus:ring-opacity-50" placeholder="01-99" maxlength="2">
                                </td>
                                <td class="px-3 py-2">
                                    <input type="text" name="itens[{{ $item->id }}][subelemento_descricao]" x-model="subelementoDescricao" readonly class="w-full text-xs rounded-md border-gray-200 bg-gray-50 text-gray-500 dark:border-gray-600 dark:bg-gray-600 dark:text-gray-300 shadow-sm cursor-not-allowed">
                                    <input type="hidden" name="itens[{{ $item->id }}][subelemento_descricao]" x-model="subelementoDescricao">
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <h6 class="font-bold text-cyan-600 dark:text-cyan-400 mb-3 text-lg border-b pb-2">Seleção de Cotação - Dossiê de Compra</h6>
                <div class="mb-6 space-y-6">
                    @foreach($dod->items as $item)
                        <div class="bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg border border-gray-200 dark:border-gray-700">
                            <h5 class="text-sm font-bold text-gray-800 dark:text-gray-200 mb-3">Item #{{ $item->numero_item }}: {{ $item->descricao }} (Qtd: {{ $item->quantidade }})</h5>
                            
                            @if($item->pesquisaPrecos->count() > 0)
                                <div class="overflow-x-auto">
                                    <table class="min-w-full text-xs">
                                        <thead class="bg-gray-100 dark:bg-gray-600">
                                            <tr>
                                                <th class="px-2 py-1 text-center w-10">Escolher</th>
                                                <th class="px-2 py-1 text-left">Fornecedor</th>
                                                <th class="px-2 py-1 text-left">CNPJ</th>
                                                <th class="px-2 py-1 text-right">Preço Unit.</th>
                                                <th class="px-2 py-1 text-right">Total Item</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200 dark:divide-gray-600">
                                            @foreach($item->pesquisaPrecos->sortBy('preco_unitario') as $preco)
                                                <tr class="hover:bg-blue-50 dark:hover:bg-blue-900/20 cursor-pointer" @click="$refs['radio_{{ $preco->id }}'].click()">
                                                    <td class="px-2 py-2 text-center">
                                                        <input type="radio" 
                                                               id="radio_{{ $preco->id }}"
                                                               x-ref="radio_{{ $preco->id }}"
                                                               name="itens[{{ $item->id }}][pesquisa_preco_selecionada_id]" 
                                                               value="{{ $preco->id }}"
                                                               {{ (old('itens.'.$item->id.'.pesquisa_preco_selecionada_id', $item->pesquisa_preco_selecionada_id) == $preco->id || ($loop->first && !$item->pesquisa_preco_selecionada_id)) ? 'checked' : '' }}
                                                               class="text-cyan-600 focus:ring-cyan-500 border-gray-300">
                                                    </td>
                                                    <td class="px-2 py-2">{{ $preco->nome_fornecedor }}</td>
                                                    <td class="px-2 py-2">{{ $preco->cnpj_fornecedor }}</td>
                                                    <td class="px-2 py-2 text-right">R$ {{ number_format($preco->preco_unitario, 2, ',', '.') }}</td>
                                                    <td class="px-2 py-2 text-right">R$ {{ number_format($preco->preco_unitario * $item->quantidade, 2, ',', '.') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-sm text-red-500 italic">Sem cotações para este item.</p>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="mb-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 items-end bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg border border-gray-200 dark:border-gray-700">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Vincular Suprido (Executor):</label>
                        <select x-model="tempSupridoId" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-cyan-500 focus:ring focus:ring-cyan-500 focus:ring-opacity-50">
                            <option value="">Selecione...</option>
                            @foreach($supridos as $suprido)
                                <option value="{{ $suprido->id }}">
                                    {{ $suprido->name }} - {{ $suprido->lotacao }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Escolher Suprimento:</label>
                        <select x-model="tempSuprimentoId" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-cyan-500 focus:ring focus:ring-cyan-500 focus:ring-opacity-50" :disabled="!tempSupridoId">
                            <option value="">Selecione...</option>
                            <template x-for="sup in availableSuprimentos" :key="sup.id">
                                <option :value="sup.id" x-text="'#' + sup.id + ' - ' + (sup.processo_mae || 'S/P')"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <button type="button" @click="addSelection()" :disabled="!tempSuprimentoId" class="w-full lg:w-auto px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed text-sm font-medium flex items-center justify-center" title="Adicionar Suprimento">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        </button>
                    </div>
                </div>

                {{-- Área de visualização do suprimento selecionado --}}
                <div x-show="selectedSuprimentoId" class="mb-6 p-4 bg-cyan-50 dark:bg-cyan-900/30 border border-cyan-200 dark:border-cyan-700 rounded-lg flex justify-between items-center" style="display: none;">
                    <div>
                        <h5 class="text-sm font-bold text-cyan-800 dark:text-cyan-200" x-text="'Suprimento Vinculado #' + selectedSuprimentoId"></h5>
                        <p class="text-xs text-cyan-600 dark:text-cyan-400 mt-1" x-text="selectedDescription"></p>
                    </div>
                    <button type="button" @click="removeSelection()" class="text-red-500 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300 text-sm font-medium flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        Remover
                    </button>
                </div>

                <div class="flex flex-wrap justify-end gap-3 mt-6">
                    <a href="{{ route('dods.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 text-sm font-medium">Cancelar</a>
                    
                    @can('returnToDemandante', $dod)
                        <button type="button" @click="openReturnModal = true" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 text-sm font-medium">
                            Retornar para Demandante
                        </button>
                    @endcan

                    <button type="submit" name="acao" value="rascunho" formnovalidate class="px-4 py-2 border border-cyan-600 text-cyan-600 dark:text-cyan-400 dark:border-cyan-400 rounded-md hover:bg-cyan-50 dark:hover:bg-cyan-900 text-sm font-medium flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                        Salvar rascunho
                    </button>
                    <button type="submit" name="acao" value="encaminhar" class="px-4 py-2 bg-cyan-600 text-white rounded-md hover:bg-cyan-700 text-sm font-medium flex items-center" onclick="return confirm('Deseja encaminhar este DOD ao suprido?')">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Salvar e encaminhar
                    </button>
                </div>
            </form>

            {{-- Modal Retornar --}}
            <div x-show="openReturnModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <div x-show="openReturnModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="openReturnModal = false" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"></div>
                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                    <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                        <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                    <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100" id="modal-title">
                                        Retornar para Demandante
                                    </h3>
                                    <div class="mt-2">
                                        <p class="text-sm text-gray-500 dark:text-gray-400">
                                            Informe o motivo do retorno para que o demandante possa corrigir.
                                        </p>
                                        <textarea id="return_observacao" class="mt-2 w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-red-500 focus:ring focus:ring-red-500 focus:ring-opacity-50" rows="3" required></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button type="button" @click="$el.closest('form').submit()" onclick="document.getElementById('formReturn').submit()" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                                Confirmar Retorno
                            </button>
                            <button type="button" @click="openReturnModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-gray-800 text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                Cancelar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- Hidden Form for Return Action --}}
            <form id="formReturn" action="{{ route('dods.returnToDemandante', $dod) }}" method="POST" class="hidden">
                @csrf
                <input type="hidden" name="observacao" id="observacao_hidden">
            </form>
            <script>
                document.getElementById('return_observacao').addEventListener('input', function() {
                    document.getElementById('observacao_hidden').value = this.value;
                });
            </script>

        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        // Pass PHP data to JS
        const supridosData = @json($supridos);
        // Valores iniciais vindos do servidor
        const initSupridoId = '{{ $dod->suprimento->user_id ?? '' }}';
        const initSuprimentoId = '{{ $dod->suprimento_id ?? '' }}';

        Alpine.data('analiseForm', () => ({
            supridos: supridosData,
            
            // Variáveis de controle dos selects (temporárias)
            tempSupridoId: '',
            tempSuprimentoId: '',
            availableSuprimentos: [],

            // Variáveis de estado persistente (reais)
            selectedSupridoId: initSupridoId,
            selectedSuprimentoId: initSuprimentoId,
            selectedDescription: '',

            openReturnModal: false,

            init() {
                // Monitora mudanças no select de Suprido para carregar os suprimentos disponíveis
                this.$watch('tempSupridoId', val => this.updateAvailableSuprimentos(val));

                // Se já houver um suprimento salvo (vindo do PHP), vamos "reconstruir" a descrição
                if (this.selectedSupridoId && this.selectedSuprimentoId) {
                    this.hydrateSelection(this.selectedSupridoId, this.selectedSuprimentoId);
                }
            },

            updateAvailableSuprimentos(userId) {
                const suprido = this.supridos.find(s => s.id == userId);
                this.availableSuprimentos = suprido ? suprido.suprimentos : [];
                this.tempSuprimentoId = ''; // Reseta seleção do segundo select
            },

            addSelection() {
                if (!this.tempSuprimentoId || !this.tempSupridoId) return;

                const suprido = this.supridos.find(s => s.id == this.tempSupridoId);
                const suprimento = this.availableSuprimentos.find(s => s.id == this.tempSuprimentoId);

                if (suprido && suprimento) {
                    this.selectedSupridoId = this.tempSupridoId;
                    this.selectedSuprimentoId = this.tempSuprimentoId;
                    this.selectedDescription = `${suprido.name} - Processo: ${suprimento.processo_mae || 'S/P'} (${this.formatDate(suprimento.data_inicio)} - ${this.formatDate(suprimento.data_fim)})`;
                    
                    // Limpa os selects para visualmente indicar que foi "adicionado"
                    this.tempSupridoId = '';
                    this.tempSuprimentoId = '';
                }
            },

            removeSelection() {
                this.selectedSupridoId = '';
                this.selectedSuprimentoId = '';
                this.selectedDescription = '';
            },

            hydrateSelection(userId, suprimentoId) {
                const suprido = this.supridos.find(s => s.id == userId);
                if (suprido) {
                    const suprimento = suprido.suprimentos.find(s => s.id == suprimentoId);
                    if (suprimento) {
                        this.selectedDescription = `${suprido.name} - Processo: ${suprimento.processo_mae || 'S/P'} (${this.formatDate(suprimento.data_inicio)} - ${this.formatDate(suprimento.data_fim)})`;
                    }
                }
            },

            formatDate(dateString) {
                if (!dateString) return '';
                // Ajuste simples de fuso horário/data
                const [year, month, day] = dateString.split('-');
                return `${day}/${month}/${year}`;
            }
        }));


        Alpine.data('itemRow', (id, initialQtd, initialVal, initialCod, initialSub, initialSubDesc, initialTipo, initialCodPdm) => ({
            quantidade: initialQtd,
            valorUnitario: initialVal,
            codigoContabil: initialCod,
            subelemento: initialSub,
            subelementoDescricao: initialSubDesc,
            tipoPdmPds: initialTipo,
            codigoPdmPds: initialCodPdm,

            init() {
                // Values initialized from constructor
            },

            async fetchSubelemento() {
                if (this.subelemento && this.subelemento.length === 2 && this.codigoContabil) {
                    const elemento = this.codigoContabil.replace(/\D/g, '').substring(0, 6);
                    try {
                        const response = await fetch(`/api/subelemento-descricao?elemento=${elemento}&subelemento=${this.subelemento}`);
                        const data = await response.json();
                        if (data.descricao) {
                            this.subelementoDescricao = data.descricao;
                        } else {
                            this.subelementoDescricao = '';
                            alert(`Subelemento ${this.subelemento} não encontrado.`);
                        }
                    } catch (e) {
                        console.error(e);
                        this.subelementoDescricao = '';
                    }
                } else {
                    this.subelementoDescricao = '';
                }
            },
            
            formatCurrency(value) {
                return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(value);
            }
        }));
    });
</script>
@endsection
