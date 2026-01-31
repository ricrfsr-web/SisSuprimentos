<?php $__env->startSection('content'); ?>

<div class="max-w-3xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6 mb-6">
        <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-4 border-b pb-2">Lançar Dispensa Manualmente</h2>
        <form action="<?php echo e(route('fracionamento.dispensa.store')); ?>" method="POST" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Tipo</label>
                <select name="tipo_pdm_pds" required class="w-full text-sm rounded-md border-gray-300 dark:bg-gray-700 dark:text-white">
                    <option value="PDM">PDM (Material)</option>
                    <option value="PDS">PDS (Serviço)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Código PDM/PDS</label>
                <input type="text" name="codigo_pdm_pds" required class="w-full text-sm rounded-md border-gray-300 dark:bg-gray-700 dark:text-white">
            </div>
            <div class="md:col-span-2 lg:col-span-3">
                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Descrição</label>
                <input type="text" name="objeto" required class="w-full text-sm rounded-md border-gray-300 dark:bg-gray-700 dark:text-white">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Nº Dispensa/Ano</label>
                <input type="text" name="numero_dispensa" required placeholder="Ex: 10/2026" class="w-full text-sm rounded-md border-gray-300 dark:bg-gray-700 dark:text-white">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Ano Ref.</label>
                <input type="number" name="ano" required value="<?php echo e(date('Y')); ?>" class="w-full text-sm rounded-md border-gray-300 dark:bg-gray-700 dark:text-white">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Data Compra</label>
                <input type="date" name="data_compra" required class="w-full text-sm rounded-md border-gray-300 dark:bg-gray-700 dark:text-white">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Valor Total (R$)</label>
                <input type="number" step="0.01" name="valor_total" required class="w-full text-sm rounded-md border-gray-300 dark:bg-gray-700 dark:text-white">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Fornecedor</label>
                <input type="text" name="fornecedor" required class="w-full text-sm rounded-md border-gray-300 dark:bg-gray-700 dark:text-white">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">CNPJ Fornecedor</label>
                <input type="text" name="cnpj_fornecedor" class="w-full text-sm rounded-md border-gray-300 dark:bg-gray-700 dark:text-white">
            </div>
            <div class="md:col-span-3 mt-2 flex justify-end">
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded text-sm hover:bg-green-700">Salvar Dispensa</button>
            </div>
        </form>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
        <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-4 border-b pb-2">Lista de Compras Lançadas</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Data</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Tipo</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Código</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Descrição</th>
                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Valor (R$)</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $dispensas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dispensa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="px-4 py-2"><?php echo e($dispensa->data_compra ? $dispensa->data_compra->format('d/m/Y') : $dispensa->created_at->format('d/m/Y')); ?></td>
                            <td class="px-4 py-2">Dispensa</td>
                            <td class="px-4 py-2"><?php echo e($dispensa->codigo_pdm_pds); ?></td>
                            <td class="px-4 py-2"><?php echo e($dispensa->objeto); ?></td>
                            <td class="px-4 py-2 text-right"><?php echo e(number_format($dispensa->valor_total, 2, ',', '.')); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $dods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dod): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $dod->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="px-4 py-2"><?php echo e($dod->created_at->format('d/m/Y')); ?></td>
                                <td class="px-4 py-2">DOD</td>
                                <td class="px-4 py-2"><?php echo e($item->codigo_pdm_pds); ?></td>
                                <td class="px-4 py-2"><?php echo e($item->descricao_pdm_pds ?? $item->descricao); ?></td>
                                <td class="px-4 py-2 text-right"><?php echo e(number_format($item->quantidade * $item->valor_unitario_estimado, 2, ',', '.')); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/sissuprimentos/resources/views/fracionamento/index.blade.php ENDPATH**/ ?>