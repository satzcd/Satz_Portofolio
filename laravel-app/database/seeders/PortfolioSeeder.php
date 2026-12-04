<?php

namespace Database\Seeders;

use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'satria.armanda@dev.id')],
            [
                'name' => env('ADMIN_NAME', 'Satria Armanda Lubis'),
                'password' => Hash::make((string) env('ADMIN_INITIAL_PASSWORD', 'ChangeMeInLocalEnv!')),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        Profile::updateOrCreate(
            ['user_id' => $admin->id],
            [
                'full_name' => 'Satria Armanda Lubis',
                'initials' => 'SAL',
                'headline' => 'Building Scalable Applications and Meaningful Digital Experiences.',
                'role_tags' => 'Backend Developer · Web Developer · API Integration',
                'bio' => 'I am Satria Armanda Lubis, a software engineer focused on Laravel backends, contract-driven REST APIs, relational database architecture, and containerized microservices. I design systems that stay predictable under load and clear for the teams who maintain them.',
                'education_summary' => 'D3 Information Systems · Politeknik Negeri Padang',
                'avatar_path' => 'https://lh3.googleusercontent.com/aida/ALJJyrAzZrvDdoX-MpBIi5obVLw1UJdd3HPJ_jXAHICqo8yTmewREHeje6vYT5f3pF4YzxFQM9DOL153vzr2eLG2JwoPSHs4HdqzkRi568Y25BADvpc2eoXvDfJiEnSyxKvqzakfBWOiVsCEf_spvZnQU17QbZPbW699ccA8E1xQlSFX6ta2EaF4DcebyIxyvL0d0EzbbUtZbTxEfXACOVj3zeBYWbQRFE0L4LuVwW9LsL9duIARVvak5CCu1A',
                'email' => env('ADMIN_EMAIL', 'satria.armanda@dev.id'),
                'github_url' => 'https://github.com/satzcd',
                'whatsapp_number' => '+62 812-0000-0000',
                'is_available_for_roles' => true,
            ]
        );

        $techStacks = [
            ['name' => 'PHP', 'category' => 'backend', 'sort_order' => 1],
            ['name' => 'Laravel', 'category' => 'backend', 'sort_order' => 2],
            ['name' => 'Node.js', 'category' => 'backend', 'sort_order' => 3],
            ['name' => 'Express.js', 'category' => 'backend', 'sort_order' => 4],
            ['name' => 'Python', 'category' => 'backend', 'sort_order' => 5],
            ['name' => 'Flask', 'category' => 'backend', 'sort_order' => 6],
            ['name' => 'React', 'category' => 'frontend', 'sort_order' => 7],
            ['name' => 'JavaScript', 'category' => 'frontend', 'sort_order' => 8],
            ['name' => 'MySQL', 'category' => 'database', 'sort_order' => 9],
            ['name' => 'PostgreSQL', 'category' => 'database', 'sort_order' => 10],
            ['name' => 'MongoDB', 'category' => 'database', 'sort_order' => 11],
            ['name' => 'Docker Compose', 'category' => 'devops', 'sort_order' => 12],
            ['name' => 'Git', 'category' => 'devops', 'sort_order' => 13],
            ['name' => 'REST API', 'category' => 'backend', 'sort_order' => 14],
        ];

        $skillsByName = [];
        foreach ($techStacks as $item) {
            $skill = Skill::updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'name' => $item['name'],
                    'category' => $item['category'],
                    'sort_order' => $item['sort_order'],
                ]
            );
            $skillsByName[$item['name']] = $skill->id;
        }

        $capabilities = [
            [
                'name' => 'Backend Development',
                'icon' => 'dns',
                'description' => 'Maintainable server-side business logic, authentication guards, and background job queues built with Laravel, Express.js, and Flask.',
                'sort_order' => 101,
            ],
            [
                'name' => 'REST API Integration',
                'icon' => 'sync_alt',
                'description' => 'Designing and consuming third-party payment, media, and identity APIs with idempotent retries and clear payload contracts.',
                'sort_order' => 102,
            ],
            [
                'name' => 'Microservices Architecture',
                'icon' => 'hub',
                'description' => 'Decoupling domain boundaries into independent containerized services with explicit service contracts and isolated data stores.',
                'sort_order' => 103,
            ],
            [
                'name' => 'Database Design',
                'icon' => 'database',
                'description' => 'Entity-relationship modeling, index tuning, migration safety, and query optimization across MySQL, PostgreSQL, and MongoDB.',
                'sort_order' => 104,
            ],
            [
                'name' => 'Full Stack Development',
                'icon' => 'layers',
                'description' => 'Connecting backend APIs to responsive React and JavaScript interfaces with accessible states and clean client-side routing.',
                'sort_order' => 105,
            ],
            [
                'name' => 'Automation',
                'icon' => 'terminal',
                'description' => 'Python and shell scripting for data synchronization, scheduled reporting jobs, and reproducible Docker Compose environments.',
                'sort_order' => 106,
            ],
        ];

        foreach ($capabilities as $cap) {
            Skill::updateOrCreate(
                ['slug' => Str::slug('capability-'.$cap['name'])],
                [
                    'name' => $cap['name'],
                    'category' => Skill::CAPABILITY_CATEGORY,
                    'icon' => $cap['icon'],
                    'description' => $cap['description'],
                    'sort_order' => $cap['sort_order'],
                ]
            );
        }

        $ecommerce = Project::updateOrCreate(
            ['slug' => 'enterprise-ecommerce-platform'],
            [
                'title' => 'Enterprise E-Commerce Platform',
                'kicker' => 'CASE STUDY 01 · FULL-STACK & MICROSERVICES',
                'category' => 'Full-Stack & Microservices',
                'summary' => 'A modular commerce backend and operations console engineered for transactional integrity. Separates catalog management, order orchestration, and payment webhook reconciliation into decoupled services backed by PostgreSQL.',
                'description' => 'Engineered with service boundaries for catalog, order processing, and asynchronous webhook settlement using Docker Compose.',
                'highlights' => [
                    'Pessimistic inventory locking during concurrent checkout requests',
                    'Idempotent REST API endpoints with role-based admin access',
                    'Multi-container local & staging parity via Docker Compose',
                ],
                'architecture_flow' => 'Gateway (Nginx) -> Auth Service (JWT) -> Order Service (Laravel) -> PostgreSQL Primary + Redis Queue',
                'mockup_type' => 'ecommerce',
                'github_url' => 'https://github.com/satzcd/enterprise001',
                'live_demo_url' => null,
                'is_featured' => true,
                'sort_order' => 1,
            ]
        );
        $ecommerce->skills()->sync(array_filter([
            $skillsByName['Laravel'] ?? null,
            $skillsByName['PostgreSQL'] ?? null,
            $skillsByName['REST API'] ?? null,
            $skillsByName['Docker Compose'] ?? null,
        ]));

        $movieExplorer = Project::updateOrCreate(
            ['slug' => 'movie-explorer-favorites-web-app'],
            [
                'title' => 'Movie Explorer & Favorites Web App',
                'kicker' => 'CASE STUDY 02 · API INTEGRATION & PERSISTENCE',
                'category' => 'API Integration & Persistence',
                'summary' => 'A responsive discovery client backed by a custom Express.js API gateway. Aggregates external cinema metadata, normalizes search responses, and persists user watchlists in MongoDB.',
                'description' => 'Integrates external movie metadata feeds behind a normalized server-side proxy with persistent favorites storage.',
                'highlights' => [
                    'Server-side API proxy protecting upstream keys and normalizing payloads',
                    'Debounced real-time search with genre filtering and state sync',
                    'Persistent favorites CRUD endpoints backed by MongoDB',
                ],
                'architecture_flow' => 'React Client -> Express.js BFF (/api/movies, /api/favorites) -> External OMDb Feed + MongoDB Atlas',
                'mockup_type' => 'movie',
                'github_url' => 'https://github.com/satzcd/omdb-2b',
                'live_demo_url' => null,
                'is_featured' => true,
                'sort_order' => 2,
            ]
        );
        $movieExplorer->skills()->sync(array_filter([
            $skillsByName['React'] ?? null,
            $skillsByName['Node.js'] ?? null,
            $skillsByName['Express.js'] ?? null,
            $skillsByName['MongoDB'] ?? null,
        ]));

        Education::updateOrCreate(
            [
                'degree' => 'D3 Information Systems',
                'institution' => 'Politeknik Negeri Padang',
            ],
            [
                'field_of_study' => 'Information Systems',
                'description' => 'Applied vocational degree focused on software engineering, relational database systems, web application architecture, and enterprise information systems.',
                'sort_order' => 1,
            ]
        );

        Experience::updateOrCreate(
            [
                'role_title' => 'Information Technology Student Association',
                'organization' => 'Politeknik Negeri Padang',
            ],
            [
                'employment_type' => 'Organizational',
                'is_current' => false,
                'description' => 'Collaborated on internal web platforms, organized peer coding sessions on Git and backend fundamentals, and supported campus technical events.',
                'sort_order' => 1,
            ]
        );

        $certs = [
            [
                'title' => 'Backend & REST API Engineering',
                'issuer' => 'Editable via Admin',
                'credential_summary' => 'Laravel · Express.js · API Design',
                'sort_order' => 1,
            ],
            [
                'title' => 'Database Administration & SQL',
                'issuer' => 'Editable via Admin',
                'credential_summary' => 'PostgreSQL · MySQL · Schema Design',
                'sort_order' => 2,
            ],
            [
                'title' => 'Containerized Web Deployment',
                'issuer' => 'Editable via Admin',
                'credential_summary' => 'Docker Compose · Git Workflows',
                'sort_order' => 3,
            ],
        ];

        foreach ($certs as $cert) {
            Certification::updateOrCreate(
                ['title' => $cert['title']],
                $cert
            );
        }
    }
}
