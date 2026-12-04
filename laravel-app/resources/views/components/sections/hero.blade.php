@props(['profile' => null])

<section class="max-w-7xl mx-auto px-4 md:px-12 pt-12 pb-16 md:pt-20 md:pb-24">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
        <div class="lg:col-span-8 flex flex-col gap-6">
            <div class="flex flex-wrap items-center gap-3">
                <x-ui.badge variant="primary">
                    {{ $profile?->role_tags ?? 'Backend Developer · Web Developer · API Integration' }}
                </x-ui.badge>
            </div>

            <h1 data-word-reveal class="font-headline text-display-xl-mobile md:text-display-xl text-dark-on-surface text-balance">
                {{ $profile?->headline ?? 'Building Scalable Applications and Meaningful Digital Experiences.' }}
            </h1>

            <p class="font-body text-body-lg text-dark-on-surface-variant max-w-prose text-pretty">
                {{ $profile?->bio }}
            </p>

            <div class="flex flex-wrap items-center gap-4 pt-2">
                <x-ui.button variant="primary" href="#work" data-motion-button>
                    <span>View Projects</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </x-ui.button>

                <x-ui.button variant="with-icon" type="button" x-data data-motion-button @click="$dispatch('open-cv-modal')">
                    <span class="material-symbols-outlined text-title-md text-dark-primary" aria-hidden="true">download</span>
                    <span>Download CV</span>
                </x-ui.button>
            </div>
        </div>

        <!-- Portrait & Identity Frame -->
        <div class="lg:col-span-4">
            <div class="rounded-lg bg-dark-surface-container-low border border-dark-outline-variant p-4 flex flex-col gap-4">
                <div class="relative overflow-hidden rounded-md bg-dark-surface-container-lowest border border-dark-outline-variant aspect-[3/4]">
                    @if ($profile?->avatar_url)
                        <img
                            src="{{ $profile->avatar_url }}"
                            alt="Portrait of {{ $profile->full_name }}"
                            referrerpolicy="no-referrer"
                            class="w-full h-full object-cover"
                        >
                    @else
                        <div class="w-full h-full flex items-center justify-center font-mono text-headline-lg text-dark-primary">
                            {{ $profile?->initials ?? 'SAL' }}
                        </div>
                    @endif
                </div>
                <div class="flex flex-col gap-1 px-1">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-body text-title-md text-dark-on-surface">{{ $profile?->full_name ?? 'Satria Armanda Lubis' }}</span>
                        @if ($profile?->is_available_for_roles ?? true)
                            <x-ui.badge variant="dot" aria-label="Open to engineering opportunities" />
                        @endif
                    </div>
                    <span class="font-mono text-mono-sm text-dark-on-surface-variant">
                        {{ $profile?->education_summary ?? 'D3 Information Systems · Politeknik Negeri Padang' }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>
