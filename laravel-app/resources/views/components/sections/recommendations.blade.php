@props(['recommendations'])

@if ($recommendations->isNotEmpty())
    <section class="max-w-7xl mx-auto px-4 md:px-12 pb-16 md:pb-24 flex flex-col gap-8">
        <div class="flex flex-col gap-2 border-b border-dark-outline-variant pb-6">
            <span class="font-mono text-mono-sm text-dark-primary">ENDORSEMENTS</span>
            <h2 data-word-reveal class="font-headline text-headline-lg-mobile md:text-headline-lg text-dark-on-surface">Recommendations</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
            @foreach ($recommendations as $recommendation)
                <x-ui.card variant="elevated" class="justify-between gap-4" data-motion-card>
                    <p class="font-body text-body-md text-dark-on-surface-variant text-pretty">
                        &ldquo;{{ $recommendation->quote }}&rdquo;
                    </p>
                    <div class="pt-3 border-t border-dark-outline-variant flex flex-col gap-0.5">
                        <span class="font-body text-title-md text-dark-on-surface">{{ $recommendation->author_name }}</span>
                        <span class="font-mono text-mono-sm text-dark-on-surface-variant">
                            {{ $recommendation->author_role }}{{ $recommendation->organization ? ' · '.$recommendation->organization : '' }}
                        </span>
                    </div>
                </x-ui.card>
            @endforeach
        </div>
    </section>
@endif
