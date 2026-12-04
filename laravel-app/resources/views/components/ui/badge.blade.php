@props([
    'variant' => 'status',
])

@php
    $variantClasses = match ($variant) {
        'primary' => 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-dark-secondary-container text-dark-on-secondary-container',
        'dot' => 'inline-block w-2.5 h-2.5 rounded-full bg-dark-primary',
        default => 'inline-flex items-center px-3 py-1 rounded-full bg-dark-surface-container-high border border-dark-outline-variant text-dark-on-surface',
    };
@endphp

@if ($variant === 'dot')
    <span {{ $attributes->merge(['class' => $variantClasses, 'role' => 'status']) }}></span>
@else
    <span {{ $attributes->merge(['class' => $variantClasses, 'role' => 'status']) }}>
        <span class="font-mono text-mono-sm">{{ $slot }}</span>
    </span>
@endif
