@props(['profile' => null, 'stackGroups' => collect()])

@php
    $stackNames = collect($stackGroups)
        ->flatMap(fn ($group) => $group['items']->pluck('name'))
        ->implode(', ');
@endphp

<div
    x-data="{ open: false }"
    x-show="open"
    x-cloak
    @open-cv-modal.window="open = true"
    @keydown.escape.window="open = false"
    @click.self="open = false"
    role="dialog"
    aria-modal="true"
    aria-labelledby="cv-modal-title"
    x-transition:enter="transition ease-surface-enter duration-surface-enter"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-surface-exit duration-surface-exit"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-50 bg-dark-surface/80 backdrop-blur-md p-4 flex items-center justify-center"
>
    <div class="w-full max-w-2xl rounded-lg bg-dark-surface-container-low border border-dark-outline-variant p-6 md:p-8 flex flex-col gap-5">
        <div class="flex items-start justify-between gap-4 border-b border-dark-outline-variant pb-4">
            <div>
                <span class="font-mono text-mono-sm text-dark-primary">CURRICULUM VITAE</span>
                <h2 id="cv-modal-title" class="font-headline text-headline-md text-dark-on-surface">
                    {{ $profile?->full_name ?? 'Satria Armanda Lubis' }}
                </h2>
                <p class="font-body text-body-md text-dark-on-surface-variant">
                    {{ $profile?->role_tags ?? 'Backend Developer · Web Developer · API Integration' }}
                </p>
            </div>
            <button
                type="button"
                @click="open = false"
                aria-label="Close CV preview"
                class="inline-flex items-center justify-center w-10 h-10 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface hover:border-dark-primary"
            >
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
            </button>
        </div>

        <div class="flex flex-col gap-4 font-body text-body-md text-dark-on-surface-variant">
            <div>
                <h3 class="font-body text-title-md text-dark-on-surface mb-1">Education</h3>
                <p>{{ $profile?->education_summary ?? 'D3 Information Systems — Politeknik Negeri Padang' }}</p>
            </div>
            <div>
                <h3 class="font-body text-title-md text-dark-on-surface mb-1">Core Stack</h3>
                <p>{{ $stackNames ?: 'PHP, Laravel, Node.js, Express.js, Python, Flask, React, JavaScript, MySQL, PostgreSQL, MongoDB, Docker Compose, Git' }}</p>
            </div>
            <div>
                <h3 class="font-body text-title-md text-dark-on-surface mb-1">Direct Contact</h3>
                <p class="font-mono text-mono-sm text-dark-primary">
                    {{ $profile?->email ?? 'satria.armanda@dev.id' }}{{ $profile?->github_display ? ' · '.$profile->github_display : '' }}
                </p>
            </div>
        </div>

        <div class="flex flex-wrap justify-end gap-3 pt-2 border-t border-dark-outline-variant">
            @if ($profile?->has_cv)
                <a
                    href="{{ route('portfolio.cv.download') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface font-body text-label-lg hover:border-dark-primary"
                >
                    <span class="material-symbols-outlined text-title-md text-dark-primary" aria-hidden="true">download</span>
                    <span>Download PDF CV</span>
                </a>
            @endif
            <button
                type="button"
                @click="open = false"
                class="px-5 py-2.5 rounded bg-dark-primary text-dark-on-primary font-body text-label-lg hover:bg-dark-primary-container hover:text-dark-on-primary-container"
            >
                Close Dossier
            </button>
        </div>
    </div>
</div>
