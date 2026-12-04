@props(['project' => null, 'skills' => collect()])

@php
    $selectedSkills = old('skills', $project?->skills->pluck('id')->all() ?? []);
    $highlightsValue = old('highlights_text', $project && is_array($project->highlights) ? implode("\n", $project->highlights) : '');
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="flex flex-col gap-1.5">
        <label for="title" class="font-mono text-mono-sm text-dark-on-surface-variant">TITLE</label>
        <input id="title" name="title" type="text" required value="{{ old('title', $project?->title) }}" class="px-4 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="slug" class="font-mono text-mono-sm text-dark-on-surface-variant">SLUG (OPTIONAL)</label>
        <input id="slug" name="slug" type="text" value="{{ old('slug', $project?->slug) }}" class="px-4 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="category" class="font-mono text-mono-sm text-dark-on-surface-variant">CATEGORY</label>
        <input id="category" name="category" type="text" required value="{{ old('category', $project?->category) }}" class="px-4 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="kicker" class="font-mono text-mono-sm text-dark-on-surface-variant">CASE STUDY KICKER</label>
        <input id="kicker" name="kicker" type="text" value="{{ old('kicker', $project?->kicker) }}" class="px-4 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
    </div>

    <div class="md:col-span-2 flex flex-col gap-1.5">
        <label for="summary" class="font-mono text-mono-sm text-dark-on-surface-variant">SUMMARY</label>
        <textarea id="summary" name="summary" rows="3" required class="px-4 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">{{ old('summary', $project?->summary) }}</textarea>
    </div>

    <div class="md:col-span-2 flex flex-col gap-1.5">
        <label for="description" class="font-mono text-mono-sm text-dark-on-surface-variant">DETAILED DESCRIPTION</label>
        <textarea id="description" name="description" rows="4" class="px-4 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">{{ old('description', $project?->description) }}</textarea>
    </div>

    <div class="md:col-span-2 flex flex-col gap-1.5">
        <label for="highlights_text" class="font-mono text-mono-sm text-dark-on-surface-variant">HIGHLIGHTS (ONE BULLET PER LINE)</label>
        <textarea id="highlights_text" name="highlights_text" rows="3" class="px-4 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">{{ $highlightsValue }}</textarea>
    </div>

    <div class="md:col-span-2 flex flex-col gap-1.5">
        <label for="architecture_flow" class="font-mono text-mono-sm text-dark-on-surface-variant">ARCHITECTURE / API FLOW</label>
        <input id="architecture_flow" name="architecture_flow" type="text" value="{{ old('architecture_flow', $project?->architecture_flow) }}" class="px-4 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="github_url" class="font-mono text-mono-sm text-dark-on-surface-variant">GITHUB REPOSITORY URL</label>
        <input id="github_url" name="github_url" type="url" value="{{ old('github_url', $project?->github_url) }}" class="px-4 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="live_demo_url" class="font-mono text-mono-sm text-dark-on-surface-variant">LIVE DEMO URL</label>
        <input id="live_demo_url" name="live_demo_url" type="url" value="{{ old('live_demo_url', $project?->live_demo_url) }}" class="px-4 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="mockup_type" class="font-mono text-mono-sm text-dark-on-surface-variant">BUILT-IN MOCKUP TEMPLATE (OPTIONAL)</label>
        <select id="mockup_type" name="mockup_type" class="px-4 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
            <option value="">Use uploaded thumbnail / summary</option>
            <option value="ecommerce" @selected(old('mockup_type', $project?->mockup_type) === 'ecommerce')>E-Commerce Operations Console</option>
            <option value="movie" @selected(old('mockup_type', $project?->mockup_type) === 'movie')>CineVault Explorer UI</option>
        </select>
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="sort_order" class="font-mono text-mono-sm text-dark-on-surface-variant">DISPLAY ORDER</label>
        <input id="sort_order" name="sort_order" type="number" min="0" required value="{{ old('sort_order', $project?->sort_order ?? 0) }}" class="px-4 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
    </div>

    <div class="md:col-span-2 flex flex-col gap-2">
        <span class="font-mono text-mono-sm text-dark-on-surface-variant">TECHNOLOGIES USED</span>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
            @foreach ($skills as $skill)
                <label class="inline-flex items-center gap-2 p-2 rounded bg-dark-surface-container border border-dark-outline-variant font-mono text-mono-sm text-dark-on-surface">
                    <input type="checkbox" name="skills[]" value="{{ $skill->id }}" @checked(in_array($skill->id, $selectedSkills))>
                    <span>{{ $skill->name }}</span>
                </label>
            @endforeach
        </div>
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="thumbnail" class="font-mono text-mono-sm text-dark-on-surface-variant">THUMBNAIL IMAGE OR VIDEO</label>
        <input id="thumbnail" name="thumbnail" type="file" accept=".jpg,.jpeg,.png,.webp,.mp4,.webm,image/jpeg,image/png,image/webp,video/mp4,video/webm" class="font-mono text-mono-sm text-dark-on-surface-variant">
        <span class="font-mono text-mono-sm text-dark-on-surface-variant">JPG, PNG, WebP (max 4MB) or MP4/WebM video (max 20MB; muted, looping preview).</span>
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="gallery" class="font-mono text-mono-sm text-dark-on-surface-variant">GALLERY IMAGES (UP TO 6)</label>
        <input id="gallery" name="gallery[]" type="file" multiple accept=".jpg,.jpeg,.png,.webp" class="font-mono text-mono-sm text-dark-on-surface-variant">
    </div>

    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2 font-body text-body-md text-dark-on-surface">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project?->is_featured ?? true))>
            <span>Feature on public portfolio</span>
        </label>
    </div>
</div>
