<x-layouts.admin title="Edit Project — Portfolio Admin">
    <div class="flex items-center justify-between gap-4">
        <h1 class="font-headline text-headline-lg text-dark-on-surface">Edit Project: {{ $project->title }}</h1>
        <a href="{{ route('admin.projects.index') }}" class="font-mono text-mono-sm text-dark-on-surface-variant hover:text-dark-primary">Back to Projects</a>
    </div>

    <form method="POST" action="{{ route('admin.projects.update', $project) }}" enctype="multipart/form-data" class="p-6 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant flex flex-col gap-6">
        @csrf
        @method('PUT')
        @include('admin.projects._form', ['project' => $project, 'skills' => $skills])

        <div class="flex justify-end">
            <button type="submit" class="px-6 py-3 rounded bg-dark-primary text-dark-on-primary font-body text-label-lg hover:bg-dark-primary-container hover:text-dark-on-primary-container">
                Update Project
            </button>
        </div>
    </form>

    @if ($project->images->isNotEmpty())
        <div class="p-6 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant flex flex-col gap-4">
            <h2 class="font-body text-title-lg text-dark-on-surface">Uploaded Gallery</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach ($project->images as $image)
                    <div class="rounded border border-dark-outline-variant bg-dark-surface-container p-2 flex flex-col gap-2">
                        <img src="{{ $image->image_url }}" alt="{{ $image->caption ?: $project->title }}" class="w-full aspect-video object-cover rounded-sm">
                        <form method="POST" action="{{ route('admin.projects.images.destroy', [$project, $image]) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="font-mono text-mono-sm text-dark-error hover:underline">Remove Image</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</x-layouts.admin>
