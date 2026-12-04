@props(['profile' => null])

<footer class="border-t border-dark-outline-variant bg-dark-surface">
    <div class="max-w-7xl mx-auto px-4 md:px-12 py-8 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <span class="font-mono text-mono-sm text-dark-on-surface-variant">
                © {{ date('Y') }} {{ $profile?->full_name ?? 'Satria Armanda Lubis' }}
            </span>
        </div>
        <div class="flex items-center gap-6">
            <a href="mailto:{{ $profile?->email ?? 'satria.armanda@dev.id' }}" class="font-mono text-mono-sm text-dark-on-surface-variant hover:text-dark-primary transition-colors duration-state-change ease-state-change">Email</a>
            @if ($profile?->github_url)
                <a href="{{ $profile->github_url }}" target="_blank" rel="noopener noreferrer" class="font-mono text-mono-sm text-dark-on-surface-variant hover:text-dark-primary transition-colors duration-state-change ease-state-change">GitHub</a>
            @endif
            @if ($profile?->whatsapp_url)
                <a href="{{ $profile->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="font-mono text-mono-sm text-dark-on-surface-variant hover:text-dark-primary transition-colors duration-state-change ease-state-change">WhatsApp</a>
            @endif
        </div>
    </div>
</footer>
