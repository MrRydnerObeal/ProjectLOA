@php
    // Header buttons. Each link is 'route name' => 'button text'; routes live in routes/web.php.
    $modules = [
        'About Us' => [
            'about.philosophy' => 'Educational Philosophy',
            'about.background' => 'Institutional Background',
            'about.seal' => 'LOA Seal',
            'about.hymn' => 'Lyceum Hymn',
            'about.data-privacy' => 'Data Privacy Statement',
            'about.board-of-trustees' => 'Board of Trustees',
        ],
        'Administration' => [
            'administration.chairman' => 'Chairman',
            'administration.president' => 'President',
            'administration.vice-president' => 'Vice President',
            'administration.vp-finance' => 'VP for Finance',
            'administration.vpaa' => 'VP for Academic Affairs',
            'administration.offices' => 'Offices',
        ],
        'Academics' => [
            'academics.basic-education' => 'Basic Education',
            'academics.shs' => 'Senior High School',
            'academics.tech-voc' => 'Tech-Voc',
            'academics.college' => 'College',
            'academics.departments' => 'Departments',
        ],
        'Admissions' => [
            'admissions.offerings' => 'Program Offerings',
            'admissions.requirements' => 'Requirements and Procedure',
            'admissions.scholarships' => 'Scholarships and Grants',
            'admissions.test-results' => 'Test Results',
        ],
        'Student Life' => [
            'student-life.publications' => 'Publications',
            'student-life.organizations' => 'Organizations',
            'student-life.activities' => 'Activities',
            'student-life.achievements' => 'Achievements',
        ],
        'News & Events' => [
            'news.index' => 'News',
            'events.index' => 'Events',
        ],
        'University Services' => [
            'services.index' => 'All Services',
            'services.consultation' => 'Consultation',
        ],
    ];

    $buttonBase = 'flex w-full cursor-pointer items-center justify-between gap-1 rounded-md px-3 py-2 text-left text-sm font-medium whitespace-nowrap transition-colors hover:bg-indigo-50 hover:text-indigo-900 focus-visible:outline-2 focus-visible:outline-indigo-700 xl:w-auto xl:px-2';
    $itemBase = 'block rounded-md px-3 py-2 text-sm transition-colors hover:bg-indigo-50 hover:text-indigo-900 focus-visible:outline-2 focus-visible:outline-indigo-700';
    $active = 'bg-indigo-50 text-indigo-900';
    $inactive = 'text-slate-700';
@endphp

<header class="relative z-40 border-b-4 border-amber-400 bg-white shadow-sm" data-navbar>
    <nav class="mx-auto flex max-w-[90rem] flex-wrap items-center justify-between gap-x-4 px-4 py-3" aria-label="Main navigation">
        <a href="{{ route('home') }}" class="flex items-center gap-3 text-lg font-bold tracking-tight whitespace-nowrap text-indigo-950 xl:gap-2 xl:text-base 2xl:text-lg">
            <img src="{{ asset('images/loa-logo.png') }}" alt="" class="size-10 rounded-full">
            Lyceum of Alabang
        </a>

        <button type="button" data-menu-toggle aria-expanded="false" aria-controls="main-menu"
            class="cursor-pointer rounded-md border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-indigo-700 xl:hidden">
            Menu
        </button>

        <ul id="main-menu" data-menu class="hidden w-full flex-col gap-1 pt-3 xl:flex xl:w-auto xl:flex-row xl:items-center xl:gap-0 xl:pt-0">
            <li>
                <a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif
                    class="{{ $buttonBase }} {{ request()->routeIs('home') ? $active : $inactive }}">Home</a>
            </li>

            @foreach ($modules as $label => $links)
                <li class="relative" data-dropdown>
                    <button type="button" data-dropdown-toggle aria-expanded="false" aria-controls="menu-{{ $loop->index }}"
                        class="{{ $buttonBase }} {{ request()->routeIs(array_keys($links)) ? $active : $inactive }}">
                        {{ $label }}
                        <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="m6 8 4 4 4-4" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>

                    <ul id="menu-{{ $loop->index }}" data-dropdown-menu
                        class="hidden py-1 pl-4 xl:absolute xl:top-full xl:left-0 xl:mt-2 xl:min-w-56 xl:rounded-lg xl:border xl:border-slate-200 xl:bg-white xl:p-2 xl:shadow-lg">
                        @foreach ($links as $name => $text)
                            <li>
                                <a href="{{ route($name) }}" @if (request()->routeIs($name)) aria-current="page" @endif
                                    class="{{ $itemBase }} {{ request()->routeIs($name) ? $active : $inactive }}">{{ $text }}</a>
                            </li>
                        @endforeach

                        @if ($label === 'University Services')
                            {{-- Both portals sit behind login. --}}
                            <li><a href="{{ route('login') }}" class="{{ $itemBase }} {{ $inactive }}">Student Portal</a></li>
                            <li><a href="{{ route('login') }}" class="{{ $itemBase }} {{ $inactive }}">Employee Portal</a></li>
                        @endif
                    </ul>
                </li>
            @endforeach

            <li class="pt-2 xl:pt-0 xl:pl-2">
                <a href="{{ route('login') }}" @if (request()->routeIs('login')) aria-current="page" @endif
                    class="block rounded-md bg-indigo-900 px-4 py-2 text-center text-sm font-semibold text-white transition-colors hover:bg-indigo-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700">Login</a>
            </li>
        </ul>
    </nav>
</header>
