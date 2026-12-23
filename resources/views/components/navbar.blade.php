@php
    // Admin and Offices panel, one list per column. Office names and their pages live in resources/data/admin-offices.php.
    $adminOffices = require resource_path('data/admin-offices.php');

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
        'Admissions' => [
            'admissions.offerings' => 'Program Offerings',
            'admissions.requirements' => 'Requirements and Procedure',
            'admissions.scholarships' => 'Scholarships and Grants',
            'admissions.test-results' => 'Test Results',
        ],
        // Academics renders as a two-column panel (see $academics below); these keys only drive the active state.
        'Academics' => [
            'academics.basic-education' => 'Basic Education',
            'academics.shs' => 'Senior High School',
            'academics.tech-voc' => 'Tech-Voc Education',
            'academics.college' => 'College',
            'academics.departments' => 'Colleges',
            'academics.directory' => 'Colleges Directory',
            'academics.arts-and-sciences' => 'College of Arts and Sciences',
            'academics.accountancy' => 'College of Accountancy',
            'academics.business-administration' => 'College of Business Administration',
            'academics.computer-studies' => 'College of Computer Studies',
            'academics.customs-administration' => 'College of Customs Administration',
            'academics.criminal-justice' => 'College of Criminal Justice',
            'academics.education' => 'College of Education',
            'academics.engineering' => 'College of Engineering',
            'academics.real-estate-management' => 'College of Real Estate Management',
            'academics.tourism-and-hospitality-management' => 'College of Tourism and Hospitality Management',
            'academics.program' => 'Program',
        ],
        // Admin and Offices renders as a two-column panel (see $adminOffices below); these keys only drive the active state.
        'Admin and Offices' => array_flip([...array_values($adminOffices['Administration']), ...array_values($adminOffices['Offices']), 'administration.offices']),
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
    ];

    // Colleges that have their own page (college name => route). The rest link to their section on the Departments page.
    $collegePages = [
        'College of Arts and Sciences' => 'academics.arts-and-sciences',
        'College of Accountancy' => 'academics.accountancy',
        'College of Business Administration' => 'academics.business-administration',
        'College of Computer Studies' => 'academics.computer-studies',
        'College of Customs Administration' => 'academics.customs-administration',
        'College of Criminal Justice' => 'academics.criminal-justice',
        'College of Education' => 'academics.education',
        'College of Engineering' => 'academics.engineering',
        'College of Real Estate Management' => 'academics.real-estate-management',
        'College of Tourism and Hospitality Management' => 'academics.tourism-and-hospitality-management',
    ];

    // Academics panel. A null route means display only (not clickable).
    $academics = [
        'Educational Levels' => [
            ['text' => 'Basic Education', 'route' => null],
            ['text' => 'Senior High School', 'route' => 'academics.shs'],
            ['text' => 'Tech-Voc Education', 'route' => 'academics.tech-voc'],
        ],
        'Colleges' => collect([
            'College of Arts and Sciences',
            'College of Accountancy',
            'College of Business Administration',
            'College of Computer Studies',
            'College of Customs Administration',
            'College of Criminal Justice',
            'College of Education',
            'College of Engineering',
            'College of Real Estate Management',
            'College of Tourism and Hospitality Management',
        ])->map(fn ($college) => isset($collegePages[$college])
            ? ['text' => $college, 'route' => $collegePages[$college]] // has its own page
            : ['text' => $college, 'route' => 'academics.departments', 'anchor' => Str::slug($college)])->all(),
    ];
    $academicItem = 'flex items-start gap-2 rounded-md px-3 py-2 text-sm leading-snug text-slate-700';

    $buttonBase = 'flex w-full cursor-pointer items-center justify-between gap-1 rounded-md px-3 py-2 text-left text-sm font-medium whitespace-nowrap transition-colors hover:bg-indigo-50 hover:text-indigo-900 focus-visible:outline-2 focus-visible:outline-indigo-700 xl:w-auto xl:px-2';
    $itemBase = 'block rounded-md px-3 py-2 text-sm transition-colors hover:bg-indigo-50 hover:text-indigo-900 focus-visible:outline-2 focus-visible:outline-indigo-700';
    $active = 'bg-indigo-50 text-indigo-900';
    $inactive = 'text-slate-700';

    // Dropdown items shown as text only (not clickable).
    $displayOnly = ['admissions.test-results'];
@endphp

