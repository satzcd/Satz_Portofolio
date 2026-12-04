<?php

namespace App\Services;

use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Recommendation;
use App\Models\Skill;

class PortfolioDataService
{
    public function getPublicPortfolioData(): array
    {
        $profile = Profile::query()->first();

        $projects = Project::query()
            ->with(['skills', 'images'])
            ->ordered()
            ->get();

        $allSkills = Skill::query()->ordered()->get();

        $stackGroups = collect(Skill::STACK_CATEGORIES)
            ->map(function (string $label, string $categoryKey) use ($allSkills) {
                return [
                    'key' => $categoryKey,
                    'label' => $label,
                    'items' => $allSkills->where('category', $categoryKey)->values(),
                ];
            })
            ->filter(fn (array $group): bool => $group['items']->isNotEmpty())
            ->values();

        $capabilities = $allSkills
            ->where('category', Skill::CAPABILITY_CATEGORY)
            ->values();

        $educations = Education::query()->ordered()->get();
        $experiences = Experience::query()->ordered()->get();
        $certifications = Certification::query()->ordered()->get();
        $recommendations = Recommendation::query()->published()->get();

        return [
            'profile' => $profile,
            'projects' => $projects,
            'stackGroups' => $stackGroups,
            'capabilities' => $capabilities,
            'educations' => $educations,
            'experiences' => $experiences,
            'certifications' => $certifications,
            'recommendations' => $recommendations,
        ];
    }
}
