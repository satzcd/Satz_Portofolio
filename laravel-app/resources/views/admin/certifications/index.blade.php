<x-layouts.admin title="Certifications — Portfolio Admin">
    <div class="flex flex-col gap-1">
        <span class="font-mono text-mono-sm text-dark-primary">CREDENTIALS</span>
        <h1 class="font-headline text-headline-lg text-dark-on-surface">Certifications &amp; Training</h1>
    </div>

    <form method="POST" action="{{ route('admin.certifications.store') }}" class="p-6 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant grid grid-cols-1 md:grid-cols-2 gap-4">
        @csrf
        <div class="flex flex-col gap-1">
            <label for="title" class="font-mono text-mono-sm text-dark-on-surface-variant">TITLE</label>
            <input id="title" name="title" type="text" required class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>
        <div class="flex flex-col gap-1">
            <label for="issuer" class="font-mono text-mono-sm text-dark-on-surface-variant">ISSUER</label>
            <input id="issuer" name="issuer" type="text" class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>
        <div class="flex flex-col gap-1">
            <label for="credential_summary" class="font-mono text-mono-sm text-dark-on-surface-variant">SUMMARY TAGS</label>
            <input id="credential_summary" name="credential_summary" type="text" placeholder="Laravel · Express.js · API Design" class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>
        <div class="flex flex-col gap-1">
            <label for="credential_url" class="font-mono text-mono-sm text-dark-on-surface-variant">CREDENTIAL URL</label>
            <input id="credential_url" name="credential_url" type="url" class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>
        <input type="hidden" name="sort_order" value="0">
        <div class="md:col-span-2 flex justify-end">
            <button type="submit" class="px-5 py-2.5 rounded bg-dark-primary text-dark-on-primary font-body text-label-lg">Add Certification</button>
        </div>
    </form>

    <div class="flex flex-col gap-4">
        @foreach ($certifications as $cert)
            <div x-data="{ editing: false }" class="p-5 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant flex flex-col gap-3">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="font-body text-title-md text-dark-on-surface">{{ $cert->title }}</h2>
                        <p class="font-mono text-mono-sm text-dark-on-surface-variant">{{ $cert->credential_summary ?: $cert->issuer }}</p>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <button type="button" @click="editing = !editing" class="font-mono text-mono-sm text-dark-primary hover:underline">Edit</button>
                        <form method="POST" action="{{ route('admin.certifications.destroy', $cert) }}" onsubmit="return confirm('Delete certification?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="font-mono text-mono-sm text-dark-error hover:underline">Delete</button>
                        </form>
                    </div>
                </div>

                <form x-show="editing" x-cloak method="POST" action="{{ route('admin.certifications.update', $cert) }}" class="pt-4 border-t border-dark-outline-variant grid grid-cols-1 md:grid-cols-2 gap-3">
                    @csrf
                    @method('PUT')
                    <input name="title" type="text" required value="{{ $cert->title }}" class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
                    <input name="issuer" type="text" value="{{ $cert->issuer }}" class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
                    <input name="credential_summary" type="text" value="{{ $cert->credential_summary }}" class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
                    <input name="credential_url" type="url" value="{{ $cert->credential_url }}" class="px-3 py-2 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
                    <input type="hidden" name="sort_order" value="{{ $cert->sort_order }}">
                    <div class="md:col-span-2 flex justify-end">
                        <button type="submit" class="px-4 py-2 rounded bg-dark-primary text-dark-on-primary font-body text-label-lg">Update</button>
                    </div>
                </form>
            </div>
        @endforeach
    </div>
</x-layouts.admin>
