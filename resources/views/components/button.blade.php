@props([
    'variant' => 'primary',
    'outline' => false,
    'size' => 'md',
    'icon' => null,
    'type' => 'button',
    'tag' => 'button',
    'href' => null,
])

@php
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
@endphp

@if($tag === 'a')
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if($icon)
            <i class="bi bi-{{ $icon }} mr-2 -ml-0.5"></i>
        @endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if($icon)
            <i class="bi bi-{{ $icon }} mr-2 -ml-0.5"></i>
        @endif
        {{ $slot }}
    </button>
@endif
