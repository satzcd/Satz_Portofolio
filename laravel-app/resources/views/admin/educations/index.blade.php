<x-layouts.admin title="Education — Portfolio Admin">
    <div class="flex flex-col gap-1">
        <span class="font-mono text-mono-sm text-dark-primary">ACADEMIC RECORD</span>
        <h1 class="font-headline text-headline-lg text-dark-on-surface">Education</h1>
    </div>

    <form method="POST" action="{{ route('admin.educations.store') }}" class="p-6 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant grid grid-cols-1 md:grid-cols-2 gap-4">
        @csrf
        <div class="flex flex-col gap-1">
            <label for="degree" class="font-mono text-mono-sm text-dark-on-surface-variant">DEGREE / PROGRAM</label>
            <input id="degree" name="degree" type="text" required class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>
        <div class="flex flex-col gap-1">
            <label for="institution" class="font-mono text-mono-sm text-dark-on-surface-variant">INSTITUTION</label>
            <input id="institution" name="institution" type="text" required class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>
        <div class="flex flex-col gap-1">
            <label for="start_year" class="font-mono text-mono-sm text-dark-on-surface-variant">START YEAR</label>
            <input id="start_year" name="start_year" type="number" min="1990" max="2100" class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>
        <div class="flex flex-col gap-1">
            <label for="end_year" class="font-mono text-mono-sm text-dark-on-surface-variant">END YEAR</label>
            <input id="end_year" name="end_year" type="number" min="1990" max="2100" class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>
        <input type="hidden" name="sort_order" value="0">
        <div class="md:col-span-2 flex flex-col gap-1">
            <label for="description" class="font-mono text-mono-sm text-dark-on-surface-variant">DESCRIPTION</label>
            <textarea id="description" name="description" rows="2" class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface"></textarea>
        </div>
        <div class="md:col-span-2 flex justify-end">
            <button type="submit" class="px-5 py-2.5 rounded bg-dark-primary text-dark-on-primary font-body text-label-lg">Add Education</button>
        </div>
    </form>

    <div class="flex flex-col gap-4">
        @foreach ($educations as $education)
            <div x-data="{ editing: false }" class="p-5 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant flex flex-col gap-3">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="font-body text-title-md text-dark-on-surface">{{ $education->degree }}</h2>
                        <p class="font-mono text-mono-sm text-dark-primary">{{ $education->institution }}</p>
                        @if ($education->description)
                            <p class="font-body text-body-md text-dark-on-surface-variant mt-2">{{ $education->description }}</p>
                        @endif
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <button type="button" @click="editing = !editing" class="font-mono text-mono-sm text-dark-primary hover:underline">Edit</button>
                        <form method="POST" action="{{ route('admin.educations.destroy', $education) }}" onsubmit="return confirm('Delete education record?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="font-mono text-mono-sm text-dark-error hover:underline">Delete</button>
                        </form>
                    </div>
                </div>

                <form x-show="editing" x-cloak method="POST" action="{{ route('admin.educations.update', $education) }}" class="pt-4 border-t border-dark-outline-variant grid grid-cols-1 md:grid-cols-2 gap-3">
                    @csrf
                    @method('PUT')
                    <input name="degree" type="text" required value="{{ $education->degree }}" class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
                    <input name="institution" type="text" required value="{{ $education->institution }}" class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
                    <input name="start_year" type="number" value="{{ $education->start_year }}" class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
                    <input name="end_year" type="number" value="{{ $education->end_year }}" class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
                    <input type="hidden" name="sort_order" value="{{ $education->sort_order }}">
                    <textarea name="description" rows="2" class="md:col-span-2 px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">{{ $education->description }}</textarea>
                    <div class="md:col-span-2 flex justify-end">
                        <button type="submit" class="px-4 py-2 rounded bg-dark-primary text-dark-on-primary font-body text-label-lg">Update</button>
                    </div>
                </form>
            </div>
        @endforeach
    </div>
</x-layouts.admin>
