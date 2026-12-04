<x-layouts.admin title="Dashboard — Portfolio Admin">
    <div class="flex flex-col gap-2">
        <span class="font-mono text-mono-sm text-dark-primary">OVERVIEW</span>
        <h1 class="font-headline text-headline-lg text-dark-on-surface">Portfolio Dashboard</h1>
    </div>

    <!-- Summary Metrics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-5 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant flex flex-col gap-1">
            <span class="font-mono text-mono-sm text-dark-on-surface-variant">TOTAL PROJECTS</span>
            <span class="font-headline text-headline-lg text-dark-on-surface tabular-nums">{{ $stats['projects'] }}</span>
        </div>
        <div class="p-5 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant flex flex-col gap-1">
            <span class="font-mono text-mono-sm text-dark-on-surface-variant">SKILLS &amp; CAPABILITIES</span>
            <span class="font-headline text-headline-lg text-dark-on-surface tabular-nums">{{ $stats['skills'] }}</span>
        </div>
        <div class="p-5 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant flex flex-col gap-1">
            <span class="font-mono text-mono-sm text-dark-on-surface-variant">CERTIFICATIONS</span>
            <span class="font-headline text-headline-lg text-dark-on-surface tabular-nums">{{ $stats['certifications'] }}</span>
        </div>
        <div class="p-5 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant flex flex-col gap-1">
            <span class="font-mono text-mono-sm text-dark-on-surface-variant">CONTACT MESSAGES</span>
            <span class="font-headline text-headline-lg text-dark-on-surface tabular-nums">
                {{ $stats['messages'] }}
                @if ($stats['unread_messages'] > 0)
                    <span class="font-mono text-mono-sm text-dark-primary">({{ $stats['unread_messages'] }} unread)</span>
                @endif
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Messages -->
        <section class="p-6 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <h2 class="font-body text-title-lg text-dark-on-surface">Recent Contact Messages</h2>
                <a href="{{ route('admin.messages.index') }}" class="font-mono text-mono-sm text-dark-primary hover:underline">View All</a>
            </div>

            @forelse ($recentMessages as $message)
                <a href="{{ route('admin.messages.show', $message) }}" class="p-3 rounded bg-dark-surface-container border border-dark-outline-variant flex items-center justify-between gap-3 hover:border-dark-primary">
                    <div class="min-w-0">
                        <p class="font-body text-title-md text-dark-on-surface truncate">{{ $message->subject }}</p>
                        <p class="font-mono text-mono-sm text-dark-on-surface-variant truncate">{{ $message->sender_name }} · {{ $message->sender_email }}</p>
                    </div>
                    <span class="font-mono text-mono-sm {{ $message->is_read ? 'text-dark-on-surface-variant' : 'text-dark-primary' }} shrink-0">
                        {{ $message->is_read ? 'Read' : 'Unread' }}
                    </span>
                </a>
            @empty
                <p class="font-body text-body-md text-dark-on-surface-variant">No contact messages received yet.</p>
            @endforelse
        </section>

        <!-- Recent Projects -->
        <section class="p-6 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <h2 class="font-body text-title-lg text-dark-on-surface">Recent Projects</h2>
                <a href="{{ route('admin.projects.index') }}" class="font-mono text-mono-sm text-dark-primary hover:underline">Manage</a>
            </div>

            @forelse ($recentProjects as $project)
                <a href="{{ route('admin.projects.edit', $project) }}" class="p-3 rounded bg-dark-surface-container border border-dark-outline-variant flex items-center justify-between gap-3 hover:border-dark-primary">
                    <div class="min-w-0">
                        <p class="font-body text-title-md text-dark-on-surface truncate">{{ $project->title }}</p>
                        <p class="font-mono text-mono-sm text-dark-on-surface-variant truncate">{{ $project->category }}</p>
                    </div>
                    <span class="font-mono text-mono-sm text-dark-primary shrink-0">
                        {{ $project->is_featured ? 'Featured' : 'Standard' }}
                    </span>
                </a>
            @empty
                <p class="font-body text-body-md text-dark-on-surface-variant">No projects created yet.</p>
            @endforelse
        </section>
    </div>
</x-layouts.admin>
