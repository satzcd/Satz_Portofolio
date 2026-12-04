@php
    $stackGroups = [
        [
            'label' => 'BACKEND & FRAMEWORKS',
            'items' => ['PHP', 'Laravel', 'Node.js', 'Express.js', 'Python', 'Flask'],
        ],
        [
            'label' => 'FRONTEND',
            'items' => ['React', 'JavaScript'],
        ],
        [
            'label' => 'DATABASES',
            'items' => ['MySQL', 'PostgreSQL', 'MongoDB'],
        ],
        [
            'label' => 'DEVOPS & TOOLING',
            'items' => ['Docker Compose', 'Git'],
        ],
    ];
@endphp

<div class="flex flex-col gap-8">
    <div class="flex flex-col gap-2">
        <span class="font-mono text-mono-sm text-dark-primary">TECHNICAL INVENTORY</span>
        <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-dark-on-surface">Technology Stack</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch">
        @foreach ($stackGroups as $group)
            <div class="h-full p-6 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant flex flex-col gap-4">
                <span class="font-mono text-mono-sm text-dark-primary">{{ $group['label'] }}</span>
                <div class="flex flex-wrap gap-2">
                    @foreach ($group['items'] as $tech)
                        <x-ui.badge variant="status">{{ $tech }}</x-ui.badge>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
