<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<nav class="navbar">
    <div class="logo">MyWebsite</div>
    <ul class="nav-links" id="navLinks">
        <li><a href="/">Home</a></li>
        <li><a href="/about">About</a></li>
        <li><a href="/portfolio">Portfolio</a></li>
        <li><a href="/contact">Contact</a></li>
    </ul>
    <div class="menu-toggle" id="menuToggle">☰</div>
</nav>

<main class="container">
    @yield('content')
</main>

<footer class="footer">
    <p>© 2026 Frontend Laravel</p>
</footer>

<script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
