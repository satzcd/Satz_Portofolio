<section id="work" class="max-w-7xl mx-auto px-4 md:px-12 py-16 md:py-24 flex flex-col gap-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-dark-outline-variant pb-6">
        <div class="flex flex-col gap-2">
            <span class="font-mono text-mono-sm text-dark-primary">SELECTED CASE STUDIES</span>
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-dark-on-surface">Production Systems &amp; Applications</h2>
        </div>
        <p class="font-body text-body-md text-dark-on-surface-variant max-w-md text-pretty">
            Each project pairs backend service design with a clear operational interface.
        </p>
    </div>

    <!-- Case Study 1: Enterprise E-Commerce Platform -->
    <x-ui.card variant="action" x-data="{ showTopology: false }">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-5 flex flex-col gap-5">
                <header class="flex flex-col gap-2">
                    <span class="font-mono text-mono-sm text-dark-primary">CASE STUDY 01 · FULL-STACK &amp; MICROSERVICES</span>
                    <h3 class="font-headline text-headline-md text-dark-on-surface">Enterprise E-Commerce Platform</h3>
                </header>

                <p class="font-body text-body-md text-dark-on-surface-variant text-pretty">
                    A modular commerce backend and operations console engineered for transactional integrity. Separates catalog management, order orchestration, and payment webhook reconciliation into decoupled services backed by PostgreSQL.
                </p>

                <ul class="flex flex-col gap-2 font-body text-body-md text-dark-on-surface">
                    <li class="flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-title-md text-dark-primary mt-0.5" aria-hidden="true">check_circle</span>
                        <span>Pessimistic inventory locking during concurrent checkout requests</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-title-md text-dark-primary mt-0.5" aria-hidden="true">check_circle</span>
                        <span>Idempotent REST API endpoints with role-based admin access</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-title-md text-dark-primary mt-0.5" aria-hidden="true">check_circle</span>
                        <span>Multi-container local &amp; staging parity via Docker Compose</span>
                    </li>
                </ul>

                <div class="flex flex-wrap gap-2 pt-1">
                    @foreach (['Laravel', 'PostgreSQL', 'REST API', 'Docker Compose'] as $tech)
                        <x-ui.badge variant="status">{{ $tech }}</x-ui.badge>
                    @endforeach
                </div>

                <footer class="pt-2 flex flex-wrap items-center gap-4">
                    <button
                        type="button"
                        @click="showTopology = !showTopology"
                        x-bind:aria-expanded="showTopology.toString()"
                        class="inline-flex items-center gap-2 font-body text-label-lg text-dark-primary transition-transform duration-state-change ease-state-change hover:translate-x-1"
                    >
                        <span>Inspect Service Topology</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </button>
                </footer>

                <div
                    x-show="showTopology"
                    x-cloak
                    x-transition
                    class="p-4 rounded bg-dark-surface-container border border-dark-outline-variant font-mono text-mono-sm text-dark-on-surface-variant"
                >
                    Gateway (Nginx) -&gt; Auth Service (JWT) -&gt; Order Service (Laravel) -&gt; PostgreSQL Primary + Redis Queue
                </div>
            </div>

            <!-- Software Dashboard Mockup: Enterprise E-Commerce Console -->
            <div class="lg:col-span-7">
                <x-project-mockup-ecommerce />
            </div>
        </div>
    </x-ui.card>

    <!-- Case Study 2: Movie Explorer & Favorites Web App -->
    <x-ui.card variant="action" x-data="{ showApiFlow: false }">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <!-- Software Application Mockup: Movie Explorer UI -->
            <div class="lg:col-span-7 order-2 lg:order-1">
                <x-project-mockup-movie />
            </div>

            <div class="lg:col-span-5 order-1 lg:order-2 flex flex-col gap-5">
                <header class="flex flex-col gap-2">
                    <span class="font-mono text-mono-sm text-dark-primary">CASE STUDY 02 · API INTEGRATION &amp; PERSISTENCE</span>
                    <h3 class="font-headline text-headline-md text-dark-on-surface">Movie Explorer &amp; Favorites Web App</h3>
                </header>

                <p class="font-body text-body-md text-dark-on-surface-variant text-pretty">
                    A responsive discovery client backed by a custom Express.js API gateway. Aggregates external cinema metadata, normalizes search responses, and persists user watchlists in MongoDB.
                </p>

                <ul class="flex flex-col gap-2 font-body text-body-md text-dark-on-surface">
                    <li class="flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-title-md text-dark-primary mt-0.5" aria-hidden="true">check_circle</span>
                        <span>Server-side API proxy protecting upstream keys and normalizing payloads</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-title-md text-dark-primary mt-0.5" aria-hidden="true">check_circle</span>
                        <span>Debounced real-time search with genre filtering and state sync</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-title-md text-dark-primary mt-0.5" aria-hidden="true">check_circle</span>
                        <span>Persistent favorites CRUD endpoints backed by MongoDB</span>
                    </li>
                </ul>

                <div class="flex flex-wrap gap-2 pt-1">
                    @foreach (['React', 'Node.js', 'Express.js', 'MongoDB'] as $tech)
                        <x-ui.badge variant="status">{{ $tech }}</x-ui.badge>
                    @endforeach
                </div>

                <footer class="pt-2 flex flex-wrap items-center gap-4">
                    <button
                        type="button"
                        @click="showApiFlow = !showApiFlow"
                        x-bind:aria-expanded="showApiFlow.toString()"
                        class="inline-flex items-center gap-2 font-body text-label-lg text-dark-primary transition-transform duration-state-change ease-state-change hover:translate-x-1"
                    >
                        <span>Inspect API Flow</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </button>
                </footer>

                <div
                    x-show="showApiFlow"
                    x-cloak
                    x-transition
                    class="p-4 rounded bg-dark-surface-container border border-dark-outline-variant font-mono text-mono-sm text-dark-on-surface-variant"
                >
                    React Client -&gt; Express.js BFF (/api/movies, /api/favorites) -&gt; External TMDB Feed + MongoDB Atlas
                </div>
            </div>
        </div>
    </x-ui.card>
</section>
