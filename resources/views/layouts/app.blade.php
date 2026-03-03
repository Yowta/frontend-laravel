<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<nav>
    <a href="/">Home</a> |
    <a href="/about">About</a>
</nav>

<hr>

<main>
    @yield('content')
</main>

<footer>
    <p>© 2026 Frontend Laravel</p>
</footer>

<script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
