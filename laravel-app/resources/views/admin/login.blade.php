<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Sign In — Satria Armanda Lubis</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alata&family=Instrument+Sans:wght@400;500;600;700&family=Red+Hat+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-dark-surface text-dark-on-surface font-body antialiased min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md rounded-lg bg-dark-surface-container-low border border-dark-outline-variant p-8 flex flex-col gap-6">
        <div class="flex flex-col gap-1">
            <span class="font-mono text-mono-sm text-dark-primary">PORTFOLIO ADMINISTRATION</span>
            <h1 class="font-headline text-headline-md text-dark-on-surface">Sign In</h1>
            <p class="font-body text-body-md text-dark-on-surface-variant">Restricted access for portfolio content management.</p>
        </div>

        @if (session('status'))
            <div class="p-3 rounded bg-dark-secondary-container text-dark-on-secondary-container font-body text-body-md">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-3 rounded bg-dark-error-container text-dark-on-error-container font-body text-body-md">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="flex flex-col gap-4">
            @csrf

            <div class="flex flex-col gap-1.5">
                <label for="email" class="font-mono text-mono-sm text-dark-on-surface-variant">EMAIL</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    required
                    autofocus
                    value="{{ old('email') }}"
                    class="px-4 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface focus:border-dark-primary focus:outline-none"
                >
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="password" class="font-mono text-mono-sm text-dark-on-surface-variant">PASSWORD</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    class="px-4 py-2.5 rounded bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface focus:border-dark-primary focus:outline-none"
                >
            </div>

            <label class="inline-flex items-center gap-2 font-body text-body-md text-dark-on-surface-variant">
                <input type="checkbox" name="remember" value="1" class="rounded border-dark-outline-variant bg-dark-surface-container text-dark-primary">
                <span>Keep session signed in</span>
            </label>

            <button type="submit" class="mt-2 px-6 py-3 rounded bg-dark-primary text-dark-on-primary font-body text-label-lg hover:bg-dark-primary-container hover:text-dark-on-primary-container">
                Sign In to Dashboard
            </button>
        </form>

        <div class="pt-4 border-t border-dark-outline-variant text-center">
            <a href="{{ route('portfolio.home') }}" class="font-mono text-mono-sm text-dark-on-surface-variant hover:text-dark-primary">
                Return to Public Portfolio
            </a>
        </div>
    </div>
</body>
</html>
