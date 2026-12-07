@props([
    'title' => 'Laracast'
])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} | Demo App</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        .card {
            background-color: gray;
            text-align: center;
            padding: 20px;
        }

        .m-w-400 {
            max-width: 400px;
            margin: auto;
        }
    </style>
</head>
<body>
    <!-- <nav>
        <a href="/">Home Page</a>
        <a href="/about">About Page</a>
        <a href="/contact">Contact Page</a>
    </nav> -->
    <main>
        {{ $slot }}
    </main>
</body>
</html>
