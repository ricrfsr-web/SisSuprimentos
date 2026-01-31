@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" x-data="compraForm()">
    <div class="bg-white dark:bg-gray-800 border-t-4 border-blue-500 shadow rounded-lg overflow-hidden mb-8">
        <div class="px-6 py-4 bg-blue-50 dark:bg-blue-900/20 border-b border-blue-100 dark:border-blue-800 flex justify-between items-center">
            <h5 class="text-lg font-bold text-blue-800 dark:text-blue-100">Registrar Notas Fiscais - DOD #{{ $dod->id }}</h5>
        </div>
        <div class="p-6">
            
            @foreach($dod->items as $itemIndex => $item)
            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm mb-6 overflow-hidden">
                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 flex flex-col md:flex-row justify-between items-start md:items-center space-y-4 md:space-y-0">
                    <div>
                        <strong class="text-gray-900 dark:text-gray-100">Item {{ $itemIndex + 1 }}:</strong> <span class="text-gray-700 dark:text-gray-300">{{ $item->descricao }}</span>
                        @if($item->codigo_contabil)
                            <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                {{ \App\Models\NaturezaDespesa::formatarCodigo($item->codigo_contabil) }}@if($item->subelemento).{{ $item->subelemento }}@endif
                            </span>
                        @else
                            <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-600 dark:text-gray-200">
                                Não classificado
                            </span>
                        @endif
                    </div>
                    <div class="flex flex-wrap gap-2 text-xs font-medium">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-gray-200 text-gray-800 dark:bg-gray-600 dark:text-gray-200">
                            Qtd Total: {{ $item->quantidade }}
                        </span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                            Comprado: {{ $item->quantidade_comprada }}
                        </span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full {{ $item->quantidade_restante > 0 ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' : 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' }}">
                            Restante: {{ $item->quantidade_restante }}
                        </span>
                    </div>
                </div>
                <div class="p-6">
                    
                    @if($item->compras->count() > 0)
                    <h6 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-3 uppercase tracking-wider">Notas Fiscais Registradas</h6>
                    <div class="overflow-x-auto border border-gray-200 dark:border-gray-600 rounded-lg mb-4">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-600">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">NF</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Data</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Fornecedor</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Qtd</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Valor Orçado</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Valor Pago</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Diferença</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Ações</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-600">
                                @foreach($item->compras as $compra)
                                @php
                                    $valorOrcado = $item->valor_unitario_estimado * $compra->quantidade_comprada;
                                    $valorPago = $compra->valor_real;
                                    $diferenca = $valorPago - $valorOrcado;
                                    $compraJson = json_encode([
                                        'id' => $compra->id,
                                        'item_id' => $item->id,
                                        'quantidade' => $compra->quantidade_comprada,
                                        'valor' => $compra->valor_real,
                                        'nf' => $compra->nf_numero,
                                        'data' => $compra->data_compra->format('Y-m-d'),
                                        'cnpj' => $compra->fornecedor_cnpj,
                                        'nome' => $compra->fornecedor_nome
                                    ]);
                                @endphp
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">{{ $compra->nf_numero }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $compra->data_compra->format('d/m/Y') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $compra->fornecedor_nome }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ $compra->fornecedor_cnpj }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-900 dark:text-gray-100">{{ $compra->quantidade_comprada }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-500 dark:text-gray-400">R$ {{ number_format($valorOrcado, 2, ',', '.') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium text-gray-900 dark:text-gray-100">R$ {{ number_format($valorPago, 2, ',', '.') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <span class="inline-flex px-2 py-1 text-xs font-bold leading-none rounded-full {{ $diferenca > 0 ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' : ($diferenca < 0 ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-600 dark:text-gray-200') }}">
                                            {{ $diferenca > 0 ? '+' : '' }}R$ {{ number_format($diferenca, 2, ',', '.') }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                        <button @click="openEditModal({{ $compraJson }})" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-300 mr-3 transition-colors">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                        </button>
                                        <button @click="deleteCompra({{ $compra->id }})" class="text-red-600 dark:text-red-400 hover:text-red-900 dark:hover:text-red-300 transition-colors">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif

                    @if($item->quantidade_restante > 0)
                    <button @click="openCreateModal({{ $item->id }}, {{ $item->quantidade_restante }})" type="button" class="inline-flex items-center px-4 py-2 border border-green-500 shadow-sm text-sm font-medium rounded-md text-green-700 bg-white hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 dark:bg-gray-800 dark:text-green-400 dark:hover:bg-gray-700 transition">
                        <svg class="h-5 w-5 mr-2 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Adicionar Nota Fiscal
                    </button>
                    @else
                    <div class="rounded-md bg-green-50 dark:bg-green-900/20 p-4 border border-green-200 dark:border-green-800">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-green-800 dark:text-green-200">
                                    Item totalmente comprado!
                                </p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach

            <div class="flex flex-col md:flex-row justify-between items-center gap-4 mt-8">
                <a href="{{ route('dods.index') }}" class="w-full md:w-auto inline-flex justify-center items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500 focus:outline-none focus:border-gray-700 focus:ring focus:ring-gray-200 active:bg-gray-600 disabled:opacity-25 transition">
                    Voltar
                </a>
                
                @if($dod->items->every(fn($i) => $i->totalmente_comprado))
                <form action="{{ route('dods.finalizarCompras', $dod) }}" method="POST" class="w-full md:w-auto">
                    @csrf
                    <button type="submit" class="w-full md:w-auto inline-flex justify-center items-center px-6 py-3 bg-green-600 border border-transparent rounded-md font-bold text-sm text-white uppercase tracking-widest hover:bg-green-500 focus:outline-none focus:border-green-700 focus:ring focus:ring-green-200 active:bg-green-600 disabled:opacity-25 transition shadow-lg">
                        <svg class="h-5 w-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        Finalizar e Marcar como Comprado
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal for Create/Edit -->
    <div x-show="showModal" class="fixed z-20 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" x-cloak>
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" @click="closeModal()"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                <form :action="formAction" method="POST" enctype="multipart/form-data">
                    @csrf
                    <template x-if="isEdit">
                        <input type="hidden" name="_method" value="PUT">
                    </template>
                    <input type="hidden" name="dod_item_id" :value="currentItemId">

                    <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100" id="modal-title" x-text="modalTitle"></h3>
                                
                                <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="col-span-1">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Número da NF *</label>
                                        <input type="text" name="nf_numero" x-model="formData.nf_numero" class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md" required>
                                    </div>
                                    <div class="col-span-1">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Data da Compra *</label>
                                        <input type="date" name="data_compra" x-model="formData.data_compra" class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md" required>
                                    </div>
                                    <div class="col-span-1">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">CNPJ Fornecedor *</label>
                                        <input type="text" name="fornecedor_cnpj" x-model="formData.fornecedor_cnpj" placeholder="00.000.000/0000-00" class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md" required>
                                    </div>
                                    <div class="col-span-1">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Razão Social *</label>
                                        <input type="text" name="fornecedor_nome" x-model="formData.fornecedor_nome" class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md" required>
                                    </div>
                                    <div class="col-span-1">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Quantidade Comprada *</label>
                                        <input type="number" name="quantidade_comprada" x-model="formData.quantidade_comprada" min="1" :max="currentQtdMax" class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md" required>
                                        <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Máximo disponível: <span x-text="currentQtdMax"></span></div>
                                    </div>
                                    <div class="col-span-1">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Valor Total da NF *</label>
                                        <div class="mt-1 relative rounded-md shadow-sm">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <span class="text-gray-500 sm:text-sm">R$</span>
                                            </div>
                                            <input type="number" name="valor_real" x-model="formData.valor_real" step="0.01" min="0.01" class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md" required>
                                        </div>
                                    </div>
                                    <div class="col-span-1 md:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Anexar NF (PDF)</label>
                                        <input type="file" name="nf_arquivo" accept=".pdf" class="mt-1 block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-blue-900 dark:file:text-blue-200 cursor-pointer">
                                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Opcional - Tamanho máximo: 5MB</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                            Salvar
                        </button>
                        <button type="button" @click="closeModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-gray-800 text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Hidden Delete Form -->
    <form x-ref="deleteForm" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('compraForm', () => ({
            showModal: false,
            isEdit: false,
            modalTitle: '',
            formAction: '',
            currentItemId: '',
            currentQtdMax: 0,
            
            formData: {
                nf_numero: '',
                data_compra: '',
                fornecedor_cnpj: '',
                fornecedor_nome: '',
                quantidade_comprada: '',
                valor_real: ''
            },
            
            openCreateModal(itemId, qtdRestante) {
                this.isEdit = false;
                this.modalTitle = 'Adicionar Nota Fiscal';
                this.formAction = '{{ route("dods.storeCompra", $dod) }}';
                this.currentItemId = itemId;
                this.currentQtdMax = qtdRestante;
                
                // Reset form data
                this.formData = {
                    nf_numero: '',
                    data_compra: '',
                    fornecedor_cnpj: '',
                    fornecedor_nome: '',
                    quantidade_comprada: '',
                    valor_real: ''
                };
                
                this.showModal = true;
            },
            
            openEditModal(compra) {
                this.isEdit = true;
                this.modalTitle = 'Editar Nota Fiscal';
                this.formAction = `/compras/${compra.id}`;
                this.currentItemId = compra.item_id;
                this.currentQtdMax = compra.quantidade; // In edit, we show current amount + remaining as reference, but logic is handled backend or simply simplified here for display
                // Note: accurate max quantity logic for edit is complex client side without extra data.
                // Assuming buying same amount or less is allowed, logic can be improved if user changes amount. 
                // For simplified UX, we will show "current" as info or rely on backend validation.
                this.currentQtdMax = compra.quantidade; 
                
                this.formData = {
                    nf_numero: compra.nf,
                    data_compra: compra.data,
                    fornecedor_cnpj: compra.cnpj,
                    fornecedor_nome: compra.nome,
                    quantidade_comprada: compra.quantidade,
                    valor_real: compra.valor
                };
                
                this.showModal = true;
            },
            
            closeModal() {
                this.showModal = false;
            },
            
            deleteCompra(id) {
                if (!confirm('Tem certeza que deseja excluir esta nota fiscal?')) return;
                
                const form = this.$refs.deleteForm;
                form.action = `/compras/${id}`;
                form.submit();
            }
        }));
    });
</script>
@endsection
