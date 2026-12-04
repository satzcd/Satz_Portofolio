<x-layouts.admin title="Experience — Portfolio Admin">
    <div class="flex flex-col gap-1">
        <span class="font-mono text-mono-sm text-dark-primary">BACKGROUND</span>
        <h1 class="font-headline text-headline-lg text-dark-on-surface">Experience</h1>
    </div>

    <form method="POST" action="{{ route('admin.experiences.store') }}" class="p-6 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant grid grid-cols-1 md:grid-cols-2 gap-4">
        @csrf
        <div class="flex flex-col gap-1">
            <label for="role_title" class="font-mono text-mono-sm text-dark-on-surface-variant">ROLE TITLE</label>
            <input id="role_title" name="role_title" type="text" required class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>
        <div class="flex flex-col gap-1">
            <label for="organization" class="font-mono text-mono-sm text-dark-on-surface-variant">ORGANIZATION</label>
            <input id="organization" name="organization" type="text" required class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>
        <div class="flex flex-col gap-1">
            <label for="employment_type" class="font-mono text-mono-sm text-dark-on-surface-variant">TYPE</label>
            <input id="employment_type" name="employment_type" type="text" value="Organizational" required class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>
        <div class="flex flex-col gap-1">
            <label for="sort_order" class="font-mono text-mono-sm text-dark-on-surface-variant">ORDER</label>
            <input id="sort_order" name="sort_order" type="number" min="0" value="0" required class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>
        <div class="flex flex-col gap-1">
            <label for="start_date" class="font-mono text-mono-sm text-dark-on-surface-variant">START DATE</label>
            <input id="start_date" name="start_date" type="date" class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>
        <div class="flex flex-col gap-1">
            <label for="end_date" class="font-mono text-mono-sm text-dark-on-surface-variant">END DATE</label>
            <input id="end_date" name="end_date" type="date" class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>
        <div class="md:col-span-2 flex flex-col gap-1">
            <label for="description" class="font-mono text-mono-sm text-dark-on-surface-variant">DESCRIPTION</label>
            <textarea id="description" name="description" rows="3" required class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface"></textarea>
        </div>
        <div class="md:col-span-2 flex items-center justify-between">
            <label class="inline-flex items-center gap-2 font-body text-body-md text-dark-on-surface">
                <input type="checkbox" name="is_current" value="1">
                <span>Current role</span>
            </label>
            <button type="submit" class="px-5 py-2.5 rounded bg-dark-primary text-dark-on-primary font-body text-label-lg">Add Experience</button>
        </div>
    </form>

    <div class="flex flex-col gap-4">
        @foreach ($experiences as $experience)
            <div x-data="{ editing: false }" class="p-5 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant flex flex-col gap-3">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="font-body text-title-md text-dark-on-surface">{{ $experience->role_title }}</h2>
                        <p class="font-mono text-mono-sm text-dark-primary">{{ $experience->organization }} · {{ $experience->employment_type }}</p>
                        <p class="font-body text-body-md text-dark-on-surface-variant mt-2">{{ $experience->description }}</p>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <button type="button" @click="editing = !editing" class="font-mono text-mono-sm text-dark-primary hover:underline">Edit</button>
                        <form method="POST" action="{{ route('admin.experiences.destroy', $experience) }}" onsubmit="return confirm('Delete experience?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="font-mono text-mono-sm text-dark-error hover:underline">Delete</button>
                        </form>
                    </div>
                </div>

                <form x-show="editing" x-cloak method="POST" action="{{ route('admin.experiences.update', $experience) }}" class="pt-4 border-t border-dark-outline-variant grid grid-cols-1 md:grid-cols-2 gap-3">
                    @csrf
                    @method('PUT')
                    <input name="role_title" type="text" required value="{{ $experience->role_title }}" class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
                    <input name="organization" type="text" required value="{{ $experience->organization }}" class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
                    <input name="employment_type" type="text" required value="{{ $experience->employment_type }}" class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
                    <input name="sort_order" type="number" min="0" required value="{{ $experience->sort_order }}" class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
                    <textarea name="description" rows="2" required class="md:col-span-2 px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">{{ $experience->description }}</textarea>
                    <div class="md:col-span-2 flex justify-end">
                        <button type="submit" class="px-4 py-2 rounded bg-dark-primary text-dark-on-primary font-body text-label-lg">Update</button>
                    </div>
                </form>
            </div>
        @endforeach
    </div>
</x-layouts.admin>
