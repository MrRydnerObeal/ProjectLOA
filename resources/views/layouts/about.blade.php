{{--
    Shared layout for the About Us pages: campus hero banner, "LOA Profile" sidebar,
    accreditation logos under the sidebar, and the page body on the right.

    Use it from a page:
        @extends('layouts.about')
        @section('about-content') ... @endsection

    The page title in the hero and the browser tab comes from $profileLinks below,
    matched against the current route name.

    Pages outside About Us (e.g. Admissions) reuse the same layout and pass their own heading:
        @extends('layouts.about', ['module' => 'Admissions', 'pageTitle' => 'Program Offerings'])
    An optional 'pageIntro' adds a line under the hero title.
--}}
@extends('layouts.app')

@php
    // Sidebar links: 'route name' => ['label', 'hero intro']. Routes live in routes/web.php.
    $profileLinks = [
        'about.philosophy' => ['Educational Philosophy', 'Our philosophy, vision, mission, quality policy, core values and institutional outcomes.'],
        'about.background' => ['Institutional Background', 'How Lyceum of Alabang began and how it grew.'],
        'about.seal' => ['LOA Seal', 'The meaning behind the Lyceum of Alabang seal.'],
        'about.hymn' => ['Lyceum Hymn', 'The official hymn of Lyceum of Alabang.'],
        'about.data-privacy' => ['Data Privacy Statement', 'How we handle your personal information under the Data Privacy Act of 2012.'],
        'about.board-of-trustees' => ['Board of Trustees', 'The people who guide the direction of the institution.'],
    ];

    // Accreditation logos. To use a real logo, drop the file in public/images/accreditations/
    // and set 'logo' => 'images/accreditations/ched.png'. While 'logo' is null, the short name is shown.
    $accreditations = [
        ['short' => 'CHED', 'name' => 'Commission on Higher Education', 'logo' => null],
        ['short' => 'TESDA', 'name' => 'Technical Education and Skills Development Authority', 'logo' => null],
        ['short' => 'PEAC', 'name' => 'Private Education Assistance Committee', 'logo' => null],
        ['short' => 'DepEd', 'name' => 'Department of Education', 'logo' => null],
        ['short' => 'ISO', 'name' => 'ISO 9001:2015 Certified', 'logo' => null],
    ];

    $currentRoute = request()->route()?->getName();
    [$routeTitle, $routeIntro] = $profileLinks[$currentRoute] ?? ['About Us', null];

    // A page that passes its own title (see the note at the top) keeps it; About Us pages use the route's.
    $pageIntro = isset($pageTitle) ? ($pageIntro ?? null) : $routeIntro;
    $pageTitle ??= $routeTitle;
    $module ??= 'About Us';
@endphp

@section('title', $pageTitle . ' - Lyceum of Alabang')

@section('content')
    @if ($module === 'Admissions')
        <x-academics.hero :module="$module" :title="$pageTitle" :intro="$pageIntro" uppercase />
    @else
        <x-page-header :module="$module" :title="$pageTitle" :intro="$pageIntro" />
    @endif

    <div class="mx-auto grid max-w-6xl gap-8 px-4 py-10 sm:py-14 lg:grid-cols-[16rem_minmax(0,1fr)] lg:gap-12">
        <div class="space-y-6 lg:col-start-1 lg:row-start-1">
            {{-- Sidebar menu and affiliations stay together on the left. --}}
            <nav aria-label="LOA Profile">
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <p class="bg-indigo-950 px-5 py-3 text-sm font-bold uppercase tracking-wider text-amber-300">LOA Profile</p>
                    <ul class="divide-y divide-slate-100">
                        @foreach ($profileLinks as $name => $link)
                            @php
                                $label = $link[0];
                                $isCurrent = $currentRoute === $name;
                            @endphp
                            <li>
                                <a href="{{ route($name) }}" @if ($isCurrent) aria-current="page" @endif
                                    class="flex items-center gap-3 border-l-4 px-4 py-3 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-indigo-700 {{ $isCurrent ? 'border-amber-400 bg-indigo-50 text-indigo-950' : 'border-transparent text-slate-700 hover:bg-slate-50 hover:text-indigo-900' }}">
                                    {{ $label }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </nav>

            <aside aria-labelledby="accreditations-title">
                <p id="accreditations-title" class="text-sm font-bold uppercase tracking-wider text-slate-500">Accreditations and Affiliations</p>
                <ul class="mt-4 grid grid-cols-3 gap-3 sm:grid-cols-5 lg:grid-cols-1">
                    @foreach ($accreditations as $item)
                        <li class="flex flex-col items-center gap-2 rounded-xl border border-slate-200 bg-white p-3 text-center shadow-sm lg:flex-row lg:text-left">
                            @if ($item['logo'])
                                <img src="{{ asset($item['logo']) }}" alt="" class="size-12 shrink-0 object-contain">
                            @else
                                <span aria-hidden="true" class="flex size-12 shrink-0 items-center justify-center rounded-full border-2 border-dashed border-indigo-200 bg-indigo-50 text-[0.65rem] font-bold text-indigo-900">{{ $item['short'] }}</span>
                            @endif
                            <span class="text-xs font-medium leading-snug text-slate-700">{{ $item['name'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </aside>
        </div>

        {{-- Page body --}}
        <div class="min-w-0 lg:col-start-2 lg:row-start-1">
            @yield('about-content')
        </div>
    </div>
@endsection
