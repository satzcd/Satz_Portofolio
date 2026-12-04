@php
    $highlights = [
        [
            'title' => 'Contract-First REST APIs',
            'icon' => 'api',
            'description' => 'Versioned endpoints with strict request validation, consistent JSON error envelopes, and token-based authentication.',
        ],
        [
            'title' => 'Relational & Document Data',
            'icon' => 'storage',
            'description' => 'Normalized schemas in PostgreSQL and MySQL alongside flexible document models in MongoDB for fast read paths.',
        ],
        [
            'title' => 'Containerized Delivery',
            'icon' => 'deployed_code',
            'description' => 'Isolated multi-service stacks orchestrated with Docker Compose and clean Git branching workflows.',
        ],
    ];
@endphp

<section class="border-y border-dark-outline-variant bg-dark-surface-container-lowest">
    <div class="max-w-7xl mx-auto px-4 md:px-12 py-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
            @foreach ($highlights as $highlight)
                <x-ui.card variant="elevated" data-motion-card>
                    <header class="flex items-center justify-between gap-3">
                        <h2 class="font-body text-title-lg text-dark-on-surface">{{ $highlight['title'] }}</h2>
                        <span class="material-symbols-outlined text-title-lg text-dark-primary" aria-hidden="true">{{ $highlight['icon'] }}</span>
                    </header>
                    <div>
                        <p class="font-body text-body-md text-dark-on-surface-variant text-pretty">
                            {{ $highlight['description'] }}
                        </p>
                    </div>
                </x-ui.card>
            @endforeach
        </div>
    </div>
</section>
