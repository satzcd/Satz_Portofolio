<x-layouts.admin title="Message Detail — Portfolio Admin">
    <div class="flex items-center justify-between gap-4">
        <h1 class="font-headline text-headline-lg text-dark-on-surface">{{ $message->subject }}</h1>
        <a href="{{ route('admin.messages.index') }}" class="font-mono text-mono-sm text-dark-on-surface-variant hover:text-dark-primary">Back to Inbox</a>
    </div>

    <div class="p-6 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant flex flex-col gap-5">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-dark-outline-variant pb-4">
            <div>
                <p class="font-body text-title-md text-dark-on-surface">{{ $message->sender_name }}</p>
                <p class="font-mono text-mono-sm text-dark-primary">{{ $message->sender_email }}</p>
            </div>
            <div class="text-right font-mono text-mono-sm text-dark-on-surface-variant">
                <p>{{ $message->created_at?->toDayDateTimeString() }}</p>
                <p>IP: {{ $message->ip_address ?: 'N/A' }}</p>
            </div>
        </div>

        <div class="font-body text-body-lg text-dark-on-surface whitespace-pre-line">
            {{ $message->message }}
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-dark-outline-variant">
            <a href="mailto:{{ $message->sender_email }}?subject={{ rawurlencode('Re: '.$message->subject) }}" class="px-5 py-2.5 rounded bg-dark-primary text-dark-on-primary font-body text-label-lg">
                Reply via Email
            </a>
            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Delete this message?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-5 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-error font-body text-label-lg">
                    Delete Message
                </button>
            </form>
        </div>
    </div>
</x-layouts.admin>
