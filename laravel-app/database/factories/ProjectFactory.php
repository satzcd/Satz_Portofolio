<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->words(3, true);

        return [
            'title' => Str::title($title),
            'slug' => Str::slug($title),
            'kicker' => 'CASE STUDY · BACKEND ENGINEERING',
            'category' => 'Backend & API',
            'summary' => fake()->paragraph(),
            'description' => fake()->paragraphs(2, true),
            'highlights' => [
                fake()->sentence(),
                fake()->sentence(),
            ],
            'architecture_flow' => 'Client -> API Gateway -> Laravel Service -> MySQL',
            'mockup_type' => null,
            'github_url' => 'https://github.com/satzcd',
            'live_demo_url' => null,
            'thumbnail_path' => null,
            'is_featured' => false,
            'sort_order' => 0,
        ];
    }
}
