@props(['profile' => null])

<header x-data="{ mobileOpen: false }" class="sticky top-0 z-50 bg-dark-surface/80 backdrop-blur-md border-b border-dark-outline-variant">
    <div class="max-w-7xl mx-auto px-4 md:px-12 h-16 flex items-center justify-between gap-4">
        <a href="#top" class="inline-flex items-center gap-3 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-dark-primary rounded-sm">
            <span class="inline-flex items-center justify-center w-8 h-8 rounded bg-dark-surface-container-high border border-dark-outline-variant font-mono text-mono-sm text-dark-primary">
                {{ $profile?->initials ?? 'SAL' }}
            </span>
            <span class="font-body text-title-md text-dark-on-surface">
                {{ $profile?->full_name ?? 'Satria Armanda Lubis' }}
            </span>
        </a>

        <nav aria-label="Primary navigation" class="hidden md:flex items-center gap-8">
            <a href="#work" class="font-body text-label-lg text-dark-on-surface-variant transition-colors duration-state-change ease-state-change hover:text-dark-primary">Work</a>
            <a href="#about" class="font-body text-label-lg text-dark-on-surface-variant transition-colors duration-state-change ease-state-change hover:text-dark-primary">About</a>
            <a href="#skills" class="font-body text-label-lg text-dark-on-surface-variant transition-colors duration-state-change ease-state-change hover:text-dark-primary">Skills</a>
            <a href="#contact" class="font-body text-label-lg text-dark-on-surface-variant transition-colors duration-state-change ease-state-change hover:text-dark-primary">Contact</a>
        </nav>

        <div class="flex items-center gap-3">
            @if ($profile?->is_available_for_roles ?? true)
                <a href="#contact" class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded bg-dark-surface-container border border-dark-outline-variant font-mono text-mono-sm text-dark-on-surface transition-colors duration-state-change ease-state-change hover:border-dark-primary hover:text-dark-primary">
                    <span class="w-2 h-2 rounded-full bg-dark-primary" aria-hidden="true"></span>
                    <span>Available for roles</span>
                </a>
            @endif

            <x-ui.button
                variant="icon"
                type="button"
                aria-label="Toggle navigation menu"
                x-bind:aria-expanded="mobileOpen.toString()"
                @click="mobileOpen = !mobileOpen"
                class="md:hidden"
            >
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true" x-text="mobileOpen ? 'close' : 'menu'">menu</span>
            </x-ui.button>
        </div>
    </div>

    <nav
        x-show="mobileOpen"
        x-cloak
        x-transition:enter="transition ease-surface-enter duration-surface-enter"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-surface-exit duration-surface-exit"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-1"
        aria-label="Mobile navigation"
        class="md:hidden border-t border-dark-outline-variant bg-dark-surface-container-low px-4 py-4"
    >
        <div class="flex flex-col gap-3">
            <a href="#work" @click="mobileOpen = false" class="py-2 font-body text-label-lg text-dark-on-surface hover:text-dark-primary">Work</a>
            <a href="#about" @click="mobileOpen = false" class="py-2 font-body text-label-lg text-dark-on-surface hover:text-dark-primary">About</a>
            <a href="#skills" @click="mobileOpen = false" class="py-2 font-body text-label-lg text-dark-on-surface hover:text-dark-primary">Skills</a>
            <a href="#contact" @click="mobileOpen = false" class="py-2 font-body text-label-lg text-dark-on-surface hover:text-dark-primary">Contact</a>
        </div>
    </nav>
</header>
