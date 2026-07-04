<!DOCTYPE html>
<html lang="en" class="h-full bg-paper">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sift') — Focused Task Manager</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-body text-ink antialiased">
    <div class="flex min-h-screen">
        <aside class="hidden w-64 flex-col border-r border-mist bg-white px-6 py-8 lg:flex">
            <a href="{{ route('dashboard') }}" class="mb-10 flex items-baseline gap-1">
                <span class="font-display text-2xl font-semibold text-ink">Sift</span>
                <span class="h-2 w-2 rounded-full bg-clay"></span>
            </a>

            <nav class="flex flex-1 flex-col gap-1 text-sm">
                <a href="{{ route('dashboard') }}" class="rounded-lg px-3 py-2 font-medium {{ request()->routeIs('dashboard') ? 'bg-mist text-ink' : 'text-slate hover:bg-mist/60' }}">Dashboard</a>
                <a href="{{ route('tasks.index') }}" class="rounded-lg px-3 py-2 font-medium {{ request()->routeIs('tasks.*') ? 'bg-mist text-ink' : 'text-slate hover:bg-mist/60' }}">Tasks</a>
                <a href="{{ route('categories.index') }}" class="rounded-lg px-3 py-2 font-medium {{ request()->routeIs('categories.*') ? 'bg-mist text-ink' : 'text-slate hover:bg-mist/60' }}">Categories</a>
            </nav>

            <div class="mt-auto border-t border-mist pt-4">
                <p class="mb-2 truncate text-sm font-medium text-ink">{{ auth()->user()->name }}</p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm text-slate hover:text-clay">Sign out</button>
                </form>
            </div>
        </aside>

        <header class="flex w-full items-center justify-between border-b border-mist bg-white px-4 py-4 lg:hidden">
            <a href="{{ route('dashboard') }}" class="font-display text-xl font-semibold">Sift</a>
            <nav class="flex items-center gap-4 text-sm text-slate">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <a href="{{ route('tasks.index') }}">Tasks</a>
                <a href="{{ route('categories.index') }}">Categories</a>
            </nav>
        </header>

        <main class="flex-1 px-6 py-8 lg:px-12">
            @if (session('status'))
                <div class="mb-6 rounded-lg border border-moss-light bg-moss/10 px-4 py-3 text-sm text-moss-dark">
                    {{ session('status') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
