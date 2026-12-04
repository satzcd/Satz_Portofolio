@php
    $capabilities = [
        [
            'title' => 'Backend Development',
            'icon' => 'dns',
            'description' => 'Maintainable server-side business logic, authentication guards, and background job queues built with Laravel, Express.js, and Flask.',
        ],
        [
            'title' => 'REST API Integration',
            'icon' => 'sync_alt',
            'description' => 'Designing and consuming third-party payment, media, and identity APIs with idempotent retries and clear payload contracts.',
        ],
        [
            'title' => 'Microservices Architecture',
            'icon' => 'hub',
            'description' => 'Decoupling domain boundaries into independent containerized services with explicit service contracts and isolated data stores.',
        ],
        [
            'title' => 'Database Design',
            'icon' => 'database',
            'description' => 'Entity-relationship modeling, index tuning, migration safety, and query optimization across MySQL, PostgreSQL, and MongoDB.',
        ],
        [
            'title' => 'Full Stack Development',
            'icon' => 'layers',
            'description' => 'Connecting backend APIs to responsive React and JavaScript interfaces with accessible states and clean client-side routing.',
        ],
        [
            'title' => 'Automation',
            'icon' => 'terminal',
            'description' => 'Python and shell scripting for data synchronization, scheduled reporting jobs, and reproducible Docker Compose environments.',
        ],
    ];
@endphp

<div class="flex flex-col gap-8">
    <div class="flex flex-col gap-2">
        <span class="font-mono text-mono-sm text-dark-primary">ENGINEERING FOCUS</span>
        <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-dark-on-surface">Core Capabilities</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
        @foreach ($capabilities as $capability)
            <x-ui.card variant="elevated">
                <header class="flex items-center justify-between gap-3">
                    <h3 class="font-body text-title-lg text-dark-on-surface">{{ $capability['title'] }}</h3>
                    <span class="material-symbols-outlined text-title-lg text-dark-primary" aria-hidden="true">{{ $capability['icon'] }}</span>
                </header>
                <p class="font-body text-body-md text-dark-on-surface-variant text-pretty">
                    {{ $capability['description'] }}
                </p>
            </x-ui.card>
        @endforeach
    </div>
</div>
