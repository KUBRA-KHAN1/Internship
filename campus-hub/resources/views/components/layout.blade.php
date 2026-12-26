
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Campus Hub' }}</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>

    <header class="header">
        <h1>Campus Hub</h1>
        <p>Connect. Learn. Grow.</p>
    </header>

    <nav class="navbar">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('about') }}">About</a>
        <a href="{{ route('contact') }}">Contact</a>
    </nav>

    <main class="container">
        {{ $slot }}
    </main>

    <footer class="footer">
        <p>&copy; 2026 Campus Hub. All Rights Reserved.</p>
    </footer>

</body>
</html>
