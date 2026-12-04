@props([
    'variant' => 'elevated',
    'href' => null,
])

@php
    $baseClasses = match ($variant) {
        'action' => 'p-6 md:p-8 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant transition-colors duration-state-change ease-state-change hover:border-dark-primary',
        'interactive' => 'p-5 rounded-lg bg-dark-surface-container border border-dark-outline-variant flex items-center justify-between gap-4 transition-colors duration-state-change ease-state-change hover:bg-dark-surface-container-high hover:border-dark-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark-primary',
        default => 'h-full p-6 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant flex flex-col gap-3',
    };
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $baseClasses]) }}>
        {{ $slot }}
    </a>
@else
    <article {{ $attributes->merge(['class' => $baseClasses]) }}>
        {{ $slot }}
    </article>
@endif
