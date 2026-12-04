@props([
    'profile' => null,
    'title' => null,
    'description' => null,
])

@php
    $pageTitle = $title ?? (($profile?->full_name ?? 'Satria Armanda Lubis').' — Backend & Web Developer');
    $pageDescription = $description ?? ($profile?->bio ?? 'Portfolio of Satria Armanda Lubis, Backend Developer, Web Developer, and API Integration engineer.');
@endphp

<!DOCTYPE html>
<html lang="en" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alata&family=Instrument+Sans:wght@400;500;600;700&family=Red+Hat+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body data-scroll-effects class="bg-dark-surface text-dark-on-surface font-body antialiased selection:bg-dark-primary selection:text-dark-on-primary">
    <div class="min-h-screen flex flex-col">
        <x-navbar :profile="$profile" />

        <main id="top" class="flex-1">
            {{ $slot }}
        </main>

        <x-footer :profile="$profile" />
    </div>

    <x-cv-modal :profile="$profile" :stack-groups="$attributes->get('stackGroups', collect())" />
</body>
</html>
