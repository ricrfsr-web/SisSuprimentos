<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'variant' => 'primary',
    'outline' => false,
    'size' => 'md',
    'icon' => null,
    'type' => 'button',
    'tag' => 'button',
    'href' => null,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'variant' => 'primary',
    'outline' => false,
    'size' => 'md',
    'icon' => null,
    'type' => 'button',
    'tag' => 'button',
    'href' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<?php
    $baseStyles = 'inline-flex items-center justify-center font-medium rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 transition ease-in-out duration-150 disabled:opacity-50 disabled:cursor-not-allowed';
    
    $sizes = [
        'sm' => 'px-3 py-1.5 text-xs',
        'md' => 'px-4 py-2 text-sm',
        'lg' => 'px-6 py-3 text-base',
    ];
    
    // Solid variants
    $solidVariants = [
        'primary' => 'bg-blue-600 hover:bg-blue-700 text-white focus:ring-blue-500 border border-transparent',
        'secondary' => 'bg-gray-600 hover:bg-gray-700 text-white focus:ring-gray-500 border border-transparent',
        'success' => 'bg-green-600 hover:bg-green-700 text-white focus:ring-green-500 border border-transparent',
        'danger' => 'bg-red-600 hover:bg-red-700 text-white focus:ring-red-500 border border-transparent',
        'warning' => 'bg-yellow-500 hover:bg-yellow-600 text-white focus:ring-yellow-500 border border-transparent',
        'info' => 'bg-cyan-600 hover:bg-cyan-700 text-white focus:ring-cyan-500 border border-transparent',
        'light' => 'bg-gray-100 hover:bg-gray-200 text-gray-800 focus:ring-gray-500 border border-transparent',
        'dark' => 'bg-gray-800 hover:bg-gray-900 text-white focus:ring-gray-500 border border-transparent',
    ];

    // Outline variants
    $outlineVariants = [
        'primary' => 'bg-transparent text-blue-600 border border-blue-600 hover:bg-blue-50 focus:ring-blue-500',
        'secondary' => 'bg-transparent text-gray-600 border border-gray-600 hover:bg-gray-50 focus:ring-gray-500',
        'success' => 'bg-transparent text-green-600 border border-green-600 hover:bg-green-50 focus:ring-green-500',
        'danger' => 'bg-transparent text-red-600 border border-red-600 hover:bg-red-50 focus:ring-red-500',
        'warning' => 'bg-transparent text-yellow-600 border border-yellow-600 hover:bg-yellow-50 focus:ring-yellow-500',
        'info' => 'bg-transparent text-cyan-600 border border-cyan-600 hover:bg-cyan-50 focus:ring-cyan-500',
        'light' => 'bg-transparent text-gray-100 border border-gray-100 hover:bg-white/10 focus:ring-gray-500',
        'dark' => 'bg-transparent text-gray-800 border border-gray-800 hover:bg-gray-100 focus:ring-gray-500',
    ];

    $variantClass = $outline ? ($outlineVariants[$variant] ?? $outlineVariants['primary']) : ($solidVariants[$variant] ?? $solidVariants['primary']);
    $sizeClass = $sizes[$size] ?? $sizes['md'];
    
    $classes = $baseStyles . ' ' . $sizeClass . ' ' . $variantClass;
?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tag === 'a'): ?>
    <a href="<?php echo e($href); ?>" <?php echo e($attributes->merge(['class' => $classes])); ?>>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($icon): ?>
            <i class="bi bi-<?php echo e($icon); ?> mr-2 -ml-0.5"></i>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php echo e($slot); ?>

    </a>
<?php else: ?>
    <button type="<?php echo e($type); ?>" <?php echo e($attributes->merge(['class' => $classes])); ?>>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($icon): ?>
            <i class="bi bi-<?php echo e($icon); ?> mr-2 -ml-0.5"></i>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php echo e($slot); ?>

    </button>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH /var/www/sissuprimentos/resources/views/components/button.blade.php ENDPATH**/ ?>