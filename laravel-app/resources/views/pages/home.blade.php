<x-layouts.app :profile="$profile" :stack-groups="$stackGroups">
    <x-sections.hero :profile="$profile" />
    <x-sections.highlights />
    <x-sections.projects :projects="$projects" />

    <section id="skills" class="border-t border-dark-outline-variant bg-dark-surface-container-lowest">
        <div class="max-w-7xl mx-auto px-4 md:px-12 py-16 md:py-24 flex flex-col gap-16">
            <x-sections.tech-stack :stack-groups="$stackGroups" />
            <x-sections.capabilities :capabilities="$capabilities" />
        </div>
    </section>

    <x-sections.credentials
        :educations="$educations"
        :experiences="$experiences"
        :certifications="$certifications"
    />

    <x-sections.recommendations :recommendations="$recommendations" />

    <x-sections.contact :profile="$profile" />
</x-layouts.app>
