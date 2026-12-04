<x-layouts.admin title="Projects — Portfolio Admin">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-col gap-1">
            <span class="font-mono text-mono-sm text-dark-primary">CASE STUDIES</span>
            <h1 class="font-headline text-headline-lg text-dark-on-surface">Projects</h1>
        </div>
        <a href="{{ route('admin.projects.create') }}" class="px-5 py-2.5 rounded bg-dark-primary text-dark-on-primary font-body text-label-lg hover:bg-dark-primary-container hover:text-dark-on-primary-container">
            New Project
        </a>
    </div>

    <div class="rounded-lg bg-dark-surface-container-low border border-dark-outline-variant overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-dark-outline-variant bg-dark-surface-container">
                    <th class="py-3 px-4 font-mono text-mono-sm text-dark-on-surface-variant">Order</th>
                    <th class="py-3 px-4 font-mono text-mono-sm text-dark-on-surface-variant">Project</th>
                    <th class="py-3 px-4 font-mono text-mono-sm text-dark-on-surface-variant">Category</th>
                    <th class="py-3 px-4 font-mono text-mono-sm text-dark-on-surface-variant">Featured</th>
                    <th class="py-3 px-4 font-mono text-mono-sm text-dark-on-surface-variant text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-dark-outline-variant">
                @forelse ($projects as $project)
                    <tr>
                        <td class="py-3 px-4 font-mono text-mono-sm text-dark-on-surface tabular-nums">{{ $project->sort_order }}</td>
                        <td class="py-3 px-4">
                            <p class="font-body text-title-md text-dark-on-surface">{{ $project->title }}</p>
                            <p class="font-mono text-mono-sm text-dark-on-surface-variant">{{ $project->skills->pluck('name')->implode(', ') }}</p>
                        </td>
                        <td class="py-3 px-4 font-body text-body-md text-dark-on-surface-variant">{{ $project->category }}</td>
                        <td class="py-3 px-4 font-mono text-mono-sm {{ $project->is_featured ? 'text-dark-primary' : 'text-dark-on-surface-variant' }}">
                            {{ $project->is_featured ? 'Featured' : 'Standard' }}
                        </td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-3">
                            <a href="{{ route('admin.projects.edit', $project) }}" class="font-mono text-mono-sm text-dark-primary hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" class="inline" onsubmit="return confirm('Delete this project?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-mono text-mono-sm text-dark-error hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-6 px-4 text-center font-body text-body-md text-dark-on-surface-variant">No projects found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $projects->links() }}
</x-layouts.admin>
