<x-layouts.admin title="Recommendations — Portfolio Admin">
    <div class="flex flex-col gap-1">
        <span class="font-mono text-mono-sm text-dark-primary">ENDORSEMENTS</span>
        <h1 class="font-headline text-headline-lg text-dark-on-surface">Recommendations</h1>
    </div>

    <form method="POST" action="{{ route('admin.recommendations.store') }}" class="p-6 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant grid grid-cols-1 md:grid-cols-2 gap-4">
        @csrf
        <div class="flex flex-col gap-1">
            <label for="author_name" class="font-mono text-mono-sm text-dark-on-surface-variant">AUTHOR NAME</label>
            <input id="author_name" name="author_name" type="text" required class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>
        <div class="flex flex-col gap-1">
            <label for="author_role" class="font-mono text-mono-sm text-dark-on-surface-variant">AUTHOR ROLE</label>
            <input id="author_role" name="author_role" type="text" required class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>
        <div class="flex flex-col gap-1">
            <label for="organization" class="font-mono text-mono-sm text-dark-on-surface-variant">ORGANIZATION</label>
            <input id="organization" name="organization" type="text" class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>
        <div class="flex flex-col gap-1">
            <label for="sort_order" class="font-mono text-mono-sm text-dark-on-surface-variant">ORDER</label>
            <input id="sort_order" name="sort_order" type="number" min="0" value="0" required class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>
        <div class="md:col-span-2 flex flex-col gap-1">
            <label for="quote" class="font-mono text-mono-sm text-dark-on-surface-variant">RECOMMENDATION QUOTE</label>
            <textarea id="quote" name="quote" rows="3" required class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface"></textarea>
        </div>
        <div class="md:col-span-2 flex items-center justify-between">
            <label class="inline-flex items-center gap-2 font-body text-body-md text-dark-on-surface">
                <input type="checkbox" name="is_published" value="1" checked>
                <span>Publish on portfolio</span>
            </label>
            <button type="submit" class="px-5 py-2.5 rounded bg-dark-primary text-dark-on-primary font-body text-label-lg">Add Recommendation</button>
        </div>
    </form>

    <div class="flex flex-col gap-4">
        @forelse ($recommendations as $recommendation)
            <div x-data="{ editing: false }" class="p-5 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant flex flex-col gap-3">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="font-body text-title-md text-dark-on-surface">{{ $recommendation->author_name }}</h2>
                        <p class="font-mono text-mono-sm text-dark-primary">{{ $recommendation->author_role }}{{ $recommendation->organization ? ' · '.$recommendation->organization : '' }}</p>
                        <p class="font-body text-body-md text-dark-on-surface-variant mt-2">&ldquo;{{ $recommendation->quote }}&rdquo;</p>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <button type="button" @click="editing = !editing" class="font-mono text-mono-sm text-dark-primary hover:underline">Edit</button>
                        <form method="POST" action="{{ route('admin.recommendations.destroy', $recommendation) }}" onsubmit="return confirm('Delete recommendation?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="font-mono text-mono-sm text-dark-error hover:underline">Delete</button>
                        </form>
                    </div>
                </div>

                <form x-show="editing" x-cloak method="POST" action="{{ route('admin.recommendations.update', $recommendation) }}" class="pt-4 border-t border-dark-outline-variant grid grid-cols-1 md:grid-cols-2 gap-3">
                    @csrf
                    @method('PUT')
                    <input name="author_name" type="text" required value="{{ $recommendation->author_name }}" class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
                    <input name="author_role" type="text" required value="{{ $recommendation->author_role }}" class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
                    <input name="organization" type="text" value="{{ $recommendation->organization }}" class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
                    <input name="sort_order" type="number" min="0" required value="{{ $recommendation->sort_order }}" class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
                    <textarea name="quote" rows="2" required class="md:col-span-2 px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">{{ $recommendation->quote }}</textarea>
                    <div class="md:col-span-2 flex items-center justify-between">
                        <label class="inline-flex items-center gap-2 font-body text-body-md text-dark-on-surface">
                            <input type="checkbox" name="is_published" value="1" @checked($recommendation->is_published)>
                            <span>Published</span>
                        </label>
                        <button type="submit" class="px-4 py-2 rounded bg-dark-primary text-dark-on-primary font-body text-label-lg">Update</button>
                    </div>
                </form>
            </div>
        @empty
            <p class="font-body text-body-md text-dark-on-surface-variant">No recommendations added yet.</p>
        @endforelse
    </div>
</x-layouts.admin>
