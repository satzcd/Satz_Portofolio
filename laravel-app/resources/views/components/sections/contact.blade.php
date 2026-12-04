@props(['profile' => null])

@php
    $openFormByDefault = $errors->any() || session()->has('contact_success');
@endphp

<section
    id="contact"
    x-data="{ showForm: {{ $openFormByDefault ? 'true' : 'false' }} }"
    class="border-t border-dark-outline-variant bg-dark-surface-container-lowest"
>
    <div class="max-w-7xl mx-auto px-4 md:px-12 py-16 md:py-24">
        <div class="rounded-lg bg-dark-surface-container-low border border-dark-outline-variant p-8 md:p-12 flex flex-col gap-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-6 flex flex-col gap-4">
                    <span class="font-mono text-mono-sm text-dark-primary">COLLABORATION</span>
                    <h2 data-word-reveal class="font-headline text-display-lg-mobile md:text-display-lg text-dark-on-surface text-balance">Let’s build reliable software together.</h2>
                    <p class="font-body text-body-lg text-dark-on-surface-variant text-pretty max-w-prose">
                        Available for backend engineering roles, API integration contracts, and full-stack web product collaborations.
                    </p>
                    <div class="pt-2 flex flex-wrap items-center gap-3">
                        <x-ui.button variant="primary" type="button" data-motion-button @click="showForm = !showForm" x-bind:aria-expanded="showForm.toString()">
                            <span x-text="showForm ? 'Close Message Form' : 'Start a Conversation'">Start a Conversation</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">mail</span>
                        </x-ui.button>
                    </div>
                </div>

                <div class="lg:col-span-6 flex flex-col gap-4">
                    <x-ui.card variant="interactive" href="mailto:{{ $profile?->email ?? 'satria.armanda@dev.id' }}" data-motion-card>
                        <div class="flex flex-col gap-1">
                            <h3 class="font-body text-title-md text-dark-on-surface">Email</h3>
                            <p class="font-mono text-mono-sm text-dark-on-surface-variant">{{ $profile?->email ?? 'satria.armanda@dev.id' }}</p>
                        </div>
                        <span class="material-symbols-outlined text-title-lg text-dark-primary" aria-hidden="true">arrow_outward</span>
                    </x-ui.card>

                    @if ($profile?->github_url)
                        <x-ui.card variant="interactive" href="{{ $profile->github_url }}" target="_blank" rel="noopener noreferrer" data-motion-card>
                            <div class="flex flex-col gap-1">
                                <h3 class="font-body text-title-md text-dark-on-surface">GitHub</h3>
                                <p class="font-mono text-mono-sm text-dark-on-surface-variant">{{ $profile->github_display }}</p>
                            </div>
                            <span class="material-symbols-outlined text-title-lg text-dark-primary" aria-hidden="true">arrow_outward</span>
                        </x-ui.card>
                    @endif

                    @if ($profile?->whatsapp_number)
                        <x-ui.card variant="interactive" href="{{ $profile->whatsapp_url }}" target="_blank" rel="noopener noreferrer" data-motion-card>
                            <div class="flex flex-col gap-1">
                                <h3 class="font-body text-title-md text-dark-on-surface">WhatsApp</h3>
                                <p class="font-mono text-mono-sm text-dark-on-surface-variant">{{ $profile->whatsapp_number }}</p>
                            </div>
                            <span class="material-symbols-outlined text-title-lg text-dark-primary" aria-hidden="true">arrow_outward</span>
                        </x-ui.card>
                    @endif
                </div>
            </div>

            <!-- Database-Backed Contact Form -->
            <div x-show="showForm" x-cloak x-transition class="pt-8 border-t border-dark-outline-variant">
                @if (session('contact_success'))
                    <div class="mb-6 p-4 rounded bg-dark-secondary-container text-dark-on-secondary-container font-body text-body-md">
                        {{ session('contact_success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('portfolio.contact.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @csrf
                    {{-- Honeypot spam protection field --}}
                    <div class="hidden" aria-hidden="true">
                        <label for="website">Website</label>
                        <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="sender_name" class="font-mono text-mono-sm text-dark-on-surface-variant">YOUR NAME</label>
                        <input
                            id="sender_name"
                            name="sender_name"
                            type="text"
                            required
                            value="{{ old('sender_name') }}"
                            class="px-4 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface font-body text-body-md focus:border-dark-primary focus:outline-none"
                        >
                        @error('sender_name')
                            <span class="font-mono text-mono-sm text-dark-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="sender_email" class="font-mono text-mono-sm text-dark-on-surface-variant">EMAIL ADDRESS</label>
                        <input
                            id="sender_email"
                            name="sender_email"
                            type="email"
                            required
                            value="{{ old('sender_email') }}"
                            class="px-4 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface font-body text-body-md focus:border-dark-primary focus:outline-none"
                        >
                        @error('sender_email')
                            <span class="font-mono text-mono-sm text-dark-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="md:col-span-2 flex flex-col gap-1.5">
                        <label for="subject" class="font-mono text-mono-sm text-dark-on-surface-variant">SUBJECT</label>
                        <input
                            id="subject"
                            name="subject"
                            type="text"
                            required
                            value="{{ old('subject') }}"
                            class="px-4 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface font-body text-body-md focus:border-dark-primary focus:outline-none"
                        >
                        @error('subject')
                            <span class="font-mono text-mono-sm text-dark-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="md:col-span-2 flex flex-col gap-1.5">
                        <label for="message" class="font-mono text-mono-sm text-dark-on-surface-variant">MESSAGE</label>
                        <textarea
                            id="message"
                            name="message"
                            rows="4"
                            required
                            class="px-4 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface font-body text-body-md focus:border-dark-primary focus:outline-none"
                        >{{ old('message') }}</textarea>
                        @error('message')
                            <span class="font-mono text-mono-sm text-dark-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="md:col-span-2 flex justify-end">
                        <x-ui.button variant="primary" type="submit">
                            <span>Send Message</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">send</span>
                        </x-ui.button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
