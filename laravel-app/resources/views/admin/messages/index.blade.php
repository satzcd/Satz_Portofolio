<x-layouts.admin title="Contact Messages — Portfolio Admin">
    <div class="flex flex-col gap-1">
        <span class="font-mono text-mono-sm text-dark-primary">INBOX</span>
        <h1 class="font-headline text-headline-lg text-dark-on-surface">Contact Messages</h1>
    </div>

    <div class="rounded-lg bg-dark-surface-container-low border border-dark-outline-variant overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-dark-outline-variant bg-dark-surface-container">
                    <th class="py-3 px-4 font-mono text-mono-sm text-dark-on-surface-variant">Sender</th>
                    <th class="py-3 px-4 font-mono text-mono-sm text-dark-on-surface-variant">Subject</th>
                    <th class="py-3 px-4 font-mono text-mono-sm text-dark-on-surface-variant">Status</th>
                    <th class="py-3 px-4 font-mono text-mono-sm text-dark-on-surface-variant">Received</th>
                    <th class="py-3 px-4 font-mono text-mono-sm text-dark-on-surface-variant text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-dark-outline-variant">
                @forelse ($messages as $message)
                    <tr>
                        <td class="py-3 px-4">
                            <p class="font-body text-title-md text-dark-on-surface">{{ $message->sender_name }}</p>
                            <p class="font-mono text-mono-sm text-dark-on-surface-variant">{{ $message->sender_email }}</p>
                        </td>
                        <td class="py-3 px-4 font-body text-body-md text-dark-on-surface">{{ $message->subject }}</td>
                        <td class="py-3 px-4 font-mono text-mono-sm {{ $message->is_read ? 'text-dark-on-surface-variant' : 'text-dark-primary' }}">
                            {{ $message->is_read ? 'Read' : 'Unread' }}
                        </td>
                        <td class="py-3 px-4 font-mono text-mono-sm text-dark-on-surface-variant whitespace-nowrap">
                            {{ $message->created_at?->diffForHumans() }}
                        </td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-3">
                            <a href="{{ route('admin.messages.show', $message) }}" class="font-mono text-mono-sm text-dark-primary hover:underline">View</a>
                            @if (! $message->is_read)
                                <form method="POST" action="{{ route('admin.messages.read', $message) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="font-mono text-mono-sm text-dark-on-surface-variant hover:text-dark-primary">Mark Read</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" class="inline" onsubmit="return confirm('Delete this message?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-mono text-mono-sm text-dark-error hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-6 px-4 text-center font-body text-body-md text-dark-on-surface-variant">No contact messages yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $messages->links() }}
</x-layouts.admin>
