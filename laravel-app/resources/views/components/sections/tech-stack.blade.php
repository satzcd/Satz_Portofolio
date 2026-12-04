@props(['stackGroups'])

<div class="flex flex-col gap-8">
    <div class="flex flex-col gap-2">
        <span class="font-mono text-mono-sm text-dark-primary">TECHNICAL INVENTORY</span>
        <h2 data-word-reveal class="font-headline text-headline-lg-mobile md:text-headline-lg text-dark-on-surface">Technology Stack</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch">
        @foreach ($stackGroups as $group)
            <div data-motion-card class="h-full p-6 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant flex flex-col gap-4">
                <span class="font-mono text-mono-sm text-dark-primary">{{ $group['label'] }}</span>
                <div class="flex flex-wrap gap-2">
                    @foreach ($group['items'] as $skill)
                        <x-ui.badge variant="status">{{ $skill->name }}</x-ui.badge>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
