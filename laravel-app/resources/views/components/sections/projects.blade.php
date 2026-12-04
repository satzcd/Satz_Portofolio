@props(['projects'])

<section id="work" class="max-w-7xl mx-auto px-4 md:px-12 py-16 md:py-24 flex flex-col gap-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-dark-outline-variant pb-6">
        <div class="flex flex-col gap-2">
            <span class="font-mono text-mono-sm text-dark-primary">SELECTED CASE STUDIES</span>
            <h2 data-word-reveal class="font-headline text-headline-lg-mobile md:text-headline-lg text-dark-on-surface">Production Systems &amp; Applications</h2>
        </div>
        <p class="font-body text-body-md text-dark-on-surface-variant max-w-md text-pretty">
            Each project pairs backend service design with a clear operational interface.
        </p>
    </div>

    @forelse ($projects as $project)
        @php
            $reverseOrder = $loop->iteration % 2 === 0;
        @endphp
        <x-ui.card variant="action" x-data="{ showArch: false }" data-motion-card>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <!-- Text Column -->
                <div class="lg:col-span-5 flex flex-col gap-5 {{ $reverseOrder ? 'order-1 lg:order-2' : '' }}">
                    <header class="flex flex-col gap-2">
                        <span class="font-mono text-mono-sm text-dark-primary">
                            {{ $project->kicker ?: strtoupper('CASE STUDY '.str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT).' · '.$project->category) }}
                        </span>
                        <h3 data-word-reveal class="font-headline text-headline-md text-dark-on-surface">{{ $project->title }}</h3>
                    </header>

                    <p class="font-body text-body-md text-dark-on-surface-variant text-pretty">
                        {{ $project->summary }}
                    </p>

                    @if (! empty($project->highlights))
                        <ul class="flex flex-col gap-2 font-body text-body-md text-dark-on-surface">
                            @foreach ($project->highlights as $highlight)
                                <li class="flex items-start gap-2.5">
                                    <span class="material-symbols-outlined text-title-md text-dark-primary mt-0.5" aria-hidden="true">check_circle</span>
                                    <span>{{ $highlight }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    @if ($project->skills->isNotEmpty())
                        <div class="flex flex-wrap gap-2 pt-1">
                            @foreach ($project->skills as $skill)
                                <x-ui.badge variant="status">{{ $skill->name }}</x-ui.badge>
                            @endforeach
                        </div>
                    @endif

                    <footer class="pt-2 flex flex-wrap items-center gap-5">
                        @if ($project->architecture_flow)
                            <button
                                type="button"
                                data-motion-button
                                @click="showArch = !showArch"
                                x-bind:aria-expanded="showArch.toString()"
                                class="inline-flex items-center gap-2 font-body text-label-lg text-dark-primary transition-transform duration-state-change ease-state-change hover:translate-x-1"
                            >
                                <span>{{ $project->mockup_type === 'movie' ? 'Inspect API Flow' : 'Inspect Service Topology' }}</span>
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                            </button>
                        @endif

                        @if ($project->github_url)
                            <a
                                href="{{ $project->github_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 font-mono text-mono-sm text-dark-on-surface-variant hover:text-dark-primary transition-colors"
                            >
                                <span>Repository</span>
                                <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_outward</span>
                            </a>
                        @endif

                        @if ($project->live_demo_url)
                            <a
                                href="{{ $project->live_demo_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 font-mono text-mono-sm text-dark-on-surface-variant hover:text-dark-primary transition-colors"
                            >
                                <span>Live Demo</span>
                                <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_outward</span>
                            </a>
                        @endif
                    </footer>

                    @if ($project->architecture_flow)
                        <div
                            x-show="showArch"
                            x-cloak
                            x-transition
                            class="p-4 rounded bg-dark-surface-container border border-dark-outline-variant font-mono text-mono-sm text-dark-on-surface-variant"
                        >
                            {{ $project->architecture_flow }}
                        </div>
                    @endif
                </div>

                <!-- Visual / Mockup Column -->
                <div class="lg:col-span-7 {{ $reverseOrder ? 'order-2 lg:order-1' : '' }}">
                    @if ($project->thumbnail_url)
                        <div class="aspect-video rounded-md bg-dark-surface-container-lowest border border-dark-outline-variant overflow-hidden">
                            @if ($project->thumbnail_is_video)
                                <video
                                    src="{{ $project->thumbnail_url }}"
                                    autoplay
                                    muted
                                    loop
                                    playsinline
                                    preload="metadata"
                                    aria-label="{{ $project->title }} preview"
                                    class="w-full h-full object-cover"
                                ></video>
                            @else
                                <img
                                    src="{{ $project->thumbnail_url }}"
                                    alt="{{ $project->title }} preview"
                                    loading="lazy"
                                    class="w-full h-full object-cover"
                                >
                            @endif
                        </div>
                    @elseif ($project->mockup_type === 'ecommerce')
                        <x-project-mockup-ecommerce />
                    @elseif ($project->mockup_type === 'movie')
                        <x-project-mockup-movie />
                    @else
                        <div class="rounded-md bg-dark-surface-container-lowest border border-dark-outline-variant p-6 flex flex-col gap-3">
                            <span class="font-mono text-mono-sm text-dark-primary">{{ $project->category }}</span>
                            <p class="font-body text-body-md text-dark-on-surface-variant">{{ $project->description ?: $project->summary }}</p>
                        </div>
                    @endif

                    @if ($project->images->isNotEmpty())
                        <div class="grid grid-cols-3 gap-3 mt-3">
                            @foreach ($project->images as $image)
                                <div class="rounded border border-dark-outline-variant overflow-hidden bg-dark-surface-container-lowest aspect-video">
                                    <img
                                        src="{{ $image->image_url }}"
                                        alt="{{ $image->caption ?: $project->title.' screenshot' }}"
                                        class="w-full h-full object-cover"
                                    >
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </x-ui.card>
    @empty
        <x-ui.card variant="elevated">
            <p class="font-body text-body-md text-dark-on-surface-variant">
                Projects will appear here once published in the admin dashboard.
            </p>
        </x-ui.card>
    @endforelse
</section>
