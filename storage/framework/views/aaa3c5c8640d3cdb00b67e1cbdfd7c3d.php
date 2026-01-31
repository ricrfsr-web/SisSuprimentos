<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto" x-data="dodForm()">
    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700 flex justify-between items-center font-bold text-gray-700 dark:text-gray-200 text-lg">
            <span>Novo Documento de Oficialização de Demanda (DOD) - Com Pesquisa de Preços</span>
            <span class="text-xs font-normal text-gray-400 italic" x-text="saveStatus"></span>
        </div>
        
        <div class="p-6">
            <form action="<?php echo e(route('dods.store')); ?>" method="POST" enctype="multipart/form-data" id="formDod" @submit.prevent="submitForm" autocomplete="off">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="dod_id" x-model="dodId">

                <div class="mb-5">
                    <label for="objeto" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Objeto (Descrição do Objeto)</label>
                    <input type="text" @input.debounce.1000ms="autosave()" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" id="objeto" name="objeto" required placeholder="Ex: Aquisição de ferramentas para manutenção de máquinas" x-model="objeto" autocomplete="off">
                </div>

                <div class="mb-6">
                    <label for="justificativa" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Justificativa da demanda e Resultados pretendidos</label>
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
                                        <input type="text" :name="'items['+index+'][descricao]'" x-model="item.descricao" required class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" placeholder="Ex: Notebook Dell Inspiron" autocomplete="off">
                                    </div>
                                    <div class="md:col-span-3">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Quantidade</label>
                                        <input type="number" :name="'items['+index+'][quantidade]'" x-model="item.quantidade" required min="1" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" autocomplete="off">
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
                                                <input type="text" :name="'items['+index+'][precos]['+pIndex+'][cnpj]'" x-model="preco.cnpj" @input="mascaraCNPJ($event, index, pIndex)" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" placeholder="CNPJ" autocomplete="off">
                                            </div>
                                            <div class="md:col-span-5 relative">
                                                <div class="relative rounded-md shadow-sm">
                                                    <input type="text" :name="'items['+index+'][precos]['+pIndex+'][nome_fornecedor]'" x-model="preco.nome" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" placeholder="Nome do Fornecedor" autocomplete="off">
                                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none" x-show="preco.loading">
                                                        <svg class="animate-spin h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                        </svg>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="md:col-span-3">
                                                <input type="number" :name="'items['+index+'][precos]['+pIndex+'][preco]'" x-model.number="preco.preco" step="0.01" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" placeholder="0.00" autocomplete="off">
                                            </div>
                                            <div class="md:col-span-1">
                                                <button type="button" @click="removePreco(index, pIndex)" class="w-full inline-flex justify-center items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500" :disabled="pIndex === 0" :class="{'opacity-50 cursor-not-allowed': pIndex === 0}">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </div>
                                            
                                            
                                            <div class="md:col-span-12 mt-2 p-3 bg-gray-50 dark:bg-gray-700/50 rounded-md border border-gray-100 dark:border-gray-600">
                                                <div class="flex flex-wrap gap-4 text-xs">
                                                    <!-- Compra -->
                                                    <div class="flex items-center gap-2">
                                                        <span class="font-bold text-gray-700 dark:text-gray-300">Compra:</span>
                                                        <label class="inline-flex items-center"><input type="radio" :name="'items['+index+'][precos]['+pIndex+'][tipo_compra]'" value="local" x-model="preco.tipo_compra" class="form-radio h-3 w-3 text-blue-600 dark:bg-gray-700 border-gray-300 dark:border-gray-600"> <span class="ml-1 text-gray-700 dark:text-gray-300">Local</span></label>
                                                        <label class="inline-flex items-center"><input type="radio" :name="'items['+index+'][precos]['+pIndex+'][tipo_compra]'" value="online" x-model="preco.tipo_compra" class="form-radio h-3 w-3 text-blue-600 dark:bg-gray-700 border-gray-300 dark:border-gray-600"> <span class="ml-1 text-gray-700 dark:text-gray-300">On-line</span></label>
                                                    </div>
                                                    <!-- Pagamento -->
                                                    <div class="flex items-center gap-2">
                                                        <span class="font-bold text-gray-700 dark:text-gray-300">Pagamento:</span>
                                                        <label class="inline-flex items-center"><input type="radio" :name="'items['+index+'][precos]['+pIndex+'][forma_pagamento]'" value="cartao" x-model="preco.forma_pagamento" class="form-radio h-3 w-3 text-blue-600 dark:bg-gray-700 border-gray-300 dark:border-gray-600"> <span class="ml-1 text-gray-700 dark:text-gray-300">Cartão</span></label>
                                                        <label class="inline-flex items-center"><input type="radio" :name="'items['+index+'][precos]['+pIndex+'][forma_pagamento]'" value="saque" x-model="preco.forma_pagamento" class="form-radio h-3 w-3 text-blue-600 dark:bg-gray-700 border-gray-300 dark:border-gray-600"> <span class="ml-1 text-gray-700 dark:text-gray-300">Saque</span></label>
                                                    </div>
                                                    <!-- NF -->
                                                    <div class="flex items-center gap-2">
                                                        <span class="font-bold text-gray-700 dark:text-gray-300">Emite NF:</span>
                                                        <label class="inline-flex items-center"><input type="radio" :name="'items['+index+'][precos]['+pIndex+'][emite_nota_fiscal]'" value="sim" x-model="preco.emite_nota_fiscal" class="form-radio h-3 w-3 text-blue-600 dark:bg-gray-700 border-gray-300 dark:border-gray-600"> <span class="ml-1 text-gray-700 dark:text-gray-300">Sim</span></label>
                                                        <label class="inline-flex items-center"><input type="radio" :name="'items['+index+'][precos]['+pIndex+'][emite_nota_fiscal]'" value="nao" x-model="preco.emite_nota_fiscal" class="form-radio h-3 w-3 text-blue-600 dark:bg-gray-700 border-gray-300 dark:border-gray-600"> <span class="ml-1 text-gray-700 dark:text-gray-300">Não</span></label>
                                                    </div>
                                                </div>
                                                
                                                <!-- Conditional Fields -->
                                                <div class="mt-2 space-y-2 text-sm">
                                                    <!-- Sem NF -->
                                                    <div x-show="preco.emite_nota_fiscal === 'nao'" class="p-2 bg-yellow-50 dark:bg-yellow-900/20 rounded border border-yellow-100 dark:border-yellow-800" x-transition>
                                                        <label class="block text-xs font-medium text-yellow-800 dark:text-yellow-200 mb-1">Justificativa para não emissão de NF:</label>
                                                        <textarea :name="'items['+index+'][precos]['+pIndex+'][justificativa_sem_nf]'" x-model="preco.justificativa_sem_nf" rows="2" class="w-full text-xs rounded border-yellow-300 dark:border-yellow-600 dark:bg-gray-800 dark:text-gray-200 focus:border-yellow-500 focus:ring-yellow-500"></textarea>
                                                    </div>

                                                    <!-- Online -->
                                                    <div x-show="preco.tipo_compra === 'online'" class="p-2 bg-blue-50 dark:bg-blue-900/20 rounded border border-blue-100 dark:border-blue-800 flex gap-4 items-center" x-transition>
                                                        <label class="inline-flex items-center"><input type="radio" :name="'items['+index+'][precos]['+pIndex+'][tipo_compra_online_info]'" value="ecommerce" x-model="preco.tipo_compra_online_info" class="form-radio h-3 w-3 text-blue-600 dark:bg-gray-700 border-gray-300 dark:border-gray-600"> <span class="ml-1 text-xs text-blue-800 dark:text-blue-200">E-commerce/Cadastro</span></label>
                                                        <label class="inline-flex items-center"><input type="radio" :name="'items['+index+'][precos]['+pIndex+'][tipo_compra_online_info]'" value="link_pagamento" x-model="preco.tipo_compra_online_info" class="form-radio h-3 w-3 text-blue-600 dark:bg-gray-700 border-gray-300 dark:border-gray-600"> <span class="ml-1 text-xs text-blue-800 dark:text-blue-200">Link de Pagamento</span></label>
                                                    </div>

                                                    <!-- Saque -->
                                                    <div x-show="preco.forma_pagamento === 'saque'" class="p-2 bg-red-50 dark:bg-red-900/20 rounded border border-red-100 dark:border-red-800" x-transition>
                                                        <p class="text-xs text-red-800 dark:text-red-200 mb-2">No caso de pagamento via depósito/boleto, deverá ocorrer o saque em espécie do cartão. Não é possível cotar preços com outro fornecedor devido a:</p>
                                                        <select :name="'items['+index+'][precos]['+pIndex+'][justificativa_saque_motivo]'" x-model="preco.justificativa_saque_motivo" class="w-full text-xs rounded border-red-300 dark:border-red-600 dark:bg-gray-800 dark:text-gray-200 focus:border-red-500 focus:ring-red-500 mb-2">
                                                            <option value="">Selecione...</option>
                                                            <option value="exclusivo">Fornecedor é exclusivo</option>
                                                            <option value="sem_cartao">Não há fornecedores que recebem via cartão para este material/serviço</option>
                                                            <option value="preco_alto">Preço consideravelmente mais alto</option>
                                                        </select>
                                                        <label class="block text-xs font-medium text-red-800 dark:text-red-200 mb-1">Descrever a situação fática:</label>
                                                        <textarea :name="'items['+index+'][precos]['+pIndex+'][justificativa_saque_descricao]'" x-model="preco.justificativa_saque_descricao" rows="2" class="w-full text-xs rounded border-red-300 dark:border-red-600 dark:bg-gray-800 dark:text-gray-200 focus:border-red-500 focus:ring-red-500"></textarea>
                                                    </div>
                                                </div>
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
                                <h6 class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-1">Custo Estimado Mínimo</h6>
                                <h4 class="text-xl font-bold text-green-600 dark:text-green-400" x-text="formatCurrency(analysis.custoMinimo)"></h4>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 text-center border border-gray-100 dark:border-gray-600">
                                <h6 class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-1">Custo Estimado Máximo</h6>
                                <h4 class="text-xl font-bold text-red-600 dark:text-red-400" x-text="formatCurrency(analysis.custoMaximo)"></h4>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 text-center border border-gray-100 dark:border-gray-600">
                                <h6 class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-1">Custo Estimado Limite</h6>
                                <h4 class="text-xl font-bold" :class="analysis.custoMinimo > analysis.custoLimite ? 'text-red-600' : 'text-blue-600 dark:text-blue-400'" x-text="formatCurrency(analysis.custoLimite)"></h4>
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
                                        <th class="px-4 py-2 w-16">Item</th>
                                        <th class="px-4 py-2">Descrição</th>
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
                                                <td class="px-4 py-2 border-r border-gray-100 dark:border-gray-700 text-center font-bold" x-show="idx === 0" :rowspan="item.precosValid.length" x-text="itemIdx + 1"></td>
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
                                        <th class="px-4 py-2 text-left">Fornecedor</th>
                                        <th class="px-4 py-2 text-right">Total</th>
                                        <th class="px-4 py-2 text-center">Itens com Menor Preço</th>
                                    </tr>
                                </thead>
                                <template x-for="supplier in analysis.suppliersRanking" :key="supplier.name">
                                    <tbody x-data="{ expanded: false }" class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                        <tr class="cursor-pointer" @click="expanded = !expanded">
                                            <td class="px-4 py-2 font-medium text-gray-900 dark:text-gray-100 flex items-center">
                                                <svg class="w-4 h-4 mr-2 transform transition-transform duration-200 text-gray-400" :class="expanded ? 'rotate-90' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                                </svg>
                                                <span x-text="supplier.name"></span>
                                            </td>
                                            <td class="px-4 py-2 text-right" x-text="formatCurrency(supplier.total)"></td>
                                            <td class="px-4 py-2 text-center">
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200" x-text="supplier.winningItems"></span>
                                            </td>
                                        </tr>
                                        <tr x-show="expanded" x-transition>
                                            <td colspan="3" class="px-0 py-0">
                                                <div class="px-4 py-3 bg-gray-50 dark:bg-gray-900/50">
                                                    <table class="w-full text-sm">
                                                        <thead class="text-xs text-gray-500 uppercase bg-gray-100 dark:bg-gray-800 border-b dark:border-gray-700">
                                                            <tr>
                                                                <th class="px-2 py-1 text-left w-12">Item</th>
                                                                <th class="px-2 py-1 text-left">Descrição</th>
                                                                <th class="px-2 py-1 text-right w-20">Qtd</th>
                                                                <th class="px-2 py-1 text-right w-24">Unit.</th>
                                                                <th class="px-2 py-1 text-right w-24">Total</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                                            <template x-for="item in supplier.items" :key="item.index">
                                                                <tr :class="{'bg-green-50 dark:bg-green-900/20': item.isWinner}">
                                                                    <td class="px-2 py-1 font-mono text-center font-bold" x-text="item.index"></td>
                                                                    <td class="px-2 py-1">
                                                                        <span x-text="item.descricao"></span>
                                                                        <span x-show="item.isWinner" class="ml-1 text-xs text-green-600 dark:text-green-400 font-bold">(Menor Preço)</span>
                                                                    </td>
                                                                    <td class="px-2 py-1 text-right" x-text="item.quantidade"></td>
                                                                    <td class="px-2 py-1 text-right" x-text="formatCurrency(item.unit)"></td>
                                                                    <td class="px-2 py-1 text-right font-medium" x-text="formatCurrency(item.total)"></td>
                                                                </tr>
                                                            </template>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </template>
                            </table>
                        </div>
                    </div>
                </div>

                
                <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700 mb-8">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700 flex items-center font-bold text-gray-700 dark:text-gray-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        Orçamentos em PDF
                    </div>
                    <div class="p-6">
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Adicione os arquivos PDF dos orçamentos coletados (um arquivo por fornecedor)</p>
                        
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
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            </template>
                        </div>
                        <!-- Hidden input to hold files for form submission? No, file inputs are tricky. We need to reconstruct the DataTransfer object on submit or append to FormData. 
                             Alpine approach: We can use a hidden input inside the form that we manipulate, but file inputs are read-only.
                             Ideally we should use XHR to submit or use a workaround. 
                             Workaround: Create a hidden file input for EACH file or use a DataTransfer object to set the files property of a single input on submit. -->
                         <input type="file" name="orcamentos[]" multiple x-ref="hiddenValues" class="hidden">
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-8">
                    <div class="mr-auto self-center">
                        <span class="text-gray-700 dark:text-gray-300 font-bold">Custo Est. Mínimo: <span class="text-lg text-green-600 dark:text-green-400" x-text="formatCurrency(analysis.custoMinimo)"></span></span>
                    </div>
                    <button type="button" @click="saveAndExit()" class="px-4 py-2 bg-yellow-500 text-white rounded-md hover:bg-yellow-600 text-sm font-medium">Salvar Rascunho</button>
                    <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 text-sm font-bold shadow-sm uppercase tracking-wider flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Formalizar Demanda
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('dodForm', () => ({
        // old input (from validation) has priority -> draft -> defaults
        isSaving: false,
        pendingSave: false,
        autosaveDebounceTimer: null,
        dodId: null,
        objeto: '',
        justificativa: '',
        saveStatus: '',
        items: [],
        pdfFiles: [],

        init() {
            const oldInput = <?php echo json_encode(session()->getOldInput() ?? []); ?>;

            // Initialize basic fields (old input wins)
            this.dodId = oldInput.dod_id ?? <?php echo e(isset($draft) ? $draft->id : 'null'); ?>;
            this.objeto = oldInput.objeto ?? <?php echo json_encode(isset($draft) ? $draft->objeto : ''); ?>;
            this.justificativa = oldInput.justificativa ?? <?php echo json_encode(isset($draft) ? $draft->justificativa : ''); ?>;

            // Initialize items: prefer old input, then draft, otherwise start with one item
            if (oldInput.items) {
                this.items = oldInput.items;
            } else {
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($draft) && $draft->items->count() > 0): ?>
                    this.items = [
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $draft->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        {
                            descricao: <?php echo json_encode($item->descricao); ?>,
                            quantidade: <?php echo e($item->quantidade); ?>,
                            justificativa_precos: <?php echo json_encode($item->justificativa_precos ?? ''); ?>,
                            precos: [
                                <?php
                                    $precos = $item->pesquisaPrecos;
                                    $slots = max(3, $precos->count());
                                ?>
                                <?php for($i = 0; $i < $slots; $i++): ?>
                                    {
                                        cnpj: <?php echo json_encode(isset($precos[$i]) ? $precos[$i]->cnpj_fornecedor : ''); ?>,
                                        nome: <?php echo json_encode(isset($precos[$i]) ? $precos[$i]->nome_fornecedor : ''); ?>,
                                        preco: <?php echo json_encode(isset($precos[$i]) ? $precos[$i]->preco_unitario : ''); ?>,
                                        tipo_compra: <?php echo json_encode(isset($precos[$i]) ? ($precos[$i]->tipo_compra ?? 'local') : 'local'); ?>,
                                        forma_pagamento: <?php echo json_encode(isset($precos[$i]) ? ($precos[$i]->forma_pagamento ?? 'cartao') : 'cartao'); ?>,
                                        emite_nota_fiscal: <?php echo json_encode(isset($precos[$i]) ? ($precos[$i]->emite_nota_fiscal ? 'sim' : 'nao') : 'sim'); ?>,
                                        justificativa: <?php echo json_encode(isset($precos[$i]) ? ($precos[$i]->justificativa ?? '') : ''); ?>,
                                        loading: false
                                    },
                                <?php endfor; ?>
                            ]
                        },
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    ];
                <?php else: ?>
                    this.addItem();
                <?php endif; ?>
            }

            // Debounced autosave on items changes
            this.$watch('items', () => {
                clearTimeout(this.autosaveDebounceTimer);
                this.autosaveDebounceTimer = setTimeout(() => this.autosave(), 800);
            });

            // Also debounce basic fields (inputs already have debounce, but keep resilience)
            this.$watch('objeto', () => {
                clearTimeout(this.autosaveDebounceTimer);
                this.autosaveDebounceTimer = setTimeout(() => this.autosave(), 800);
            });
            this.$watch('justificativa', () => {
                clearTimeout(this.autosaveDebounceTimer);
                this.autosaveDebounceTimer = setTimeout(() => this.autosave(), 800);
            });
        },

        async autosave() {
            if (!this.objeto && !this.justificativa && this.items.length === 0) return;

            // Avoid concurrent saves creating duplicate drafts
            if (this.isSaving) {
                this.pendingSave = true;
                return;
            }

            this.isSaving = true;
            this.saveStatus = 'Salvando rascunho...';

            try {
                const response = await fetch('<?php echo e(route("dods.autosave")); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        dod_id: this.dodId,
                        objeto: this.objeto,
                        justificativa: this.justificativa,
                        items: this.items
                    })
                });

                const data = await response.json();

                if (data && data.success) {
                    this.dodId = data.dod_id;
                    this.saveStatus = 'Rascunho salvo';
                    setTimeout(() => { this.saveStatus = ''; }, 3000);
                } else {
                    this.saveStatus = 'Erro ao salvar rascunho';
                    console.error('Autosave error:', data);
                }
            } catch (error) {
                this.saveStatus = 'Erro de conexão';
                console.error('Autosave error:', error);
            } finally {
                this.isSaving = false;
                if (this.pendingSave) {
                    this.pendingSave = false;
                    this.autosave();
                }
            }
        },

        addItem() {
            this.items.push({
                descricao: '',
                quantidade: 1,
                justificativa_precos: '',
                precos: [
                    this.createEmptyPreco(),
                    this.createEmptyPreco(),
                    this.createEmptyPreco()
                ]
            });
        },

        createEmptyPreco() {
            return {
                cnpj: '', nome: '', preco: '', loading: false,
                tipo_compra: 'local', forma_pagamento: 'cartao', emite_nota_fiscal: 'sim',
                justificativa: ''
            };
        },

        removeItem(index) {
            this.items.splice(index, 1);
        },

        addPreco(itemIndex) {
            this.items[itemIndex].precos.push(this.createEmptyPreco());
        },

        removePreco(itemIndex, precoIndex) {
            this.items[itemIndex].precos.splice(precoIndex, 1);
        },

        countValidPrecos(itemIndex) {
            return this.items[itemIndex].precos.filter(p =>
                p.cnpj.replace(/\D/g, '').length === 14 && p.nome.trim() !== '' && Number(p.preco) > 0
            ).length;
        },

        mascaraCNPJ(event, itemIndex, precoIndex) {
            let value = event.target.value.replace(/\D/g, '');
            if (value.length <= 14) {
                value = value.replace(/^(\d{2})(\d)/, '$1.$2');
                value = value.replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3');
                value = value.replace(/\.(\d{3})(\d)/, '.$1/$2');
                value = value.replace(/(\d{4})(\d)/, '$1-$2');
            }
            this.items[itemIndex].precos[precoIndex].cnpj = value;

            const cnpjNumeros = value.replace(/\D/g, '');
            if (cnpjNumeros.length === 14) {
                this.consultarCNPJ(cnpjNumeros, itemIndex, precoIndex);
            }
        },

        async consultarCNPJ(cnpj, itemIndex, precoIndex) {
            this.items[itemIndex].precos[precoIndex].loading = true;
            try {
                const response = await fetch(`https://brasilapi.com.br/api/cnpj/v1/${cnpj}`);
                if (response.ok) {
                    const data = await response.json();
                    if (data.razao_social) {
                        this.items[itemIndex].precos[precoIndex].nome = data.razao_social;
                    }
                }
            } catch (error) {
                console.error('Erro ao consultar CNPJ', error);
            } finally {
                this.items[itemIndex].precos[precoIndex].loading = false;
            }
        },

        addPdf() {
            const input = this.$refs.pdfInput;
            if (input.files && input.files[0]) {
                const file = input.files[0];
                if (file.type !== 'application/pdf') {
                    alert('Por favor, selecione apenas arquivos PDF.');
                    return;
                }
                this.pdfFiles.push(file);
                input.value = ''; // Reset input
            }
        },

        removePdf(index) {
            this.pdfFiles.splice(index, 1);
        },

        formatSize(bytes) {
            if (bytes === 0) return '0 B';
            const k = 1024;
            const sizes = ['B', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        },

        formatCurrency(value) {
            return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(value || 0);
        },

        get analysis() {
            let totalItems = 0;
            let custoMinimo = 0;
            let custoMaximo = 0;
            const custoLimite = 50000; // Valor fixo definido pelo gestor
            let suppliersRanking = {};

            this.items.forEach((item, index) => {
                const validPrecos = (item.precos || []).filter(p =>
                    p.cnpj.replace(/\D/g, '').length === 14 &&
                    p.nome && p.nome.trim() !== '' &&
                    Number(p.preco) > 0
                );

                if (validPrecos.length > 0) {
                    totalItems++;
                    const prices = validPrecos.map(p => Number(p.preco));
                    const minPrice = Math.min(...prices);
                    const maxPrice = Math.max(...prices);

                    item.menorPreco = minPrice;
                    item.precosValid = validPrecos;

                    custoMinimo += (item.quantidade * minPrice);
                    custoMaximo += (item.quantidade * maxPrice);

                    validPrecos.forEach(p => {
                        const price = Number(p.preco);
                        const isWinner = price === minPrice;

                        if (!suppliersRanking[p.nome]) {
                            suppliersRanking[p.nome] = { name: p.nome, total: 0, winningItems: 0, items: [] };
                        }

                        if (isWinner) {
                            suppliersRanking[p.nome].total += (item.quantidade * minPrice);
                            suppliersRanking[p.nome].winningItems++;
                        }

                        suppliersRanking[p.nome].items.push({
                            index: index + 1,
                            descricao: item.descricao,
                            quantidade: item.quantidade,
                            unit: price,
                            total: item.quantidade * price,
                            isWinner: isWinner
                        });
                    });
                } else {
                    item.menorPreco = 0;
                    item.precosValid = [];
                }
            });

            return {
                custoMinimo,
                custoMaximo,
                custoLimite,
                totalItems,
                totalSuppliers: Object.keys(suppliersRanking).length,
                suppliersRanking: Object.values(suppliersRanking).sort((a,b) => b.total - a.total)
            };
        },

        async saveAndExit() {
            await this.autosave();
            window.location.href = '<?php echo e(route('dods.index')); ?>';
        },

        submitForm(e) {
            // Double confirmation before formalizing
            if (!confirm('Tem certeza que deseja formalizar a demanda? Esta ação enviará a demanda para análise.')) return;
            if (!confirm('Confirma FORMALIZAR agora? Esta ação não pode ser revertida rapidamente.')) return;

            // Bind files to the form before submitting
            const dt = new DataTransfer();
            this.pdfFiles.forEach(file => dt.items.add(file));
            this.$refs.hiddenValues.files = dt.files;

            e.target.submit();
        }
    }));
});
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/sissuprimentos/resources/views/dods/create.blade.php ENDPATH**/ ?>