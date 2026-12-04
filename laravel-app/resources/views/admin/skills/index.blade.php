<x-layouts.admin title="Skills & Stack — Portfolio Admin">
    <div class="flex flex-col gap-1">
        <span class="font-mono text-mono-sm text-dark-primary">TECHNICAL INVENTORY</span>
        <h1 class="font-headline text-headline-lg text-dark-on-surface">Skills &amp; Capabilities</h1>
    </div>

    <form method="POST" action="{{ route('admin.skills.store') }}" class="p-6 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant grid grid-cols-1 md:grid-cols-3 gap-4">
        @csrf
        <div class="flex flex-col gap-1">
            <label for="name" class="font-mono text-mono-sm text-dark-on-surface-variant">NAME</label>
            <input id="name" name="name" type="text" required class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>
        <div class="flex flex-col gap-1">
            <label for="category" class="font-mono text-mono-sm text-dark-on-surface-variant">CATEGORY</label>
            <select id="category" name="category" class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
                @foreach ($categories as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex flex-col gap-1">
            <label for="sort_order" class="font-mono text-mono-sm text-dark-on-surface-variant">ORDER</label>
            <input id="sort_order" name="sort_order" type="number" min="0" value="0" required class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>
        <div class="md:col-span-2 flex flex-col gap-1">
            <label for="description" class="font-mono text-mono-sm text-dark-on-surface-variant">DESCRIPTION (FOR CAPABILITIES)</label>
            <input id="description" name="description" type="text" class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>
        <div class="flex flex-col gap-1">
            <label for="icon" class="font-mono text-mono-sm text-dark-on-surface-variant">MATERIAL ICON</label>
            <input id="icon" name="icon" type="text" placeholder="dns, database, layers" class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>
        <div class="md:col-span-3 flex justify-end">
            <button type="submit" class="px-5 py-2.5 rounded bg-dark-primary text-dark-on-primary font-body text-label-lg">Add Skill</button>
        </div>
    </form>

    <div class="rounded-lg bg-dark-surface-container-low border border-dark-outline-variant overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-dark-outline-variant bg-dark-surface-container">
                    <th class="py-3 px-4 font-mono text-mono-sm text-dark-on-surface-variant">Name</th>
                    <th class="py-3 px-4 font-mono text-mono-sm text-dark-on-surface-variant">Category</th>
                    <th class="py-3 px-4 font-mono text-mono-sm text-dark-on-surface-variant">Order</th>
                    <th class="py-3 px-4 font-mono text-mono-sm text-dark-on-surface-variant text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-dark-outline-variant">
                @foreach ($skills as $skill)
                    <tr>
                        <td class="py-3 px-4 font-body text-title-md text-dark-on-surface">{{ $skill->name }}</td>
                        <td class="py-3 px-4 font-mono text-mono-sm text-dark-on-surface-variant">{{ $categories[$skill->category] ?? $skill->category }}</td>
                        <td class="py-3 px-4 font-mono text-mono-sm text-dark-on-surface tabular-nums">{{ $skill->sort_order }}</td>
                        <td class="py-3 px-4 text-right">
                            <form method="POST" action="{{ route('admin.skills.destroy', $skill) }}" class="inline" onsubmit="return confirm('Delete skill?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-mono text-mono-sm text-dark-error hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layouts.admin>
