<!DOCTYPE html>
<html lang="en" class="h-full bg-paper">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sift')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex h-full min-h-screen items-center justify-center bg-paper font-body text-ink antialiased">
    <div class="w-full max-w-sm px-6">
        <div class="mb-8 text-center">
            <span class="font-display text-3xl font-semibold text-ink">Sift</span>
            <p class="mt-1 text-sm text-slate">A calmer way to get things done.</p>
        </div>
        <div class="card">
            @yield('content')
        </div>
    </div>
</body>
</html>
