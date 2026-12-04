@props(['capabilities'])

<div class="flex flex-col gap-8">
    <div class="flex flex-col gap-2">
        <span class="font-mono text-mono-sm text-dark-primary">ENGINEERING FOCUS</span>
        <h2 data-word-reveal class="font-headline text-headline-lg-mobile md:text-headline-lg text-dark-on-surface">Core Capabilities</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
        @foreach ($capabilities as $capability)
            <x-ui.card variant="elevated" data-motion-card>
                <header class="flex items-center justify-between gap-3">
                    <h3 class="font-body text-title-lg text-dark-on-surface">{{ $capability->name }}</h3>
                    <span class="material-symbols-outlined text-title-lg text-dark-primary" aria-hidden="true">{{ $capability->icon ?: 'terminal' }}</span>
                </header>
                <p class="font-body text-body-md text-dark-on-surface-variant text-pretty">
                    {{ $capability->description }}
                </p>
            </x-ui.card>
        @endforeach
    </div>
</div>
