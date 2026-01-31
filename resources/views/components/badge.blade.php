@props([
    'status' => null,
    'type' => 'status',
    'size' => 'md',
])

@php
    $sizeClass = match($size) {
        'lg' => 'badge-lg',
        default => '',
    };
    
    $badgeClass = match($type) {
        'natureza' => 'badge-natureza badge-natureza-' . $status,
        'classificacao' => 'badge-classificacao',
        'diferenca' => 'badge-' . $status,
        default => 'badge-status-' . $status,
    };
@endphp

<span {{ $attributes->merge(['class' => "badge {$badgeClass} {$sizeClass}"]) }}>
    {{ $slot }}
</span>
