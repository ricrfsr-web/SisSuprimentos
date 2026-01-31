@props([
    'label' => null,
    'value' => null,
    'muted' => false,
    'badge' => null,
])

<div {{ $attributes->merge(['class' => 'mb-3']) }}>
    @if($label)
        <span class="info-label d-block mb-1">{{ $label }}</span>
    @endif
    <div class="{{ $muted ? 'text-muted' : '' }}">
        @if($badge)
            <x-badge :status="$badge['status']" :type="$badge['type'] ?? 'status'">
                {{ $value ?? $slot }}
            </x-badge>
        @else
            {{ $value ?? $slot }}
        @endif
    </div>
</div>
