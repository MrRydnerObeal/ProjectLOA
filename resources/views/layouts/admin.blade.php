<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - Lyceum of Alabang Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('images/loa-logo.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased">
    @include('components.page-loader')

    @php
        $adminMenu = [
            'Overview' => [
                'admin.dashboard' => 'Dashboard',
            ],
            'Website Content' => [
                'admin.cms.homepage' => 'Homepage',
                'admin.cms.about' => 'About Us',
                'admin.cms.academics' => 'Academics',
                'admin.cms.admissions' => 'Admissions',
                'admin.cms.news-events' => 'News & Events',
                'admin.cms.student-life' => 'Student Life',
                'admin.cms.media' => 'Media Library',
            ],
            'Accounts' => [
                'admin.accounts.students' => 'Students',
                'admin.accounts.employees' => 'Employees',
                'admin.accounts.roles' => 'Roles & Permissions',
            ],
        ];
    @endphp

    <div class="lg:flex">
        <aside class="bg-indigo-950 text-indigo-100 lg:sticky lg:top-0 lg:h-screen lg:w-64 lg:shrink-0 lg:overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-5 py-5 font-bold text-white">
                <img src="{{ asset('images/loa-logo.png') }}" alt="" class="size-9 rounded-full">
                <span>LOA Admin</span>
            </a>

            <nav aria-label="Admin" class="flex gap-6 overflow-x-auto px-3 pb-4 lg:block lg:space-y-6 lg:overflow-visible">
                @foreach ($adminMenu as $group => $links)
                    <div class="shrink-0">
                        <p class="px-2 text-xs font-semibold uppercase tracking-wider text-indigo-300">{{ $group }}</p>
                        <ul class="mt-2 flex gap-1 lg:block lg:space-y-1">
                            @foreach ($links as $name => $text)
                                <li>
                                    <a href="{{ route($name) }}" @if (request()->routeIs($name)) aria-current="page" @endif
                                        class="block rounded-md px-2 py-2 text-sm whitespace-nowrap transition-colors {{ request()->routeIs($name) ? 'bg-white/10 font-semibold text-white' : 'hover:bg-white/5 hover:text-white' }}">
                                        {{ $text }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </nav>
        </aside>

        <div class="min-w-0 flex-1">
            <header class="flex items-center justify-between gap-4 border-b border-slate-200 bg-white px-6 py-4">
                <h1 class="text-xl font-bold text-slate-900">@yield('heading')</h1>
                <div class="flex items-center gap-4 text-sm">
                    <a href="{{ route('home') }}" class="font-medium text-indigo-800 hover:underline">View website</a>
                    {{-- TODO backend: make this a POST form to the logout route. --}}
                    <a href="{{ route('login') }}" class="text-slate-600 hover:text-slate-900">Log out</a>
                </div>
            </header>

            <main class="space-y-6 p-6">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
