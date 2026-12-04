@props(['educations', 'experiences', 'certifications'])

<section id="about" class="max-w-7xl mx-auto px-4 md:px-12 py-16 md:py-24 flex flex-col gap-10">
    <div class="flex flex-col gap-2 border-b border-dark-outline-variant pb-6">
        <span class="font-mono text-mono-sm text-dark-primary">BACKGROUND &amp; CREDENTIALS</span>
        <h2 data-word-reveal class="font-headline text-headline-lg-mobile md:text-headline-lg text-dark-on-surface">Education, Experience &amp; Training</h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-stretch">
        <!-- Education -->
        <x-ui.card variant="elevated" class="gap-4" data-motion-card>
            <header class="flex items-center justify-between gap-3">
                <span class="font-mono text-mono-sm text-dark-primary">EDUCATION</span>
                <span class="material-symbols-outlined text-title-lg text-dark-primary" aria-hidden="true">school</span>
            </header>
            <div class="flex flex-col gap-4">
                @foreach ($educations as $education)
                    <div class="flex flex-col gap-1.5 {{ !$loop->last ? 'pb-4 border-b border-dark-outline-variant' : '' }}">
                        <h3 class="font-body text-title-lg text-dark-on-surface">{{ $education->degree }}</h3>
                        <p class="font-body text-label-lg text-dark-on-surface-variant">{{ $education->institution }}</p>
                        @if ($education->start_year || $education->end_year)
                            <span class="font-mono text-mono-sm text-dark-primary">
                                {{ $education->start_year ?? '' }}{{ $education->end_year ? ' – '.$education->end_year : '' }}
                            </span>
                        @endif
                        @if ($education->description)
                            <p class="font-body text-body-md text-dark-on-surface-variant text-pretty pt-1">
                                {{ $education->description }}
                            </p>
                        @endif
                    </div>
                @endforeach
            </div>
        </x-ui.card>

        <!-- Organizational & Engineering Experience -->
        <x-ui.card variant="elevated" class="gap-4" data-motion-card>
            <header class="flex items-center justify-between gap-3">
                <span class="font-mono text-mono-sm text-dark-primary">ORGANIZATIONAL EXPERIENCE</span>
                <span class="material-symbols-outlined text-title-lg text-dark-primary" aria-hidden="true">groups</span>
            </header>
            <div class="flex flex-col gap-4">
                @foreach ($experiences as $experience)
                    <div class="flex flex-col gap-1 {{ !$loop->last ? 'pb-4 border-b border-dark-outline-variant' : '' }}">
                        <h3 class="font-body text-title-lg text-dark-on-surface">{{ $experience->role_title }}</h3>
                        @if ($experience->organization)
                            <span class="font-mono text-mono-sm text-dark-on-surface-variant">
                                {{ $experience->organization }} · {{ $experience->employment_type }}
                            </span>
                        @endif
                        <p class="font-body text-body-md text-dark-on-surface-variant text-pretty pt-1">
                            {{ $experience->description }}
                        </p>
                    </div>
                @endforeach
            </div>
        </x-ui.card>

        <!-- Certifications & Training -->
        <x-ui.card variant="elevated" class="gap-4" data-motion-card>
            <header class="flex items-center justify-between gap-3">
                <span class="font-mono text-mono-sm text-dark-primary">CERTIFICATIONS &amp; TRAINING</span>
                <span class="material-symbols-outlined text-title-lg text-dark-primary" aria-hidden="true">verified</span>
            </header>
            <ul class="flex flex-col gap-3">
                @foreach ($certifications as $cert)
                    <li class="flex flex-col gap-0.5 {{ !$loop->last ? 'pb-3 border-b border-dark-outline-variant' : '' }}">
                        @if ($cert->credential_url)
                            <a href="{{ $cert->credential_url }}" target="_blank" rel="noopener noreferrer" class="font-body text-title-md text-dark-on-surface hover:text-dark-primary transition-colors">
                                {{ $cert->title }}
                            </a>
                        @else
                            <span class="font-body text-title-md text-dark-on-surface">{{ $cert->title }}</span>
                        @endif
                        <span class="font-mono text-mono-sm text-dark-on-surface-variant">
                            {{ $cert->credential_summary ?: $cert->issuer }}
                        </span>
                    </li>
                @endforeach
            </ul>
        </x-ui.card>
    </div>
</section>
