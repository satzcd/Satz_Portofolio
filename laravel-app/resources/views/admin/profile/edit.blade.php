<x-layouts.admin title="Profile & CV — Portfolio Admin">
    <div class="flex flex-col gap-2">
        <span class="font-mono text-mono-sm text-dark-primary">IDENTITY &amp; ASSETS</span>
        <h1 class="font-headline text-headline-lg text-dark-on-surface">Profile &amp; CV Management</h1>
    </div>

    <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="p-6 rounded-lg bg-dark-surface-container-low border border-dark-outline-variant grid grid-cols-1 md:grid-cols-2 gap-5">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-1.5">
            <label for="full_name" class="font-mono text-mono-sm text-dark-on-surface-variant">FULL NAME</label>
            <input id="full_name" name="full_name" type="text" required value="{{ old('full_name', $profile->full_name) }}" class="px-4 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="initials" class="font-mono text-mono-sm text-dark-on-surface-variant">INITIALS</label>
            <input id="initials" name="initials" type="text" required value="{{ old('initials', $profile->initials) }}" class="px-4 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>

        <div class="md:col-span-2 flex flex-col gap-1.5">
            <label for="role_tags" class="font-mono text-mono-sm text-dark-on-surface-variant">ROLE TAGS</label>
            <input id="role_tags" name="role_tags" type="text" required value="{{ old('role_tags', $profile->role_tags) }}" class="px-4 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>

        <div class="md:col-span-2 flex flex-col gap-1.5">
            <label for="headline" class="font-mono text-mono-sm text-dark-on-surface-variant">HERO HEADLINE</label>
            <input id="headline" name="headline" type="text" required value="{{ old('headline', $profile->headline) }}" class="px-4 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>

        <div class="md:col-span-2 flex flex-col gap-1.5">
            <label for="bio" class="font-mono text-mono-sm text-dark-on-surface-variant">BIO</label>
            <textarea id="bio" name="bio" rows="4" required class="px-4 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">{{ old('bio', $profile->bio) }}</textarea>
        </div>

        <div class="md:col-span-2 flex flex-col gap-1.5">
            <label for="education_summary" class="font-mono text-mono-sm text-dark-on-surface-variant">PORTRAIT CAPTION / EDUCATION SUMMARY</label>
            <input id="education_summary" name="education_summary" type="text" value="{{ old('education_summary', $profile->education_summary) }}" class="px-4 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="email" class="font-mono text-mono-sm text-dark-on-surface-variant">PUBLIC EMAIL</label>
            <input id="email" name="email" type="email" required value="{{ old('email', $profile->email) }}" class="px-4 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="github_url" class="font-mono text-mono-sm text-dark-on-surface-variant">GITHUB URL</label>
            <input id="github_url" name="github_url" type="url" value="{{ old('github_url', $profile->github_url) }}" class="px-4 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="whatsapp_number" class="font-mono text-mono-sm text-dark-on-surface-variant">WHATSAPP NUMBER</label>
            <input id="whatsapp_number" name="whatsapp_number" type="text" value="{{ old('whatsapp_number', $profile->whatsapp_number) }}" class="px-4 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
        </div>

        <div class="flex items-center pt-6">
            <label class="inline-flex items-center gap-2 font-body text-body-md text-dark-on-surface">
                <input type="checkbox" name="is_available_for_roles" value="1" @checked(old('is_available_for_roles', $profile->is_available_for_roles))>
                <span>Show &ldquo;Available for roles&rdquo; indicator</span>
            </label>
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="avatar" class="font-mono text-mono-sm text-dark-on-surface-variant">PORTRAIT IMAGE (JPG, PNG, WEBP · MAX 4MB)</label>
            <input id="avatar" name="avatar" type="file" accept=".jpg,.jpeg,.png,.webp" class="font-mono text-mono-sm text-dark-on-surface-variant">
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="cv_file" class="font-mono text-mono-sm text-dark-on-surface-variant">PUBLISHED CV (PDF · MAX 5MB)</label>
            <input id="cv_file" name="cv_file" type="file" accept=".pdf,application/pdf" class="font-mono text-mono-sm text-dark-on-surface-variant">
            @if ($profile->has_cv)
                <span class="font-mono text-mono-sm text-dark-primary">Current file: {{ $profile->cv_original_name }}</span>
            @endif
        </div>

        <div class="md:col-span-2 flex justify-end pt-2">
            <button type="submit" class="px-6 py-3 rounded bg-dark-primary text-dark-on-primary font-body text-label-lg hover:bg-dark-primary-container hover:text-dark-on-primary-container">
                Save Profile &amp; CV
            </button>
        </div>
    </form>
</x-layouts.admin>
