<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'ProjectLOA') . ' - Lyceum of Alabang')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/loa-logo.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    {{-- Skip the splash screen if it was already shown in this browser tab. --}}
    <script>try { if (sessionStorage.getItem('loa-splash-seen')) document.documentElement.classList.add('splash-seen'); } catch (e) {}</script>
    @stack('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-900 antialiased">
    @include('components.page-loader')

    @if (request()->routeIs('home'))
        @include('components.splash')
    @endif

    @include('components.navbar')

    <main class="flex-1">
        @yield('content')
    </main>

    @include('components.footer')
</body>
</html>
