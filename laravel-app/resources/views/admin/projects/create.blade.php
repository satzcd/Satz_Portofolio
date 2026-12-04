<x-layouts.admin title="Create Project — Portfolio Admin">
    <div class="flex items-center justify-between gap-4">
        <h1 class="font-headline text-headline-lg text-dark-on-surface">Create Project</h1>
        <a href="{{ route('admin.projects.index') }}" class="font-mono text-mono-sm text-dark-on-surface-variant hover:text-dark-primary">Back to Projects</a>
    </div>

    <form method="POST" action="{{ route('admin.projects.store') }}" enctype="multipart/form-data" class="p-6 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant flex flex-col gap-6">
        @csrf
        @include('admin.projects._form', ['skills' => $skills])

        <div class="flex justify-end">
            <button type="submit" class="px-6 py-3 rounded bg-dark-primary text-dark-on-primary font-body text-label-lg hover:bg-dark-primary-container hover:text-dark-on-primary-container">
                Save Project
            </button>
        </div>
    </form>
</x-layouts.admin>
