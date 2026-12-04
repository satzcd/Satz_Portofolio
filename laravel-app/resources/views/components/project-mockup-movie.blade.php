<div x-data="cineVaultExplorer" class="rounded-md bg-dark-surface-container-lowest border border-dark-outline-variant overflow-hidden">
    <!-- App Top Bar -->
    <div class="px-4 py-3 bg-dark-surface-container border-b border-dark-outline-variant flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-title-md text-dark-primary" aria-hidden="true">movie</span>
            <span class="font-body text-label-lg text-dark-on-surface">CineVault Explorer</span>
        </div>
        <div class="flex items-center gap-2">
            <div class="px-3 py-1 rounded bg-dark-surface-container-lowest border border-dark-outline-variant flex items-center gap-2">
                <span class="material-symbols-outlined text-body-md text-dark-on-surface-variant" aria-hidden="true">search</span>
                <span class="font-mono text-mono-sm text-dark-on-surface-variant">query: "sci-fi"</span>
            </div>
            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-dark-primary text-dark-on-primary font-mono text-mono-sm tabular-nums">
                <span class="material-symbols-outlined text-label-md" aria-hidden="true">bookmark</span>
                <span x-text="favCount">2</span>
            </span>
        </div>
    </div>

    <!-- App Content Grid -->
    <div class="p-4 md:p-5 grid grid-cols-1 sm:grid-cols-3 gap-4">
        <template x-for="movie in movies" :key="movie.id">
            <div class="rounded border border-dark-outline-variant bg-dark-surface-container p-3 flex flex-col justify-between gap-3">
                <div class="h-24 rounded-sm bg-dark-surface-container-high border border-dark-outline-variant p-2.5 flex flex-col justify-between">
                    <span
                        class="font-mono text-mono-sm"
                        :class="movie.saved ? 'text-dark-primary' : 'text-dark-on-surface-variant'"
                        x-text="`${movie.year} · ${movie.genre}`"
                    ></span>
                    <span class="font-body text-title-md text-dark-on-surface" x-text="movie.title"></span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="font-mono text-mono-sm text-dark-on-surface-variant tabular-nums" x-text="`★ ${movie.rating}`"></span>
                    <button
                        type="button"
                        @click="toggleFavorite(movie.id)"
                        class="inline-flex items-center gap-1 px-2 py-1 rounded font-mono text-mono-sm transition-colors duration-state-change ease-state-change"
                        :class="movie.saved
                            ? 'bg-dark-secondary-container text-dark-on-secondary-container'
                            : 'bg-dark-surface-container-high border border-dark-outline-variant text-dark-on-surface-variant'"
                        x-text="movie.saved ? 'Saved' : 'Save'"
                    ></button>
                </div>
            </div>
        </template>
    </div>
</div>