<header class="sticky top-0 z-40 border-b-4 border-amber-400 bg-white/95 shadow-sm backdrop-blur-xs" data-navbar>
    <nav class="mx-auto flex max-w-[90rem] flex-wrap items-center justify-between gap-x-4 px-4 py-3" aria-label="Main navigation">
        <a href="{{ route('home') }}" class="flex items-center gap-3 text-lg font-bold tracking-tight whitespace-nowrap text-indigo-950 xl:gap-2 xl:text-base 2xl:text-lg">
            <img src="{{ asset('images/loa-logo.png') }}" alt="" class="size-10 rounded-full">
            Lyceum of Alabang
        </a>

        <div class="flex items-center gap-2 xl:hidden">
            <button type="button" data-search-open aria-haspopup="dialog" aria-controls="site-search"
                class="grid size-[38px] cursor-pointer place-items-center rounded-md border border-slate-300 text-slate-700 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-indigo-700">
                <svg class="size-[18px]" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="8.5" cy="8.5" r="5.75" /><path d="m13 13 4.25 4.25" stroke-linecap="round" /></svg>
                <span class="sr-only">Search</span>
            </button>
            <button type="button" data-menu-toggle aria-expanded="false" aria-controls="main-menu"
                class="cursor-pointer rounded-md border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-indigo-700">
                Menu
            </button>
        </div>

        <ul id="main-menu" data-menu class="hidden w-full flex-col gap-1 pt-3 xl:flex xl:w-auto xl:flex-row xl:items-center xl:gap-0 xl:pt-0">
            <li>
                <a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif
                    class="{{ $buttonBase }} {{ request()->routeIs('home') ? $active : $inactive }}">Home</a>
            </li>

            @foreach ($modules as $label => $links)
                {{-- The wide Academics and Admin and Offices panels are positioned against the <header> (xl:static here), so they open below the header and stay on screen. --}}
                <li class="relative {{ in_array($label, ['Academics', 'Admin and Offices'], true) ? 'xl:static' : '' }}" data-dropdown>
                    <button type="button" data-dropdown-toggle aria-expanded="false" aria-controls="menu-{{ $loop->index }}"
                        class="{{ $buttonBase }} {{ request()->routeIs(array_keys($links)) ? $active : $inactive }}">
                        {{ $label }}
                        <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="m6 8 4 4 4-4" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>

                    @if ($label === 'Academics')
                        {{-- The script toggles "hidden" on this wrapper, so the grid lives on the inner div. --}}
                        <div id="menu-{{ $loop->index }}" data-dropdown-menu
                            class="group/academics hidden py-1 pl-4 xl:absolute xl:top-[calc(100%+0.5rem)] xl:right-[max(1rem,calc((100%-90rem)/2+1rem))] xl:w-[46rem] xl:data-cas-open:w-[62rem] xl:max-w-[calc(100%-2rem)] xl:max-h-[calc(100vh-7rem)] xl:overflow-y-auto xl:rounded-sm xl:border xl:border-slate-200 xl:border-t-[3px] xl:border-t-amber-400 xl:bg-white xl:p-0 xl:shadow-[0_18px_40px_-16px_rgba(30,27,75,0.35)] xl:motion-safe:animate-[academics-rise_0.18s_ease-out_both]">
                            <div class="grid grid-cols-1 divide-y divide-slate-200 md:grid-cols-2 md:divide-x md:divide-y-0 xl:group-data-cas-open/academics:grid-cols-[1fr_16rem_1fr]">
                                @foreach ($academics as $heading => $items)
                                    <div class="py-3 md:px-3 xl:p-4 {{ $loop->last ? 'xl:group-data-cas-open/academics:col-start-3 xl:group-data-cas-open/academics:shadow-[-1px_0_0_var(--color-slate-200)]' : '' }}">
                                        <p class="px-3 pb-2 text-xs font-semibold tracking-[0.14em] text-amber-700 uppercase">{{ $heading }}</p>
                                        <ul>
                                            @foreach ($items as $item)
                                                @php
                                                    $arrow = '<svg class="mt-0.5 size-4 shrink-0 text-amber-500" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m8 5 5 5-5 5" stroke-linecap="round" stroke-linejoin="round" /></svg>';
                                                    $isCurrent = $item['route'] && ! isset($item['anchor']) && request()->routeIs($item['route']);
                                                    // Colleges whose page sections are listed beside them on hover.
                                                    $hasSubmenu = in_array($item['route'], $collegePages, true);
                                                @endphp
                                                <li @if ($hasSubmenu) class="relative" data-cas-item @endif>
                                                    @if ($item['route'])
                                                        <a href="{{ route($item['route']) }}{{ isset($item['anchor']) ? '#' . $item['anchor'] : '' }}" @if ($isCurrent) aria-current="page" @endif
                                                            class="{{ $academicItem }} {{ $hasSubmenu ? 'pr-12' : '' }} transition-colors hover:bg-stone-100 hover:text-indigo-950 focus-visible:outline-2 focus-visible:outline-indigo-700 {{ $isCurrent ? 'bg-stone-100 font-medium text-indigo-950' : '' }}">
                                                            {!! $arrow !!}<span>{{ $item['text'] }}</span>
                                                        </a>
                                                    @else
                                                        <span class="{{ $academicItem }} cursor-default">{!! $arrow !!}<span>{{ $item['text'] }}</span></span>
                                                    @endif
                                                    @if ($hasSubmenu)
                                                        <x-cas-submenu :label="$item['text']" :route="$item['route']" :align="match ($loop->index <=> intdiv($loop->count, 2)) { -1 => 'top', 0 => 'middle', 1 => 'bottom' }" />
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endforeach
                            </div>
                            <a href="{{ route('academics.departments') }}" @if (request()->routeIs('academics.departments')) aria-current="page" @endif
                                class="flex items-center justify-between gap-2 border-t border-slate-200 px-3 py-3 text-sm font-semibold text-indigo-950 transition-colors hover:bg-stone-100 focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-indigo-700 md:px-6 xl:px-7">
                                Colleges &amp; Departments
                                <x-academics.icon name="arrow" class="size-4 shrink-0 text-amber-700" />
                            </a>
                        </div>
                    @elseif ($label === 'Admin and Offices')
                        {{-- Below xl the list scrolls inside the menu: the header is sticky, so a taller list would run off the screen. --}}
                        <div id="menu-{{ $loop->index }}" data-dropdown-menu
                            class="hidden max-h-[max(12rem,calc(100dvh-26rem))] overflow-y-auto overscroll-contain py-1 pl-4 xl:absolute xl:top-[calc(100%+0.5rem)] xl:right-[max(1rem,calc((100%-90rem)/2+1rem))] xl:w-[46rem] xl:max-w-[calc(100%-2rem)] xl:max-h-[calc(100vh-7rem)] xl:overflow-y-auto xl:rounded-sm xl:border xl:border-slate-200 xl:border-t-[3px] xl:border-t-amber-400 xl:bg-white xl:p-0 xl:shadow-[0_18px_40px_-16px_rgba(30,27,75,0.35)] xl:motion-safe:animate-[academics-rise_0.18s_ease-out_both]">
                            <div class="grid grid-cols-1 md:grid-cols-2 md:divide-x md:divide-dotted md:divide-slate-300 xl:py-4">
                                @foreach ($adminOffices as $column)
                                    <ul class="md:px-3 xl:px-4">
                                        @foreach ($column as $office => $route)
                                            @php $isCurrent = request()->routeIs($route); @endphp
                                            <li>
                                                <a href="{{ route($route) }}" @if ($isCurrent) aria-current="page" @endif
                                                    class="{{ $academicItem }} transition-colors hover:bg-stone-100 hover:text-indigo-950 focus-visible:outline-2 focus-visible:outline-indigo-700 {{ $isCurrent ? 'bg-stone-100 font-medium text-indigo-950' : '' }}">
                                                    <svg class="mt-0.5 size-4 shrink-0 text-amber-500" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m8 5 5 5-5 5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                                    <span>{{ $office }}</span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endforeach
                            </div>
                        </div>
                    @else
                    <ul id="menu-{{ $loop->index }}" data-dropdown-menu
                        class="hidden py-1 pl-4 xl:absolute xl:top-full xl:left-0 xl:mt-2 xl:min-w-56 xl:rounded-lg xl:border xl:border-slate-200 xl:bg-white xl:p-2 xl:shadow-lg">
                        @foreach ($links as $name => $text)
                            <li>
                                @if (in_array($name, $displayOnly, true))
                                    <span class="block rounded-md px-3 py-2 text-sm text-slate-700 cursor-default">{{ $text }}</span>
                                @else
                                    <a href="{{ route($name) }}" @if (request()->routeIs($name)) aria-current="page" @endif
                                        class="{{ $itemBase }} {{ request()->routeIs($name) ? $active : $inactive }}">{{ $text }}</a>
                                @endif
                            </li>
                        @endforeach

                        @if ($label === 'University Services')
                            {{-- Both portals sit behind login. --}}
                            <li><a href="{{ route('login') }}" class="{{ $itemBase }} {{ $inactive }}">Student Portal</a></li>
                            <li><a href="{{ route('login') }}" class="{{ $itemBase }} {{ $inactive }}">Employee Portal</a></li>
                        @endif
                    </ul>
                    @endif
                </li>
            @endforeach

            {{-- Wide screens: search sits beside Login. Below xl the search button is next to Menu. --}}
            <li class="hidden xl:block xl:pl-1">
                <button type="button" data-search-open aria-haspopup="dialog" aria-controls="site-search" title="Search (Ctrl+K)"
                    class="grid size-9 cursor-pointer place-items-center rounded-md text-slate-700 transition-colors hover:bg-indigo-50 hover:text-indigo-900 focus-visible:outline-2 focus-visible:outline-indigo-700">
                    <svg class="size-[18px]" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="8.5" cy="8.5" r="5.75" /><path d="m13 13 4.25 4.25" stroke-linecap="round" /></svg>
                    <span class="sr-only">Search</span>
                </button>
            </li>

            <li class="pt-2 xl:pt-0 xl:pl-2">
                <a href="{{ route('login') }}" @if (request()->routeIs('login')) aria-current="page" @endif
                    class="block rounded-md bg-indigo-900 px-4 py-2 text-center text-sm font-semibold text-white transition-colors hover:bg-indigo-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700">Login</a>
            </li>
        </ul>
    </nav>

    <x-site-search />
</header>
