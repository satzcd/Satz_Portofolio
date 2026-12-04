@php
    $certifications = [
        [
            'title' => 'Backend & REST API Engineering',
            'subtitle' => 'Laravel · Express.js · API Design',
        ],
        [
            'title' => 'Database Administration & SQL',
            'subtitle' => 'PostgreSQL · MySQL · Schema Design',
        ],
        [
            'title' => 'Containerized Web Deployment',
            'subtitle' => 'Docker Compose · Git Workflows',
        ],
    ];
@endphp

<section id="about" class="max-w-7xl mx-auto px-4 md:px-12 py-16 md:py-24 flex flex-col gap-10">
    <div class="flex flex-col gap-2 border-b border-dark-outline-variant pb-6">
        <span class="font-mono text-mono-sm text-dark-primary">BACKGROUND &amp; CREDENTIALS</span>
        <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-dark-on-surface">Education, Experience &amp; Training</h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-stretch">
        <!-- Education -->
        <x-ui.card variant="elevated" class="gap-4">
            <header class="flex items-center justify-between gap-3">
                <span class="font-mono text-mono-sm text-dark-primary">EDUCATION</span>
                <span class="material-symbols-outlined text-title-lg text-dark-primary" aria-hidden="true">school</span>
            </header>
            <div class="flex flex-col gap-2">
                <h3 class="font-body text-title-lg text-dark-on-surface">D3 Information Systems</h3>
                <p class="font-body text-label-lg text-dark-on-surface-variant">Politeknik Negeri Padang</p>
                <p class="font-body text-body-md text-dark-on-surface-variant text-pretty pt-1">
                    Applied vocational degree focused on software engineering, relational database systems, web application architecture, and enterprise information systems.
                </p>
            </div>
        </x-ui.card>

        <!-- Organizational Experience -->
        <x-ui.card variant="elevated" class="gap-4">
            <header class="flex items-center justify-between gap-3">
                <span class="font-mono text-mono-sm text-dark-primary">ORGANIZATIONAL EXPERIENCE</span>
                <span class="material-symbols-outlined text-title-lg text-dark-primary" aria-hidden="true">groups</span>
            </header>
            <div class="flex flex-col gap-3">
                <div class="flex flex-col gap-1">
                    <h3 class="font-body text-title-lg text-dark-on-surface">Information Technology Student Association</h3>
                    <p class="font-body text-body-md text-dark-on-surface-variant text-pretty">
                        Collaborated on internal web platforms, organized peer coding sessions on Git and backend fundamentals, and supported campus technical events.
                    </p>
                </div>
            </div>
        </x-ui.card>

        <!-- Certifications & Training -->
        <x-ui.card variant="elevated" class="gap-4">
            <header class="flex items-center justify-between gap-3">
                <span class="font-mono text-mono-sm text-dark-primary">CERTIFICATIONS &amp; TRAINING</span>
                <span class="material-symbols-outlined text-title-lg text-dark-primary" aria-hidden="true">verified</span>
            </header>
            <ul class="flex flex-col gap-3">
                @foreach ($certifications as $cert)
                    <li class="flex flex-col gap-0.5 {{ !$loop->last ? 'pb-3 border-b border-dark-outline-variant' : '' }}">
                        <span class="font-body text-title-md text-dark-on-surface">{{ $cert['title'] }}</span>
                        <span class="font-mono text-mono-sm text-dark-on-surface-variant">{{ $cert['subtitle'] }}</span>
                    </li>
                @endforeach
            </ul>
        </x-ui.card>
    </div>
</section>
