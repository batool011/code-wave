<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', setting('name', 'Code Wave') . ' — ' . setting('tagline', 'Global Software Solutions'))</title>
    <meta name="description" content="@yield('description', setting('hero.subtitle'))">

    <meta property="og:title" content="@yield('title', setting('name', 'Code Wave') . ' — ' . setting('tagline', 'Global Software Solutions'))">
    <meta property="og:description" content="@yield('description', setting('hero.subtitle'))">
    <meta property="og:image" content="{{ asset('images/og-cover.jpg') }}">
    <meta property="og:type" content="website">
    <meta name="theme-color" content="#050d24">

    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Sora:wght@500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=1">
</head>
<body class="@yield('body_class')">

    @include('partials.navbar')

    <main id="main">
        @yield('content')
    </main>

    @include('partials.footer')

    <script src="{{ asset('js/app.js') }}?v=1" defer></script>
</body>
</html>
