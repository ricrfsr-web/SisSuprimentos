@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white dark:bg-gray-800 border-t-4 border-red-500 shadow rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-red-50 dark:bg-red-900/20 border-b border-red-100 dark:border-red-800 flex justify-between items-center">
            <h5 class="text-lg font-bold text-red-800 dark:text-red-100">Correção de DOD Rejeitado - #{{ $dod->id }}</h5>
        </div>
        <div class="p-6">
            
            <div class="rounded-md bg-yellow-50 dark:bg-yellow-900/30 p-4 mb-6 border-l-4 border-yellow-400">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-yellow-800 dark:text-yellow-200">Motivo da Rejeição (Ordenador)</h3>
                        <div class="mt-2 text-sm text-yellow-700 dark:text-yellow-300">
                            <p>{!! nl2br(e($dod->justificativa)) !!}</p>
                        </div>
                    </div>
                </div>
            </div>

            <form action="{{ route('dods.updateCorrecao', $dod) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Justificativa (Edite se necessário):</label>
                    <textarea name="justificativa" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md" rows="3" required>{{ $dod->justificativa }}</textarea>
                </div>

                <div class="flex items-center mb-4">
                    <h6 class="text-lg font-bold text-blue-600 dark:text-blue-400">Correção dos Itens</h6>
                    <div class="flex-grow border-t border-gray-300 dark:border-gray-600 ml-4"></div>
                </div>
                
                <div class="overflow-x-auto border border-gray-200 dark:border-gray-600 rounded-lg mb-4">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-600">
                        <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-300">
                            <tr>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wider w-[30%]">Descrição</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wider w-[8%]">Qtd</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wider w-[12%]">Vl. Unit. (R$)</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wider w-[15%]">Classificação</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wider w-[8%]">Subelem.</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wider w-[15%]">Descrição Subelem.</th>
                                <th scope="col" class="px-3 py-3 text-right text-xs font-medium uppercase tracking-wider w-[12%]">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-600">
                            @foreach($dod->items as $item)
                            <tr x-data="itemRow({{ json_encode($item) }})" :key="item.id">
                                <td class="px-3 py-2 align-top">
                                    <input type="text" :name="'itens[' + item.id + '][descricao]'" x-model="item.descricao" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-xs border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md" required>
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <input type="number" :name="'itens[' + item.id + '][quantidade]'" x-model.number="item.quantidade" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-xs border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md" min="1" required>
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <input type="number" :name="'itens[' + item.id + '][valor_unitario_estimado]'" x-model.number="item.valor_unitario_estimado" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-xs border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md" step="0.01" required>
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <select :name="'itens[' + item.id + '][codigo_contabil]'" x-model="item.codigo_contabil" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-xs border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md" required>
                                        <option value="">Selecione...</option>
                                        @foreach($naturezas as $nat)
                                            <option value="{{ $nat->codigo }}">
                                                {{ $nat->codigo }} - {{ Str::limit($nat->descricao, 20) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <input type="text" :name="'itens[' + item.id + '][subelemento]'" x-model="item.subelemento" @blur="fetchDescricao" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-xs border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md" placeholder="01" pattern="[0-9]{2}" maxlength="2">
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <input type="text" :name="'itens[' + item.id + '][subelemento_descricao]'" x-model="item.subelemento_descricao" class="shadow-sm bg-gray-100 dark:bg-gray-600 block w-full sm:text-xs border-gray-300 dark:border-gray-500 dark:text-gray-300 rounded-md cursor-not-allowed" placeholder="Gerenciado no sistema" readonly>
                                </td>
                                <td class="px-3 py-2 align-top text-right font-medium text-gray-900 dark:text-gray-100">
                                    <span x-text="formatCurrency(item.quantidade * item.valor_unitario_estimado)"></span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 mb-6 border-l-4 border-blue-500 bg-blue-50 dark:bg-blue-900/20 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-blue-700 dark:text-blue-300">
                                Ao reenviar, o saldo será verificado novamente e o DOD voltará para o Suprido aceitar o novo valor.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <button type="submit" name="acao" value="cancelar" class="w-full sm:w-auto inline-flex justify-center items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500 focus:outline-none focus:border-gray-700 focus:ring focus:ring-gray-200 active:bg-gray-600 disabled:opacity-25 transition">
                        Cancelar Definitivamente
                    </button>
                    
                    <button type="submit" name="acao" value="reenviar" class="w-full sm:w-auto inline-flex justify-center items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 focus:outline-none focus:border-blue-700 focus:ring focus:ring-blue-200 active:bg-blue-600 disabled:opacity-25 transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                        Salvar Correções e Reenviar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('itemRow', (initialItem) => ({
            item: initialItem,
            
            formatCurrency(value) {
                return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(value);
            },

            async fetchDescricao() {
                const subelemento = this.item.subelemento ? this.item.subelemento.trim() : '';
                const codigoContabil = this.item.codigo_contabil;

                if (subelemento && /^[0-9]{2}$/.test(subelemento) && codigoContabil) {
                    try {
                        // Remove non-digits and take first 6 chars for element
                        const elemento = codigoContabil.replace(/\D/g, '').substring(0, 6);
                        
                        const response = await fetch(`/api/subelemento-descricao?elemento=${elemento}&subelemento=${subelemento}`);
                        const data = await response.json();
                        
                        if (data.descricao) {
                            this.item.subelemento_descricao = data.descricao;
                        } else {
                            this.item.subelemento_descricao = '';
                            alert(`Subelemento ${subelemento} não encontrado para o elemento ${elemento}.\nPor favor, cadastre-o no painel de Classificações.`);
                        }
                    } catch (error) {
                        console.error('Erro ao buscar descrição:', error);
                        this.item.subelemento_descricao = '';
                    }
                } else if (!subelemento) {
                    this.item.subelemento_descricao = '';
                }
            }
        }));
    });
</script>
@endsection
