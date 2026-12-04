@props(['title' => 'Admin Dashboard — Portfolio'])

<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alata&family=Instrument+Sans:wght@400;500;600;700&family=Red+Hat+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-dark-surface text-dark-on-surface font-body antialiased min-h-screen flex flex-col">
    <header class="sticky top-0 z-40 bg-dark-surface/90 backdrop-blur-md border-b border-dark-outline-variant">
        <div class="max-w-7xl mx-auto px-4 md:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2.5 font-body text-title-md text-dark-on-surface">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded bg-dark-surface-container-high border border-dark-outline-variant font-mono text-mono-sm text-dark-primary">SAL</span>
                    <span>Portfolio Admin</span>
                </a>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('portfolio.home') }}" target="_blank" rel="noopener noreferrer" class="font-mono text-mono-sm text-dark-on-surface-variant hover:text-dark-primary">
                    View Public Site
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded bg-dark-surface-container border border-dark-outline-variant font-mono text-mono-sm text-dark-on-surface hover:border-dark-primary">
                        Sign Out
                    </button>
                </form>
            </div>
        </div>
    </header>

    <div class="flex-1 max-w-7xl w-full mx-auto px-4 md:px-8 py-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
        <aside class="lg:col-span-3">
            <nav aria-label="Admin navigation" class="rounded-lg bg-dark-surface-container-low border border-dark-outline-variant p-3 flex flex-col gap-1">
                @php
                    $navItems = [
                        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
                        ['label' => 'Profile & CV', 'route' => 'admin.profile.edit', 'active' => 'admin.profile.*'],
                        ['label' => 'Projects', 'route' => 'admin.projects.index', 'active' => 'admin.projects.*'],
                        ['label' => 'Skills & Stack', 'route' => 'admin.skills.index', 'active' => 'admin.skills.*'],
                        ['label' => 'Experience', 'route' => 'admin.experiences.index', 'active' => 'admin.experiences.*'],
                        ['label' => 'Education', 'route' => 'admin.educations.index', 'active' => 'admin.educations.*'],
                        ['label' => 'Certifications', 'route' => 'admin.certifications.index', 'active' => 'admin.certifications.*'],
                        ['label' => 'Recommendations', 'route' => 'admin.recommendations.index', 'active' => 'admin.recommendations.*'],
                        ['label' => 'Messages', 'route' => 'admin.messages.index', 'active' => 'admin.messages.*'],
                    ];
                @endphp

                @foreach ($navItems as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        class="px-3 py-2 rounded font-body text-label-lg transition-colors {{ request()->routeIs($item['active']) ? 'bg-dark-secondary-container text-dark-on-secondary-container' : 'text-dark-on-surface-variant hover:bg-dark-surface-container hover:text-dark-on-surface' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
        </aside>

        <main class="lg:col-span-9 flex flex-col gap-6">
            @if (session('status'))
                <div class="p-4 rounded-lg bg-dark-secondary-container text-dark-on-secondary-container font-body text-body-md">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-lg bg-dark-error-container text-dark-on-error-container font-body text-body-md">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</body>
</html>
