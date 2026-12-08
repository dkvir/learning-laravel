@props([
    'title' => 'Laracast'
])

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} | Demo App</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
</head>
<body class="min-h-screen bg-base-200 text-base-content">
    <header class="navbar border-b border-base-300 bg-base-100 px-4 shadow-sm sm:px-8">
        <div class="mx-auto flex w-full max-w-6xl items-center justify-between">
            <a href="/ideas" class="text-xl font-bold tracking-tight text-primary">Idea Board</a>
            <ul aria-label="Auth" class="flex items-center gap-2">
                <li class="item">
                    <a href="/ideas" class="btn btn-ghost btn-sm">Ideas</a>
                </li>
                @can('view-admin')
                    <li class="item">
                        <a href="/admin" class="btn btn-ghost btn-sm">Admin</a>
                    </li>
                @endcan
            </ul>
            @guest
                <div aria-label="Auth" class="flex items-center gap-2">
                    <a href="/login" class="btn btn-ghost btn-sm">Login</a>
                    <a href="/register" class="btn btn-primary btn-sm">Register</a>
                </div>
            @endguest
            @auth
                <form method='POST' action='/logout'>
                    @csrf
                    @method('DELETE')
                    <div class="flex items-center">
                        <div class="name mr-6">
                            {{ Auth::User()->name }}
                        </div>
                        <button class='btn btn-primary btn-sm'>Log out</button>
                    </div>
                </form>
            @endauth
        </div>
    </header>
    <main class="mx-auto w-full max-w-6xl px-4 py-10 sm:px-6 sm:py-14">
        {{ $slot }}
    </main>
</body>
</html>
